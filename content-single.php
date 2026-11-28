<?php
/**
 * @package Academica
*/
?>

<div id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

	<?php if ( academica_is_article_view() ) : ?>

		<?php // Featured image first, then category and date, then the title. ?>
		<?php if ( has_post_thumbnail() && ! post_password_required() ) : ?>
			<figure class="article-image">
				<?php the_post_thumbnail( 'large', array( 'fetchpriority' => 'high', 'loading' => false ) ); ?>
				<?php if ( get_the_post_thumbnail_caption() ) : ?>
					<figcaption><?php the_post_thumbnail_caption(); ?></figcaption>
				<?php endif; ?>
			</figure>
		<?php endif; ?>

		<?php $academica_categories = get_the_category(); ?>
		<p class="article-meta">
			<?php if ( ! empty( $academica_categories ) && 'uncategorized' !== $academica_categories[0]->slug ) : ?>
				<a href="<?php echo esc_url( get_category_link( $academica_categories[0] ) ); ?>"><?php echo esc_html( $academica_categories[0]->name ); ?></a>
				<span class="article-meta__sep" aria-hidden="true">|</span>
			<?php endif; ?>
			<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
		</p>

		<?php the_title( '<h1 class="title-header">', '</h1>' ); ?>


	<?php else : ?>

	<?php the_title( '<h1 class="title-header">', '</h1>' ); ?>

	<div class="entry-meta">
		<?php
		academica_entry_meta(); ?>
	</div><!-- end .entry-meta -->

	<?php endif; ?>

	<div class="entry-content clearfix">
		<?php
		the_content();
		wp_link_pages( array(
			'before' => '<p class="pages"><strong>' . __( 'Pages:', 'academica' ) . '</strong>',
			'after' => '</p>',
			'next_or_number' => 'number'
		) ); ?>
	</div><!-- end .entry-content -->

    <?php if ( has_tag() ) : ?>
    <div class="entry-meta entry-meta--tags">
        <?php the_tags( '<p class="tags"><strong>' . __( 'Tags:', 'academica' ) . '</strong> ', ', ', '</p>' ); ?>
    </div><!-- end .entry-meta -->
    <?php endif; ?>

</div><!-- end #post-## -->