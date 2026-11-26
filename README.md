# Feedback WordPress starter

This repository contains a classic WordPress theme and two standalone plugins. The files are intentionally small and load without requiring Composer, npm, a database migration, or custom configuration.

## Install on Hostinger

1. Upload `themes/grunge` to `wp-content/themes/grunge` (or zip the `grunge` folder and upload it under **Appearance → Themes → Add New → Upload Theme**).
2. Activate **Grunge** from **Appearance → Themes**.
3. Upload each plugin folder separately to `wp-content/plugins/` or zip each folder and install it under **Plugins → Add New → Upload Plugin**.
4. Activate **Feedback Core**. **Feedback Editorial** is an optional, independent placeholder and can remain inactive until it has a feature.

The `mu-plugins/feedback-bootstrap.php` file is optional. Copy it to `wp-content/mu-plugins/` only if you want the reserved must-use bootstrap loaded automatically; ordinary plugins do not require it.

## Use with Elementor

Install and activate Elementor separately from the WordPress plugin screen. The theme declares Elementor support and its `page.php` template outputs the normal WordPress page content, which Elementor uses to render its layouts. Choose **Elementor Full Width** when you want to keep the theme header and footer around a full-width design, or **Elementor Canvas** when you want Elementor's blank page layout. The theme relaxes its content width on Elementor pages so sections can span the viewport.

Elementor Pro's Theme Builder can replace the theme header, footer, and single-page content through registered Elementor locations. If no Theme Builder template is assigned to one of those locations, the theme's regular header, footer, or page content remains as the fallback.

## Magazine content

Activate **Feedback Core** to add the **Issues**, **Release Schedule**, and **Team Members** sections to the dashboard. Add a featured image to each issue for its cover, then upload its PDF in **Media**, copy the file URL, and paste it into the issue's **PDF download URL** box. Create release entries with a publication date. Add team members with portraits, optional pronouns, and a short bio.

The theme supplies the homepage, article listing, issue archive (`/issues/`), and individual issue layouts. Create a page for the release schedule and choose the **Release Schedule** template. Create a Team & Contact page and choose **Team & Contact**; put the contact email and social links in that page's editor content. Assign a static homepage in **Settings → Reading** to provide the homepage introduction, and assign the articles page as the **Posts page**. Add the four navigation links in **Appearance → Menus**: Read Articles, Issue Archive, Schedule, and Team/Contact. If the issue archive route does not open after plugin activation, save **Settings → Permalinks** once to refresh WordPress rewrite rules.

For the collage masthead, set a site logo and a wide header image in the theme's **Customize → Header Media** controls. The CSS texture remains visible over the image, and article, issue, and team cards use their WordPress featured images in grayscale.

The theme uses classic PHP templates and reusable template parts. Feedback Core provides the editorial content types and fields used by the issue, schedule, and team templates; Feedback Editorial remains an optional placeholder.
