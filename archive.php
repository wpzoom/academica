<?php
/**
 * @package Academica
 */

get_header(); ?>

<div id="content" class="clearfix">

	<div class="column column-title">

		<?php get_template_part( 'breadcrumb' ); ?>

		<?php academica_archive_header(); ?>
	</div>

	<?php if ( academica_is_grid_view() ) : ?>

	<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
		<aside class="column column-narrow" role="complementary" aria-label="<?php esc_attr_e( 'Left Sidebar', 'academica' ); ?>">
			<?php dynamic_sidebar( 'sidebar-1' ); ?>
		</aside><!-- end .column-narrow -->
	<?php endif; ?>

	<div id="column-content" class="column column-content posts">
		<?php
		if ( have_posts() ) :
			echo '<div class="post-grid">';
			while ( have_posts() ) :
				the_post();
				get_template_part( 'content', 'card' );
			endwhile;
			echo '</div>';
			academica_content_nav();
		else :
			get_template_part( 'content', 'none' );
		endif;
		?>
	</div><!-- end .column-content -->

</div><!-- end #content -->

	<?php
	get_footer();
	return;
	endif;
	?>

	<div class="column column-narrow">
		<?php dynamic_sidebar( 'sidebar-1' ); ?>
	</div><!-- end .column-narrow -->

	<div id="column-content" class="column column-content posts">

		<?php
		if ( have_posts() ) :
			while ( have_posts() ) :
				the_post();
				get_template_part( 'content', 'archive' );
			endwhile;
			academica_content_nav();
		else : ?>

			<?php get_template_part( 'content', 'none' ); ?>

		<?php endif; ?>

	</div><!-- end .column-content -->

	<div class="column column-narrow column-last">
		<?php dynamic_sidebar( 'sidebar-2' ); ?>
	</div><!-- end .column-narrow -->

</div><!-- end #content -->

<?php get_footer(); ?>