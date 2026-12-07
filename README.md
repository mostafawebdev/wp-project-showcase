# Project Showcase

A WordPress plugin that gives a company a proper **Projects** section: a `project` post type with a project-type taxonomy, a details box in the editor, a `[project_showcase]` shortcode, a block, and a small read-only REST endpoint.

Built for studio and agency sites where the person updating the site should be able to add a project without touching a page builder, and where the same grid has to appear in a page, in a block and in a JSON feed.

![The front end, rendering six projects with the shortcode](docs/screenshots/wp-frontend.png)

## What it does

- **Projects post type** with the block editor, excerpts, featured images, revisions and an archive at `/projects/`.
- **Project types** taxonomy: hierarchical, with its own archive at `/project-type/wordpress/`.
- **Project details box** in the editor: live URL, client, year and a "show first in the showcase" flag. Every value is sanitized on save and escaped on output.
- **`[project_showcase]` shortcode** with `limit`, `type`, `columns`, `orderby` and `highlight` attributes.
- **"Project Showcase" block** that renders the same grid, with the settings in the sidebar.
- **REST endpoint** at `/wp-json/project-showcase/v1/projects` for a headless front end or a static build.
- **Nothing is deleted by accident**: deactivating removes nothing, and deleting the plugin removes only its own option rows. Projects and their meta stay in the database.

| Admin list | Project details | The block in the editor |
| --- | --- | --- |
| ![Projects list](docs/screenshots/wp-admin-list.png) | ![Details box](docs/screenshots/wp-editor.png) | ![Block](docs/screenshots/wp-block.png) |

## Requirements

- WordPress 6.5 or newer
- PHP 8.0 or newer

There is no build step and no Composer install. The block editor script is plain JavaScript that uses the WordPress packages already loaded in the editor, so the folder you download is exactly the code that runs.

## Install

1. Copy the `wp-project-showcase` folder into `wp-content/plugins/`, or zip it and upload it through **Plugins → Add New → Upload Plugin**.
2. Activate **Project Showcase** on the Plugins screen.
3. Add a few projects under **Projects**, each with an excerpt and a featured image.
4. Put the shortcode in a page, or add the block:

```
[project_showcase limit="6" columns="3"]
```

## Usage

### Shortcode

| Attribute | Default | Notes |
| --- | --- | --- |
| `limit` | `6` | Between 1 and 24 projects. |
| `type` | empty | A project-type slug such as `wordpress`. Empty shows every type. |
| `columns` | `3` | 1 to 4. Collapses to one column on narrow screens. |
| `orderby` | `date` | `date`, `title` or `menu_order`. |
| `highlight` | `no` | `yes` puts the projects flagged "show first" at the top. |

```
[project_showcase limit="3" type="laravel" columns="3" highlight="yes"]
```

### Block

Insert **Project Showcase** from the block inserter. The sidebar has the number of projects, an optional project-type slug, and the number of columns.

The block is rendered by PHP on the server, and the editor preview asks the server for that same HTML (`ServerSideRender`). The editor therefore shows the real cards, and there is only one template to keep in sync.

### REST

```
GET /wp-json/project-showcase/v1/projects?per_page=6&type=wordpress&highlight=1
```

```json
[
  {
    "id": 10,
    "slug": "blue-harbor-client-portal",
    "title": "Blue Harbor client portal",
    "excerpt": "A Laravel portal where clients approve quotes and download invoices.",
    "link": "https://example.com/projects/blue-harbor-client-portal/",
    "date": "2026-02-11T09:14:03+00:00",
    "url": "https://blueharbor.example",
    "client": "Blue Harbor Design",
    "year": "2026",
    "highlight": false,
    "types": [{ "name": "Laravel", "slug": "laravel" }],
    "image": { "url": "https://example.com/wp-content/uploads/blue-harbor.png", "width": 1024, "height": 640 }
  }
]
```

`per_page` is capped at 50, `type` is sanitized as a term slug, and the route is public because it only ever returns published projects. Drafts and private projects are not exposed.

## How it is built

```
project-showcase.php            plugin header, constants, boot
includes/
  class-project-post-type.php   the project post type and the project_type taxonomy
  class-project-assets.php      the stylesheet, registered for the front end and the editor
  class-project-meta-box.php    the Project details box: render, sanitize, save
  class-project-query.php       one WP_Query wrapper used by the shortcode, the block and REST
  class-project-renderer.php    the card markup, escaped in one place
  class-project-shortcode.php   [project_showcase]
  class-project-block.php       block registration and the editor script
  class-project-rest.php        /project-showcase/v1/projects
blocks/projects/                block.json, editor.js, render.php
assets/                         project-showcase.css (grid), admin.css (details box)
uninstall.php                   removes the plugin's options, never its content
languages/                      .pot file location for translations
```

A few decisions worth knowing about:

- **One query class.** The shortcode, the block and the REST route all build their query through `Project_Showcase_Query::projects()`, so "published, limited, filtered by type, highlights first" is defined once.
- **One renderer.** `Project_Showcase_Renderer::render_grid()` produces the cards for both the shortcode and the block. The block only adds its wrapper attributes.
- **Meta keys are private.** They are stored as `_project_url`, `_project_client`, `_project_year` and `_project_highlight`, so they stay out of the default custom-fields box, and they are registered with `show_in_rest` so the block editor and REST see the same values.
- **Styles are registered on `init`.** The block's `block.json` points at the `project-showcase` style handle, which means the handle has to exist during block registration; registering it only on `wp_enqueue_scripts` would leave the editor preview unstyled.

## Checking it works

There is no automated test suite for this plugin. I checked it against a local WordPress 7.1 site running PHP 8.4:

- `php -l` over every PHP file, and `node --check blocks/projects/editor.js`.
- Activated the plugin and confirmed the **Projects** menu, the archive at `/projects/`, and the taxonomy archive.
- Created six projects with clients, years, URLs, types and featured images; checked the details box saves and reloads each field.
- Placed `[project_showcase limit="6" columns="3"]` on a page: six cards, three columns, correct order.
- Added the block to another page and changed the count and columns from the sidebar.
- Called the REST route with and without `type` and `per_page`, and confirmed drafts do not appear.

The screenshots above come from that site. The projects in them are fictional.

## License

MIT. See [LICENSE](LICENSE).

Built by [Mostafa Ahmed](https://mostafaweb.info).
