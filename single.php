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

	<?php $academica_hide_sidebars = academica_is_article_view() && ! academica_article_has_sidebars(); ?>
	<?php if ( 'column-full' != $post_layout && ! $academica_hide_sidebars ) : ?>
	<aside class="column column-narrow" role="complementary" aria-label="<?php esc_attr_e( 'Left Sidebar', 'academica' ); ?>">
		<?php dynamic_sidebar( 'sidebar-1' ); ?>
	</aside><!-- end .column-narrow -->
	<?php endif; ?>

	<div class="column column-content single">

		<?php get_template_part( 'content', 'single' ); ?>

		<?php
		$academica_prev = get_previous_post_link(
			'<div class="nav-previous">%link</div>',
			'<span class="post-navigation__label"><span class="meta-nav" aria-hidden="true">&larr;</span> ' . esc_html__( 'Previous', 'academica' ) . '</span> <span class="post-navigation__title">%title</span>'
		);
		$academica_next = get_next_post_link(
			'<div class="nav-next">%link</div>',
			'<span class="post-navigation__label">' . esc_html__( 'Next', 'academica' ) . ' <span class="meta-nav" aria-hidden="true">&rarr;</span></span> <span class="post-navigation__title">%title</span>'
		);
		if ( $academica_prev || $academica_next ) :
			?>
		<nav class="navigation post-navigation" aria-label="<?php esc_attr_e( 'Previous and next posts', 'academica' ); ?>">
			<?php echo $academica_prev . $academica_next; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core post links. ?>
		</nav><!-- end .navigation -->
		<?php endif; ?>

		<?php comments_template(); ?>

	</div><!-- end .column-content -->

	<?php if ( 'column-full' != $post_layout && 'column-right' != $post_layout && ! $academica_hide_sidebars ) : ?>
	<aside class="column column-narrow column-last" role="complementary" aria-label="<?php esc_attr_e( 'Right Sidebar', 'academica' ); ?>">
		<?php dynamic_sidebar( 'sidebar-2' ); ?>
	</aside><!-- end .column-narrow -->
	<?php endif; ?>

	<?php endwhile; ?>

</div><!-- end #content -->

<?php get_footer(); ?>