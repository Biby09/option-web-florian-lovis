<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Shortcodes de secours, utilisables même sans Elementor :
 * [pae_recent_albums number="4" columns="4"]
 * [pae_albums_grid number="0" columns="4"]
 */
class PAE_Shortcodes {

	public static function init() {
		add_shortcode( 'pae_recent_albums', [ __CLASS__, 'recent' ] );
		add_shortcode( 'pae_albums_grid', [ __CLASS__, 'grid' ] );
		add_shortcode( 'pae_album_gallery', [ __CLASS__, 'album_gallery' ] );
	}

	/**
	 * Affiche la galerie de photos de l'album courant (ou d'un ID précis).
	 * Pensé pour être déposé dans un widget "Shortcode" Elementor, à
	 * l'intérieur d'un template "Singulier" du Theme Builder (Elementor Pro).
	 * Usage : [pae_album_gallery] ou [pae_album_gallery id="123" order="date_desc"]
	 * order : laissé vide = utilise le réglage défini sur la fiche de l'album.
	 * Valeurs possibles : manual | date_asc | date_desc | title_asc | title_desc | random
	 */
	public static function album_gallery( $atts ) {
		$atts = shortcode_atts( [ 'id' => 0, 'order' => '' ], $atts, 'pae_album_gallery' );

		$post_id = $atts['id'] ? (int) $atts['id'] : get_the_ID();
		if ( ! $post_id ) {
			return '';
		}

		$ids = get_post_meta( $post_id, PAE_Metabox::META_KEY, true );
		$ids = $ids ? array_filter( array_map( 'intval', explode( ',', $ids ) ) ) : [];

		$order = $atts['order'] ? $atts['order'] : PAE_Metabox::get_order( $post_id );

		return PAE_Render::gallery( $ids, [ 'order' => $order ] );
	}

	public static function recent( $atts ) {
		$atts = shortcode_atts(
			[
				'number'      => 4,
				'columns'     => 4,
				'excerpt'     => 'no',
				'button'      => 'yes',
				'button_text' => __( 'Voir tous les albums', 'pae' ),
				'button_url'  => home_url( '/photos/' ),
			],
			$atts,
			'pae_recent_albums'
		);

		return PAE_Render::grid(
			[
				'number'       => (int) $atts['number'],
				'columns'      => (int) $atts['columns'],
				'show_excerpt' => 'yes' === $atts['excerpt'],
				'show_button'  => 'yes' === $atts['button'],
				'button_text'  => $atts['button_text'],
				'button_url'   => $atts['button_url'],
			]
		);
	}

	public static function grid( $atts ) {
		$atts = shortcode_atts(
			[
				'number'  => 0,
				'columns' => 4,
			],
			$atts,
			'pae_albums_grid'
		);

		return PAE_Render::grid(
			[
				'number'  => (int) $atts['number'],
				'columns' => (int) $atts['columns'],
			]
		);
	}
}
