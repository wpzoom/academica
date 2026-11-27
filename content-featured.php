<?php
/**
 * Featured story: large image with the category and title on top.
 * Used for the newest post at the top of the modern news grid.
 *
 * @package Academica
 */

$academica_categories = get_the_category();
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-feature' ); ?>>
	<a class="post-feature__link" href="<?php the_permalink(); ?>" rel="bookmark">
		<?php the_post_thumbnail( 'large', array( 'alt' => '', 'class' => 'post-feature__image' ) ); ?>
		<span class="post-feature__body">
			<?php if ( ! empty( $academica_categories ) && 'uncategorized' !== $academica_categories[0]->slug ) : ?>
				<span class="post-feature__cat"><?php echo esc_html( $academica_categories[0]->name ); ?></span>
			<?php endif; ?>
			<?php the_title( '<span class="post-feature__title">', '</span>' ); ?>
		</span>
	</a>
</article><!-- .post-feature -->
