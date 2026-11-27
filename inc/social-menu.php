<?php
/**
 * Social Links menu: shows menu items as icons in the footer.
 *
 * Icons come from WordPress core (the Social Icons block), so no brand logos
 * are bundled with the theme. The service is detected from each link's URL.
 *
 * @package Academica
 */

/**
 * Guess the social service from a URL.
 *
 * @param string $url Link URL.
 * @return string Core social-link service key, or "chain" for an unknown site.
 */
function academica_social_service_from_url( $url ) {
	if ( 0 === strpos( $url, 'mailto:' ) ) {
		return 'mail';
	}

	$host = strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) );
	$host = preg_replace( '/^(www|m|mobile)\./', '', $host );

	$map = array(
		'facebook.com'   => 'facebook',
		'fb.com'         => 'facebook',
		'x.com'          => 'x',
		'twitter.com'    => 'x',
		'instagram.com'  => 'instagram',
		'linkedin.com'   => 'linkedin',
		'youtube.com'    => 'youtube',
		'youtu.be'       => 'youtube',
		'tiktok.com'     => 'tiktok',
		'threads.net'    => 'threads',
		'threads.com'    => 'threads',
		'bsky.app'       => 'bluesky',
		'whatsapp.com'   => 'whatsapp',
		'wa.me'          => 'whatsapp',
		'pinterest.com'  => 'pinterest',
		'vimeo.com'      => 'vimeo',
		'flickr.com'     => 'flickr',
		'github.com'     => 'github',
		'medium.com'     => 'medium',
		'reddit.com'     => 'reddit',
		'snapchat.com'   => 'snapchat',
		'spotify.com'    => 'spotify',
		'soundcloud.com' => 'soundcloud',
		't.me'           => 'telegram',
		'telegram.org'   => 'telegram',
		'twitch.tv'      => 'twitch',
		'tumblr.com'     => 'tumblr',
		'wordpress.org'  => 'wordpress',
		'wordpress.com'  => 'wordpress',
	);

	foreach ( $map as $domain => $service ) {
		if ( $host === $domain || substr( $host, -strlen( '.' . $domain ) ) === '.' . $domain ) {
			return $service;
		}
	}

	// Mastodon runs on many hosts; most profile URLs look like /@name.
	if ( preg_match( '#^https?://[^/]+/@[^/]+/?$#', $url ) ) {
		return 'mastodon';
	}

	if ( preg_match( '#/(feed|rss)/?$#', $url ) ) {
		return 'feed';
	}

	return 'chain';
}

/**
 * SVG icon for a social service, from core's Social Icons block.
 *
 * @param string $service Service key.
 * @return string SVG markup, or empty string if core helpers are unavailable.
 */
function academica_social_icon( $service ) {
	if ( ! function_exists( 'block_core_social_link_get_icon' ) ) {
		return '';
	}
	$svg = block_core_social_link_get_icon( $service );
	if ( ! $svg ) {
		$svg = block_core_social_link_get_icon( 'chain' );
	}
	// Decorative: the link text (screen-reader only) names the destination.
	if ( false === strpos( $svg, 'aria-hidden' ) ) {
		$svg = str_replace( '<svg ', '<svg aria-hidden="true" focusable="false" ', $svg );
	}
	return $svg;
}

/**
 * Add the icon to each Social Links menu item.
 *
 * @param string   $item_output Item HTML.
 * @param WP_Post  $item        Menu item.
 * @param int      $depth       Depth.
 * @param stdClass $args        wp_nav_menu() arguments.
 * @return string
 */
function academica_social_menu_item_icon( $item_output, $item, $depth, $args ) {
	if ( empty( $args->theme_location ) || 'social' !== $args->theme_location ) {
		return $item_output;
	}
	$icon = academica_social_icon( academica_social_service_from_url( $item->url ) );
	return str_replace( $args->link_after . '</a>', $args->link_after . $icon . '</a>', $item_output );
}
add_filter( 'walker_nav_menu_start_el', 'academica_social_menu_item_icon', 10, 4 );

/**
 * Print the Social Links menu (nothing when no menu is assigned).
 */
function academica_social_menu() {
	if ( ! has_nav_menu( 'social' ) ) {
		return;
	}
	wp_nav_menu(
		array(
			'theme_location'  => 'social',
			'container'       => 'nav',
			'container_class' => 'social-menu',
			'container_aria_label' => __( 'Social media', 'academica' ),
			'menu_class'      => 'social-menu__list',
			'depth'           => 1,
			'link_before'     => '<span class="screen-reader-text">',
			'link_after'      => '</span>',
			'fallback_cb'     => false,
		)
	);
}
