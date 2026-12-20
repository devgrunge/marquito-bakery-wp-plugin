# Marquito Bakery

Read PROJECT_MEMORY.md before working on this WordPress plugin. Update it when a release, deployment, user preference or unresolved issue changes.

## Working agreements

- Keep the homepage editable with native Gutenberg blocks. Existing installations must receive new features without losing saved edits. Changing the starter pattern alone affects only future insertions.
- Preserve the cream background, green actions, serif headings, English copy and mobile layout. Little shop belongs between the WhatsApp order button and FAQ. Use a heading and image carousel only, without a grey panel or Explore button.
- Preserve the plugin directory `marquito-bakery`, entry point `bakery.php`, option `mb26_front_state` and homepage restore behavior. Avoid uninstalling or republishing to upgrade.
- Keep WordPress admin changes capability-checked and nonce-protected. Make migrations repeatable without duplicate content or media. Preserve intentional edits and deletions.
- Never commit credentials, server configuration secrets or generated ZIP files.

## Code map

- `bakery.php` registers the pattern, Tools page, homepage switching, assets and frontend fallback.
- `inicio.html` contains starter blocks. `front.php` renders the selected homepage. `inicio.css` styles it.
- `shop-editor.php` handles conversion and Media Library imports. `shop.html` is the public fallback. `shop.js` controls carousel navigation.

## Verification and releases

- Run PHP lint on every PHP file, Node syntax checks on changed scripts and `git diff --check`.
- Test both a fresh homepage and an edited older homepage. In Gutenberg, verify List View, photo replacement and reordering, save and reload. Check the public page for one carousel, correct placement, desktop arrows, keyboard controls and mobile swiping. Report any checks you could not run.
- For releases, bump plugin and asset versions together. Commit and tag with `vX.Y.Z`. Build from the repository root with `git archive --prefix=marquito-bakery/ -o ../marquito-bakery-X.Y.Z.zip vX.Y.Z`. Verify with `unzip -t` and keep the ZIP below 2 MiB for this site.
- Check the actual Git remote before pushing. Distinguish local commits, GitHub pushes, packaged releases and live deployment in status reports.
