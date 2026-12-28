<?php
/**
 * The job title under the author's name on a single post.
 *
 * @package oaf-wp-blocktheme
 */

use PHPUnit\Framework\TestCase;

final class BylineJobTitleTest extends TestCase {

	/**
	 * Fixture post and user IDs.
	 *
	 * @var array<string,array{post:int,user:int}>
	 */
	private static array $authors = array();

	/**
	 * Fixture People entry IDs.
	 *
	 * @var int[]
	 */
	private static array $people = array();

	// Created once: the theme caches the People name lookup for the whole process.
	public static function setUpBeforeClass(): void {
		self::make_author( 'matched', 'Alex Example', 'publish', 'Developer & Designer' );
		self::make_author( 'no_title', 'Blair Example', 'publish', '' );
		self::make_author( 'unpublished', 'Casey Example', 'draft', 'Volunteer' );
		self::make_author( 'no_person', 'Devon Example', null, '' );
	}

	public static function tearDownAfterClass(): void {
		require_once ABSPATH . 'wp-admin/includes/user.php';
		foreach ( self::$authors as $author ) {
			wp_delete_post( $author['post'], true );
			wp_delete_user( $author['user'] );
		}
		foreach ( self::$people as $id ) {
			wp_delete_post( $id, true );
		}
	}

	private static function make_author( string $key, string $name, ?string $person_status, string $title ): void {
		$user = wp_insert_user(
			array(
				'user_login'   => 'byline_' . $key,
				'user_pass'    => wp_generate_password(),
				'display_name' => $name,
			)
		);
		$post = wp_insert_post(
			array(
				'post_title'   => 'Example post',
				'post_content' => 'Body',
				'post_status'  => 'publish',
				'post_author'  => $user,
			)
		);

		self::$authors[ $key ] = array(
			'post' => $post,
			'user' => $user,
		);

		if ( null !== $person_status ) {
			$person = wp_insert_post(
				array(
					'post_type'   => 'oaf_person',
					// Lower case, so matching has to ignore capitals.
					'post_title'  => strtolower( $name ),
					'post_status' => $person_status,
				)
			);
			update_post_meta( $person, '_oaf_role', $title );
			self::$people[] = $person;
		}
	}

	private function render_byline( string $key, string $class_name = 'oaf-byline' ): string {
		$blocks = parse_blocks( '<!-- wp:post-author {"showAvatar":true,"byline":"","className":"' . $class_name . '"} /-->' );
		$block  = new WP_Block(
			$blocks[0],
			array(
				'postId'   => self::$authors[ $key ]['post'],
				'postType' => 'post',
			)
		);

		return $block->render();
	}

	public function test_job_title_follows_the_name(): void {
		$this->assertMatchesRegularExpression(
			'#Alex Example</p><p class="oaf-byline__role">Developer &amp; Designer</p></div>#',
			$this->render_byline( 'matched' )
		);
	}

	public function test_job_title_shows_when_the_block_has_other_classes(): void {
		$this->assertStringContainsString( 'oaf-byline__role', $this->render_byline( 'matched', 'oaf-byline extra' ) );
	}

	public function test_no_title_line_without_a_job_title(): void {
		foreach ( array( 'no_title', 'unpublished', 'no_person' ) as $key ) {
			$html = $this->render_byline( $key );
			$this->assertStringContainsString( 'Example</p>', $html, $key );
			$this->assertStringNotContainsString( 'oaf-byline__role', $html, $key );
		}
	}

	public function test_other_author_blocks_are_untouched(): void {
		$html = $this->render_byline( 'matched', 'plain' );
		$this->assertStringContainsString( 'Alex Example</p>', $html );
		$this->assertStringNotContainsString( 'oaf-byline__role', $html );
	}
}
