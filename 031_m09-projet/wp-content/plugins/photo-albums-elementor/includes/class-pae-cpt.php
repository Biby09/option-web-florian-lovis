<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Déclare le CPT "photo_album" (Albums Photos) et sa taxonomie de catégories.
 *
 * Le type de contenu utilise "has_archive" => "photos" : WordPress crée
 * automatiquement une page d'archive à l'URL /photos/ qui liste tous les
 * albums publiés. Il n'y a donc jamais besoin de mettre à jour une page
 * "en dur" : ajouter un album le fait apparaître automatiquement.
 */
class PAE_CPT {

	const POST_TYPE = 'photo_album';
	const TAXONOMY  = 'pae_album_category';

	public static function init() {
		add_action( 'init', [ __CLASS__, 'register_post_type' ] );
		add_action( 'init', [ __CLASS__, 'register_taxonomy' ] );
	}

	public static function register_post_type() {
		$labels = [
			'name'                  => __( 'Albums Photos', 'pae' ),
			'singular_name'         => __( 'Album Photo', 'pae' ),
			'add_new'               => __( 'Ajouter un album', 'pae' ),
			'add_new_item'          => __( 'Ajouter un nouvel album', 'pae' ),
			'edit_item'             => __( "Modifier l'album", 'pae' ),
			'new_item'              => __( 'Nouvel album', 'pae' ),
			'view_item'             => __( "Voir l'album", 'pae' ),
			'search_items'          => __( 'Rechercher un album', 'pae' ),
			'not_found'             => __( 'Aucun album trouvé', 'pae' ),
			'not_found_in_trash'    => __( 'Aucun album dans la corbeille', 'pae' ),
			'all_items'             => __( 'Tous les albums', 'pae' ),
			'menu_name'             => __( 'Albums Photos', 'pae' ),
			'featured_image'        => __( 'Photo de couverture', 'pae' ),
			'set_featured_image'    => __( 'Définir la photo de couverture', 'pae' ),
			'remove_featured_image' => __( 'Retirer la photo de couverture', 'pae' ),
		];

		register_post_type(
			self::POST_TYPE,
			[
				'labels'        => $labels,
				'public'        => true,
				'show_in_menu'  => true,
				'menu_icon'     => 'dashicons-format-gallery',
				'has_archive'   => 'photos',
				'rewrite'       => [ 'slug' => 'album', 'with_front' => false ],
				'supports'      => [ 'title', 'editor', 'thumbnail', 'excerpt' ],
				'show_in_rest'  => true,
				'menu_position' => 5,
			]
		);
	}

	public static function register_taxonomy() {
		register_taxonomy(
			self::TAXONOMY,
			self::POST_TYPE,
			[
				'labels'       => [
					'name'          => __( "Catégories d'albums", 'pae' ),
					'singular_name' => __( "Catégorie d'album", 'pae' ),
				],
				'hierarchical' => true,
				'public'       => true,
				'show_in_rest' => true,
				'rewrite'      => [ 'slug' => 'categorie-album' ],
			]
		);
	}
}
