<?php
if ( ! defined( 'ABSPATH' ) ) exit;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;

/**
 * Widget Elementor : grille des photos d'un album, à utiliser dans un
 * template "Singulier" du Theme Builder (Elementor Pro) appliqué aux
 * albums. Colonnes, espacement, hauteur d'image, bordure, arrondi,
 * ombre et effets de survol sont réglables depuis le panneau Elementor.
 */
class PAE_Widget_Album_Gallery extends Widget_Base {

	public function get_name() {
		return 'pae_photo_grid';
	}

	public function get_title() {
		return __( 'Galerie Photos (Album)', 'pae' );
	}

	public function get_icon() {
		return 'eicon-gallery-justified';
	}

	public function get_categories() {
		return [ 'pae-albums' ];
	}

	public function get_keywords() {
		return [ 'album', 'photo', 'galerie', 'gallery', 'grille' ];
	}

	protected function register_controls() {

		// --- Contenu ---
		$this->start_controls_section(
			'section_content',
			[ 'label' => __( 'Contenu', 'pae' ) ]
		);

		$this->add_control(
			'post_id',
			[
				'label'       => __( 'ID de l\'album (optionnel)', 'pae' ),
				'type'        => Controls_Manager::NUMBER,
				'default'     => 0,
				'description' => __( "Laissez à 0 pour utiliser automatiquement l'album affiché (usage normal dans un template Singulier).", 'pae' ),
			]
		);

		$this->add_control(
			'lightbox',
			[
				'label'        => __( 'Activer la visionneuse (lightbox)', 'pae' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'photo_order',
			[
				'label'   => __( "Ordre d'affichage des photos", 'pae' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'album',
				'options' => [
					'album'     => __( "Réglage de l'album (recommandé)", 'pae' ),
					'manual'    => __( 'Ordre manuel (défini dans l\'album)', 'pae' ),
					'date_desc' => __( "Date d'ajout (plus récentes d'abord)", 'pae' ),
					'date_asc'  => __( "Date d'ajout (plus anciennes d'abord)", 'pae' ),
					'title_asc' => __( 'Titre (A → Z)', 'pae' ),
					'title_desc'=> __( 'Titre (Z → A)', 'pae' ),
					'random'    => __( 'Aléatoire', 'pae' ),
				],
				'description' => __( "« Réglage de l'album » utilise le menu déroulant défini sur la fiche de chaque album (recommandé si vous gérez plusieurs albums indépendamment).", 'pae' ),
			]
		);

		$this->end_controls_section();

		// --- Mise en page ---
		$this->start_controls_section(
			'section_layout',
			[ 'label' => __( 'Mise en page de la grille', 'pae' ) ]
		);

		$this->add_responsive_control(
			'columns',
			[
				'label'           => __( 'Colonnes', 'pae' ),
				'type'            => Controls_Manager::SELECT,
				'default'         => '4',
				'tablet_default'  => '3',
				'mobile_default'  => '2',
				'options'         => [
					'1' => '1',
					'2' => '2',
					'3' => '3',
					'4' => '4',
					'5' => '5',
					'6' => '6',
				],
				'selectors' => [
					'{{WRAPPER}} .pae-gallery' => 'grid-template-columns: repeat({{VALUE}}, 1fr);',
				],
			]
		);

		$this->add_responsive_control(
			'gap',
			[
				'label'      => __( 'Espacement entre les photos', 'pae' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 80 ] ],
				'default'    => [ 'unit' => 'px', 'size' => 12 ],
				'selectors'  => [
					'{{WRAPPER}} .pae-gallery' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'image_height',
			[
				'label'      => __( 'Hauteur des photos', 'pae' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'vh' ],
				'range'      => [
					'px' => [ 'min' => 60, 'max' => 600 ],
					'vh' => [ 'min' => 5, 'max' => 80 ],
				],
				'default'    => [ 'unit' => 'px', 'size' => 200 ],
				'selectors'  => [
					'{{WRAPPER}} .pae-gallery img' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_control(
			'image_fit',
			[
				'label'     => __( 'Ajustement des photos', 'pae' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'cover',
				'options'   => [
					'cover'   => __( 'Remplir (recadrer)', 'pae' ),
					'contain' => __( 'Contenir (sans recadrage)', 'pae' ),
				],
				'selectors' => [
					'{{WRAPPER}} .pae-gallery img' => 'object-fit: {{VALUE}};',
				],
			]
		);

		$this->end_controls_section();

		// --- Style des photos ---
		$this->start_controls_section(
			'section_photo_style',
			[
				'label' => __( 'Style des photos', 'pae' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'photo_border',
				'selector' => '{{WRAPPER}} .pae-gallery a, {{WRAPPER}} .pae-gallery .pae-gallery-item',
			]
		);

		$this->add_control(
			'photo_border_radius',
			[
				'label'      => __( 'Arrondi des angles', 'pae' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 100 ] ],
				'selectors'  => [
					'{{WRAPPER}} .pae-gallery a, {{WRAPPER}} .pae-gallery .pae-gallery-item, {{WRAPPER}} .pae-gallery img' => 'border-radius: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'photo_shadow',
				'selector' => '{{WRAPPER}} .pae-gallery a, {{WRAPPER}} .pae-gallery .pae-gallery-item',
			]
		);

		$this->add_control(
			'heading_hover',
			[
				'label'     => __( 'Effets au survol', 'pae' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'hover_zoom',
			[
				'label'        => __( 'Zoom au survol', 'pae' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'selectors'    => [
					'{{WRAPPER}} .pae-gallery a:hover img, {{WRAPPER}} .pae-gallery .pae-gallery-item:hover img' => 'transform: scale(1.08);',
				],
			]
		);

		$this->add_control(
			'hover_dim',
			[
				'label'        => __( 'Assombrir au survol', 'pae' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'selectors'    => [
					'{{WRAPPER}} .pae-gallery a:hover img, {{WRAPPER}} .pae-gallery .pae-gallery-item:hover img' => 'filter: brightness(0.75);',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();

		$post_id = ! empty( $s['post_id'] ) ? (int) $s['post_id'] : get_the_ID();
		if ( ! $post_id ) {
			$post_id = get_queried_object_id();
		}
		if ( ! $post_id ) {
			return;
		}

		$ids = get_post_meta( $post_id, PAE_Metabox::META_KEY, true );
		$ids = $ids ? array_filter( array_map( 'intval', explode( ',', $ids ) ) ) : [];

		$order = ! empty( $s['photo_order'] ) ? $s['photo_order'] : 'album';
		if ( 'album' === $order ) {
			$order = PAE_Metabox::get_order( $post_id );
		}

		echo PAE_Render::gallery( $ids, [
			'lightbox' => 'yes' === $s['lightbox'],
			'order'    => $order,
		] );
	}
}
