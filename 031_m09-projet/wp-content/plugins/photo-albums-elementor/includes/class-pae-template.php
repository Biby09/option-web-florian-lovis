<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Fournit automatiquement une page "Photos" (archive de tous les albums)
 * et une page individuelle par album, sans qu'il soit nécessaire de créer
 * ou modifier une page manuellement — mais UNIQUEMENT en l'absence
 * d'Elementor Pro. Dès qu'Elementor Pro est actif, ce plugin ne touche
 * plus du tout au template des albums : c'est le Theme Builder qui gère
 * entièrement l'affichage (single et archive), sans aucune interférence
 * possible de ce plugin, quel que soit l'ordre des filtres WordPress.
 */
class PAE_Template {

	public static function init() {
		add_filter( 'template_include', [ __CLASS__, 'template_include' ] );
	}

	public static function template_include( $template ) {
		// Elementor Pro actif : on ne touche à rien, jamais. Le Theme
		// Builder est seul responsable de l'affichage des albums.
		if ( self::is_elementor_pro_active() ) {
			return $template;
		}

		if ( is_post_type_archive( PAE_CPT::POST_TYPE ) ) {
			$theme_file = locate_template( [ 'archive-photo_album.php' ] );
			return $theme_file ? $theme_file : PAE_DIR . 'templates/archive-photo_album.php';
		}

		if ( is_singular( PAE_CPT::POST_TYPE ) ) {
			$theme_file = locate_template( [ 'single-photo_album.php' ] );
			return $theme_file ? $theme_file : PAE_DIR . 'templates/single-photo_album.php';
		}

		return $template;
	}

	private static function is_elementor_pro_active() {
		return defined( 'ELEMENTOR_PRO_VERSION' ) || class_exists( '\ElementorPro\Plugin' );
	}
}
