<?php
/**
 * Show the author's job title under their name in the post byline.
 *
 * The job title is the Role on the author's People entry, matched by display
 * name in the same way as their photo (see avatars.php).
 *
 * @package oaf-wp-blocktheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'oaf_byline_job_title' ) ) {
	/**
	 * Add the job title to the core post-author block when it is the byline.
	 *
	 * @param string   $html     Rendered block.
	 * @param array    $block    Parsed block.
	 * @param WP_Block $instance Block instance, for the post it is rendering.
	 * @return string
	 */
	function oaf_byline_job_title( $html, $block, $instance ) {
		$classes = explode( ' ', $block['attrs']['className'] ?? '' );
		if ( ! in_array( 'oaf-byline', $classes, true ) || empty( $instance->context['postId'] ) ) {
			return $html;
		}

		$author_id = (int) get_post_field( 'post_author', $instance->context['postId'] );
		$person_id = oaf_find_person_id_by_name( (string) get_the_author_meta( 'display_name', $author_id ) );
		$job_title = $person_id ? (string) get_post_meta( $person_id, '_oaf_role', true ) : '';

		if ( '' === $job_title ) {
			return $html;
		}

		// A callback, so "$" or "\" in a job title is not read as a backreference.
		return preg_replace_callback(
			'#<p class="wp-block-post-author__name">.*?</p>#s',
			static function ( $name ) use ( $job_title ) {
				return $name[0] . '<p class="oaf-byline__role">' . esc_html( $job_title ) . '</p>';
			},
			$html,
			1
		);
	}
}
add_filter( 'render_block_core/post-author', 'oaf_byline_job_title', 10, 3 );
