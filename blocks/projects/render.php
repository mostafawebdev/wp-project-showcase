<?php
/**
 * Server render for the Project Showcase block.
 *
 * @package ProjectShowcase
 *
 * @var array    $attributes Block attributes.
 * @var WP_Block $block      Block instance.
 */

defined( 'ABSPATH' ) || exit;

$limit   = isset( $attributes['limit'] ) ? (int) $attributes['limit'] : 6;
$type    = isset( $attributes['type'] ) ? (string) $attributes['type'] : '';
$columns = isset( $attributes['columns'] ) ? (int) $attributes['columns'] : 3;

$query = Project_Showcase_Query::projects(
	array(
		'limit' => $limit,
		'type'  => $type,
	)
);

$wrapper_attributes = get_block_wrapper_attributes(
	array( 'class' => 'project-showcase-block' )
);

printf(
	'<div %1$s>%2$s</div>',
	$wrapper_attributes, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by core.
	Project_Showcase_Renderer::render_grid( $query, $columns ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside the renderer.
);
