<?php
/**
 * Template d'archive pour tous les albums photos (URL par défaut : /photos/).
 * Utilisé automatiquement si le thème actif n'a pas son propre fichier
 * archive-photo_album.php.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

get_header();
?>
<div class="pae-archive-wrap">
	<header class="pae-archive-header">
		<h1 class="pae-archive-title"><?php post_type_archive_title(); ?></h1>
	</header>

	<?php echo PAE_Render::grid( [ 'number' => 0, 'columns' => 4 ] ); ?>
</div>
<?php
get_footer();
