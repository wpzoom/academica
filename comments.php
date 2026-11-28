<?php
/**
 * @package Academica
 */

if ( post_password_required() )
	return;
?>

<div id="comments">

	<?php if ( have_comments() ) : ?>

		<hr />
		<h2><?php comments_number( __( 'Leave a comment', 'academica' ) ); ?></h2>

		<ol class="commentlist">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'avatar_size' => 48,
					'short_ping'  => true,
				)
			);
			?>
		</ol>

		<?php if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) : // are there comments to navigate through ?>
		<nav id="comment-nav-below" class="navigation" aria-labelledby="comment-nav-below-heading">
			<h2 id="comment-nav-below-heading" class="assistive-text"><?php _e( 'Comment navigation', 'academica' ); ?></h2>
			<span class="nav-previous"><?php previous_comments_link( __( '&larr; Older Comments', 'academica' ) ); ?></span>
			<span class="nav-next"><?php next_comments_link( __( 'Newer Comments &rarr;', 'academica' ) ); ?></span>
		</nav>
		<?php endif; // check for comment navigation

	endif;

	// If comments are closed and there are comments, let's leave a little note, shall we?
	if ( ! comments_open() && '0' != get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>

		<p class="nocomments"><?php _e( 'Comments are closed.', 'academica' ); ?></p>

	<?php
	endif;

	comment_form(); ?>

</div><!-- #comments -->