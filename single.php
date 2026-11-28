<?php
/**
 * @package Academica
 */

$post_layout = get_post_meta( get_the_ID(), '_academica_post_layout', true );

get_header(); ?>

<div id="content" class="clearfix">

	<?php while ( have_posts() ) : the_post(); ?>

	<?php if ( ! is_front_page() ) : // The homepage has no breadcrumb trail. ?>
	<div class="column column-title">
		<?php get_template_part( 'breadcrumb' ); ?>
	</div><!-- end .column-title -->
	<?php endif; ?>

	<?php if ( 'column-full' != $post_layout && ! academica_is_article_view() ) : ?>
	<aside class="column column-narrow" role="complementary" aria-label="<?php esc_attr_e( 'Left Sidebar', 'academica' ); ?>">
		<?php dynamic_sidebar( 'sidebar-1' ); ?>
	</aside><!-- end .column-narrow -->
	<?php endif; ?>

	<div class="column column-content single">

		<?php get_template_part( 'content', 'single' ); ?>

		<nav class="navigation post-navigation" aria-label="<?php esc_attr_e( 'Posts', 'academica' ); ?>">
			<?php previous_post_link( '<span class="nav-previous">%link</span>', '<span class="meta-nav">' . _x( '&larr;', 'Previous post link', 'academica' ) . '</span> %title' ); ?>
			<?php next_post_link( '<span class="nav-next">%link</span>', '%title <span class="meta-nav">' . _x( '&rarr;', 'Next post link', 'academica' ) . '</span>' ); ?>
		</nav><!-- end .navigation -->

		<?php comments_template(); ?>

	</div><!-- end .column-content -->

	<?php if ( 'column-full' != $post_layout && 'column-right' != $post_layout && ! academica_is_article_view() ) : ?>
	<aside class="column column-narrow column-last" role="complementary" aria-label="<?php esc_attr_e( 'Right Sidebar', 'academica' ); ?>">
		<?php dynamic_sidebar( 'sidebar-2' ); ?>
	</aside><!-- end .column-narrow -->
	<?php endif; ?>

	<?php endwhile; ?>

</div><!-- end #content -->

<?php get_footer(); ?>