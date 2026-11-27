<?php
/**
 * Post card, used by the modern blog grid.
 *
 * @package Academica
 */

$academica_categories = get_the_category();
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>

	<?php if ( has_post_thumbnail() && ! post_password_required() ) : ?>
		<a class="post-card__image" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php the_post_thumbnail( 'academica-card', array( 'alt' => '' ) ); ?>
		</a>
	<?php endif; ?>

	<?php if ( ! empty( $academica_categories ) && 'uncategorized' !== $academica_categories[0]->slug ) : ?>
		<p class="post-card__cat"><?php echo esc_html( $academica_categories[0]->name ); ?></p>
	<?php endif; ?>

	<?php the_title( '<h2 class="post-card__title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' ); ?>

	<p class="post-card__date"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></p>

	<?php
	remove_filter( 'get_the_excerpt', 'academica_custom_excerpt_more' );
	$academica_excerpt = get_the_excerpt();
	add_filter( 'get_the_excerpt', 'academica_custom_excerpt_more' );
	if ( $academica_excerpt ) :
		?>
		<p class="post-card__excerpt"><?php echo esc_html( wp_strip_all_tags( $academica_excerpt ) ); ?></p>
	<?php endif; ?>

</article><!-- .post-card -->
