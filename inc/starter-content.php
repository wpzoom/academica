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
			$p( __( 'We are a friendly, close-knit college where every student is known by name. Our lecturers combine expert teaching with real support, so that every learner can build the skills and confidence for their career.', 'academica' ) ),
			$h( __( 'Our values', 'academica' ) ),
			"<!-- wp:list -->\n<ul class=\"wp-block-list\"><!-- wp:list-item -->\n<li>" . __( 'Curiosity: we ask questions and enjoy finding things out.', 'academica' ) . "</li>\n<!-- /wp:list-item -->\n\n<!-- wp:list-item -->\n<li>" . __( 'Respect: we look after each other and our community.', 'academica' ) . "</li>\n<!-- /wp:list-item -->\n\n<!-- wp:list-item -->\n<li>" . __( 'Ambition: we aim high and help each other get there.', 'academica' ) . "</li>\n<!-- /wp:list-item --></ul>\n<!-- /wp:list -->",
			academica_pattern_markup( 'key-figures' ),
		)
	);

	$admissions = implode(
		"\n\n",
		array(
			$p( __( 'We welcome applications all year round. Most programmes start in September, and many part-time and evening courses also start in January.', 'academica' ) ),
			$h( __( 'How to apply', 'academica' ) ),
			"<!-- wp:list {\"ordered\":true} -->\n<ol class=\"wp-block-list\"><!-- wp:list-item -->\n<li>" . __( 'Come to an open day or book a campus tour.', 'academica' ) . "</li>\n<!-- /wp:list-item -->\n\n<!-- wp:list-item -->\n<li>" . __( 'Complete the application form.', 'academica' ) . "</li>\n<!-- /wp:list-item -->\n\n<!-- wp:list-item -->\n<li>" . __( 'Talk to the admissions team about your options.', 'academica' ) . "</li>\n<!-- /wp:list-item --></ol>\n<!-- /wp:list -->",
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
					__( 'Our engineering students took first place out of 24 colleges with their autonomous recycling sorter. They now go through to the national finals in the spring.', 'academica' )
				),
				'news-geography' => $news_post(
					_x( 'Geography Students Return From Coastal Field Trip', 'Theme starter content', 'academica' ),
					__( 'Forty first-year students spent three days on the coast measuring erosion and interviewing local businesses about tourism. Their findings go on display in the library next week.', 'academica' )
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
				// Footer column 3: contact details, like the default widgets (column 4 already
				// has the opening hours, so they'd show twice).
				'sidebar-3' => array(
					'academica_contact' => array(
						'text',
						array(
							'title' => _x( 'Contact us', 'Theme starter content', 'academica' ),
							'text'  => '<p>' . __( '1 College Road, Northfield, NF1 2AB', 'academica' ) . '</p>'
								. '<p>' . __( 'Phone:', 'academica' ) . ' <a href="tel:01234567890">01234 567 890</a></p>'
								. '<p>' . __( 'Email:', 'academica' ) . ' <a href="mailto:info@example.org">info@example.org</a></p>',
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
			),
		)
	);
}
add_action( 'after_setup_theme', 'academica_starter_content_setup', 20 );
