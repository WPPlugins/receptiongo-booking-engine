( function ( blocks, blockEditor, components, element, i18n ) {
	var el = element.createElement;
	var __ = i18n.__;

	// The live widget works only on the published site, so the editor shows a card in its place.
	function edit( kind ) {
		return function ( props ) {
			var attributes = props.attributes;
			var set = function ( name ) {
				return function ( value ) {
					var change = {};
					change[ name ] = value;
					props.setAttributes( change );
				};
			};
			var field = function ( name, label, help ) {
				return el( components.TextControl, {
					key: name,
					label: label,
					help: help,
					value: attributes[ name ] || '',
					onChange: set( name ),
					__next40pxDefaultSize: true,
					__nextHasNoMarginBottom: true,
				} );
			};

			var fields = [];
			if ( kind !== 'booking' ) {
				fields.push(
					field(
						'bookingUrl',
						__( 'Booking page address', 'receptiongo-booking-engine' ),
						__( 'Leave empty to use the page from Settings → ReceptionGO Booking.', 'receptiongo-booking-engine' )
					)
				);
			}
			fields.push(
				field(
					'property',
					__( 'Property ID', 'receptiongo-booking-engine' ),
					__( 'Only if your hotel has several properties and this block books one of them.', 'receptiongo-booking-engine' )
				)
			);

			var preview;
			if ( kind === 'button' ) {
				preview = el( blockEditor.RichText, {
					tagName: 'span',
					className: 'wp-block-button__link wp-element-button',
					value: attributes.text,
					onChange: set( 'text' ),
					allowedFormats: [],
					placeholder: __( 'Book now', 'receptiongo-booking-engine' ),
				} );
			} else {
				preview = el( components.Placeholder, {
					icon: kind === 'search' ? 'search' : 'calendar-alt',
					label:
						kind === 'search'
							? __( 'ReceptionGO search bar', 'receptiongo-booking-engine' )
							: __( 'ReceptionGO booking page', 'receptiongo-booking-engine' ),
					instructions:
						kind === 'search'
							? __( 'Guests see dates, guests and a Search button here. Preview the page to try it.', 'receptiongo-booking-engine' )
							: __( 'Guests see rooms, rates and payment here. Preview the page to try it.', 'receptiongo-booking-engine' ),
				} );
			}

			return el(
				element.Fragment,
				null,
				el(
					blockEditor.InspectorControls,
					null,
					el( components.PanelBody, { title: __( 'Settings', 'receptiongo-booking-engine' ) }, fields )
				),
				el( 'div', blockEditor.useBlockProps(), preview )
			);
		};
	}

	[ 'search', 'booking', 'button' ].forEach( function ( kind ) {
		blocks.registerBlockType( 'receptiongo/' + kind, {
			edit: edit( kind ),
			save: function () {
				return null;
			},
		} );
	} );
} )( window.wp.blocks, window.wp.blockEditor, window.wp.components, window.wp.element, window.wp.i18n );
