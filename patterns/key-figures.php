<?php
/**
 * Title: Key figures
 * Slug: academica/key-figures
 * Categories: academica
 * Keywords: stats, numbers, figures, facts
 * Description: Four large numbers with labels, such as students, ratio and results.
 * Viewport Width: 1400
 *
 * @package Academica
 */

$academica_figures = array(
	array( '1,200', __( 'Students', 'academica' ) ),
	array( '14:1', __( 'Student–teacher ratio', 'academica' ) ),
	array( '98%', __( 'Go on to university or college', 'academica' ) ),
	array( '40+', __( 'Clubs and activities', 'academica' ) ),
);
?>
<!-- wp:columns {"align":"wide","className":"ask-stats"} -->
<div class="wp-block-columns alignwide ask-stats">
<?php foreach ( $academica_figures as $academica_figure ) : ?>
<!-- wp:column {"className":"ask-stat"} -->
<div class="wp-block-column ask-stat"><!-- wp:paragraph {"className":"ask-stat__number"} -->
<p class="ask-stat__number"><?php echo esc_html( $academica_figure[0] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"ask-stat__label"} -->
<p class="ask-stat__label"><?php echo esc_html( $academica_figure[1] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->
<?php endforeach; ?>
</div>
<!-- /wp:columns -->
