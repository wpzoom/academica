<?php
/**
 * @package Academica
 */

get_header();

if ( academica_is_grid_view() ) :
	?>

<div id="content" class="clearfix">

	<div class="column column-title">
		<?php get_template_part( 'breadcrumb' ); ?>
		<h1 class="title-header"><?php echo is_front_page() ? esc_html__( 'Latest news', 'academica' ) : esc_html( single_post_title( '', false ) ); ?></h1>
	</div><!-- end .column-title -->

	<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
		<aside class="column column-narrow" role="complementary" aria-label="<?php esc_attr_e( 'Left Sidebar', 'academica' ); ?>">
			<?php dynamic_sidebar( 'sidebar-1' ); ?>
		</aside><!-- end .column-narrow -->
	<?php endif; ?>

	<div id="column-content" class="column column-content posts">
		<?php
		if ( have_posts() ) :
			// Newest post with an image becomes the featured story on the first page.
			if ( ! is_paged() ) {
				the_post();
				if ( has_post_thumbnail() && ! post_password_required() ) {
					get_template_part( 'content', 'featured' );
				} else {
					rewind_posts();
				}
			}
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

<div id="content" class="clearfix">

    <?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
    	<aside class="column column-narrow" role="complementary" aria-label="<?php esc_attr_e( 'Left Sidebar', 'academica' ); ?>">
    		<?php dynamic_sidebar( 'sidebar-1' ); ?>
    	</aside><!-- end .column-narrow -->
    <?php endif; ?>

	<div id="column-content" class="column column-content posts">

		<?php if ( is_home() && ! is_front_page() ) : // The posts page needs its own <h1>. ?>
			<h1 class="title-header"><?php single_post_title(); ?></h1>
		<?php endif; ?>

		<?php
		if ( have_posts() ) :
			while ( have_posts() ) :
				the_post();
				get_template_part( 'content', get_post_format() );
			endwhile;
			academica_content_nav();
		else : ?>

			<?php get_template_part( 'content', 'none' ); ?>

		<?php endif; ?>

	</div><!-- end .column-content -->

	<?php if ( is_active_sidebar( 'sidebar-2' ) ) : ?>
		<aside class="column column-narrow column-last" role="complementary" aria-label="<?php esc_attr_e( 'Right Sidebar', 'academica' ); ?>">
			<?php dynamic_sidebar( 'sidebar-2' ); ?>
		</aside><!-- end .column-narrow -->
	<?php endif; ?>

</div><!-- end #content -->

<?php get_footer(); ?>