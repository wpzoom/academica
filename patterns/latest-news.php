<?php
/**
 * Title: Latest news
 * Slug: academica/latest-news
 * Categories: academica, posts
 * Keywords: news, posts, blog, latest
 * Description: A section heading, the three latest posts with date and excerpt, and a link to all news.
 * Viewport Width: 1200
 *
 * @package Academica
 */

$academica_news_url = get_option( 'page_for_posts' ) ? get_permalink( (int) get_option( 'page_for_posts' ) ) : home_url( '/' );
?>
<!-- wp:group {"className":"ask-latest-news-section"} -->
<div class="wp-block-group ask-latest-news-section"><!-- wp:heading {"className":"ask-section-title"} -->
<h2 class="wp-block-heading ask-section-title"><?php esc_html_e( 'Latest news', 'academica' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:latest-posts {"postsToShow":3,"displayPostContent":true,"excerptLength":24,"displayPostDate":true,"className":"ask-latest-news"} /-->

<!-- wp:paragraph {"className":"ask-view-all"} -->
<p class="ask-view-all"><a href="<?php echo esc_url( $academica_news_url ); ?>"><?php esc_html_e( 'All news', 'academica' ); ?> →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
