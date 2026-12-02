# Live 500 recovery

## Immediate recovery

1. Open **Appearance → Themes**.
2. Activate the previously working theme.
3. Deactivate or remove ILOC Precision only after the site responds.
4. Clear server, proxy and WordPress caches.
5. Recheck the homepage and `wp-admin`.

Do not delete the old theme directory or uploads until a working theme is restored.

## Before reinstalling

1. Download `packages/iloc-precision-2.0.0.zip`.
2. Confirm it contains one `iloc-precision/` folder and that `iloc-precision/style.css` is present.
3. Enable `WP_DEBUG_LOG` and `WP_DEBUG_DISPLAY=false` temporarily.
4. Upload and activate the theme.
5. Inspect `wp-content/debug.log` or the hosting PHP error log immediately.

The live 500 is server-wide until a fallback theme is active. PHP source lint alone cannot reveal the exact hosting fatal if it occurs outside this workspace.
