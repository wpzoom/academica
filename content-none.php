<?php
/**
 * Template part shown when a query has no posts.
 *
 * @package Academica
 */

$academica_is_fresh_site = ( is_home() && ! is_paged() && current_user_can( 'publish_posts' ) && ! wp_count_posts( 'post' )->publish );
?>

<section class="no-results not-found<?php echo $academica_is_fresh_site ? ' no-results--welcome' : ''; ?>">

	<?php if ( $academica_is_fresh_site ) : ?>

		<p class="no-results__eyebrow"><?php esc_html_e( 'Welcome to Academica', 'academica' ); ?></p>
		<?php $academica_has_kit = current_user_can( 'manage_options' ) && function_exists( 'academica_school_kit_admin_page' ); ?>
		<h1 class="no-results__title"><?php esc_html_e( 'Your website starts here', 'academica' ); ?></h1>
		<p class="no-results__text">
			<?php
			if ( $academica_has_kit ) {
				esc_html_e( 'There is nothing published yet. Build a ready-made site for your school, college or organisation in one click, with a home page, events calendar and people directory, or start by writing your first post.', 'academica' );
			} else {
				esc_html_e( 'There is nothing published yet. Import the demo content to start from a ready-made site for your school, college or organisation, or start by writing your first post.', 'academica' );
			}
			?>
		</p>

		<p class="no-results__actions">
			<?php if ( $academica_has_kit ) : ?>
				<a class="academica-button" href="<?php echo esc_url( function_exists( 'academica_school_kit_setup_url' ) ? academica_school_kit_setup_url() : admin_url( 'admin.php?page=academica-setup' ) ); ?>"><?php esc_html_e( 'Build my site', 'academica' ); ?></a>
			<?php elseif ( current_user_can( 'edit_theme_options' ) ) : ?>
				<a class="academica-button" href="<?php echo esc_url( admin_url( 'admin.php?page=academica-demo' ) ); ?>"><?php esc_html_e( 'Import demo content', 'academica' ); ?></a>
			<?php endif; ?>
			<a class="academica-button academica-button--ghost" href="<?php echo esc_url( admin_url( 'post-new.php' ) ); ?>"><?php esc_html_e( 'Write your first post', 'academica' ); ?></a>
		</p>

		<p class="no-results__note"><?php esc_html_e( 'Only logged-in editors see this message. Visitors see a simple "nothing here yet" notice.', 'academica' ); ?></p>

	<?php else : ?>

		<?php $academica_heading = is_search() ? 'h2' : 'h1'; // The search page already has "Search results" as its h1. ?>
		<<?php echo $academica_heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed value. ?> class="no-results__title">
			<?php
			if ( is_search() ) {
				esc_html_e( 'Nothing matched your search', 'academica' );
			} elseif ( is_home() ) {
				esc_html_e( 'Nothing here yet', 'academica' );
			} else {
				esc_html_e( 'Nothing found', 'academica' );
			}
			?>
		</<?php echo $academica_heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<p class="no-results__text">
			<?php
			if ( is_search() ) {
				esc_html_e( 'Improve your results by:', 'academica' );
			} elseif ( is_home() ) {
				esc_html_e( 'New posts will appear here soon. In the meantime, try searching the site.', 'academica' );
			} else {
				esc_html_e( 'It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'academica' );
			}
			?>
		</p>
		<?php if ( is_search() ) : // The search box is already at the top of the page. ?>
			<ul class="no-results__tips">
				<li><?php esc_html_e( 'checking your spelling', 'academica' ); ?></li>
				<li><?php esc_html_e( 'using fewer or more general words', 'academica' ); ?></li>
				<li><?php esc_html_e( 'searching for something less specific', 'academica' ); ?></li>
			</ul>
		<?php else : ?>
			<?php get_search_form(); ?>
		<?php endif; ?>

	<?php endif; ?>

</section><!-- .no-results -->
