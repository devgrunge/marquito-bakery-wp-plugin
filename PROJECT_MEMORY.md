# Project memory

## Current handoff

The user reported that Little shop **still does not appear as editable in Gutenberg** after v2.2.0 was offered. The installed version and conversion outcome are unconfirmed. The investigation was interrupted before any further fix was implemented. Do not mark this resolved based on a PHP mock.

Start by checking the page being edited against the active front page and the stored plugin page ID. Inspect the saved block tree, the FAQ anchor, the conversion result and the `_mb26_shop_saved` flag. The v2.2.0 starter template omits the shop, the converter expects a specific FAQ wrapper and the flag can hide the conversion button. These are possible failure points, not a confirmed diagnosis.

The desired result is a named Little shop group with an editable heading and individual image blocks. Support existing pages and new installs. Consider a searchable pattern for manual insertion. Preserve the user's other changes and avoid automatically recreating a deliberately deleted section.

## History and environment

- v2.0.0 established the English sourdough homepage. The user validated an earlier plugin installation.
- v2.1.0 added a public carousel using four product photos from the supplied reference. Render-time HTML is invisible in Gutenberg.
- v2.2.0 added Tools → Marquito Bakery → Make Little shop editable. Local mock checks passed. Live editor behavior remains unresolved.
- GitHub origin is https://github.com/devgrunge/marquito-bakery-wp-plugin.git. At handoff the local tracking ref origin/main was v2.1.0. Verify remote state when connected.
- CapRover app `padaria-do-marquito` uses the `devgrunge` profile. The user has been uploading plugin ZIPs in WordPress. Prior sessions had restricted SSH, browser and network access. Recheck availability when needed.
- WhatsApp routing is deferred. The buttons currently open the ordering FAQ. Do not invent a phone number.
