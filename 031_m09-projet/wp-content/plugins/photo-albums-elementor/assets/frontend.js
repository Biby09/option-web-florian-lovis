jQuery( function ( $ ) {
	'use strict';

	var hrefs = [];
	var currentIndex = 0;
	var $overlay = null;
	var $img = null;

	function renderImage() {
		$img.attr( 'src', hrefs[ currentIndex ] );
	}

	function showPrev() {
		if ( hrefs.length < 2 ) return;
		currentIndex = ( currentIndex - 1 + hrefs.length ) % hrefs.length;
		renderImage();
	}

	function showNext() {
		if ( hrefs.length < 2 ) return;
		currentIndex = ( currentIndex + 1 ) % hrefs.length;
		renderImage();
	}

	function close() {
		if ( ! $overlay ) return;
		$overlay.remove();
		$overlay = null;
		$( 'body' ).css( 'overflow', '' );
		$( document ).off( 'keydown.paeLightbox' );
	}

	function openLightbox( list, index ) {
		hrefs = list;
		currentIndex = index;

		var hasMultiple = hrefs.length > 1;

		$overlay = $(
			'<div class="pae-lightbox-overlay">' +
				'<button type="button" class="pae-lightbox-close" aria-label="Fermer">&times;</button>' +
				( hasMultiple ? '<button type="button" class="pae-lightbox-nav pae-lightbox-prev" aria-label="Photo précédente">&#8249;</button>' : '' ) +
				'<img src="" alt="" />' +
				( hasMultiple ? '<button type="button" class="pae-lightbox-nav pae-lightbox-next" aria-label="Photo suivante">&#8250;</button>' : '' ) +
			'</div>'
		);

		$img = $overlay.find( 'img' );
		renderImage();

		$( 'body' ).append( $overlay ).css( 'overflow', 'hidden' );

		$overlay.on( 'click', function ( e ) {
			if ( e.target === this || $( e.target ).hasClass( 'pae-lightbox-close' ) ) {
				close();
			}
		} );

		$overlay.on( 'click', '.pae-lightbox-prev', function ( e ) {
			e.stopPropagation();
			showPrev();
		} );

		$overlay.on( 'click', '.pae-lightbox-next', function ( e ) {
			e.stopPropagation();
			showNext();
		} );

		$( document ).on( 'keydown.paeLightbox', function ( e ) {
			if ( e.key === 'Escape' ) {
				close();
			} else if ( e.key === 'ArrowLeft' ) {
				showPrev();
			} else if ( e.key === 'ArrowRight' ) {
				showNext();
			}
		} );
	}

	$( document ).on( 'click', '.pae-lightbox', function ( e ) {
		e.preventDefault();

		var $gallery = $( this ).closest( '.pae-gallery' );
		var list = $gallery.find( '.pae-lightbox' ).map( function () {
			return $( this ).attr( 'href' );
		} ).get();

		var index = $gallery.find( '.pae-lightbox' ).index( this );

		openLightbox( list, index );
	} );
} );
