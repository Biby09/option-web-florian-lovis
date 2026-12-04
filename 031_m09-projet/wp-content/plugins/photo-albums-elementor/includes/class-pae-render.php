<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Génère le HTML de la grille d'albums et de la galerie d'un album.
 * Utilisée à la fois par les shortcodes et par les widgets Elementor,
 * pour n'avoir qu'un seul endroit à maintenir.
 */
class PAE_Render {

	public static function grid( $args = [] ) {
		$defaults = [
			'number'       => 4,     // 0 ou -1 = tous les albums
			'columns'      => 4,
			'show_excerpt' => false,
			'show_button'  => false,
			'button_text'  => __( 'Voir tous les albums', 'pae' ),
			'button_url'   => '',
			'category'     => '',
			'order'        => 'DESC',
		];
		$args = wp_parse_args( $args, $defaults );

		$number = (int) $args['number'];

		$query_args = [
			'post_type'      => PAE_CPT::POST_TYPE,
			'posts_per_page' => $number > 0 ? $number : -1,
			'orderby'        => 'date',
			'order'          => $args['order'],
			'post_status'    => 'publish',
			'no_found_rows'  => true,
		];

		if ( ! empty( $args['category'] ) ) {
			$query_args['tax_query'] = [
				[
					'taxonomy' => PAE_CPT::TAXONOMY,
					'field'    => 'slug',
					'terms'    => $args['category'],
				],
			];
		}

		$query = new WP_Query( $query_args );

		ob_start();

		if ( $query->have_posts() ) {
			$columns = max( 1, min( 6, (int) $args['columns'] ) );
			echo '<div class="pae-grid pae-cols-' . esc_attr( $columns ) . '">';

			while ( $query->have_posts() ) {
				$query->the_post();
				echo '<a class="pae-card" href="' . esc_url( get_permalink() ) . '">';
				echo '<div class="pae-card-thumb">';
				if ( has_post_thumbnail() ) {
					$thumb_url = get_the_post_thumbnail_url( get_the_ID(), 'large' );
					echo '<div class="pae-card-thumb-bg" style="background-image:url(\'' . esc_url( $thumb_url ) . '\');"></div>';
					echo '<span class="pae-sr-only">' . esc_html( get_the_title() ) . '</span>';
				} else {
					echo '<div class="pae-placeholder"><span class="dashicons dashicons-format-gallery"></span></div>';
				}
				echo '</div>';
				echo '<div class="pae-card-body">';
				echo '<h3 class="pae-card-title">' . esc_html( get_the_title() ) . '</h3>';
				if ( $args['show_excerpt'] ) {
					echo '<div class="pae-card-excerpt">' . esc_html( wp_trim_words( get_the_excerpt(), 20 ) ) . '</div>';
				}
				echo '</div></a>';
			}

			echo '</div>';
			wp_reset_postdata();

			if ( $args['show_button'] && ! empty( $args['button_url'] ) ) {
				echo '<p class="pae-grid-button"><a class="pae-button" href="' . esc_url( $args['button_url'] ) . '">' . esc_html( $args['button_text'] ) . '</a></p>';
			}
		} else {
			echo '<p class="pae-empty">' . esc_html__( 'Aucun album pour le moment.', 'pae' ) . '</p>';
		}

		return ob_get_clean();
	}

	public static function gallery( $ids, $args = [] ) {
		$args = wp_parse_args( $args, [ 'lightbox' => true, 'order' => 'manual' ] );

		if ( empty( $ids ) ) {
			return '<p class="pae-empty">' . esc_html__( 'Aucune photo dans cet album.', 'pae' ) . '</p>';
		}

		$ids = self::sort_ids( $ids, $args['order'] );

		ob_start();
		echo '<div class="pae-gallery-wrap"><div class="pae-gallery">';
		foreach ( $ids as $id ) {
			$full  = wp_get_attachment_image_url( $id, 'large' );
			$thumb = wp_get_attachment_image( $id, 'medium' );
			if ( ! $full || ! $thumb ) {
				continue;
			}
			if ( $args['lightbox'] ) {
				echo '<a href="' . esc_url( $full ) . '" class="pae-lightbox">' . $thumb . '</a>';
			} else {
				echo '<div class="pae-gallery-item">' . $thumb . '</div>';
			}
		}
		echo '</div></div>';
		return ob_get_clean();
	}

	/**
	 * Trie une liste d'IDs de médias selon l'ordre choisi.
	 * 'manual' renvoie la liste telle quelle (ordre défini via la
	 * méta box, glisser-déposer dans la médiathèque).
	 */
	public static function sort_ids( $ids, $order = 'manual' ) {
		$ids = array_values( $ids );

		if ( empty( $ids ) || 'manual' === $order ) {
			return $ids;
		}

		if ( 'random' === $order ) {
			shuffle( $ids );
			return $ids;
		}

		// Pour les tris par date ou par titre, on récupère les
		// attachements correspondants en une seule requête.
		$query = new WP_Query(
			[
				'post_type'      => 'attachment',
				'post_status'    => 'inherit',
				'post__in'       => $ids,
				'posts_per_page' => count( $ids ),
				'orderby'        => 'post__in',
				'no_found_rows'  => true,
			]
		);

		$posts = $query->posts;

		switch ( $order ) {
			case 'date_asc':
				usort( $posts, function ( $a, $b ) {
					return strtotime( $a->post_date ) <=> strtotime( $b->post_date );
				} );
				break;

			case 'date_desc':
				usort( $posts, function ( $a, $b ) {
					return strtotime( $b->post_date ) <=> strtotime( $a->post_date );
				} );
				break;

			case 'title_asc':
				usort( $posts, function ( $a, $b ) {
					return strcasecmp( $a->post_title, $b->post_title );
				} );
				break;

			case 'title_desc':
				usort( $posts, function ( $a, $b ) {
					return strcasecmp( $b->post_title, $a->post_title );
				} );
				break;

			default:
				return $ids;
		}

		return wp_list_pluck( $posts, 'ID' );
	}
}
