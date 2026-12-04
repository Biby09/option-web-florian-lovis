<?php
if ( ! defined( 'ABSPATH' ) ) exit;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;

/**
 * Contrôles de style réutilisables pour l'étiquette (carte) d'un album
 * dans une grille : bordure, arrondi, ombre, effets au survol, titre.
 * Utilisé par les widgets "Derniers Albums" et "Grille Albums".
 */
trait PAE_Card_Style_Trait {

	protected function register_card_style_section() {

		$this->start_controls_section(
			'section_card_style',
			[
				'label' => __( "Étiquette d'album", 'pae' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'card_bg_color',
			[
				'label'     => __( 'Couleur de fond', 'pae' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .pae-card' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'card_border',
				'selector' => '{{WRAPPER}} .pae-card',
			]
		);

		$this->add_control(
			'card_border_radius',
			[
				'label'      => __( 'Arrondi des angles', 'pae' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 100 ] ],
				'selectors'  => [
					'{{WRAPPER}} .pae-card' => 'border-radius: {{SIZE}}{{UNIT}}; overflow: hidden;',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'card_shadow',
				'selector' => '{{WRAPPER}} .pae-card',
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
			'card_hover_border_color',
			[
				'label'     => __( 'Couleur de bordure au survol', 'pae' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .pae-card:hover' => 'border-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'card_hover_lift',
			[
				'label'        => __( 'Soulever la carte au survol', 'pae' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'return_value' => 'yes',
				'selectors'    => [
					'{{WRAPPER}} .pae-card:hover' => 'transform: translateY(-6px); box-shadow: 0 12px 24px rgba(0,0,0,0.15);',
				],
			]
		);

		$this->add_control(
			'card_hover_zoom',
			[
				'label'        => __( "Zoom sur l'image au survol", 'pae' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'selectors'    => [
					'{{WRAPPER}} .pae-card:hover .pae-card-thumb-bg' => 'transform: scale(1.08);',
				],
			]
		);

		$this->add_control(
			'card_hover_dim',
			[
				'label'        => __( "Assombrir l'image au survol", 'pae' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'selectors'    => [
					'{{WRAPPER}} .pae-card:hover .pae-card-thumb-bg' => 'filter: brightness(0.75);',
				],
			]
		);

		$this->add_control(
			'heading_title_style',
			[
				'label'     => __( 'Titre', 'pae' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);

		$this->add_control(
			'title_color',
			[
				'label'     => __( 'Couleur du titre', 'pae' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .pae-card-title' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'title_hover_color',
			[
				'label'     => __( 'Couleur du titre au survol', 'pae' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .pae-card:hover .pae-card-title' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'title_typography',
				'selector' => '{{WRAPPER}} .pae-card-title',
			]
		);

		$this->end_controls_section();
	}
}
