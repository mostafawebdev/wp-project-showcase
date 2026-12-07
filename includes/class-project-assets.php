<?php
/**
 * The stylesheet shared by the front end and the block editor.
 *
 * @package ProjectShowcase
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers the grid stylesheet once, so both the shortcode and the block can use it.
 *
 * block.json points at the `project-showcase` handle, so the style has to be
 * registered on `init` alongside the block. Registering it only on
 * `wp_enqueue_scripts` would leave the editor preview unstyled, because that hook
 * never runs inside the block editor.
 */
class Project_Showcase_Assets {

	const HANDLE = 'project-showcase';

	/**
	 * Hook registration and the front-end enqueue.
	 */
	public function register_hooks() {
		add_action( 'init', array( $this, 'register_style' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_style' ) );
	}

	/**
	 * Register the stylesheet so the block can point at it from block.json.
	 */
	public function register_style() {
		wp_register_style(
			self::HANDLE,
			PROJECT_SHOWCASE_URL . 'assets/project-showcase.css',
			array(),
			PROJECT_SHOWCASE_VERSION
		);
	}

	/**
	 * Enqueue on every front-end request rather than only on pages with the shortcode.
	 *
	 * The file is small, and a style enqueued after wp_head has to be printed in
	 * the footer, which makes the grid flash unstyled while it loads.
	 */
	public function enqueue_style() {
		wp_enqueue_style( self::HANDLE );
	}
}
