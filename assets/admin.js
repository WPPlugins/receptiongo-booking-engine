( function ( $ ) {
	$( function () {
		$( '#receptiongo-accent' ).wpColorPicker();

		var button = document.getElementById( 'receptiongo-check' );
		var result = document.getElementById( 'receptiongo-check-result' );
		if ( ! button || ! result ) {
			return;
		}
		var text = window.receptiongoBooking;

		// The same public request the widget makes on the site, sent only on this click.
		button.addEventListener( 'click', function () {
			button.disabled = true;
			result.textContent = text.checking;
			fetch( 'https://api.receptiongo.com/api/sdk/hotels/' + encodeURIComponent( button.dataset.hotel ), {
				credentials: 'omit',
				cache: 'no-store',
			} )
				.then( function ( response ) {
					return response.json();
				} )
				.then( function ( data ) {
					result.textContent = text.messages[ data.status ] || text.messages.error;
				} )
				.catch( function () {
					result.textContent = text.messages.error;
				} )
				.then( function () {
					button.disabled = false;
				} );
		} );
	} );
} )( jQuery );
