<?php
/**
 * @package Academica
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<?php if ( is_singular() && pings_open( get_queried_object() ) ) : ?>
	<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>" />
	<?php endif; ?>

	<?php wp_head(); ?>

</head>

<body <?php body_class(); ?>>

    <?php
    wp_body_open();
    ?>

    <!-- Skip links for accessibility -->
    <a class="skip-link screen-reader-text" href="#main"><?php _e( 'Skip to main content', 'academica' ); ?></a>

	<?php
	/**
	 * Fires after the skip link, before the site header.
	 *
	 * For a top bar or an alert banner. Output stays outside the <header>
	 * landmark, so give it its own landmark or region with a label.
	 *
	 * @since 3.1.0
	 */
	do_action( 'academica_before_header' );

	$header_image = get_header_image();
	?>

	<header id="header" class="<?php echo esc_attr( academica_header_classes() ); ?>" <?php if ( ! empty( $header_image ) ) : ?> style="background-image: url('<?php echo esc_url( $header_image ); ?>');" <?php endif; ?>>

		<?php if ( ! empty( $header_image ) ) : ?><div class="header_overlay"><?php endif; ?>
<?php
/**
 * Fires at the start of the site header, before the branding.
 *
 * @since 3.1.0
 */
do_action( 'academica_header_inner_start' );
?>

			<div class="inner-wrap">

				<?php academica_site_branding(); ?>

			</div><!-- end .inner-wrap -->

			<div id="main-nav">

				<div class="inner-wrap">

					<?php // No menu assigned yet: academica_primary_menu_fallback() lists the pages. ?>
						<button type="button" class="menu-toggle" aria-expanded="false" aria-controls="primary-menu">
							<svg class="menu-toggle__icon" width="20" height="20" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M2 4.5h16M2 10h16M2 15.5h16" stroke="currentColor" stroke-width="2" fill="none"/></svg>
							<span class="menu-toggle__label"><?php esc_html_e( 'Menu', 'academica' ); ?></span>
						</button>

						<nav id="site-navigation" class="main-navbar" aria-label="<?php esc_attr_e( 'Primary Navigation', 'academica' ); ?>">
							<?php
							/**
							 * Filters the arguments for the primary menu.
							 *
							 * For a mega menu: pass a custom 'walker'. Keep 'menu_id' so the
							 * mobile menu toggle (aria-controls="primary-menu") still works.
							 *
							 * @since 3.1.0
							 *
							 * @param array $args wp_nav_menu() arguments.
							 */
							wp_nav_menu(
								apply_filters(
									'academica_primary_menu_args',
									array(
										'theme_location' => 'primary',
										'container'      => false,
										'menu_id'        => 'primary-menu',
										'menu_class'     => 'nav navbar-nav primary-menu',
										'fallback_cb'    => 'academica_primary_menu_fallback',
									)
								)
							);
							?>
						</nav><!-- #site-navigation -->

					<?php if ( academica_show_header_search() || is_customize_preview() ) : // In the Customizer it stays in the page, hidden, so the option previews live. ?>
					<div id="search"<?php echo academica_show_header_search() ? '' : ' hidden'; ?>>
						<?php get_search_form(); ?>
					</div><!-- end #search -->
					<?php endif; ?>

				</div><!-- end .inner-wrap -->

			</div><!-- end #main-nav -->
<?php
/**
 * Fires at the end of the site header, after the navigation.
 *
 * @since 3.1.0
 */
do_action( 'academica_header_inner_end' );
?>

		<?php if ( ! empty( $header_image ) ) : ?></div><!-- end .header_overlay --><?php endif; ?>

	</header><!-- end #header -->
<?php
/**
 * Fires after the site header, before the page wrapper.
 *
 * @since 3.1.0
 */
do_action( 'academica_after_header' );
?>

	<div id="wrap">
		
		<main id="main" class="site-main" role="main"><?php
/**
 * Fires at the start of the main content area, inside <main>.
 *
 * For a hero or slideshow (check is_front_page() in the callback). It sits
 * inside the main landmark, so the skip link leads to it.
 *
 * @since 3.1.0
 */
do_action( 'academica_before_content' );
?>