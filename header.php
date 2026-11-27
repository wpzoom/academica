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

	<?php $header_image = get_header_image(); ?>

	<div id="header" class="clearfix" <?php if ( ! empty( $header_image ) ) : ?> style="background-image: url('<?php echo esc_url( $header_image ); ?>');" <?php endif; ?>>

		<?php if ( ! empty( $header_image ) ) : ?><div class="header_overlay"><?php endif; ?>

			<div class="inner-wrap">

				<div id="logo" class="<?php academica_logo_position(); ?>">
					<?php if ( ! academica_has_logo() ) : ?> 
						<?php if ( is_front_page() && is_home() ) : ?>
						<h1 id="site-title"> 
						<?php else : ?>
						<div id="site-title">
						<?php endif; ?>
					<?php else: ?>
					<div class="site-logo">
					<?php endif; ?>

						<a href="<?php echo esc_url( home_url() ); ?>" title="<?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?> - <?php bloginfo( 'description' ); ?>" rel="home">

							<?php
							if ( ! academica_has_logo() ) :
								bloginfo( 'name' );
							else:
								academica_logo();
							endif;
							?>

						</a>

					<?php if ( ! academica_has_logo() ) : ?> 
						<?php if ( is_front_page() && is_home() ) : ?>
						</h1> 
						<?php else : ?>
						</div>
						<?php endif; ?>
					<?php else: ?>
					</div>
					<?php endif; ?>

					<p id="site-description"><?php bloginfo( 'description' ); ?></p>
				</div><!-- end #logo -->

			</div><!-- end .inner-wrap -->

			<div id="main-nav">

				<div class="inner-wrap">

					<?php if ( has_nav_menu( 'primary' ) ) : ?>
						<button type="button" class="menu-toggle" aria-expanded="false" aria-controls="primary-menu">
							<svg class="menu-toggle__icon" width="20" height="20" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path d="M2 4.5h16M2 10h16M2 15.5h16" stroke="currentColor" stroke-width="2" fill="none"/></svg>
							<span class="menu-toggle__label"><?php esc_html_e( 'Menu', 'academica' ); ?></span>
						</button>

						<nav id="site-navigation" class="main-navbar" aria-label="<?php esc_attr_e( 'Primary Navigation', 'academica' ); ?>">
							<?php
							wp_nav_menu(
								array(
									'theme_location' => 'primary',
									'container'      => false,
									'menu_id'        => 'primary-menu',
									'menu_class'     => 'nav navbar-nav primary-menu',
								)
							);
							?>
						</nav><!-- #site-navigation -->
					<?php endif; ?>

					<div id="search">
						<?php get_search_form(); ?>
					</div><!-- end #search -->

				</div><!-- end .inner-wrap -->

			</div><!-- end #main-nav -->

		<?php if ( ! empty( $header_image ) ) : ?></div><!-- end .header_overlay --><?php endif; ?>

	</div><!-- end #header -->

	<div id="wrap">
		
		<main id="main" class="site-main" role="main">