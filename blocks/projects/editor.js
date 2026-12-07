/**
 * Editor registration for the Project Showcase block.
 *
 * Written in plain JavaScript with wp.element.createElement so the plugin needs
 * no build step: the file WordPress serves is the file in the repository.
 */
( function ( blocks, element, components, blockEditor, ServerSideRender, i18n ) {
	var el = element.createElement;
	var __ = i18n.__;
	var InspectorControls = blockEditor.InspectorControls;
	var useBlockProps = blockEditor.useBlockProps;
	var PanelBody = components.PanelBody;
	var RangeControl = components.RangeControl;
	var TextControl = components.TextControl;

	blocks.registerBlockType( 'project-showcase/projects', {
		edit: function ( props ) {
			var attributes = props.attributes;

			return el(
				'div',
				useBlockProps(),
				el(
					InspectorControls,
					{},
					el(
						PanelBody,
						{ title: __( 'Showcase settings', 'project-showcase' ), initialOpen: true },
						el( RangeControl, {
							label: __( 'Number of projects', 'project-showcase' ),
							value: attributes.limit,
							min: 1,
							max: 12,
							onChange: function ( value ) {
								props.setAttributes( { limit: value } );
							},
						} ),
						el( TextControl, {
							label: __( 'Project type slug (optional)', 'project-showcase' ),
							help: __( 'Leave empty to show every type.', 'project-showcase' ),
							value: attributes.type,
							onChange: function ( value ) {
								props.setAttributes( { type: value } );
							},
						} ),
						el( RangeControl, {
							label: __( 'Columns', 'project-showcase' ),
							value: attributes.columns,
							min: 1,
							max: 4,
							onChange: function ( value ) {
								props.setAttributes( { columns: value } );
							},
						} )
					)
				),
				el( ServerSideRender, {
					block: 'project-showcase/projects',
					attributes: attributes,
				} )
			);
		},
		// The block is rendered by PHP, so the editor saves nothing.
		save: function () {
			return null;
		},
	} );
} )(
	window.wp.blocks,
	window.wp.element,
	window.wp.components,
	window.wp.blockEditor,
	window.wp.serverSideRender,
	window.wp.i18n
);
