<?php
/**
 * Starter content: what a brand-new site shows in the Customizer before
 * anything is published (WordPress only applies it to "fresh" sites).
 *
 * The homepage is built from the theme's own block patterns, so it matches
 * the patterns users can insert later. Nothing here needs a plugin.
 *
 * @package Academica
 */

/**
 * Block markup of one of the theme's patterns (patterns/{$name}.php).
 *
 * @param string $name Pattern file name without ".php".
 * @return string
 */
function academica_pattern_markup( $name ) {
	$file = get_theme_file_path( 'patterns/' . $name . '.php' );
	if ( ! is_readable( $file ) ) {
		return '';
	}
	ob_start();
	include $file;
	return trim( ob_get_clean() );
}

/**
 * Paragraph block.
 *
 * @param string $text Paragraph text (already translated).
 * @return string
 */
function academica_starter_paragraph( $text ) {
	return "<!-- wp:paragraph -->\n<p>" . $text . "</p>\n<!-- /wp:paragraph -->";
}

/**
 * Heading block.
 *
 * @param string $text  Heading text (already translated).
 * @param int    $level Heading level.
 * @return string
 */
function academica_starter_heading( $text, $level = 2 ) {
	$attrs = 2 === $level ? '' : ' {"level":' . (int) $level . '}';
	return "<!-- wp:heading{$attrs} -->\n<h{$level} class=\"wp-block-heading\">" . $text . "</h{$level}>\n<!-- /wp:heading -->";
}

/**
 * Register the starter content.
 */
function academica_starter_content_setup() {
	// WordPress only uses starter content on a fresh site, so skip the work otherwise.
	if ( ! get_option( 'fresh_site' ) ) {
		return;
	}

	$p = 'academica_starter_paragraph';
	$h = 'academica_starter_heading';

	$home = implode(
		"\n\n",
		array(
			academica_pattern_markup( 'hero' ),
			academica_pattern_markup( 'quick-links' ),
			academica_pattern_markup( 'latest-news' ),
			academica_pattern_markup( 'key-figures' ),
			academica_pattern_markup( 'text-and-image' ),
			academica_pattern_markup( 'call-to-action' ),
		)
	);

	$about = implode(
		"\n\n",
		array(
			$p( __( 'We are a small, friendly school where every student is known by name. Our teachers combine high expectations with real care, so that every learner can find what they are good at and grow in confidence.', 'academica' ) ),
			$h( __( 'Our values', 'academica' ) ),
			"<!-- wp:list -->\n<ul class=\"wp-block-list\"><!-- wp:list-item -->\n<li>" . __( 'Curiosity: we ask questions and enjoy finding things out.', 'academica' ) . "</li>\n<!-- /wp:list-item -->\n\n<!-- wp:list-item -->\n<li>" . __( 'Kindness: we look after each other and our community.', 'academica' ) . "</li>\n<!-- /wp:list-item -->\n\n<!-- wp:list-item -->\n<li>" . __( 'Ambition: we aim high and keep trying.', 'academica' ) . "</li>\n<!-- /wp:list-item --></ul>\n<!-- /wp:list -->",
			academica_pattern_markup( 'key-figures' ),
		)
	);

	$admissions = implode(
		"\n\n",
		array(
			$p( __( 'We welcome applications all year round. Most students join us at the start of the school year, but we can often find a place during the year too.', 'academica' ) ),
			$h( __( 'How to apply', 'academica' ) ),
			"<!-- wp:list {\"ordered\":true} -->\n<ol class=\"wp-block-list\"><!-- wp:list-item -->\n<li>" . __( 'Visit us at an open morning or book a tour.', 'academica' ) . "</li>\n<!-- /wp:list-item -->\n\n<!-- wp:list-item -->\n<li>" . __( 'Complete the application form.', 'academica' ) . "</li>\n<!-- /wp:list-item -->\n\n<!-- wp:list-item -->\n<li>" . __( 'Meet the admissions team.', 'academica' ) . "</li>\n<!-- /wp:list-item --></ol>\n<!-- /wp:list -->",
			academica_pattern_markup( 'call-to-action' ),
		)
	);

	$news_post = function ( $title, $text ) use ( $p ) {
		return array(
			'post_type'    => 'post',
			'post_title'   => $title,
			'post_content' => $p( $text ),
		);
	};

	add_theme_support(
		'starter-content',
		array(
			'attachments' => array(
				'image-campus' => array(
					'post_title' => _x( 'Campus', 'Theme starter content', 'academica' ),
					'file'       => 'assets/images/hero-campus.jpg',
				),
			),

			'posts'       => array(
				'home'       => array(
					'post_type'    => 'page',
					'post_title'   => _x( 'Home', 'Theme starter content', 'academica' ),
					'post_content' => $home,
					'template'     => 'template-full-width.php',
				),
				'about'      => array(
					'post_type'    => 'page',
					'post_title'   => _x( 'About', 'Theme starter content', 'academica' ),
					'post_content' => $about,
				),
				'admissions' => array(
					'post_type'    => 'page',
					'post_title'   => _x( 'Admissions', 'Theme starter content', 'academica' ),
					'post_content' => $admissions,
				),
				'news'       => array(
					'post_type'  => 'page',
					'post_title' => _x( 'News', 'Theme starter content', 'academica' ),
				),
				'contact'    => array(
					'post_type'    => 'page',
					'post_title'   => _x( 'Contact', 'Theme starter content', 'academica' ),
					'post_content' => academica_pattern_markup( 'contact-details' ),
				),
				'news-library'  => array_merge(
					$news_post(
						_x( 'New Library and Study Centre Opens', 'Theme starter content', 'academica' ),
						__( 'The new library brings 12,000 books, quiet study booths and a maker space together under one roof, open to students from 8:00 am until 5:30 pm.', 'academica' )
					),
					array( 'thumbnail' => '{{image-campus}}' )
				),
				'news-robotics' => $news_post(
					_x( 'Robotics Team Wins Regional Championship', 'Theme starter content', 'academica' ),
					__( 'Our Year 10 robotics team took first place out of 24 schools with their autonomous recycling sorter. They now go through to the national finals in the spring.', 'academica' )
				),
				'news-geography' => $news_post(
					_x( 'Year 9 Return From Geography Field Trip', 'Theme starter content', 'academica' ),
					__( 'Ninety students spent three days on the coast measuring erosion and interviewing local businesses about tourism. Their findings go on display in the hall next week.', 'academica' )
				),
			),

			'options'     => array(
				'show_on_front'  => 'page',
				'page_on_front'  => '{{home}}',
				'page_for_posts' => '{{news}}',
			),

			'widgets'     => array(
				'sidebar-1' => array(
					'academica_pages' => array(
						'pages',
						array(
							'title' => _x( 'Start here', 'Theme starter content', 'academica' ),
						),
					),
				),
				'sidebar-3' => array(
					'academica_hours' => array(
						'text',
						array(
							'title' => _x( 'Opening hours', 'Theme starter content', 'academica' ),
							'text'  => '<p>' . __( 'Monday to Friday', 'academica' ) . '</p><p>' . __( '8:00 am to 4:30 pm during term time', 'academica' ) . '</p>',
						),
					),
				),
			),

			'nav_menus'   => array(
				'primary'      => array(
					'name'  => __( 'Main Menu', 'academica' ),
					'items' => array(
						'link_home',
						'page_about'      => array(
							'type'      => 'post_type',
							'object'    => 'page',
							'object_id' => '{{about}}',
						),
						'page_admissions' => array(
							'type'      => 'post_type',
							'object'    => 'page',
							'object_id' => '{{admissions}}',
						),
						'page_news'       => array(
							'type'      => 'post_type',
							'object'    => 'page',
							'object_id' => '{{news}}',
						),
						'page_contact'    => array(
							'type'      => 'post_type',
							'object'    => 'page',
							'object_id' => '{{contact}}',
						),
					),
				),
				'footer-links' => array(
					'name'  => __( 'Quick Links', 'academica' ),
					'items' => array(
						'page_about'      => array(
							'type'      => 'post_type',
							'object'    => 'page',
							'object_id' => '{{about}}',
						),
						'page_admissions' => array(
							'type'      => 'post_type',
							'object'    => 'page',
							'object_id' => '{{admissions}}',
						),
						'page_news'       => array(
							'type'      => 'post_type',
							'object'    => 'page',
							'object_id' => '{{news}}',
						),
						'page_contact'    => array(
							'type'      => 'post_type',
							'object'    => 'page',
							'object_id' => '{{contact}}',
						),
					),
				),
				'footer'       => array(
					'name'  => __( 'Footer Menu', 'academica' ),
					'items' => array(
						'page_about'   => array(
							'type'      => 'post_type',
							'object'    => 'page',
							'object_id' => '{{about}}',
						),
						'page_contact' => array(
							'type'      => 'post_type',
							'object'    => 'page',
							'object_id' => '{{contact}}',
						),
					),
				),
				'social'       => array(
					'name'  => __( 'Social Links', 'academica' ),
					'items' => array(
						'link_facebook',
						'link_instagram',
						'link_youtube',
						'link_linkedin',
					),
				),
			),
		)
	);
}
add_action( 'after_setup_theme', 'academica_starter_content_setup', 20 );
