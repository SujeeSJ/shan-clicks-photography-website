<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function sc_register_types() {
	register_post_type( 'sc_gallery', array(
		'labels'        => array( 'name' => 'Portfolio galleries', 'singular_name' => 'Gallery', 'menu_name' => 'Portfolio', 'add_new' => 'Add gallery', 'add_new_item' => 'Add a gallery', 'edit_item' => 'Edit gallery', 'all_items' => 'All galleries' ),
		'public'        => true,
		'menu_icon'     => 'dashicons-format-gallery',
		'menu_position' => 4,
		'supports'      => array( 'title', 'excerpt', 'thumbnail', 'page-attributes' ),
		'rewrite'       => array( 'slug' => 'portfolio', 'with_front' => false ),
	) );
	register_post_type( 'sc_service', array(
		'labels'             => array( 'name' => 'Services', 'singular_name' => 'Service', 'add_new' => 'Add service', 'add_new_item' => 'Add a service', 'edit_item' => 'Edit service' ),
		'public'             => false,
		'show_ui'            => true,
		'menu_icon'          => 'dashicons-heart',
		'menu_position'      => 5,
		'supports'           => array( 'title', 'excerpt', 'thumbnail', 'page-attributes' ),
	) );
	register_post_type( 'sc_enquiry', array(
		'labels'          => array( 'name' => 'Enquiries', 'singular_name' => 'Enquiry', 'edit_item' => 'Enquiry' ),
		'public'          => false,
		'show_ui'         => true,
		'menu_icon'       => 'dashicons-email-alt',
		'menu_position'   => 6,
		'supports'        => array( 'title' ),
		'capability_type' => 'page',
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'    => true,
	) );
}
add_action( 'init', 'sc_register_types' );

function sc_galleries() {
	static $g = null;
	return null === $g ? $g = get_posts( array( 'post_type' => 'sc_gallery', 'numberposts' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC' ) ) : $g;
}
function sc_services( $home = false ) {
	static $s = null;
	if ( null === $s ) {
		$s = get_posts( array( 'post_type' => 'sc_service', 'numberposts' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC' ) );
	}
	return $home ? array_values( array_filter( $s, function ( $p ) {
		return get_post_meta( $p->ID, '_sc_home', true );
	} ) ) : $s;
}
function sc_photo_ids( $gallery_id ) {
	return array_values( array_filter( array_map( 'absint', explode( ',', (string) get_post_meta( $gallery_id, '_sc_ids', true ) ) ), 'wp_attachment_is_image' ) );
}

function sc_icon_choices() {
	return array( 'rings' => 'Rings', 'cake' => 'Cake', 'lotus' => 'Lotus', 'cradle' => 'Cradle', 'leaf' => 'Leaf', 'camera' => 'Camera', 'heart' => 'Heart', 'glass' => 'Celebration', 'baby' => 'Baby' );
}

add_action( 'add_meta_boxes', function () {
	add_meta_box( 'sc_photos', 'Photos in this gallery', function ( $post ) {
		wp_nonce_field( 'sc_meta', 'sc_meta_nonce' );
		sc_picker( 'sc_ids', sc_photo_ids( $post->ID ) );
	}, 'sc_gallery', 'normal', 'high' );
	add_meta_box( 'sc_service', 'Service details', function ( $post ) {
		wp_nonce_field( 'sc_meta', 'sc_meta_nonce' );
		echo '<p><label>Icon <select name="sc_icon">';
		foreach ( sc_icon_choices() as $k => $l ) {
			echo '<option value="' . esc_attr( $k ) . '" ' . selected( get_post_meta( $post->ID, '_sc_icon', true ), $k, false ) . '>' . esc_html( $l ) . '</option>';
		}
		echo '</select></label></p><p><label>Links to gallery <select name="sc_link"><option value="">None</option>';
		foreach ( sc_galleries() as $g ) {
			echo '<option value="' . (int) $g->ID . '" ' . selected( (int) get_post_meta( $post->ID, '_sc_link', true ), $g->ID, false ) . '>' . esc_html( $g->post_title ) . '</option>';
		}
		echo '</select></label></p><p><label><input type="checkbox" name="sc_home" value="1" ' . checked( get_post_meta( $post->ID, '_sc_home', true ), '1', false ) . '> Show on the home page</label></p><p class="description">Set the photo with "Set featured image" on the right.</p>';
	}, 'sc_service', 'normal', 'high' );
	add_meta_box( 'sc_seo', 'Google search result', function ( $post ) {
		wp_nonce_field( 'sc_meta', 'sc_meta_nonce' );
		echo '<p><label>Title<br><input type="text" class="widefat" name="sc_seo_title" maxlength="70" value="' . esc_attr( get_post_meta( $post->ID, '_sc_seo_title', true ) ) . '"></label></p><p><label>Description<br><textarea class="widefat" rows="3" name="sc_seo_desc" maxlength="170">' . esc_textarea( get_post_meta( $post->ID, '_sc_seo_desc', true ) ) . '</textarea></label></p>';
	}, array( 'page', 'sc_gallery' ), 'normal' );
	add_meta_box( 'sc_enquiry', 'Details', function ( $post ) {
		echo '<table class="widefat striped">';
		foreach ( sc_enquiry_fields() as $k => $l ) {
			$v = get_post_meta( $post->ID, '_sc_' . $k, true );
			if ( '' !== $v ) {
				echo '<tr><th style="width:160px">' . esc_html( $l ) . '</th><td>' . nl2br( esc_html( $v ) ) . '</td></tr>';
			}
		}
		$phone = preg_replace( '/^0/', '94', sc_digits( get_post_meta( $post->ID, '_sc_phone', true ) ) );
		echo '<tr><th>Email sent</th><td>' . ( get_post_meta( $post->ID, '_sc_mailed', true ) ? 'Yes' : 'No. Check Email delivery in Website settings.' ) . '</td></tr></table><p><a class="button button-primary" target="_blank" rel="noopener" href="' . esc_url( 'https://wa.me/' . $phone ) . '">Reply on WhatsApp</a></p>';
	}, 'sc_enquiry', 'normal', 'high' );
} );

add_action( 'save_post', function ( $id ) {
	if ( ! isset( $_POST['sc_meta_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['sc_meta_nonce'] ), 'sc_meta' ) || ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $id ) || ! current_user_can( 'edit_post', $id ) ) {
		return;
	}
	if ( isset( $_POST['sc_ids'] ) ) {
		update_post_meta( $id, '_sc_ids', implode( ',', array_filter( array_map( 'absint', explode( ',', sanitize_text_field( wp_unslash( $_POST['sc_ids'] ) ) ) ) ) ) );
	}
	if ( isset( $_POST['sc_icon'] ) ) {
		$icon = sanitize_key( $_POST['sc_icon'] );
		update_post_meta( $id, '_sc_icon', array_key_exists( $icon, sc_icon_choices() ) ? $icon : 'camera' );
		update_post_meta( $id, '_sc_link', isset( $_POST['sc_link'] ) ? absint( $_POST['sc_link'] ) : 0 );
		update_post_meta( $id, '_sc_home', empty( $_POST['sc_home'] ) ? '' : '1' );
	}
	if ( isset( $_POST['sc_seo_title'] ) ) {
		update_post_meta( $id, '_sc_seo_title', sanitize_text_field( wp_unslash( $_POST['sc_seo_title'] ) ) );
		update_post_meta( $id, '_sc_seo_desc', isset( $_POST['sc_seo_desc'] ) ? sanitize_textarea_field( wp_unslash( $_POST['sc_seo_desc'] ) ) : '' );
	}
} );

/* Which part of a photo stays visible when it is cropped to a card or banner. */
add_filter( 'attachment_fields_to_edit', function ( $fields, $post ) {
	if ( wp_attachment_is_image( $post->ID ) ) {
		$fields['sc_focus'] = array(
			'label' => 'Face position',
			'value' => get_post_meta( $post->ID, '_sc_focus', true ),
			'helps' => 'Across and down, for example 50% 30%. Change it if a face is cut off in a card.',
		);
	}
	return $fields;
}, 10, 2 );
add_filter( 'attachment_fields_to_save', function ( $post, $data ) {
	if ( isset( $data['sc_focus'] ) && preg_match( '/^(\d{1,3}% \d{1,3}%)?$/', trim( $data['sc_focus'] ) ) ) {
		update_post_meta( $post['ID'], '_sc_focus', trim( $data['sc_focus'] ) );
	}
	return $post;
}, 10, 2 );

function sc_img( $id, $sizes = '100vw', $args = array() ) {
	$focus = get_post_meta( $id, '_sc_focus', true );
	$attr  = array_merge( array( 'sizes' => $sizes, 'decoding' => 'async' ), $focus ? array( 'style' => "object-position:$focus" ) : array(), $args );
	return wp_get_attachment_image( $id, 'large', false, $attr );
}

/* Fast photos: uploads become WebP, very large camera files are scaled down. */
add_filter( 'image_editor_output_format', function ( $map ) {
	return array_merge( $map, array( 'image/jpeg' => 'image/webp', 'image/png' => 'image/webp' ) );
} );
add_filter( 'wp_editor_set_quality', function () {
	return 72;
} );
add_filter( 'big_image_size_threshold', function () {
	return 1600;
} );
/* The full photo is 1600 pixels at most, so these near copies only waste space. */
add_filter( 'intermediate_image_sizes_advanced', function ( $sizes ) {
	unset( $sizes['1536x1536'], $sizes['2048x2048'] );
	return $sizes;
} );
