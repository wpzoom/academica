<?php
/**
 * One search result: type label, linked title, short excerpt.
 *
 * @package Academica
 */

$academica_type = get_post_type_object( get_post_type() );
if ( 'post' === get_post_type() ) {
	$academica_type_label = __( 'News', 'academica' );
} elseif ( 'page' === get_post_type() ) {
	$academica_type_label = __( 'Page', 'academica' );
} else {
	$academica_type_label = $academica_type ? $academica_type->labels->singular_name : '';
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'search-result' ); ?>>
	<?php if ( $academica_type_label ) : ?>
		<p class="search-result__type">
			<?php echo esc_html( $academica_type_label ); ?>
			<?php if ( 'post' === get_post_type() ) : ?>
				<span class="search-result__date">&middot; <?php echo esc_html( get_the_date() ); ?></span>
			<?php endif; ?>
		</p>
	<?php endif; ?>

	<h2 class="search-result__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>

	<?php
	// Plain text only (no "Continue reading" link): the title is already the link.
	$academica_source  = has_excerpt() ? get_post_field( 'post_excerpt', get_the_ID() ) : strip_shortcodes( get_post_field( 'post_content', get_the_ID() ) );
	$academica_excerpt = wp_trim_words( wp_strip_all_tags( excerpt_remove_blocks( $academica_source ) ), 32 );
	if ( $academica_excerpt ) :
		?>
		<p class="search-result__excerpt"><?php echo esc_html( $academica_excerpt ); ?></p>
	<?php endif; ?>
</article>
