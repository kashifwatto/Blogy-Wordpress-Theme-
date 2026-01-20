=== Blogy WordPress Theme ===
Contributors:kashifwatto
Tags: blog, bootstrap, responsive, wordpress theme, modern, magazine
Requires at least: 6.0
Tested up to: 6.6
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

== Description ==
Blogy is a modern, responsive WordPress theme based on the "Blogy" Bootstrap template.
It is optimized for blog, magazine, and news websites and includes dynamic WordPress features
like Customizer options for header/footer, menu support, and dynamic blog post sections.

This theme converts the original static Bootstrap HTML template into a fully functional
WordPress theme while maintaining the same structure and styling.

== Features ==
* Responsive Bootstrap layout
* WordPress Menus support
* Dynamic Header options in Customizer:
  - Upload Logo
  - Enable/Disable Social Icons
  - Social Links (Facebook/Twitter/Instagram etc.)
  - Enable/Disable Search Form
  - Select Menu for Header
* Dynamic Footer options in Customizer:
  - Footer Logo Text
  - Address / Phone / Email
  - Enable/Disable Social Icons + Links
  - Footer column headings
  - Select menus for footer columns
  - Copyright text
  - Credit text + credit link
* Dynamic blog sections using WP_Query
* Swiper slider posts support

== Installation ==
1. Download the theme as ZIP from GitHub.
2. Go to WordPress Dashboard → Appearance → Themes.
3. Click "Add New" → "Upload Theme".
4. Upload the ZIP file and click "Install Now".
5. Activate the theme.

== Setup ==
1. Go to Appearance → Menus
   - Create a menu and assign it as the primary menu (header menu).
2. Go to Appearance → Customize
   - Set header logo and social links
   - Enable/disable search & social icons
   - Select menu for header
   - Configure footer contact details
   - Select menus for footer columns

== Folder Structure ==
/assets/
  /css/
  /js/
  /img/
  /vendor/

Template files:
- header.php
- footer.php
- index.php
- front-page.php (if included)
- functions.php
- style.css

== Dependencies ==
This theme uses the following libraries/assets (included in /assets/vendor):
- Bootstrap 5.x
- Bootstrap Icons
- Swiper JS
- AOS
- GLightbox

== Changelog ==
= 1.0.0 =
* Initial release
* Added Customizer settings for Header & Footer
* Added dynamic menus support
* Added dynamic blog sections (Latest posts, slider posts)

== Credits ==
Template Name: Blogy
Template Author: BootstrapMade
Template URL: https://bootstrapmade.com/blogy-bootstrap-blog-template/
License: https://bootstrapmade.com/license/

== Support ==
For questions/issues please create an issue on GitHub repository.

== Developer Notes ==
- Customizer settings are located in functions.php
- Dynamic menus are controlled via Customizer settings
- WP_Query is used for dynamic post sections

