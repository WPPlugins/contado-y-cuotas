( function () {
	'use strict';

	var checkout = window.wc && window.wc.blocksCheckout;
	var data = window.wp && window.wp.data;

	if ( ! checkout || ! checkout.extensionCartUpdate || ! data ) {
		return;
	}

	var lastMethod = null;

	data.subscribe( function () {
		var store = data.select( 'wc/store/payment' );
		if ( ! store || ! store.getActivePaymentMethod ) {
			return;
		}

		var method = store.getActivePaymentMethod();
		if ( ! method || method === lastMethod ) {
			return;
		}
		lastMethod = method;

		checkout.extensionCartUpdate( {
			namespace: 'contado-y-cuotas',
			data: { payment_method: method },
		} );
	}, 'wc/store/payment' );
} )();
