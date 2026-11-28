<?php
/**
 * @package Academica
 */

get_header(); ?>

<div id="content" class="clearfix">

	<div class="column column-title">
		<?php get_template_part( 'breadcrumb' ); ?>
		<h1 class="title-header"><?php esc_html_e( 'Search results', 'academica' ); ?></h1>
	</div><!-- end .column-title -->

	<div class="column column-narrow">
		<?php dynamic_sidebar( 'sidebar-1' ); ?>
	</div><!-- end .column-narrow -->

	<div class="column column-content posts">

		<div class="search-summary">
			<?php get_search_form(); ?>
			<p class="search-summary__count" role="status">
				<?php
				global $wp_query;
				printf(
					/* translators: 1: number of results, 2: search terms. */
					esc_html( _n( '%1$s result for ‘%2$s’', '%1$s results for ‘%2$s’', (int) $wp_query->found_posts, 'academica' ) ),
					'<strong>' . esc_html( number_format_i18n( (int) $wp_query->found_posts ) ) . '</strong>',
					esc_html( get_search_query() )
				);
				?>
			</p>
		</div>

		<?php
		if ( have_posts() ) :
			echo '<div class="search-results-list">';
			while ( have_posts() ) :
				the_post();
				get_template_part( 'content', 'search' );
			endwhile;
			echo '</div>';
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