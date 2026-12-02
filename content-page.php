<?php
/**
 * @package Academica
*/
?>

<div id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

	<?php
	// On a static front page the content (usually the hero) opens the page, so the
	// title stays for screen readers only. If the content brings its own top-level
	// heading, that is the page's heading and the hidden title is left out.
	if ( ! is_front_page() || ! preg_match( '/<h1[\s>]/i', (string) get_post_field( 'post_content', get_the_ID() ) ) ) {
		the_title( '<h1 class="title-header' . ( is_front_page() ? ' screen-reader-text' : '' ) . '">', '</h1>' );
	}
	?>

	<div class="entry-content clearfix">
		<?php
		the_content();
		wp_link_pages( array(
			'before' => '<p class="pages"><strong>' . __( 'Pages:', 'academica' ) . '</strong>',
			'after' => '</p>',
			'next_or_number' => 'number'
		) ); ?>
	</div><!-- end .entry-content -->

</div><!-- end #post-## -->