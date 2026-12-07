<?php
/**
 * A read-only REST endpoint for published projects.
 *
 * @package ProjectShowcase
 */

defined( 'ABSPATH' ) || exit;

/**
 * Exposes the showcase to other clients: a small JSON feed of published projects.
 */
class Project_Showcase_REST {

	const NAMESPACE_V1 = 'project-showcase/v1';

	/**
	 * Hook the route registration.
	 */
	public function register_hooks() {
		add_action( 'rest_api_init', array( $this, 'register_routes' ) );
	}

	/**
	 * GET /wp-json/project-showcase/v1/projects
	 */
	public function register_routes() {
		register_rest_route(
			self::NAMESPACE_V1,
			'/projects',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => array( $this, 'get_projects' ),
				// Published projects are public, so no capability is needed to read them.
				'permission_callback' => '__return_true',
				'args'                => array(
					'per_page'  => array(
						'type'              => 'integer',
						'default'           => 10,
						'minimum'           => 1,
						'maximum'           => 50,
						'sanitize_callback' => 'absint',
					),
					'type'      => array(
						'type'              => 'string',
						'default'           => '',
						// A closure, not the bare function name: WordPress passes the
						// request object as a second argument to sanitize callbacks,
						// and sanitize_title() would treat it as its fallback title.
						'sanitize_callback' => static function ( $value ) {
							return sanitize_title( (string) $value );
						},
					),
					'highlight' => array(
						'type'    => 'boolean',
						'default' => false,
					),
				),
			)
		);
	}

	/**
	 * Build the response.
	 *
	 * @param WP_REST_Request $request The request.
	 * @return WP_REST_Response
	 */
	public function get_projects( WP_REST_Request $request ) {
		$query = Project_Showcase_Query::projects(
			array(
				'limit'     => (int) $request['per_page'],
				'type'      => (string) $request['type'],
				'highlight' => (bool) $request['highlight'],
			)
		);

		$items = array();

		foreach ( $query->posts as $post ) {
			$items[] = $this->prepare_item( $post );
		}

		$response = rest_ensure_response( $items );
		$response->header( 'X-WP-Total', (string) count( $items ) );

		return $response;
	}

	/**
	 * The public shape of a project.
	 *
	 * @param WP_Post $post The project.
	 * @return array
	 */
	private function prepare_item( WP_Post $post ) {
		$terms = get_the_terms( $post, Project_Showcase_Post_Type::TAXONOMY );
		$image = null;

		if ( has_post_thumbnail( $post ) ) {
			$thumbnail = wp_get_attachment_image_src( get_post_thumbnail_id( $post ), 'medium_large' );

			if ( $thumbnail ) {
				$image = array(
					'url'    => $thumbnail[0],
					'width'  => (int) $thumbnail[1],
					'height' => (int) $thumbnail[2],
				);
			}
		}

		return array(
			'id'        => $post->ID,
			'slug'      => $post->post_name,
			'title'     => get_the_title( $post ),
			'excerpt'   => wp_strip_all_tags( get_the_excerpt( $post ) ),
			'link'      => get_permalink( $post ),
			'date'      => mysql2date( 'c', $post->post_date_gmt, false ),
			'url'       => (string) get_post_meta( $post->ID, Project_Showcase_Post_Type::META_URL, true ),
			'client'    => (string) get_post_meta( $post->ID, Project_Showcase_Post_Type::META_CLIENT, true ),
			'year'      => (string) get_post_meta( $post->ID, Project_Showcase_Post_Type::META_YEAR, true ),
			'highlight' => (bool) get_post_meta( $post->ID, Project_Showcase_Post_Type::META_HIGHLIGHT, true ),
			'types'     => is_array( $terms )
				? array_map(
					static function ( $term ) {
						return array(
							'name' => $term->name,
							'slug' => $term->slug,
						);
					},
					$terms
				)
				: array(),
			'image'     => $image,
		);
	}
}
