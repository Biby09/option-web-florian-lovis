<?php
/**
 * Plugin Name: Albums Photos pour Elementor
 * Description: Gérez vos albums photos depuis l'administration WordPress et affichez-les automatiquement (derniers albums, page "Photos" complète) avec des widgets Elementor. Ajoutez un nouvel album sans jamais toucher à vos pages.
 * Version:     1.0.0
 * Author:      Florian Lovis
 * Text Domain: pae
 * Domain Path: /languages
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Accès direct interdit.
}

define( 'PAE_VERSION', '1.0.0' );
define( 'PAE_FILE', __FILE__ );
define( 'PAE_DIR', plugin_dir_path( __FILE__ ) );
define( 'PAE_URL', plugin_dir_url( __FILE__ ) );

require_once PAE_DIR . 'includes/class-pae-cpt.php';
require_once PAE_DIR . 'includes/class-pae-metabox.php';
require_once PAE_DIR . 'includes/class-pae-render.php';
require_once PAE_DIR . 'includes/class-pae-shortcodes.php';
require_once PAE_DIR . 'includes/class-pae-elementor.php';
require_once PAE_DIR . 'includes/class-pae-template.php';

/**
 * Classe principale : orchestre le chargement du plugin.
 */
final class PAE_Plugin {

	public static function init() {
		load_plugin_textdomain( 'pae', false, dirname( plugin_basename( PAE_FILE ) ) . '/languages' );

		PAE_CPT::init();
		PAE_Metabox::init();
		PAE_Shortcodes::init();
		PAE_Elementor::init();
		PAE_Template::init();

		add_action( 'wp_enqueue_scripts', [ __CLASS__, 'frontend_assets' ] );
	}

	public static function frontend_assets() {
		wp_enqueue_style( 'pae-frontend', PAE_URL . 'assets/frontend.css', [], PAE_VERSION );
		wp_enqueue_script( 'pae-frontend', PAE_URL . 'assets/frontend.js', [ 'jquery' ], PAE_VERSION, true );
	}

	public static function activate() {
		PAE_CPT::register_post_type();
		PAE_CPT::register_taxonomy();
		flush_rewrite_rules();
	}

	public static function deactivate() {
		flush_rewrite_rules();
	}
}

add_action( 'plugins_loaded', [ 'PAE_Plugin', 'init' ] );
register_activation_hook( PAE_FILE, [ 'PAE_Plugin', 'activate' ] );
register_deactivation_hook( PAE_FILE, [ 'PAE_Plugin', 'deactivate' ] );
