<?php
/**
 * Plugin Name: Featured Image
 * Plugin URI: https://mer.vin/wordpress-featured-image
 * Description: Provides you with a featured image shortcode [featured-img] and Featured Image widget. Very easy to implement.
 * Version: 2.2.1
 * Requires at least: 5.0
 * Requires PHP: 7.4
 * Author: Mervin Praison
 * Author URI: https://mer.vin/
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: featured-image
 *
 * @package Featured Image
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FEATURED_IMAGE_VERSION', '2.2.1' );

/**
 * Example for use inside the loop: <?php if ( function_exists( 'get_featured_img' ) ) { get_featured_img(); } ?>
 */

/**
 * Returns the featured image HTML for the current post ([featured-img]).
 *
 * @return string Escaped HTML markup or empty string.
 */
function getting_featured_img() {
	global $post;

	if ( ! $post || ! isset( $post->ID ) ) {
		return '';
	}

	$thumbnail_id = get_post_thumbnail_id( $post->ID );
	if ( ! $thumbnail_id ) {
		return '';
	}

	$image = wp_get_attachment_image_src( $thumbnail_id, 'single-post-thumbnail' );
	if ( ! $image || empty( $image[0] ) ) {
		return '';
	}

	$alt       = (string) get_post_meta( $thumbnail_id, '_wp_attachment_image_alt', true );
	$image_url = esc_url( $image[0] );
	$alt_text  = esc_attr( $alt );

	return sprintf(
		'<div id="featured-img-id"><img src="%s" alt="%s" /></div>',
		$image_url,
		$alt_text
	);
}
add_shortcode( 'featured-img', 'getting_featured_img' );

/**
 * Echoes the featured image HTML for the current post.
 */
function get_featured_img() {
	echo wp_kses_post( getting_featured_img() );
}

/**
 * Returns the featured image caption for the current post ([featured-img-caption]).
 *
 * @return string Escaped caption markup or empty string.
 */
function getting_featured_img_caption() {
	global $post;

	if ( ! $post || ! isset( $post->ID ) ) {
		return '';
	}

	$thumbnail_id = get_post_thumbnail_id( $post->ID );
	if ( ! $thumbnail_id ) {
		return '';
	}

	$caption = wp_get_attachment_caption( $thumbnail_id );
	if ( ! $caption ) {
		return '';
	}

	return wp_kses_post( $caption );
}
add_shortcode( 'featured-img-caption', 'getting_featured_img_caption' );

/**
 * Echoes the featured image caption for the current post.
 */
function get_featured_img_caption() {
	echo wp_kses_post( getting_featured_img_caption() );
}

/**
 * Registers the Featured Image sidebar widget.
 */
function mp_featured_register_widget() {
	wp_register_sidebar_widget(
		'mp_featuredimg_1',
		__( 'Featured Image', 'featured-image' ),
		'get_featured_img',
		array(
			'description' => __( 'Displays featured image on each individual post/page.', 'featured-image' ),
		)
	);
}
add_action( 'widgets_init', 'mp_featured_register_widget' );
