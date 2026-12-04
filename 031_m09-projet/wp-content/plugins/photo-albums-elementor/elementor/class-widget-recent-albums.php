<?php
if ( ! defined( 'ABSPATH' ) ) exit;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;

/**
 * Widget Elementor : affiche les N derniers albums (par défaut 4),
 * typiquement pour la page d'accueil. Le contenu se met à jour
 * automatiquement dès qu'un nouvel album est publié.
 */
class PAE_Widget_Recent_Albums extends Widget_Base {

	use PAE_Card_Style_Trait;

	public function get_name() {
		return 'pae_recent_albums';
	}

	public function get_title() {
		return __( 'Derniers Albums Photos', 'pae' );
	}

	public function get_icon() {
		return 'eicon-posts-grid';
	}

	public function get_categories() {
		return [ 'pae-albums' ];
	}

	public function get_keywords() {
		return [ 'album', 'photo', 'galerie', 'gallery' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'section_content',
			[ 'label' => __( 'Contenu', 'pae' ) ]
		);

		$this->add_control(
			'number',
			[
				'label'   => __( "Nombre d'albums à afficher", 'pae' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 4,
				'min'     => 1,
				'max'     => 24,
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
				'selectors_dictionary' => [],
			]
		);

		$this->add_control(
			'show_excerpt',
			[
				'label'        => __( 'Afficher la description', 'pae' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'label_on'     => __( 'Oui', 'pae' ),
				'label_off'    => __( 'Non', 'pae' ),
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'show_button',
			[
				'label'        => __( 'Afficher un bouton « Voir tous les albums »', 'pae' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => 'yes',
				'label_on'     => __( 'Oui', 'pae' ),
				'label_off'    => __( 'Non', 'pae' ),
				'return_value' => 'yes',
			]
		);

		$this->add_control(
			'button_text',
			[
				'label'     => __( 'Texte du bouton', 'pae' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'Voir tous les albums', 'pae' ),
				'condition' => [ 'show_button' => 'yes' ],
			]
		);

		$this->add_control(
			'button_url',
			[
				'label'       => __( 'Lien du bouton', 'pae' ),
				'type'        => Controls_Manager::URL,
				'default'     => [ 'url' => home_url( '/photos/' ) ],
				'placeholder' => home_url( '/photos/' ),
				'condition'   => [ 'show_button' => 'yes' ],
			]
		);

		$this->end_controls_section();

		$this->register_card_style_section();

		$this->register_button_style_section();
	}

	protected function register_button_style_section() {

		$this->start_controls_section(
			'section_button_style',
			[
				'label'     => __( "Bouton « Voir tous les albums »", 'pae' ),
				'tab'       => Controls_Manager::TAB_STYLE,
				'condition' => [ 'show_button' => 'yes' ],
			]
		);

		$this->add_responsive_control(
			'button_align',
			[
				'label'     => __( 'Alignement', 'pae' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => [
					'left'   => [ 'title' => __( 'Gauche', 'pae' ), 'icon' => 'eicon-text-align-left' ],
					'center' => [ 'title' => __( 'Centre', 'pae' ), 'icon' => 'eicon-text-align-center' ],
					'right'  => [ 'title' => __( 'Droite', 'pae' ), 'icon' => 'eicon-text-align-right' ],
				],
				'default'   => 'center',
				'selectors' => [
					'{{WRAPPER}} .pae-grid-button' => 'text-align: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'button_typography',
				'selector' => '{{WRAPPER}} .pae-button',
			]
		);

		$this->start_controls_tabs( 'button_style_tabs' );

		$this->start_controls_tab(
			'button_style_normal',
			[ 'label' => __( 'Normal', 'pae' ) ]
		);

		$this->add_control(
			'button_text_color',
			[
				'label'     => __( 'Couleur du texte', 'pae' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .pae-button' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'button_bg_color',
			[
				'label'     => __( 'Couleur de fond', 'pae' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#1a1a1a',
				'selectors' => [ '{{WRAPPER}} .pae-button' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab(
			'button_style_hover',
			[ 'label' => __( 'Survol', 'pae' ) ]
		);

		$this->add_control(
			'button_text_color_hover',
			[
				'label'     => __( 'Couleur du texte', 'pae' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .pae-button:hover' => 'color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'button_bg_color_hover',
			[
				'label'     => __( 'Couleur de fond', 'pae' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .pae-button:hover' => 'background-color: {{VALUE}};' ],
			]
		);

		$this->add_control(
			'button_border_color_hover',
			[
				'label'     => __( 'Couleur de bordure', 'pae' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [ '{{WRAPPER}} .pae-button:hover' => 'border-color: {{VALUE}};' ],
			]
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'     => 'button_border',
				'selector' => '{{WRAPPER}} .pae-button',
			]
		);

		$this->add_control(
			'button_border_radius',
			[
				'label'      => __( 'Arrondi des angles', 'pae' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'      => [ 'px' => [ 'min' => 0, 'max' => 100 ] ],
				'selectors'  => [
					'{{WRAPPER}} .pae-button' => 'border-radius: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'button_shadow',
				'selector' => '{{WRAPPER}} .pae-button',
			]
		);

		$this->add_responsive_control(
			'button_padding',
			[
				'label'      => __( 'Espacement interne', 'pae' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em' ],
				'selectors'  => [
					'{{WRAPPER}} .pae-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();

		echo PAE_Render::grid(
			[
				'number'       => (int) $s['number'],
				'columns'      => (int) $s['columns'],
				'show_excerpt' => 'yes' === $s['show_excerpt'],
				'show_button'  => 'yes' === $s['show_button'],
				'button_text'  => $s['button_text'],
				'button_url'   => $s['button_url']['url'] ?? '',
			]
		);
	}
}
