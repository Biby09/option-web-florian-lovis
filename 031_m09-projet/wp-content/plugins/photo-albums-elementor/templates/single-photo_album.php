<?php
/**
 * Template de fiche album individuelle. Utilisé automatiquement si le
 * thème actif n'a pas son propre fichier single-photo_album.php.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

get_header();

while ( have_posts() ) :
	the_post();
	$ids = get_post_meta( get_the_ID(), PAE_Metabox::META_KEY, true );
	$ids = $ids ? array_filter( array_map( 'intval', explode( ',', $ids ) ) ) : [];
	$order = PAE_Metabox::get_order( get_the_ID() );
	?>
	<article <?php post_class( 'pae-single-album' ); ?>>
		<header class="pae-album-header">
			<h1 class="pae-album-title"><?php the_title(); ?></h1>
		</header>

		<?php if ( get_the_content() ) : ?>
			<div class="pae-album-desc">
				<?php the_content(); ?>
			</div>
		<?php endif; ?>

		<?php echo PAE_Render::gallery( $ids, [ 'order' => $order ] ); ?>
	</article>
	<?php
endwhile;

get_footer();
