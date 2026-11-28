<?php
/**
 * @package Academica
*/

get_header();
?>

<div id="content" class="clearfix">

	<div class="column column-title">

		<?php get_template_part( 'breadcrumb' ); ?>


	</div><!-- end .column-title -->

	<div class="column column-narrow">
		<?php dynamic_sidebar( 'sidebar-1' ); ?>
	</div><!-- end .column-narrow -->

	<div id="column-content" class="column column-content">

		<h1 class="title-header"><?php esc_html_e( 'Page not found', 'academica' ); ?></h1>

		<div id="post-0" class="post error404 no-results not-found">
			<div class="entry-content">
				<p><?php esc_html_e( 'If you typed the web address, check it is correct.', 'academica' ); ?></p>
				<p><?php esc_html_e( 'If you pasted the web address, check you copied the entire address.', 'academica' ); ?></p>
				<p><?php esc_html_e( 'You can search the site, or go back to the homepage.', 'academica' ); ?></p>

				<?php get_search_form(); ?>

				<p class="not-found__home"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to the homepage', 'academica' ); ?></a></p>
			</div><!-- .entry-content -->
		</div><!-- #post-0 -->

 	</div><!-- end .column-content -->

 	<div class="column column-narrow column-last">
 		<?php dynamic_sidebar( 'sidebar-2' ); ?>
 	</div><!-- end .column-narrow -->

</div><!-- end #content -->

<?php get_footer(); ?>