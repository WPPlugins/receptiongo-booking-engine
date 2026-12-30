<?php
/**
 * The stored settings and how they are cleaned.
 *
 * @package ReceptionGO_Booking_Engine
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The settings, every key present.
 *
 * @return array{hotel: string, accent: string, page: int}
 */
function receptiongo_booking_settings() {
	$stored = get_option( RECEPTIONGO_BOOKING_OPTION, array() );

	return wp_parse_args(
		is_array( $stored ) ? $stored : array(),
		array(
			'hotel'  => '',
			'accent' => '',
			'page'   => 0,
		)
	);
}

/**
 * A hotel ID as typed: the ID itself, or the whole ReceptionGO guest address
 * (https://villa-soleia.receptiongo.com/book gives villa-soleia).
 *
 * @param mixed $input Raw value.
 * @return string The ID, or an empty string when it is not one.
 */
function receptiongo_booking_clean_hotel( $input ) {
	$hotel = is_scalar( $input ) ? strtolower( trim( sanitize_text_field( (string) $input ) ) ) : '';
	$hotel = preg_replace( '#^https?://#', '', $hotel );
	$hotel = preg_replace( '#\.receptiongo\.com(?:[/?\#].*)?$#', '', $hotel );

	return preg_match( '/^[a-z0-9-]{1,64}$/', $hotel ) ? $hotel : '';
}

/**
 * Sanitizes the settings form.
 *
 * @param mixed $input Raw form values.
 * @return array{hotel: string, accent: string, page: int}
 */
function receptiongo_booking_sanitize( $input ) {
	$input = is_array( $input ) ? $input : array();
	$typed = isset( $input['hotel'] ) && is_scalar( $input['hotel'] ) ? trim( (string) $input['hotel'] ) : '';
	$hotel = receptiongo_booking_clean_hotel( $typed );

	if ( '' !== $typed && '' === $hotel && function_exists( 'add_settings_error' ) ) {
		add_settings_error(
			RECEPTIONGO_BOOKING_OPTION,
			'hotel',
			__( 'This is not a hotel ID. Enter the first part of your ReceptionGO guest address, for example villa-soleia.', 'receptiongo-booking-engine' )
		);
		$hotel = receptiongo_booking_settings()['hotel'];
	}

	$accent = isset( $input['accent'] ) && is_scalar( $input['accent'] ) ? sanitize_hex_color( trim( (string) $input['accent'] ) ) : '';

	return array(
		'hotel'  => $hotel,
		// The widget takes six-digit colours only.
		'accent' => is_string( $accent ) && 7 === strlen( $accent ) ? $accent : '',
		'page'   => isset( $input['page'] ) && is_scalar( $input['page'] ) ? absint( $input['page'] ) : 0,
	);
}
