<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Meta box permettant d'ajouter/réordonner/retirer les photos d'un album
 * via la médiathèque WordPress standard (aucune saisie technique requise).
 */
class PAE_Metabox {

	const META_KEY       = '_pae_gallery_ids';
	const META_KEY_ORDER = '_pae_gallery_order';

	/**
	 * Options d'ordre d'affichage disponibles, centralisées ici pour
	 * être réutilisées par la méta box, le rendu et le widget Elementor.
	 */
	public static function order_options() {
		return [
			'manual'     => __( 'Ordre manuel (glisser-déposer ci-dessus)', 'pae' ),
			'date_desc'  => __( "Date d'ajout (plus récentes d'abord)", 'pae' ),
			'date_asc'   => __( "Date d'ajout (plus anciennes d'abord)", 'pae' ),
			'title_asc'  => __( 'Titre (A → Z)', 'pae' ),
			'title_desc' => __( 'Titre (Z → A)', 'pae' ),
			'random'     => __( 'Aléatoire', 'pae' ),
		];
	}

	/**
	 * Ordre d'affichage enregistré pour un album donné ('manual' par défaut).
	 */
	public static function get_order( $post_id ) {
		$order = get_post_meta( $post_id, self::META_KEY_ORDER, true );
		return $order ? $order : 'manual';
	}

	public static function init() {
		add_action( 'add_meta_boxes', [ __CLASS__, 'add_box' ] );
		add_action( 'save_post_' . PAE_CPT::POST_TYPE, [ __CLASS__, 'save' ] );
		add_action( 'admin_enqueue_scripts', [ __CLASS__, 'assets' ] );
	}

	public static function assets( $hook ) {
		global $post_type;
		if ( in_array( $hook, [ 'post.php', 'post-new.php' ], true ) && PAE_CPT::POST_TYPE === $post_type ) {
			wp_enqueue_media();
			wp_enqueue_script( 'pae-admin', PAE_URL . 'assets/admin.js', [ 'jquery', 'jquery-ui-sortable' ], PAE_VERSION, true );
			wp_enqueue_style( 'pae-admin', PAE_URL . 'assets/admin.css', [], PAE_VERSION );
			wp_localize_script(
				'pae-admin',
				'paeAdmin',
				[
					'title'  => __( 'Sélectionner les photos de l\'album', 'pae' ),
					'button' => __( "Ajouter à l'album", 'pae' ),
				]
			);
		}
	}

	public static function add_box() {
		add_meta_box(
			'pae_gallery',
			__( "Photos de l'album", 'pae' ),
			[ __CLASS__, 'render' ],
			PAE_CPT::POST_TYPE,
			'normal',
			'high'
		);
	}

	public static function render( $post ) {
		wp_nonce_field( 'pae_save_gallery', 'pae_gallery_nonce' );

		$ids = get_post_meta( $post->ID, self::META_KEY, true );
		$ids = $ids ? array_filter( array_map( 'intval', explode( ',', $ids ) ) ) : [];
		?>
		<p><?php esc_html_e( "Astuce : la première photo peut être définie comme couverture de l'album via le champ « Image mise en avant » dans la colonne de droite.", 'pae' ); ?></p>

		<input type="hidden" id="pae_gallery_ids" name="pae_gallery_ids" value="<?php echo esc_attr( implode( ',', $ids ) ); ?>" />

		<ul id="pae-gallery-list" class="pae-gallery-list">
			<?php foreach ( $ids as $id ) :
				$thumb = wp_get_attachment_image( $id, 'thumbnail' );
				if ( ! $thumb ) continue;
				?>
				<li data-id="<?php echo esc_attr( $id ); ?>">
					<?php echo $thumb; ?>
					<button type="button" class="pae-remove" title="<?php esc_attr_e( 'Retirer', 'pae' ); ?>">&times;</button>
				</li>
			<?php endforeach; ?>
		</ul>

		<p>
			<button type="button" class="button button-primary" id="pae-add-images">
				<?php esc_html_e( 'Ajouter des photos', 'pae' ); ?>
			</button>
		</p>

		<p class="pae-order-field">
			<label for="pae_gallery_order"><strong><?php esc_html_e( "Ordre d'affichage sur la page", 'pae' ); ?></strong></label><br />
			<select name="pae_gallery_order" id="pae_gallery_order">
				<?php
				$current_order = self::get_order( $post->ID );
				foreach ( self::order_options() as $value => $label ) :
					?>
					<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $current_order, $value ); ?>>
						<?php echo esc_html( $label ); ?>
					</option>
				<?php endforeach; ?>
			</select>
			<br />
			<span class="description"><?php esc_html_e( "S'applique automatiquement à cet album, que la galerie soit affichée via Elementor, un shortcode ou le template par défaut.", 'pae' ); ?></span>
		</p>
		<?php
	}

	public static function save( $post_id ) {
		if ( ! isset( $_POST['pae_gallery_nonce'] ) || ! wp_verify_nonce( $_POST['pae_gallery_nonce'], 'pae_save_gallery' ) ) {
			return;
		}
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$raw = isset( $_POST['pae_gallery_ids'] ) ? sanitize_text_field( wp_unslash( $_POST['pae_gallery_ids'] ) ) : '';
		$ids = array_filter( array_map( 'intval', explode( ',', $raw ) ) );

		update_post_meta( $post_id, self::META_KEY, implode( ',', $ids ) );

		$order = isset( $_POST['pae_gallery_order'] ) ? sanitize_text_field( wp_unslash( $_POST['pae_gallery_order'] ) ) : 'manual';
		if ( ! array_key_exists( $order, self::order_options() ) ) {
			$order = 'manual';
		}
		update_post_meta( $post_id, self::META_KEY_ORDER, $order );
	}
}
