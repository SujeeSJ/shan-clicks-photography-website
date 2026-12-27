<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Every editable value with its starting content. */
function sc_defaults() {
	return array(
		'hidden'       => 1,
		'address'      => 'No. 27 Sivapuri, Trincomalee, Sri Lanka',
		'phone1'       => '+94 75 680 7296',
		'phone2'       => '+94 72 680 7296',
		'email'        => 'shanclicks97@gmail.com',
		'map_link'     => 'https://share.google/vXeqwiOIyHFYtuDei',
		'map_embed'    => '',
		'facebook'     => 'https://web.facebook.com/profile.php?id=61561031205381',
		'instagram'    => '',
		'youtube'      => '',
		'tiktok'       => '',
		'wa_message'   => "Hello Shan Clicks Photography, I would like to book a session.\n\nName:\nEvent type:\nEvent date:\nLocation:",
		'palette'      => 'red',
		'hero_1'       => 'Capturing',
		'hero_2'       => 'Moments',
		'hero_3'       => 'Creating',
		'hero_4'       => 'Memories',
		'hero_text'    => 'Professional photography and videography for your special moments',
		'hero_slides'  => array(),
		'showreel'     => '',
		'price_note'   => 'Final price depends on your date, location and hours. Send us the details and we will confirm it before you book.',
		'packages'     => array(
			array( 'name' => 'Photography', 'price' => '', 'items' => "Photography for your event\nEdited photos\nDate, place and hours agreed with you", 'best' => 0 ),
			array( 'name' => 'Photography and video', 'price' => '', 'items' => "Photography for your event\nVideography for your event\nEdited photos and video\nDate, place and hours agreed with you", 'best' => 0 ),
			array( 'name' => 'Photography, video and album', 'price' => '', 'items' => "Photography for your event\nVideography for your event\nEdited photos and video\nPrinted album\nDate, place and hours agreed with you", 'best' => 0 ),
		),
		'rates'        => array(
			array( 'group' => 'albums', 'item' => 'Wedding album', 'note' => 'Size and page count to suit your event', 'price' => '' ),
			array( 'group' => 'albums', 'item' => 'Event album', 'note' => 'Birthdays, puberty ceremonies and family events', 'price' => '' ),
			array( 'group' => 'albums', 'item' => 'Extra album copy', 'note' => 'A second copy for parents or family', 'price' => '' ),
			array( 'group' => 'frames', 'item' => 'Table frame', 'note' => 'For a desk or shelf', 'price' => '' ),
			array( 'group' => 'frames', 'item' => 'Wall frame', 'note' => 'One favourite photo, ready to hang', 'price' => '' ),
			array( 'group' => 'frames', 'item' => 'Large wall frame', 'note' => 'A statement size for the living room', 'price' => '' ),
		),
		'keep_months'  => 12,
		'smtp_host'    => '',
		'smtp_port'    => 587,
		'smtp_user'    => '',
		'smtp_pass'    => '',
		'smtp_from'    => '',
	);
}

function sc_get( $key ) {
	static $all = null;
	if ( null === $all || 'sc_flush' === $key ) {
		$all = wp_parse_args( get_option( 'sc_settings', array() ), sc_defaults() );
	}
	return isset( $all[ $key ] ) ? $all[ $key ] : '';
}
add_action( 'update_option_sc_settings', function () {
	sc_get( 'sc_flush' );
} );
add_action( 'add_option_sc_settings', function () {
	sc_get( 'sc_flush' );
} );

function sc_digits( $phone ) {
	return preg_replace( '/\D/', '', $phone );
}
/** 075 680 7296 style, as people dial it in Sri Lanka. */
function sc_local( $phone ) {
	return preg_replace( '/^\+94\s*/', '0', $phone );
}
function sc_wa( $message = '', $alt = false ) {
	return 'https://wa.me/' . sc_digits( sc_get( $alt ? 'phone2' : 'phone1' ) ) . '?text=' . rawurlencode( $message ? $message : sc_get( 'wa_message' ) );
}
/* WordPress removes line breaks from links. Keep them in our own WhatsApp links, where the text is already encoded. */
add_filter( 'clean_url', function ( $url, $raw ) {
	return preg_match( '#^https://wa\.me/\d+\?text=[A-Za-z0-9%_.~-]*$#', $raw ) ? $raw : $url;
}, 10, 2 );
/** The booking message with the event or package already filled in. */
function sc_wa_for( $what, $label = 'Event type' ) {
	$msg = sc_get( 'wa_message' );
	$new = preg_replace( '/^' . preg_quote( $label, '/' ) . ':.*$/m', $label . ': ' . $what, $msg, 1, $n );
	return sc_wa( $n ? $new : $msg . "\n$label: $what" );
}
function sc_price( $price ) {
	return '' === trim( (string) $price ) ? 'Ask for price' : $price;
}

function sc_sanitize( $in ) {
	$old = wp_parse_args( get_option( 'sc_settings', array() ), sc_defaults() );
	$out = $old;
	$in  = (array) $in;
	foreach ( $in as $k => $v ) {
		if ( ! array_key_exists( $k, $old ) ) {
			continue;
		}
		switch ( $k ) {
			case 'facebook': case 'instagram': case 'youtube': case 'tiktok': case 'map_link': case 'showreel':
				$out[ $k ] = esc_url_raw( trim( $v ), array( 'http', 'https' ) );
				break;
			case 'email': case 'smtp_from':
				$out[ $k ] = sanitize_email( $v );
				break;
			case 'wa_message': case 'price_note': case 'hero_text':
				$out[ $k ] = sanitize_textarea_field( str_replace( "\r\n", "\n", $v ) );
				break;
			case 'map_embed':
				// Accepts the full <iframe> code or only its address, Google Maps only.
				$src = preg_match( '/src=["\']([^"\']+)/', $v, $m ) ? html_entity_decode( $m[1] ) : trim( $v );
				$out[ $k ] = preg_match( '#^https://www\.google\.com/maps/embed\?#', $src ) ? esc_url_raw( $src ) : '';
				if ( '' !== trim( $v ) && '' === $out[ $k ] && function_exists( 'add_settings_error' ) ) {
					add_settings_error( 'sc_settings', 'map', 'The map code was not saved. In Google Maps use Share, then Embed a map, and paste that code.' );
				}
				break;
			case 'hidden':
				$out[ $k ] = empty( $v ) ? 0 : 1;
				break;
			case 'palette':
				$out[ $k ] = 'gold' === $v ? 'gold' : 'red';
				break;
			case 'hero_slides':
				$out[ $k ] = array_values( array_filter( array_map( 'absint', is_array( $v ) ? $v : explode( ',', $v ) ) ) );
				break;
			case 'keep_months': case 'smtp_port':
				$out[ $k ] = max( 1, absint( $v ) );
				break;
			case 'smtp_pass':
				if ( '' !== $v ) {
					$out[ $k ] = $v;
				}
				break;
			case 'packages':
				$out[ $k ] = array();
				foreach ( (array) $v as $r ) {
					if ( '' !== trim( isset( $r['name'] ) ? $r['name'] : '' ) ) {
						$out[ $k ][] = array(
							'name'  => sanitize_text_field( $r['name'] ),
							'price' => sanitize_text_field( isset( $r['price'] ) ? $r['price'] : '' ),
							'items' => sanitize_textarea_field( isset( $r['items'] ) ? $r['items'] : '' ),
							'best'  => empty( $r['best'] ) ? 0 : 1,
						);
					}
				}
				break;
			case 'rates':
				$out[ $k ] = array();
				foreach ( (array) $v as $r ) {
					if ( '' !== trim( isset( $r['item'] ) ? $r['item'] : '' ) ) {
						$out[ $k ][] = array(
							'group' => in_array( isset( $r['group'] ) ? $r['group'] : '', array( 'services', 'albums', 'frames' ), true ) ? $r['group'] : 'services',
							'item'  => sanitize_text_field( $r['item'] ),
							'note'  => sanitize_text_field( isset( $r['note'] ) ? $r['note'] : '' ),
							'price' => sanitize_text_field( isset( $r['price'] ) ? $r['price'] : '' ),
						);
					}
				}
				break;
			default:
				$out[ $k ] = sanitize_text_field( $v );
		}
	}
	return $out;
}

add_action( 'admin_init', function () {
	register_setting( 'sc', 'sc_settings', array( 'sanitize_callback' => 'sc_sanitize' ) );
} );
add_action( 'admin_menu', function () {
	add_menu_page( 'Shan Clicks', 'Shan Clicks', 'manage_options', 'shan-clicks', 'sc_settings_page', 'dashicons-camera', 3 );
	add_submenu_page( 'shan-clicks', 'Website settings', 'Website settings', 'manage_options', 'shan-clicks', 'sc_settings_page' );
} );
add_action( 'admin_enqueue_scripts', function ( $hook ) {
	$type = get_current_screen() ? get_current_screen()->post_type : '';
	if ( false !== strpos( $hook, 'shan-clicks' ) || in_array( $type, array( 'sc_gallery', 'sc_service' ), true ) ) {
		wp_enqueue_media();
		wp_enqueue_style( 'sc-admin', SC_URL . 'admin/admin.css', array(), SC_VER );
		wp_enqueue_script( 'sc-admin', SC_URL . 'admin/admin.js', array( 'jquery', 'jquery-ui-sortable' ), SC_VER, true );
	}
} );

/** A sortable photo picker that stores attachment ids, separated by commas. */
function sc_picker( $name, $ids ) {
	echo '<div class="sc-pick"><input type="hidden" name="' . esc_attr( $name ) . '" value="' . esc_attr( implode( ',', $ids ) ) . '"><ul>';
	foreach ( $ids as $id ) {
		$src = wp_get_attachment_image_url( $id, 'medium' );
		if ( $src ) {
			echo '<li data-id="' . (int) $id . '"><img src="' . esc_url( $src ) . '" alt=""><button type="button" aria-label="Remove photo">&times;</button></li>';
		}
	}
	echo '</ul><button type="button" class="button button-primary sc-add">Add photos</button> <span class="description">Drag photos to change the order.</span></div>';
}

function sc_field( $key, $label, $help = '', $type = 'text' ) {
	$v = sc_get( $key );
	$n = "sc_settings[$key]";
	echo '<tr><th><label for="sc_' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label></th><td>';
	if ( 'area' === $type ) {
		echo '<textarea id="sc_' . esc_attr( $key ) . '" name="' . esc_attr( $n ) . '" rows="6" class="large-text">' . esc_textarea( $v ) . '</textarea>';
	} else {
		$val = 'password' === $type ? '' : $v;
		echo '<input id="sc_' . esc_attr( $key ) . '" type="' . esc_attr( $type ) . '" name="' . esc_attr( $n ) . '" value="' . esc_attr( $val ) . '" class="regular-text"' . ( 'password' === $type ? ' autocomplete="new-password" placeholder="' . ( $v ? 'Saved. Type to replace.' : '' ) . '"' : '' ) . '>';
	}
	if ( $help ) {
		echo '<p class="description">' . esc_html( $help ) . '</p>';
	}
	echo '</td></tr>';
}

function sc_package_row( $i, $r ) {
	$n = "sc_settings[packages][$i]";
	?>
	<tr>
		<td><input type="text" name="<?php echo esc_attr( $n ); ?>[name]" value="<?php echo esc_attr( $r['name'] ); ?>" aria-label="Package name"></td>
		<td><input type="text" name="<?php echo esc_attr( $n ); ?>[price]" value="<?php echo esc_attr( $r['price'] ); ?>" placeholder="Rs. 00,000" aria-label="Price"></td>
		<td><textarea rows="5" name="<?php echo esc_attr( $n ); ?>[items]" aria-label="What is included, one per line"><?php echo esc_textarea( $r['items'] ); ?></textarea></td>
		<td><label><input type="checkbox" name="<?php echo esc_attr( $n ); ?>[best]" value="1" <?php checked( ! empty( $r['best'] ) ); ?>> Highlight</label></td>
		<td><button type="button" class="button-link sc-del">Remove</button></td>
	</tr>
	<?php
}
function sc_rate_row( $i, $r ) {
	$n = "sc_settings[rates][$i]";
	?>
	<tr>
		<td><select name="<?php echo esc_attr( $n ); ?>[group]" aria-label="List">
		<?php foreach ( array( 'services' => 'Services', 'albums' => 'Albums', 'frames' => 'Frames' ) as $k => $l ) : ?>
			<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $r['group'], $k ); ?>><?php echo esc_html( $l ); ?></option>
		<?php endforeach; ?></select></td>
		<td><input type="text" name="<?php echo esc_attr( $n ); ?>[item]" value="<?php echo esc_attr( $r['item'] ); ?>" aria-label="Item"></td>
		<td><input type="text" name="<?php echo esc_attr( $n ); ?>[note]" value="<?php echo esc_attr( $r['note'] ); ?>" aria-label="Size or details"></td>
		<td><input type="text" name="<?php echo esc_attr( $n ); ?>[price]" value="<?php echo esc_attr( $r['price'] ); ?>" placeholder="Rs. 0,000" aria-label="Price"></td>
		<td><button type="button" class="button-link sc-del">Remove</button></td>
	</tr>
	<?php
}

function sc_settings_page() {
	$tabs = array( 'contact' => 'Contact details', 'prices' => 'Packages and prices', 'look' => 'Home page and colours', 'email' => 'Email delivery', 'public' => 'Open or hide the website' );
	$tab  = isset( $_GET['tab'], $tabs[ $_GET['tab'] ] ) ? sanitize_key( $_GET['tab'] ) : 'contact'; // phpcs:ignore WordPress.Security.NonceVerification
	echo '<div class="wrap sc-wrap"><h1>Website settings</h1>';
	settings_errors( 'sc_settings' );
	if ( isset( $_GET['settings-updated'] ) && ! get_settings_errors( 'sc_settings' ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		echo '<div class="notice notice-success is-dismissible"><p>Saved. The website shows the new details now.</p></div>';
	}
	if ( isset( $_GET['sc_test'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		echo '1' === $_GET['sc_test'] // phpcs:ignore WordPress.Security.NonceVerification
			? '<div class="notice notice-success"><p>Test email handed to the mail server. Now check the inbox and the spam folder.</p></div>'
			: '<div class="notice notice-error"><p>The test email could not be sent. ' . esc_html( (string) get_transient( 'sc_mail_error' ) ) . '</p></div>';
	}
	echo '<nav class="nav-tab-wrapper">';
	foreach ( $tabs as $k => $l ) {
		echo '<a class="nav-tab' . ( $k === $tab ? ' nav-tab-active' : '' ) . '" href="' . esc_url( admin_url( "admin.php?page=shan-clicks&tab=$k" ) ) . '">' . esc_html( $l ) . '</a>';
	}
	echo '</nav><form method="post" action="options.php">';
	settings_fields( 'sc' );
	if ( 'contact' === $tab ) {
		echo '<table class="form-table">';
		sc_field( 'phone1', 'Main WhatsApp and phone', 'Start with +94. Every booking button uses this number.' );
		sc_field( 'phone2', 'Second WhatsApp and phone' );
		sc_field( 'email', 'Email', 'Booking forms are sent here.', 'email' );
		sc_field( 'address', 'Address' );
		sc_field( 'map_link', 'Google Maps link', '', 'url' );
		sc_field( 'map_embed', 'Google Maps embed code', 'Optional. In Google Maps open your business, press Share, then Embed a map, and paste the code here to show the live map.', 'area' );
		sc_field( 'facebook', 'Facebook link', '', 'url' );
		sc_field( 'instagram', 'Instagram link', 'Leave empty to hide the icon.', 'url' );
		sc_field( 'youtube', 'YouTube link', '', 'url' );
		sc_field( 'tiktok', 'TikTok link', '', 'url' );
		sc_field( 'wa_message', 'WhatsApp booking message', 'Customers see this text already typed when they press a WhatsApp button.', 'area' );
		sc_field( 'keep_months', 'Delete old enquiries after (months)', 'This must match the privacy policy page.', 'number' );
		echo '</table>';
	} elseif ( 'public' === $tab ) {
		echo '<table class="form-table"><tr><th>Who can see the website</th><td><fieldset>';
		foreach ( array( 1 => 'Hidden. Visitors see a Coming soon page. You see the full website while you are logged in.', 0 => 'Open. Everyone can see the website, and Google can list it.' ) as $k => $l ) {
			echo '<label class="sc-pal"><input type="radio" name="sc_settings[hidden]" value="' . (int) $k . '" ' . checked( (int) sc_get( 'hidden' ), $k, false ) . '> ' . esc_html( $l ) . '</label>';
		}
		echo '</fieldset><p class="description">Before you open it, make sure that every client in the photos has agreed, and a parent for each child.</p></td></tr></table>';
	} elseif ( 'prices' === $tab ) {
		echo '<h2>Packages</h2><p>An empty price shows as "Ask for price". Put each included item on its own line.</p><table class="widefat sc-rows"><thead><tr><th>Name</th><th>Price</th><th>What is included</th><th></th><th></th></tr></thead><tbody>';
		echo '<input type="hidden" name="sc_settings[packages][x][name]" value="">';
		foreach ( sc_get( 'packages' ) as $i => $r ) {
			sc_package_row( $i, $r );
		}
		echo '</tbody></table><p><button type="button" class="button sc-row">Add a package</button></p><template>';
		sc_package_row( '__i__', array( 'name' => '', 'price' => '', 'items' => '', 'best' => 0 ) );
		echo '</template><h2>Price lists</h2><p>Services appear on the Services and Packages page. Albums and frames appear on the Albums and Frames page.</p><table class="widefat sc-rows"><thead><tr><th>List</th><th>Item</th><th>Size or details</th><th>Price</th><th></th></tr></thead><tbody>';
		echo '<input type="hidden" name="sc_settings[rates][x][item]" value="">';
		foreach ( sc_get( 'rates' ) as $i => $r ) {
			sc_rate_row( $i, $r );
		}
		echo '</tbody></table><p><button type="button" class="button sc-row">Add a price</button></p><template>';
		sc_rate_row( '__i__', array( 'group' => 'services', 'item' => '', 'note' => '', 'price' => '' ) );
		echo '</template><table class="form-table">';
		sc_field( 'price_note', 'Note under the prices', '', 'area' );
		echo '</table>';
	} elseif ( 'look' === $tab ) {
		echo '<table class="form-table"><tr><th>Colours</th><td><fieldset>';
		foreach ( array( 'red' => array( 'Red, charcoal and ivory', '#b10f17,#3a3839,#f6f2ee' ), 'gold' => array( 'Champagne gold, black and ivory', '#cbab72,#131211,#f7f2e8' ) ) as $k => $p ) {
			echo '<label class="sc-pal"><input type="radio" name="sc_settings[palette]" value="' . esc_attr( $k ) . '" ' . checked( sc_get( 'palette' ), $k, false ) . '> ';
			foreach ( explode( ',', $p[1] ) as $c ) {
				echo '<i style="background:' . esc_attr( $c ) . '"></i>';
			}
			echo ' ' . esc_html( $p[0] ) . '</label>';
		}
		echo '</fieldset></td></tr>';
		foreach ( array( 1, 2, 3, 4 ) as $i ) {
			sc_field( "hero_$i", "Headline line $i" );
		}
		sc_field( 'hero_text', 'Text under the headline' );
		echo '<tr><th>Large photos at the top</th><td>';
		sc_picker( 'sc_settings[hero_slides]', sc_get( 'hero_slides' ) );
		echo '</td></tr>';
		sc_field( 'showreel', 'Showreel video link', 'A YouTube link. The Watch Showreel button appears once this is filled in.', 'url' );
		echo '</table>';
	} else {
		echo '<p>Booking emails reach the inbox more reliably through your hosting mailbox. Copy these details from the Email section of your hosting panel. Leave the server empty to use the basic WordPress mail.</p><table class="form-table">';
		sc_field( 'smtp_host', 'Mail server (SMTP)', 'For example mail.shanclicks.lk' );
		sc_field( 'smtp_port', 'Port', '587 or 465', 'number' );
		sc_field( 'smtp_user', 'Mailbox name', 'For example booking@shanclicks.lk' );
		if ( defined( 'SC_SMTP_PASS' ) ) {
			echo '<tr><th>Password</th><td>Set in wp-config.php.</td></tr>';
		} else {
			sc_field( 'smtp_pass', 'Password', 'For better safety your developer can set SC_SMTP_PASS in wp-config.php instead.', 'password' );
		}
		sc_field( 'smtp_from', 'Send from address', 'Use an address on your own domain.', 'email' );
		echo '</table>';
	}
	submit_button( 'Save changes' );
	echo '</form>';
	if ( 'email' === $tab ) {
		echo '<hr><h2>Test the email</h2><p>Sends a test booking email to ' . esc_html( sc_get( 'email' ) ) . '.</p><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '"><input type="hidden" name="action" value="sc_test_mail">';
		wp_nonce_field( 'sc_test_mail' );
		submit_button( 'Send test email', 'secondary', 'submit', false );
		echo '</form>';
	}
	echo '</div>';
}
