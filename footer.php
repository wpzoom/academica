<?php
/**
 * @package Academica
 */

/**
 * Fires at the end of the main content area, inside <main>.
 *
 * @since 3.1.0
 */
do_action( 'academica_after_content' );
?>
		</main><!-- end #main -->
		</div><!-- end #wrap -->
<?php
/**
 * Fires after the page wrapper, before the site footer.
 *
 * For a call-to-action band. Output stays outside the footer landmark.
 *
 * @since 3.1.0
 */
do_action( 'academica_before_footer' );
?>

		<footer id="footer" class="site-footer" role="contentinfo">

			<?php
			// Four widget columns (Appearance > Widgets > Footer: Column 1-4).
			// Sites from older theme versions show the site title and Quick links while columns 1 and 2 are empty.
			$academica_footer_fallback = (bool) get_theme_mod( 'academica_footer_fallback', false );

			/**
			 * Filters the widget areas shown as footer columns 3 onwards.
			 *
			 * Columns 1 (footer-brand) and 2 (footer-2) are fixed because they have
			 * fallbacks. Remove an ID for fewer columns, or add the ID of a widget area
			 * you registered for more. Columns share the row with flexbox.
			 *
			 * @since 3.1.0
			 *
			 * @param string[] $areas Widget area IDs, in order. Default 'sidebar-3', 'footer-4'.
			 */
			$academica_footer_areas   = (array) apply_filters( 'academica_footer_columns', array( 'sidebar-3', 'footer-4' ) );
			$academica_footer_columns = $academica_footer_fallback || is_active_sidebar( 'footer-brand' ) || is_active_sidebar( 'footer-2' );
			foreach ( $academica_footer_areas as $academica_footer_area ) {
				$academica_footer_columns = $academica_footer_columns || is_active_sidebar( $academica_footer_area );
			}
			?>
			<?php if ( $academica_footer_columns ) : // No widgets anywhere: only the copyright bar. ?>
			<div class="inner-wrap site-footer__inner">

				<?php if ( is_active_sidebar( 'footer-brand' ) || $academica_footer_fallback ) : ?>
				<div class="site-footer__col site-footer__brand">
					<?php if ( is_active_sidebar( 'footer-brand' ) ) : ?>
						<?php dynamic_sidebar( 'footer-brand' ); ?>
					<?php else : ?>
						<?php echo academica_widget_area_shortcut( 'footer-brand' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the function. ?>
						<p class="site-footer__name"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
						<?php if ( get_bloginfo( 'description' ) ) : ?>
							<p class="site-footer__tagline"><?php bloginfo( 'description' ); ?></p>
						<?php endif; ?>
					<?php endif; ?>
				</div><!-- .site-footer__brand -->
				<?php endif; ?>

				<?php if ( is_active_sidebar( 'footer-2' ) || $academica_footer_fallback ) : ?>
				<div class="site-footer__col site-footer__col--2">
					<?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
						<?php dynamic_sidebar( 'footer-2' ); ?>
					<?php else : ?>
						<?php echo academica_widget_area_shortcut( 'footer-2' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the function. ?>
						<nav class="site-footer__links" aria-label="<?php esc_attr_e( 'Quick links', 'academica' ); ?>">
							<h2 class="site-footer__heading"><?php esc_html_e( 'Quick links', 'academica' ); ?></h2>
							<ul class="site-footer__list">
								<?php
								wp_list_pages(
									array(
										'title_li'    => '',
										'depth'       => 1,
										'number'      => 8,
										'sort_column' => 'menu_order, post_title',
									)
								);
								?>
							</ul>
						</nav>
					<?php endif; ?>
				</div><!-- .site-footer__col--2 -->
				<?php endif; ?>

				<?php foreach ( $academica_footer_areas as $academica_footer_area ) : ?>
					<?php if ( is_active_sidebar( $academica_footer_area ) ) : ?>
						<div class="site-footer__col">
							<?php dynamic_sidebar( $academica_footer_area ); ?>
						</div>
					<?php endif; ?>
				<?php endforeach; ?>

			</div><!-- .site-footer__inner -->
			<?php endif; ?>

			<div class="site-footer__bottom">
				<div class="inner-wrap site-footer__bottom-inner">
					<div class="site-footer__legal">
						<p class="copy site-footer__copy"><?php echo academica_footer_copyright(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped with wp_kses_post(). ?></p>
						<?php
						wp_nav_menu(
							array(
								'theme_location'       => 'footer',
								'container'            => 'nav',
								'container_class'      => 'site-footer__menu',
								'container_aria_label' => __( 'Legal and site information', 'academica' ),
								'menu_class'           => 'site-footer__menu-list',
								'depth'                => 1,
								'fallback_cb'          => 'academica_footer_menu_fallback',
							)
						);
						?>
					</div>
					<p class="site-footer__credit"><?php academica_the_footer_text( 'two' ); ?></p>
				</div>
			</div><!-- .site-footer__bottom -->

		</footer><!-- end #footer -->

		<?php
		/**
		 * Fires after the site footer, before wp_footer().
		 *
		 * @since 3.1.0
		 */
		do_action( 'academica_after_footer' );

		wp_footer();
		?>
	</body>
</html>
