# Private files

Family documents (ID, freelance document, health certificates) are stored in
`wp-content/uploads/nawl-private/` with random 32-character names. They are served
only by `GET /wp-json/nawl/v1/vendor/documents/{id}/file`, which checks that the
reader is the family that owns the document or a moderator (`nawl_moderate_vendors`),
and answers 403 for every other user and for ids that do not exist.

The web server must never serve the folder directly:

| Server | Rule | Checked |
|---|---|---|
| Apache | `uploads/nawl-private/.htaccess` (written by the plugin): `Require all denied` | XAMPP Apache answers 403 |
| Nginx | `location ^~ /wp-content/uploads/nawl-private/ { deny all; return 403; }` in the site's `server` block, before any `location ~ \.php$` | add to the host config before launch |
| PHP built-in server (local only) | `scripts/dev/router.php` answers 403 | local check |

After deploying, check from outside: a request to any file under
`/wp-content/uploads/nawl-private/` must answer 403 or 404, never 200.

## Image library

PHP needs GD or Imagick (WooCommerce needs one too, for product thumbnails). With it,
ID photos are re-encoded on upload, which drops anything hidden after the image data.
Without it, uploads still work: the file's real type is checked and the original is kept.
