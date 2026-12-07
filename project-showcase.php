<?php
/**
 * Plugin Name:       Project Showcase
 * Plugin URI:        https://mostafaweb.info
 * Description:       Adds a Projects post type with a project type taxonomy, a details box in the editor, a [project_showcase] shortcode, a Projects block and a small REST endpoint.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      8.0
 * Author:            Mostafa Ahmed
 * Author URI:        https://mostafaweb.info
 * License:           MIT
 * License URI:       https://opensource.org/license/mit
 * Text Domain:       project-showcase
 * Domain Path:       /languages
 *
 * @package ProjectShowcase
 */

defined( 'ABSPATH' ) || exit;

define( 'PROJECT_SHOWCASE_VERSION', '1.0.0' );
define( 'PROJECT_SHOWCASE_FILE', __FILE__ );
define( 'PROJECT_SHOWCASE_DIR', plugin_dir_path( __FILE__ ) );
define( 'PROJECT_SHOWCASE_URL', plugin_dir_url( __FILE__ ) );

require_once PROJECT_SHOWCASE_DIR . 'includes/class-project-assets.php';
require_once PROJECT_SHOWCASE_DIR . 'includes/class-project-post-type.php';
require_once PROJECT_SHOWCASE_DIR . 'includes/class-project-meta-box.php';
require_once PROJECT_SHOWCASE_DIR . 'includes/class-project-query.php';
require_once PROJECT_SHOWCASE_DIR . 'includes/class-project-renderer.php';
require_once PROJECT_SHOWCASE_DIR . 'includes/class-project-shortcode.php';
require_once PROJECT_SHOWCASE_DIR . 'includes/class-project-block.php';
require_once PROJECT_SHOWCASE_DIR . 'includes/class-project-rest.php';

/**
 * Boot every part of the plugin.
 *
 * The post type and taxonomy register on `init`, which is also where the block
 * is registered, because both need the same hook.
 */
function project_showcase_boot() {
	load_plugin_textdomain( 'project-showcase', false, dirname( plugin_basename( PROJECT_SHOWCASE_FILE ) ) . '/languages' );

	$assets = new Project_Showcase_Assets();
	$assets->register_hooks();

	$post_type = new Project_Showcase_Post_Type();
	$post_type->register_hooks();

	$meta_box = new Project_Showcase_Meta_Box();
	$meta_box->register_hooks();

	$shortcode = new Project_Showcase_Shortcode();
	$shortcode->register_hooks();

	$block = new Project_Showcase_Block();
	$block->register_hooks();

	$rest = new Project_Showcase_REST();
	$rest->register_hooks();
}
add_action( 'plugins_loaded', 'project_showcase_boot' );

/**
 * Register the post type once, then flush the rewrite rules so the /projects/
 * archive works on the first request after activation.
 */
function project_showcase_activate() {
	require_once PROJECT_SHOWCASE_DIR . 'includes/class-project-post-type.php';

	$post_type = new Project_Showcase_Post_Type();
	$post_type->register_post_type();
	$post_type->register_taxonomy();

	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'project_showcase_activate' );

/**
 * The post type no longer exists after deactivation, so the stored rules are stale.
 */
function project_showcase_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'project_showcase_deactivate' );
