<?php
/**
 * The "Project Showcase" block.
 *
 * @package ProjectShowcase
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers a server-rendered block from block.json, plus the editor script.
 *
 * The editor script is registered here rather than through `file:./editor.js` so
 * its dependencies are explicit: there is no build step in this plugin, so there
 * is no generated .asset.php file to read them from.
 */
class Project_Showcase_Block {

	const NAME = 'project-showcase/projects';

	/**
	 * Hook the registration.
	 */
	public function register_hooks() {
		add_action( 'init', array( $this, 'register_editor_script' ) );
		add_action( 'init', array( $this, 'register_block' ) );
	}

	/**
	 * Register the editor script with the WordPress packages it uses.
	 */
	public function register_editor_script() {
		wp_register_script(
			'project-showcase-editor',
			PROJECT_SHOWCASE_URL . 'blocks/projects/editor.js',
			array( 'wp-blocks', 'wp-element', 'wp-components', 'wp-block-editor', 'wp-server-side-render', 'wp-i18n' ),
			PROJECT_SHOWCASE_VERSION,
			true
		);
	}

	/**
	 * Register the block from its metadata file.
	 */
	public function register_block() {
		register_block_type( PROJECT_SHOWCASE_DIR . 'blocks/projects' );
	}
}
