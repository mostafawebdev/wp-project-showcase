=== Project Showcase ===
Contributors: mostafaahmed
Tags: portfolio, projects, custom post type, block, shortcode
Requires at least: 6.5
Tested up to: 7.1
Requires PHP: 8.0
Stable tag: 1.0.0
License: MIT
License URI: https://opensource.org/license/mit

Show a company's work: a Projects post type with types, a details box, a shortcode, a block and a small REST endpoint.

== Description ==

Project Showcase adds everything a small studio needs to publish its work without a page builder.

* **Projects** post type with the block editor, excerpts, featured images and revisions.
* **Project types** taxonomy, hierarchical, with its own archive.
* **A details box** for the live URL, client, year and a "show first" flag. Values are sanitized on save and exposed through the REST API.
* **`[project_showcase]` shortcode** with `limit`, `type`, `columns`, `orderby` and `highlight` attributes.
* **"Project Showcase" block** that renders the same grid, with settings in the sidebar.
* **REST endpoint** at `/wp-json/project-showcase/v1/projects` for headless use.

== Installation ==

1. Upload the `wp-project-showcase` folder to `/wp-content/plugins/`.
2. Activate the plugin through the **Plugins** screen.
3. Add projects under **Projects**, then place `[project_showcase]` in a page or add the block.

== Frequently Asked Questions ==

= Does it need a build step? =

No. The block editor script is plain JavaScript that uses the WordPress packages already loaded in the editor, so the folder you download is the code that runs.

= What happens to my projects if I delete the plugin? =

They stay in the database. Deleting the plugin removes only its own options; the posts and their meta are untouched.

== Screenshots ==

1. The Projects list in the admin.
2. The details box on the project editor.
3. The front end with the shortcode.

== Changelog ==

= 1.0.0 =
* First release.
