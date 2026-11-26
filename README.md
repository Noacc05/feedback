# Feedback WordPress Starter

This repository contains the authentic 90s grunge zine WordPress theme (**Grunge**) and the **Feedback Core** plugin, built to match the Feedback Magazine design specification (`feedback.pdf`).

## Quick Setup (1-Click)

1. **Install Theme & Plugin**:
   - Copy or upload `themes/grunge` to `wp-content/themes/grunge` and activate **Grunge** in **Appearance → Themes**.
   - Copy or upload `plugins/feedback-core` to `wp-content/plugins/feedback-core` and activate **Feedback Core** in **Plugins**.
2. **Generate Pages & Menu**:
   - In your WordPress dashboard, click the new top-level menu item **Feedback Mag** (or click the setup notice).
   - Click the blue **"Generate All 5 Magazine Pages & Menu Now"** button.
   - That's it! WordPress will automatically generate:
     - **Home** (Static Front Page, 3-column zine grid with photo carousel)
     - **Read Articles** (Bento newspaper grid)
     - **Issue Archive** (4-column issue archive with inline search)
     - **Schedule** (Release calendar with circled drop dates)
     - **Team & Contact** (Circular member portraits, bio carousel, business & social contact)
     - The **Primary Navigation Menu** linked to the 3D taped navbar buttons.

---

## Where Everything Lives in the WordPress UI

### 1. The 5 Main Pages
All 5 pages live in **Dashboard → Pages → All Pages**:
- **Home**: Assigned as Front Page under **Settings → Reading**. Uses `front-page.php`.
- **Read Articles**: Assigned as Posts page or uses template **Read Articles**.
- **Issue Archive**: Uses template **Issue Archive**.
- **Schedule**: Uses template **Release Schedule**.
- **Team & Contact**: Uses template **Team & Contact**.

### 2. How to Fill Out Custom Info

| Feature | Where it Lives in Admin | How to Fill it Out |
| :--- | :--- | :--- |
| **Magazine Issues & PDF Downloads** | **Issues → Add New Issue** | • Set **Title** (e.g. `Issue: FB#1`).<br>• Set **Featured Image** (this becomes the zine cover).<br>• In **Issue Details**: enter Issue Label (`FB#1`), Display Date (`MM/DD/YY`), and paste the PDF download URL uploaded in Media. |
| **Release Dates & January Calendar** | **Release Schedule → Add Release** | • Set Title (e.g. `Feedback Issue #1 Launch Show`).<br>• Set **Release / Drop Date** (e.g. `2026-01-30`). The January calendar automatically circles this date with a white ring!<br>• Add description/notes (appears in the homepage `UPCOMING` list). |
| **Team Members & Portraits** | **Team Members → Add Team Member** | • Set Title (Member's Name in all-caps, e.g. `ALEX RIVERA`).<br>• Set **Featured Image** (circular cropped portrait).<br>• Set **Pronouns** field (e.g. `THEY / THEM`).<br>• In main editor: write bio paragraph. |
| **Contact Info & Social Handles** | **Appearance → Customize → Feedback Magazine Settings** | • **Business Inquiry Email**: default `inquiry@feedbackmag.net`.<br>• **Instagram Link**: default `https://instagram.com/feedbackmag`.<br>• **GryphLife Org Name**: default `Feedback Magazine`.<br>• **Homepage Intro Heading**: default `WHAT'S FEEDBACK`. |
| **Concert Header Photo & Logo** | **Appearance → Customize → Header Media** & **Site Identity** | • Upload custom header photo or logo (defaults to the authentic concert crowd and distressed logo). |
