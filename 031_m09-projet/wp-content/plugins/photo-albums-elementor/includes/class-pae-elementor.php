<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Accroche les widgets du plugin à Elementor, uniquement si Elementor
 * est actif. N'est jamais chargé sinon (aucune erreur possible).
 */
class PAE_Elementor {

	public static function init() {
		add_action( 'elementor/elements/categories_registered', [ __CLASS__, 'add_category' ] );
		add_action( 'elementor/widgets/register', [ __CLASS__, 'register_widgets' ] );
	}

	public static function add_category( $elements_manager ) {
		$elements_manager->add_category(
			'pae-albums',
			[
				'title' => __( 'Albums Photos', 'pae' ),
				'icon'  => 'fa fa-camera-retro',
			]
		);
	}

	public static function register_widgets( $widgets_manager ) {
		require_once PAE_DIR . 'elementor/trait-pae-card-style.php';
		require_once PAE_DIR . 'elementor/class-widget-recent-albums.php';
		require_once PAE_DIR . 'elementor/class-widget-albums-grid.php';
		require_once PAE_DIR . 'elementor/class-widget-album-gallery.php';

		$widgets_manager->register( new \PAE_Widget_Recent_Albums() );
		$widgets_manager->register( new \PAE_Widget_Albums_Grid() );
		$widgets_manager->register( new \PAE_Widget_Album_Gallery() );
	}
}
