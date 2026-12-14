/* Editor side of the block, written without a build step. The preview is rendered by PHP. */
( function ( wp ) {
	const el = wp.element.createElement;
	const { __ } = wp.i18n;
	const { InspectorControls, useBlockProps } = wp.blockEditor;
	const { PanelBody, SelectControl, RangeControl, TextControl } = wp.components;
	const ServerSideRender = wp.serverSideRender;

	wp.blocks.registerBlockType( 'onduty-cy/pharmacies', {
		edit: function ( props ) {
			const a = props.attributes;
			const set = function ( key ) {
				return function ( v ) {
					const o = {};
					o[ key ] = v;
					props.setAttributes( o );
				};
			};
			return el(
				'div',
				useBlockProps(),
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Settings', 'onduty-cy' ) },
						el( TextControl, { label: __( 'Heading (leave empty for the automatic one)', 'onduty-cy' ), value: a.title, onChange: set( 'title' ) } ),
						el( SelectControl, {
							label: __( 'District', 'onduty-cy' ),
							value: a.district,
							options: [
								{ value: 'all', label: __( 'All of Cyprus', 'onduty-cy' ) },
								{ value: 'nic', label: __( 'Nicosia', 'onduty-cy' ) },
								{ value: 'lim', label: __( 'Limassol', 'onduty-cy' ) },
								{ value: 'lar', label: __( 'Larnaca', 'onduty-cy' ) },
								{ value: 'paf', label: __( 'Paphos', 'onduty-cy' ) },
								{ value: 'fam', label: __( 'Famagusta', 'onduty-cy' ) },
							],
							onChange: set( 'district' ),
						} ),
						el( SelectControl, {
							label: __( 'Day', 'onduty-cy' ),
							value: a.day,
							options: [
								{ value: 'today', label: __( 'Today', 'onduty-cy' ) },
								{ value: 'tomorrow', label: __( 'Tomorrow', 'onduty-cy' ) },
							],
							onChange: set( 'day' ),
						} ),
						el( RangeControl, { label: __( 'Pharmacies per district (0 shows all)', 'onduty-cy' ), value: a.limit, min: 0, max: 20, onChange: set( 'limit' ) } ),
						el( SelectControl, {
							label: __( 'Language', 'onduty-cy' ),
							value: a.lang,
							options: [
								{ value: '', label: __( 'Same as the site', 'onduty-cy' ) },
								{ value: 'el', label: 'Ελληνικά' },
								{ value: 'en', label: 'English' },
								{ value: 'ru', label: 'Русский' },
								{ value: 'uk', label: 'Українська' },
								{ value: 'pl', label: 'Polski' },
								{ value: 'he', label: 'עברית' },
								{ value: 'ar', label: 'العربية' },
							],
							onChange: set( 'lang' ),
						} )
					)
				),
				el( ServerSideRender, { block: 'onduty-cy/pharmacies', attributes: a } )
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp );
