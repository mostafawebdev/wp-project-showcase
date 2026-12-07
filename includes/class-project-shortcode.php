<?php
/**
 * The [project_showcase] shortcode.
 *
 * @package ProjectShowcase
 */

defined( 'ABSPATH' ) || exit;

/**
 * Renders projects anywhere a shortcode runs.
 */
class Project_Showcase_Shortcode {

	const TAG = 'project_showcase';

	/**
	 * Hook the shortcode.
	 *
	 * The stylesheet is registered by Project_Showcase_Assets, which the block
	 * needs in the editor as well.
	 */
	public function register_hooks() {
		add_shortcode( self::TAG, array( $this, 'render' ) );
	}

	/**
	 * Shortcode handler.
	 *
	 * @param array|string $atts Shortcode attributes.
	 * @return string
	 */
	public function render( $atts ) {
		$atts = shortcode_atts(
			array(
				'limit'     => 6,
				'type'      => '',
				'columns'   => 3,
				'orderby'   => 'date',
				'highlight' => 'no',
			),
			$atts,
			self::TAG
		);

		$query = Project_Showcase_Query::projects(
			array(
				'limit'     => (int) $atts['limit'],
				'type'      => (string) $atts['type'],
				'orderby'   => (string) $atts['orderby'],
				'highlight' => in_array( strtolower( (string) $atts['highlight'] ), array( 'yes', 'true', '1' ), true ),
			)
		);

		return Project_Showcase_Renderer::render_grid( $query, (int) $atts['columns'] );
	}
}
