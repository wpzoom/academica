<?php
/**
 * @package Academica
 */
$unique_id = wp_unique_id( 'search-form-' );

// Each search form on a page is its own landmark, so each needs its own name:
// the first is the one in the header.
global $academica_search_forms;
$academica_search_forms = (int) $academica_search_forms + 1;
if ( 1 === $academica_search_forms ) {
	$academica_search_label = __( 'Site search', 'academica' );
} elseif ( 2 === $academica_search_forms ) {
	$academica_search_label = __( 'Search again', 'academica' );
} else {
	/* translators: %d: number of the search form on the page, from 3. */
	$academica_search_label = sprintf( __( 'Search form %d', 'academica' ), $academica_search_forms );
}
?>
<form method="get" id="<?php echo $unique_id; ?>" class="searchform" action="<?php echo esc_url( home_url( '/' ) ); ?>" role="search" aria-label="<?php echo esc_attr( $academica_search_label ); ?>">
	<label for="<?php echo $unique_id; ?>-input" class="screen-reader-text"><?php _e( 'Search for:', 'academica' ); ?></label>
	<input id="<?php echo $unique_id; ?>-input" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search', 'academica' ); ?>" aria-label="<?php esc_attr_e( 'Search', 'academica' ); ?>" required>
	<button id="<?php echo $unique_id; ?>-submit" type="submit" aria-label="<?php esc_attr_e( 'Submit search', 'academica' ); ?>"><?php _e( 'Search', 'academica' ); ?></button>
</form>
