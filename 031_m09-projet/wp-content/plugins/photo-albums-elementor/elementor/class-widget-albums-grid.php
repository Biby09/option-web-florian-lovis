<?php
if ( ! defined( 'ABSPATH' ) ) exit;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

/**
 * Widget Elementor : affiche tous les albums (ou un nombre choisi),
 * pensé pour construire une page "Photos" avec Elementor. La liste se
 * met à jour toute seule à chaque nouvel album publié.
 */
class PAE_Widget_Albums_Grid extends Widget_Base {

	use PAE_Card_Style_Trait;

	public function get_name() {
		return 'pae_albums_grid';
	}

	public function get_title() {
		return __( 'Grille Albums Photos (tous)', 'pae' );
	}

	public function get_icon() {
		return 'eicon-gallery-grid';
	}

	public function get_categories() {
		return [ 'pae-albums' ];
	}

	public function get_keywords() {
		return [ 'album', 'photo', 'galerie', 'gallery', 'archive' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'section_content',
			[ 'label' => __( 'Contenu', 'pae' ) ]
		);

		$this->add_control(
			'number',
			[
				'label'       => __( "Nombre d'albums", 'pae' ),
				'type'        => Controls_Manager::NUMBER,
				'default'     => 0,
				'min'         => 0,
				'description' => __( 'Laissez à 0 pour afficher tous les albums.', 'pae' ),
			]
		);

		$this->add_responsive_control(
			'columns',
			[
				'label'   => __( 'Colonnes', 'pae' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '4',
				'tablet_default' => '2',
				'mobile_default' => '1',
				'options' => [
					'1' => '1',
					'2' => '2',
					'3' => '3',
					'4' => '4',
					'5' => '5',
				],
			]
		);

		$categories = get_terms( [ 'taxonomy' => PAE_CPT::TAXONOMY, 'hide_empty' => false ] );
		$cat_options = [ '' => __( 'Toutes les catégories', 'pae' ) ];
		if ( ! is_wp_error( $categories ) ) {
			foreach ( $categories as $cat ) {
				$cat_options[ $cat->slug ] = $cat->name;
			}
		}

		$this->add_control(
			'category',
			[
				'label'   => __( 'Filtrer par catégorie', 'pae' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '',
				'options' => $cat_options,
			]
		);

		$this->add_control(
			'show_excerpt',
			[
				'label'        => __( 'Afficher la description', 'pae' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'return_value' => 'yes',
			]
		);

		$this->end_controls_section();

		$this->register_card_style_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();

		echo PAE_Render::grid(
			[
				'number'       => (int) $s['number'],
				'columns'      => (int) $s['columns'],
				'category'     => $s['category'],
				'show_excerpt' => 'yes' === $s['show_excerpt'],
			]
		);
	}
}
