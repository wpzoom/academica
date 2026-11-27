<?php
/**
 * @package Academica
 */
?>
		</main><!-- end #main -->
		</div><!-- end #wrap -->

		<footer id="footer" class="site-footer" role="contentinfo">

			<div class="inner-wrap site-footer__inner">

				<div class="site-footer__brand">
					<p class="site-footer__name"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
					<?php if ( get_bloginfo( 'description' ) ) : ?>
						<p class="site-footer__tagline"><?php bloginfo( 'description' ); ?></p>
					<?php endif; ?>
					<?php academica_social_menu(); ?>
				</div><!-- .site-footer__brand -->

				<nav class="site-footer__col site-footer__links" aria-label="<?php esc_attr_e( 'Footer Menu', 'academica' ); ?>">
					<h2 class="site-footer__heading"><?php esc_html_e( 'Quick links', 'academica' ); ?></h2>
					<?php
					if ( has_nav_menu( 'footer' ) ) {
						wp_nav_menu(
							array(
								'theme_location' => 'footer',
								'container'      => false,
								'menu_class'     => 'site-footer__list',
								'depth'          => 1,
							)
						);
					} else {
						echo '<ul class="site-footer__list">';
						wp_list_pages(
							array(
								'title_li'    => '',
								'depth'       => 1,
								'number'      => 8,
								'sort_column' => 'menu_order, post_title',
							)
						);
						echo '</ul>';
					}
					?>
				</nav><!-- .site-footer__links -->

				<?php if ( is_active_sidebar( 'sidebar-3' ) ) : ?>
					<div class="site-footer__widgets <?php echo esc_attr( academica_widgets_count_class( 'sidebar-3' ) ); ?>">
						<?php dynamic_sidebar( 'sidebar-3' ); ?>
					</div><!-- .site-footer__widgets -->
				<?php endif; ?>

			</div><!-- .site-footer__inner -->

			<div class="site-footer__bottom">
				<div class="inner-wrap site-footer__bottom-inner">
					<p class="copy">
						<?php
						echo wp_kses_post(
							apply_filters(
								'academica_footer_copyright',
								sprintf(
									/* translators: 1: current year, 2: site name. */
									__( '&copy; %1$s %2$s. All rights reserved.', 'academica' ),
									esc_html( wp_date( 'Y' ) ),
									esc_html( get_bloginfo( 'name' ) )
								)
							)
						);
						?>
					</p>
					<p class="site-footer__credit"><?php academica_the_footer_text( 'two' ); ?></p>
				</div>
			</div><!-- .site-footer__bottom -->

		</footer><!-- end #footer -->

		<?php wp_footer(); ?>
	</body>
</html>
