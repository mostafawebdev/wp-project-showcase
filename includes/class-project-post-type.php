<?php
/**
 * The Projects post type, its taxonomy and the custom fields.
 *
 * @package ProjectShowcase
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers `project` and `project_type`, plus the meta fields the details box edits.
 */
class Project_Showcase_Post_Type {

	const POST_TYPE = 'project';
	const TAXONOMY  = 'project_type';

	/**
	 * Meta keys used by the plugin. The leading underscore keeps them out of the
	 * default custom fields box.
	 */
	const META_URL       = '_project_url';
	const META_YEAR      = '_project_year';
	const META_CLIENT    = '_project_client';
	const META_HIGHLIGHT = '_project_highlight';

	/**
	 * Hook the registrations into WordPress.
	 */
	public function register_hooks() {
		add_action( 'init', array( $this, 'register_post_type' ) );
		add_action( 'init', array( $this, 'register_taxonomy' ) );
		add_action( 'init', array( $this, 'register_meta' ) );
	}

	/**
	 * The post type itself.
	 */
	public function register_post_type() {
		$labels = array(
			'name'                  => _x( 'Projects', 'post type general name', 'project-showcase' ),
			'singular_name'         => _x( 'Project', 'post type singular name', 'project-showcase' ),
			'menu_name'             => _x( 'Projects', 'admin menu', 'project-showcase' ),
			'add_new_item'          => __( 'Add New Project', 'project-showcase' ),
			'edit_item'             => __( 'Edit Project', 'project-showcase' ),
			'new_item'              => __( 'New Project', 'project-showcase' ),
			'view_item'             => __( 'View Project', 'project-showcase' ),
			'search_items'          => __( 'Search Projects', 'project-showcase' ),
			'not_found'             => __( 'No projects yet.', 'project-showcase' ),
			'featured_image'        => __( 'Project image', 'project-showcase' ),
			'set_featured_image'    => __( 'Set project image', 'project-showcase' ),
			'remove_featured_image' => __( 'Remove project image', 'project-showcase' ),
		);

		register_post_type(
			self::POST_TYPE,
			array(
				'labels'       => $labels,
				'description'  => __( 'Work you have shipped, with a link and a year.', 'project-showcase' ),
				'public'       => true,
				'has_archive'  => true,
				'rewrite'      => array( 'slug' => 'projects' ),
				'menu_icon'    => 'dashicons-portfolio',
				'menu_position' => 20,
				'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
				'show_in_rest' => true,
				'taxonomies'   => array( self::TAXONOMY ),
			)
		);
	}

	/**
	 * A hierarchical taxonomy so a site can group projects by discipline.
	 */
	public function register_taxonomy() {
		register_taxonomy(
			self::TAXONOMY,
			self::POST_TYPE,
			array(
				'labels'            => array(
					'name'          => __( 'Project types', 'project-showcase' ),
					'singular_name' => __( 'Project type', 'project-showcase' ),
					'add_new_item'  => __( 'Add New Project Type', 'project-showcase' ),
				),
				'public'            => true,
				'hierarchical'      => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rewrite'           => array( 'slug' => 'project-type' ),
			)
		);
	}

	/**
	 * Register the meta so it is validated, sanitized and available to the REST API.
	 */
	public function register_meta() {
		$auth = array( $this, 'can_edit_meta' );

		register_post_meta(
			self::POST_TYPE,
			self::META_URL,
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'esc_url_raw',
				'auth_callback'     => $auth,
			)
		);

		register_post_meta(
			self::POST_TYPE,
			self::META_CLIENT,
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'sanitize_text_field',
				'auth_callback'     => $auth,
			)
		);

		register_post_meta(
			self::POST_TYPE,
			self::META_YEAR,
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => array( $this, 'sanitize_year' ),
				'auth_callback'     => $auth,
			)
		);

		register_post_meta(
			self::POST_TYPE,
			self::META_HIGHLIGHT,
			array(
				'type'              => 'boolean',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'rest_sanitize_boolean',
				'auth_callback'     => $auth,
			)
		);
	}

	/**
	 * Only people who can edit the post may change its meta through the REST API.
	 *
	 * @param bool   $allowed  Whether the meta may be edited.
	 * @param string $meta_key The meta key being written.
	 * @param int    $post_id  The post being edited.
	 * @return bool
	 */
	public function can_edit_meta( $allowed, $meta_key, $post_id ) {
		return current_user_can( 'edit_post', (int) $post_id );
	}

	/**
	 * Keep the year a four digit number, or drop it.
	 *
	 * @param mixed $value Raw value.
	 * @return string
	 */
	public function sanitize_year( $value ) {
		$year = absint( $value );

		if ( $year < 1900 || $year > 2100 ) {
			return '';
		}

		return (string) $year;
	}
}
