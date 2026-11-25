# Feedback WordPress starter

This repository contains a classic WordPress theme and two standalone plugins. The files are intentionally small and load without requiring Composer, npm, a database migration, or custom configuration.

## Install on Hostinger

1. Upload `themes/grunge` to `wp-content/themes/grunge` (or zip the `grunge` folder and upload it under **Appearance → Themes → Add New → Upload Theme**).
2. Activate **Grunge** from **Appearance → Themes**.
3. Upload each plugin folder separately to `wp-content/plugins/` or zip each folder and install it under **Plugins → Add New → Upload Plugin**.
4. Activate **Feedback Core**. **Feedback Editorial** is an optional, independent placeholder and can remain inactive until it has a feature.

The `mu-plugins/feedback-bootstrap.php` file is optional. Copy it to `wp-content/mu-plugins/` only if you want the reserved must-use bootstrap loaded automatically; ordinary plugins do not require it.

These are skeletons, not feature implementations. The theme uses the classic PHP template system, and the plugins only provide valid WordPress plugin headers and guarded startup code.
