<?php
/**
 * The details box on the project editor screen.
 *
 * @package ProjectShowcase
 */

defined( 'ABSPATH' ) || exit;

/**
 * Renders and saves the URL, client, year and highlight fields.
 */
class Project_Showcase_Meta_Box {

	const NONCE_ACTION = 'project_showcase_save_details';
	const NONCE_NAME   = 'project_showcase_details_nonce';

	/**
	 * Hook the box and its save handler.
	 */
	public function register_hooks() {
		add_action( 'add_meta_boxes', array( $this, 'add_meta_box' ) );
		add_action( 'save_post_' . Project_Showcase_Post_Type::POST_TYPE, array( $this, 'save' ), 10, 2 );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_styles' ) );
	}

	/**
	 * Put the box under the editor, above the taxonomy panels.
	 */
	public function add_meta_box() {
		add_meta_box(
			'project-showcase-details',
			__( 'Project details', 'project-showcase' ),
			array( $this, 'render' ),
			Project_Showcase_Post_Type::POST_TYPE,
			'normal',
			'high'
		);
	}

	/**
	 * The form itself. Every value is escaped on the way out.
	 *
	 * @param WP_Post $post The project being edited.
	 */
	public function render( $post ) {
		wp_nonce_field( self::NONCE_ACTION, self::NONCE_NAME );

		$url       = (string) get_post_meta( $post->ID, Project_Showcase_Post_Type::META_URL, true );
		$client    = (string) get_post_meta( $post->ID, Project_Showcase_Post_Type::META_CLIENT, true );
		$year      = (string) get_post_meta( $post->ID, Project_Showcase_Post_Type::META_YEAR, true );
		$highlight = (bool) get_post_meta( $post->ID, Project_Showcase_Post_Type::META_HIGHLIGHT, true );
		?>
		<div class="project-showcase-fields">
			<p>
				<label for="project-showcase-url"><?php esc_html_e( 'Live URL', 'project-showcase' ); ?></label>
				<input
					type="url"
					id="project-showcase-url"
					name="project_showcase_url"
					class="widefat"
					placeholder="https://example.com"
					value="<?php echo esc_attr( $url ); ?>"
				/>
				<span class="description"><?php esc_html_e( 'Where the project can be seen. Leave empty for work that is not public.', 'project-showcase' ); ?></span>
			</p>

			<p>
				<label for="project-showcase-client"><?php esc_html_e( 'Client', 'project-showcase' ); ?></label>
				<input
					type="text"
					id="project-showcase-client"
					name="project_showcase_client"
					class="widefat"
					value="<?php echo esc_attr( $client ); ?>"
				/>
			</p>

			<p>
				<label for="project-showcase-year"><?php esc_html_e( 'Year', 'project-showcase' ); ?></label>
				<input
					type="number"
					id="project-showcase-year"
					name="project_showcase_year"
					min="1900"
					max="2100"
					step="1"
					class="small-text"
					value="<?php echo esc_attr( $year ); ?>"
				/>
			</p>

			<p>
				<label>
					<input
						type="checkbox"
						name="project_showcase_highlight"
						value="1"
						<?php checked( $highlight ); ?>
					/>
					<?php esc_html_e( 'Show first in the showcase', 'project-showcase' ); ?>
				</label>
			</p>
		</div>
		<?php
	}

	/**
	 * Save the fields, after checking the nonce, the autosave flag and the capability.
	 *
	 * @param int     $post_id The project being saved.
	 * @param WP_Post $post    The post object.
	 */
	public function save( $post_id, $post ) {
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		if ( wp_is_post_revision( $post_id ) ) {
			return;
		}

		$nonce = isset( $_POST[ self::NONCE_NAME ] ) ? sanitize_text_field( wp_unslash( $_POST[ self::NONCE_NAME ] ) ) : '';

		if ( '' === $nonce || ! wp_verify_nonce( $nonce, self::NONCE_ACTION ) ) {
			return;
		}

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$post_type = new Project_Showcase_Post_Type();

		$url = isset( $_POST['project_showcase_url'] ) ? esc_url_raw( wp_unslash( $_POST['project_showcase_url'] ) ) : '';
		$this->save_meta( $post_id, Project_Showcase_Post_Type::META_URL, $url );

		$client = isset( $_POST['project_showcase_client'] ) ? sanitize_text_field( wp_unslash( $_POST['project_showcase_client'] ) ) : '';
		$this->save_meta( $post_id, Project_Showcase_Post_Type::META_CLIENT, $client );

		$year = isset( $_POST['project_showcase_year'] ) ? $post_type->sanitize_year( wp_unslash( $_POST['project_showcase_year'] ) ) : '';
		$this->save_meta( $post_id, Project_Showcase_Post_Type::META_YEAR, $year );

		$highlight = isset( $_POST['project_showcase_highlight'] ) ? '1' : '';
		$this->save_meta( $post_id, Project_Showcase_Post_Type::META_HIGHLIGHT, $highlight );
	}

	/**
	 * Store a value, or remove the row when the field was emptied.
	 *
	 * @param int    $post_id Post ID.
	 * @param string $key     Meta key.
	 * @param string $value   Sanitized value.
	 */
	private function save_meta( $post_id, $key, $value ) {
		if ( '' === $value ) {
			delete_post_meta( $post_id, $key );

			return;
		}

		update_post_meta( $post_id, $key, $value );
	}

	/**
	 * A little styling so the box looks like the rest of the editor.
	 *
	 * @param string $hook_suffix The admin page being rendered.
	 */
	public function enqueue_styles( $hook_suffix ) {
		if ( ! in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}

		$screen = get_current_screen();

		if ( ! $screen || Project_Showcase_Post_Type::POST_TYPE !== $screen->post_type ) {
			return;
		}

		wp_enqueue_style(
			'project-showcase-admin',
			PROJECT_SHOWCASE_URL . 'assets/admin.css',
			array(),
			PROJECT_SHOWCASE_VERSION
		);
	}
}
