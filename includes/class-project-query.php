<?php
/**
 * One place that builds the WP_Query used by the shortcode, the block and REST.
 *
 * @package ProjectShowcase
 */

defined( 'ABSPATH' ) || exit;

/**
 * Turns shortcode attributes into a project query.
 */
class Project_Showcase_Query {

	/**
	 * Build a query of published projects.
	 *
	 * @param array $args {
	 *     @type int    $limit     How many projects to return. 1-24.
	 *     @type string $type      Project type slug, or a comma separated list of slugs.
	 *     @type string $orderby   date, title or menu_order.
	 *     @type bool   $highlight Only projects marked as highlighted.
	 * }
	 * @return WP_Query
	 */
	public static function projects( array $args = array() ) {
		$args = wp_parse_args(
			$args,
			array(
				'limit'     => 6,
				'type'      => '',
				'orderby'   => 'date',
				'highlight' => false,
			)
		);

		$query_args = array(
			'post_type'           => Project_Showcase_Post_Type::POST_TYPE,
			'post_status'         => 'publish',
			'posts_per_page'      => max( 1, min( 24, (int) $args['limit'] ) ),
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		);

		switch ( $args['orderby'] ) {
			case 'title':
				$query_args['orderby'] = 'title';
				$query_args['order']   = 'ASC';
				break;
			case 'menu_order':
				$query_args['orderby'] = 'menu_order title';
				$query_args['order']   = 'ASC';
				break;
			default:
				$query_args['orderby'] = 'date';
				$query_args['order']   = 'DESC';
		}

		$types = array_filter( array_map( 'sanitize_title', explode( ',', (string) $args['type'] ) ) );

		if ( $types ) {
			$query_args['tax_query'] = array(
				array(
					'taxonomy' => Project_Showcase_Post_Type::TAXONOMY,
					'field'    => 'slug',
					'terms'    => $types,
				),
			);
		}

		if ( $args['highlight'] ) {
			$query_args['meta_query'] = array(
				array(
					'key'     => Project_Showcase_Post_Type::META_HIGHLIGHT,
					'value'   => '1',
					'compare' => '=',
				),
			);
		}

		return new WP_Query( $query_args );
	}
}
