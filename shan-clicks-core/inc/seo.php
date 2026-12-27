<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
function sc_other_seo() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' );
}
function sc_seo_title() {
	$t = is_singular() ? get_post_meta( get_queried_object_id(), '_sc_seo_title', true ) : '';
	return $t ? $t : ( is_singular() ? get_the_title( get_queried_object_id() ) . ' | ' . get_bloginfo( 'name' ) : '' );
}
add_filter( 'pre_get_document_title', function ( $t ) {
	return sc_other_seo() || ! is_singular() ? $t : esc_html( sc_seo_title() );
}, 20 );
add_action( 'wp_head', function () {
	if ( sc_other_seo() || ! is_singular() ) {
		return;
	}
	$id    = get_queried_object_id();
	$desc  = get_post_meta( $id, '_sc_seo_desc', true );
	$desc  = $desc ? $desc : wp_strip_all_tags( get_the_excerpt( $id ) );
	$photo = get_post_thumbnail_id( $id );
	if ( ! $photo && 'sc_gallery' === get_post_type( $id ) ) {
		$photo = current( sc_photo_ids( $id ) );
	}
	$slides = sc_get( 'hero_slides' );
	$photo  = $photo ? $photo : ( $slides ? $slides[0] : 0 );
	$img    = $photo ? wp_get_attachment_image_src( $photo, 'large' ) : false;
	$tags   = array( 'og:type' => 'website', 'og:site_name' => get_bloginfo( 'name' ), 'og:title' => sc_seo_title(), 'og:description' => $desc, 'og:url' => get_permalink( $id ) );
	if ( $img ) {
		$tags += array( 'og:image' => $img[0], 'og:image:width' => $img[1], 'og:image:height' => $img[2] );
	}
	if ( $desc ) {
		echo '<meta name="description" content="' . esc_attr( $desc ) . "\">\n";
	}
	foreach ( array_filter( $tags ) as $k => $v ) {
		echo '<meta property="' . esc_attr( $k ) . '" content="' . esc_attr( $v ) . "\">\n";
	}
	echo "<meta name=\"twitter:card\" content=\"summary_large_image\">\n";
	if ( is_front_page() ) {
		$ld = array(
			'@context'  => 'https://schema.org',
			'@type'     => 'LocalBusiness',
			'@id'       => home_url( '/#business' ),
			'name'      => get_bloginfo( 'name' ),
			'url'       => home_url( '/' ),
			'telephone' => array( sc_get( 'phone1' ), sc_get( 'phone2' ) ),
			'email'     => sc_get( 'email' ),
			'address'   => array( '@type' => 'PostalAddress', 'streetAddress' => 'No. 27 Sivapuri', 'addressLocality' => 'Trincomalee', 'addressCountry' => 'LK' ),
			'hasMap'    => sc_get( 'map_link' ),
			'image'     => $img ? $img[0] : null,
			'sameAs'    => array_values( array_filter( array( sc_get( 'facebook' ), sc_get( 'instagram' ), sc_get( 'youtube' ), sc_get( 'tiktok' ) ) ) ),
		);
		if ( sc_get( 'address' ) !== sc_defaults()['address'] ) {
			$ld['address'] = sc_get( 'address' );
		}
		echo '<script type="application/ld+json">' . wp_json_encode( array_filter( $ld ), JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
	}
}, 5 );
/* Only real pages belong in the sitemap. */
add_filter( 'wp_sitemaps_add_provider', function ( $p, $name ) {
	return 'users' === $name || 'taxonomies' === $name ? false : $p;
}, 10, 2 );
add_filter( 'wp_sitemaps_post_types', function ( $t ) {
	unset( $t['post'], $t['attachment'] );
	return $t;
} );
