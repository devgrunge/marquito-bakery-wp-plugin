<?php
/**
 * Plugin Name: Padaria do Marquito — Bakery
 * Version: 2.2.0
 * Requires at least: 6.3
 */
defined('ABSPATH') || exit;
require_once __DIR__.'/shop-editor.php';
add_action('init', static function () {
    register_block_pattern('marquito-bakery/inicio', [
        'title' => 'Padaria do Marquito',
        'categories' => ['pages'],
        'content' => file_get_contents(__DIR__.'/inicio.html'),
    ]);
});
add_action('enqueue_block_assets', static function () {
    wp_enqueue_style('marquito-bakery-inicio', plugins_url('inicio.css', __FILE__), [], '2.2.0');
});

add_action('admin_menu', static function () {
    add_management_page('Marquito Bakery', 'Marquito Bakery', 'manage_options', 'marquito-bakery', static function () {
        $state = get_option('mb26_front_state');
        echo '<div class="wrap"><h1>Padaria do Marquito</h1>';
        if ($state) {
            mb26_shop_form($state['id']);
            echo '<p><a href="'.esc_url(get_edit_post_link($state['id'])).'">Edit homepage</a></p>';
        }
        echo '<form method="post" action="'.esc_url(admin_url('admin-post.php')).'">';
        wp_nonce_field('mb26_switch');
        echo '<input type="hidden" name="action" value="mb26_switch">';
        echo '<input type="hidden" name="mode" value="'.($state ? 'restore' : 'publish').'">';
        submit_button($state ? 'Restore previous homepage' : 'Publish as homepage');
        echo '</form></div>';
    });
});
add_action('admin_post_mb26_switch', static function () {
    if (!current_user_can('manage_options') || !current_user_can('publish_pages')) wp_die('Permission denied.');
    check_admin_referer('mb26_switch');
    $state = get_option('mb26_front_state');
    $mode = isset($_POST['mode']) ? $_POST['mode'] : '';
    if ($mode === 'publish' && !$state) {
        $html = file_get_contents(__DIR__.'/inicio.html');
        if (!$html || !has_blocks($html)) wp_die('Missing layout.');
        $id = wp_insert_post(['post_type'=>'page','post_title'=>'Padaria do Marquito',
            'post_status'=>'draft','post_content'=>wp_slash($html)], true);
        if (is_wp_error($id)) wp_die(esc_html($id->get_error_message()));
        $state = ['id'=>$id,'front'=>get_option('page_on_front'),'show'=>get_option('show_on_front')];
        if (!add_option('mb26_front_state',$state)) wp_die('Homepage already configured.');
        wp_publish_post($id);
        if (get_post_status($id) !== 'publish') {
            delete_option('mb26_front_state');
            wp_die('Could not publish page.');
        }
        update_option('page_on_front',$id);
        update_option('show_on_front','page');
    } elseif ($mode === 'restore' && $state) {
        if ((int)get_option('page_on_front') !== (int)$state['id'] || get_option('show_on_front') !== 'page')
            wp_die('Homepage changed independently. Review Settings → Reading.');
        update_option('page_on_front',$state['front']);
        update_option('show_on_front',$state['show']);
        wp_update_post(['ID'=>$state['id'],'post_status'=>'draft']);
        delete_option('mb26_front_state');
    }
    wp_safe_redirect(admin_url('tools.php?page=marquito-bakery'));
    exit;
});
add_filter('template_include', static function ($template) {
    $state = get_option('mb26_front_state');
    if ($state && is_page($state['id']) && is_front_page()) return __DIR__.'/front.php';
    return $template;
}, 99);
add_action('wp_footer', static function () {
    if (!is_front_page()) return;
    ?>
    <script>
    document.querySelectorAll('.mb26 a[href="#ordering"]').forEach(function(link){
        link.addEventListener('click',function(){
            const faq = document.querySelector('.mb26 details#ordering');
            if (faq) faq.open = true;
        });
    });
    </script>
    <?php
});

// Insert at render time so upgrading never replaces saved Gutenberg edits.
add_filter('the_content', static function ($html) {
    $state = get_option('mb26_front_state');
    if ($state && get_post_meta($state['id'], '_mb26_shop_saved', true)) return $html;
    if (!$state || !is_front_page() || (int)get_the_ID() !== (int)$state['id']
        || strpos($html, 'id="little-shop"') !== false) return $html;
    if (!preg_match('/<div\b[^>]*\sid="faq"[^>]*>/i', $html, $match, PREG_OFFSET_CAPTURE)) return $html;
    return substr_replace($html, file_get_contents(__DIR__.'/shop.html'), $match[0][1], 0);
}, 20);
add_action('wp_enqueue_scripts', static function () {
    if (is_front_page()) wp_enqueue_script('mb26-shop', plugins_url('shop.js', __FILE__), [], '2.2.0', true);
});
