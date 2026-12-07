<?php
/**
 * The markup for a grid of projects, shared by the shortcode and the block.
 *
 * @package ProjectShowcase
 */

defined( 'ABSPATH' ) || exit;

/**
 * Renders project cards. All output is escaped here so callers only have to pass data.
 */
class Project_Showcase_Renderer {

	/**
	 * Render a grid of projects.
	 *
	 * @param WP_Query $query   The projects to show.
	 * @param int      $columns How many columns on wide screens.
	 * @return string
	 */
	public static function render_grid( WP_Query $query, $columns = 3 ) {
		$columns = max( 1, min( 4, (int) $columns ) );

		if ( ! $query->have_posts() ) {
			return '<p class="project-showcase__empty">' . esc_html__( 'No projects to show yet.', 'project-showcase' ) . '</p>';
		}

		$output = sprintf(
			'<div class="project-showcase project-showcase--cols-%d">',
			$columns
		);

		while ( $query->have_posts() ) {
			$query->the_post();
			$output .= self::render_card( get_post() );
		}

		wp_reset_postdata();

		return $output . '</div>';
	}

	/**
	 * One card: image, title, client, year, excerpt and links.
	 *
	 * @param WP_Post $post The project.
	 * @return string
	 */
	public static function render_card( WP_Post $post ) {
		$url       = (string) get_post_meta( $post->ID, Project_Showcase_Post_Type::META_URL, true );
		$client    = (string) get_post_meta( $post->ID, Project_Showcase_Post_Type::META_CLIENT, true );
		$year      = (string) get_post_meta( $post->ID, Project_Showcase_Post_Type::META_YEAR, true );
		$permalink = get_permalink( $post );
		$terms     = get_the_terms( $post, Project_Showcase_Post_Type::TAXONOMY );

		$meta_parts = array_filter( array( $client, $year ) );

		$output  = '<article class="project-showcase__item">';
		$output .= '<div class="project-showcase__media">';

		if ( has_post_thumbnail( $post ) ) {
			$output .= '<a href="' . esc_url( $permalink ) . '" class="project-showcase__media-link" tabindex="-1" aria-hidden="true">';
			$output .= get_the_post_thumbnail( $post, 'medium_large', array( 'loading' => 'lazy' ) );
			$output .= '</a>';
		} else {
			$output .= '<div class="project-showcase__placeholder" aria-hidden="true"></div>';
		}

		$output .= '</div>';

		$output .= '<div class="project-showcase__body">';
		$output .= '<h3 class="project-showcase__title"><a href="' . esc_url( $permalink ) . '">' . esc_html( get_the_title( $post ) ) . '</a></h3>';

		if ( $meta_parts ) {
			$output .= '<p class="project-showcase__meta">' . esc_html( implode( ' · ', $meta_parts ) ) . '</p>';
		}

		$excerpt = get_the_excerpt( $post );

		if ( $excerpt ) {
			$output .= '<p class="project-showcase__excerpt">' . esc_html( $excerpt ) . '</p>';
		}

		$output .= '<div class="project-showcase__footer">';

		if ( is_array( $terms ) ) {
			foreach ( $terms as $term ) {
				$output .= '<span class="project-showcase__type">' . esc_html( $term->name ) . '</span>';
			}
		}

		if ( '' !== $url ) {
			$output .= '<a class="project-showcase__visit" href="' . esc_url( $url ) . '" rel="noopener noreferrer" target="_blank">'
				. esc_html__( 'Visit site', 'project-showcase' )
				. '<span class="screen-reader-text"> ' . esc_html( get_the_title( $post ) ) . '</span></a>';
		}

		$output .= '</div></div></article>';

		return $output;
	}
}
