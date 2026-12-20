<?php
defined('ABSPATH') || exit;

function mb26_shop_form($id) {
    if (get_post_meta($id, '_mb26_shop_saved', true)) return;
    echo '<form method="post" action="'.esc_url(admin_url('admin-post.php')).'">';
    wp_nonce_field('mb26_shop_'.$id);
    echo '<input type="hidden" name="action" value="mb26_shop">';
    echo '<p>Save and close any open homepage editor first. This adds Little shop before the FAQ and imports four photos.</p>';
    submit_button('Make Little shop editable');
    echo '</form>';
}

function mb26_shop_position($html) {
    if (strpos($html, 'id="little-shop"') !== false) return false;
    preg_match_all('~<!--\s+wp:group\b[^>]*-->\s*<div\b[^>]*\sid="faq"~', $html, $matches, PREG_OFFSET_CAPTURE);
    return count($matches[0]) === 1 ? $matches[0][0][1] : false;
}

function mb26_shop_photo($page, $index, $alt) {
    $key = '_mb26_photo_'.$index;
    $id = (int)get_post_meta($page, $key, true);
    if ($id && wp_attachment_is_image($id)) return $id;
    $editor = wp_get_image_editor(__DIR__.'/shop.jpg');
    if (is_wp_error($editor)) wp_die(esc_html($editor->get_error_message()));
    $result = $editor->crop(521 + 398 * $index, 621, 372, 496);
    if (is_wp_error($result)) wp_die(esc_html($result->get_error_message()));
    $dir = wp_upload_dir();
    if ($dir['error']) wp_die(esc_html($dir['error']));
    $path = $dir['path'].'/'.wp_unique_filename($dir['path'], 'marquito-shop-'.($index+1).'.jpg');
    $file = $editor->save($path, 'image/jpeg');
    if (is_wp_error($file)) wp_die(esc_html($file->get_error_message()));
    $id = wp_insert_attachment(['post_mime_type'=>'image/jpeg','post_title'=>$alt,'post_status'=>'inherit'], $file['path'], $page, true);
    if (is_wp_error($id)) wp_die(esc_html($id->get_error_message()));
    wp_update_attachment_metadata($id, wp_generate_attachment_metadata($id, $file['path']));
    update_post_meta($id, '_wp_attachment_image_alt', $alt);
    update_post_meta($page, $key, $id);
    return $id;
}

function mb26_shop_blocks($page) {
    $images = '';
    foreach (['Linen-lined proofing baskets','Baguettes resting in linen','Ceramic oil bottle','Glazed stoneware jar'] as $index=>$alt) {
        $id = mb26_shop_photo($page, $index, $alt);
        $url = wp_get_attachment_url($id);
        if (!$url) wp_die('Could not locate shop photo.');
        $images .= sprintf('<!-- wp:image {"id":%d,"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="%s" alt="%s" class="wp-image-%d"/></figure>
<!-- /wp:image -->
', $id, esc_url($url), esc_attr($alt), $id);
    }
    return <<<HTML
<!-- wp:group {"anchor":"little-shop","className":"section","metadata":{"name":"Little shop"}} -->
<div class="wp-block-group section" id="little-shop"><!-- wp:heading -->
<h2 class="wp-block-heading">Little shop</h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"bound shop-row"} -->
<div class="wp-block-group bound shop-row"><!-- wp:group {"anchor":"shop-track","metadata":{"name":"Shop photos"}} -->
<div class="wp-block-group" id="shop-track">$images</div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

HTML;
}

add_action('admin_post_mb26_shop', static function () {
    $state = get_option('mb26_front_state');
    $id = (int)($state['id'] ?? 0);
    if (!$id || !current_user_can('manage_options') || !current_user_can('edit_post',$id) || !current_user_can('upload_files')) wp_die('Permission denied.');
    check_admin_referer('mb26_shop_'.$id);
    require_once ABSPATH.'wp-admin/includes/image.php';
    require_once ABSPATH.'wp-admin/includes/post.php';
    $html = get_post_field('post_content', $id, 'raw');
    $offset = mb26_shop_position($html);
    if ($offset === false || get_post_meta($id, '_mb26_shop_saved', true)) wp_die('Little shop already exists or the FAQ group anchor is missing. No page changes made.');
    if (wp_check_post_lock($id)) wp_die('Another editor is working on this page. Please retry later.');
    $shop = mb26_shop_blocks($id);
    clean_post_cache($id);
    if ($html !== get_post_field('post_content',$id,'raw')) wp_die('Homepage changed. Please retry.');
    wp_save_post_revision($id);
    $saved = wp_update_post(wp_slash(['ID'=>$id,'post_content'=>substr_replace($html,$shop,$offset,0)]), true);
    if (is_wp_error($saved)) wp_die(esc_html($saved->get_error_message()));
    update_post_meta($id, '_mb26_shop_saved', 1);
    wp_safe_redirect(admin_url('post.php?post='.$id.'&action=edit'));
    exit;
});
