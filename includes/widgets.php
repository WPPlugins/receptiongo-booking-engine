<?php
/**
 * The blocks and shortcodes: a search bar, the booking page, a book button.
 *
 * Each one prints an element of the ReceptionGO booking widget
 * (https://receptiongo.com/docs/sdk/). The widget's script is the service
 * itself and loads only on pages that show one of them.
 *
 * @package ReceptionGO_Booking_Engine
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', 'receptiongo_booking_register' );

/**
 * Registers the script, the blocks and the shortcodes.
 */
function receptiongo_booking_register() {
	// The version is the service's own: /sdk/v1.js always answers with the current v1.
	wp_register_script(
		'receptiongo-booking-widget',
		'https://receptiongo.com/sdk/v1.js',
		array(),
		RECEPTIONGO_BOOKING_VERSION,
		array(
			'strategy'  => 'async',
			'in_footer' => true,
		)
	);

	wp_register_script(
		'receptiongo-booking-editor',
		plugins_url( 'assets/editor.js', RECEPTIONGO_BOOKING_FILE ),
		array( 'wp-blocks', 'wp-block-editor', 'wp-components', 'wp-element', 'wp-i18n' ),
		RECEPTIONGO_BOOKING_VERSION,
		true
	);
	wp_set_script_translations( 'receptiongo-booking-editor', 'receptiongo-booking-engine' );

	foreach ( array( 'search', 'booking', 'button' ) as $kind ) {
		register_block_type(
			dirname( RECEPTIONGO_BOOKING_FILE ) . '/blocks/' . $kind,
			array(
				'render_callback' => static function ( $attributes ) use ( $kind ) {
					$html = receptiongo_booking_element( $kind, $attributes );

					return '' === $html ? '' : '<div ' . get_block_wrapper_attributes() . '>' . $html . '</div>';
				},
			)
		);
		add_shortcode(
			'receptiongo_' . $kind,
			static function ( $attributes ) use ( $kind ) {
				$attributes = shortcode_atts(
					array(
						'booking_url' => '',
						'property'    => '',
						'text'        => '',
					),
					$attributes,
					'receptiongo_' . $kind
				);

				return receptiongo_booking_element(
					$kind,
					array(
						'bookingUrl' => $attributes['booking_url'],
						'property'   => $attributes['property'],
						'text'       => $attributes['text'],
					)
				);
			}
		);
	}
}

/**
 * The address of the page chosen for the booking, if it is published.
 *
 * @return string
 */
function receptiongo_booking_page_url() {
	$page = (int) receptiongo_booking_settings()['page'];

	return $page && 'publish' === get_post_status( $page ) ? (string) get_permalink( $page ) : '';
}

/**
 * One widget element as escaped HTML, and its script queued.
 *
 * @param string               $kind       'search', 'booking' or 'button'.
 * @param array<string, mixed> $attributes 'bookingUrl', 'property', 'text'.
 * @return string
 */
function receptiongo_booking_element( $kind, $attributes ) {
	$settings = receptiongo_booking_settings();

	if ( '' === $settings['hotel'] ) {
		// Only someone who can fix it is told.
		return current_user_can( 'manage_options' )
			? '<p>' . esc_html__( 'ReceptionGO: enter your hotel ID in Settings → ReceptionGO Booking to show the booking here.', 'receptiongo-booking-engine' ) . '</p>'
			: '';
	}

	wp_enqueue_script( 'receptiongo-booking-widget' );

	$property = isset( $attributes['property'] ) ? trim( (string) $attributes['property'] ) : '';
	$page_url = isset( $attributes['bookingUrl'] ) ? trim( (string) $attributes['bookingUrl'] ) : '';
	if ( '' === $page_url ) {
		$page_url = receptiongo_booking_page_url();
	}

	// A book button is an ordinary link, so its options are data- attributes.
	$prefix = 'button' === $kind ? 'data-' : '';
	$common = ' ' . $prefix . 'hotel="' . esc_attr( $settings['hotel'] ) . '"';
	if ( '' !== $settings['accent'] ) {
		$common .= ' ' . $prefix . 'accent="' . esc_attr( $settings['accent'] ) . '"';
	}
	if ( '' !== $property ) {
		$common .= ' ' . $prefix . 'property="' . esc_attr( $property ) . '"';
	}

	if ( 'booking' === $kind ) {
		return '<rg-booking' . $common . '></rg-booking>';
	}

	if ( 'search' === $kind ) {
		$target = '' !== $page_url ? ' booking-url="' . esc_url( $page_url ) . '"' : '';

		return '<rg-search' . $common . $target . '></rg-search>';
	}

	// The theme's own button look: core loads this style only for its Button block.
	wp_enqueue_style( 'wp-block-button' );

	// Without JavaScript the link still leads to a page that takes the booking.
	$href = '' !== $page_url ? $page_url : 'https://' . $settings['hotel'] . '.receptiongo.com/book';
	$text = isset( $attributes['text'] ) ? trim( (string) $attributes['text'] ) : '';
	if ( '' === $text ) {
		$text = __( 'Book now', 'receptiongo-booking-engine' );
	}

	return '<a class="wp-block-button__link wp-element-button" href="' . esc_url( $href ) . '" data-rg-book' . $common . '>' . esc_html( $text ) . '</a>';
}
