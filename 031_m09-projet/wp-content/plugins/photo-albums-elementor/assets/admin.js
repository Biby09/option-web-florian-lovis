jQuery( function ( $ ) {
	'use strict';

	var frame;
	var $list = $( '#pae-gallery-list' );
	var $input = $( '#pae_gallery_ids' );

	function updateIds() {
		var ids = [];
		$list.find( 'li' ).each( function () {
			ids.push( $( this ).data( 'id' ) );
		} );
		$input.val( ids.join( ',' ) );
	}

	$( '#pae-add-images' ).on( 'click', function ( e ) {
		e.preventDefault();

		if ( frame ) {
			frame.open();
			return;
		}

		frame = wp.media( {
			title: ( window.paeAdmin && paeAdmin.title ) || 'Sélectionner des photos',
			button: { text: ( window.paeAdmin && paeAdmin.button ) || 'Ajouter' },
			multiple: true,
		} );

		frame.on( 'select', function () {
			var selection = frame.state().get( 'selection' );

			selection.each( function ( attachment ) {
				attachment = attachment.toJSON();

				if ( $list.find( 'li[data-id="' + attachment.id + '"]' ).length ) {
					return;
				}

				var thumbUrl = ( attachment.sizes && attachment.sizes.thumbnail )
					? attachment.sizes.thumbnail.url
					: attachment.url;

				var $li = $(
					'<li data-id="' + attachment.id + '">' +
						'<img src="' + thumbUrl + '" alt="" />' +
						'<button type="button" class="pae-remove" title="Retirer">&times;</button>' +
					'</li>'
				);

				$list.append( $li );
			} );

			updateIds();
		} );

		frame.open();
	} );

	$list.sortable( {
		update: updateIds,
	} );

	$( document ).on( 'click', '.pae-remove', function () {
		$( this ).closest( 'li' ).remove();
		updateIds();
	} );
} );
