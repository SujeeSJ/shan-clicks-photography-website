<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function sc_enquiry_fields() {
	return array( 'name' => 'Name', 'phone' => 'Phone or WhatsApp', 'email' => 'Email', 'event' => 'Event type', 'date' => 'Event date', 'place' => 'Location', 'package' => 'Package', 'message' => 'Message' );
}

function sc_booking_form() {
	// phpcs:disable WordPress.Security.NonceVerification
	$state = isset( $_GET['enquiry'] ) ? sanitize_key( $_GET['enquiry'] ) : '';
	$pkg   = isset( $_GET['package'] ) ? sanitize_text_field( wp_unslash( $_GET['package'] ) ) : '';
	// phpcs:enable
	$notes = array(
		'sent'    => array( 'ok', 'Thank you. Your enquiry has reached us and we will reply soon.' ),
		'missing' => array( 'bad', 'Please fill in your name, phone number, event type and message, and tick the consent box.' ),
		'phone'   => array( 'bad', 'That phone number looks incomplete. Please check it.' ),
		'email'   => array( 'bad', 'That email address looks wrong. Please check it, or leave it empty.' ),
		'wait'    => array( 'bad', 'You have sent several enquiries already. Please message us on WhatsApp.' ),
		'expired' => array( 'bad', 'The page was open for too long. Please reload it and send again.' ),
		'error'   => array( 'bad', 'We could not save your enquiry. Please message us on WhatsApp.' ),
	);
	?>
	<form class="form" id="booking-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="sc_enquiry">
		<?php wp_nonce_field( 'sc_enquiry', 'sc_nonce', false ); ?>
		<p class="trap" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></p>
		<p><label for="f-name">Your name</label><input id="f-name" name="name" required maxlength="80" autocomplete="name"></p>
		<p><label for="f-phone">Phone or WhatsApp</label><input id="f-phone" name="phone" type="tel" required maxlength="24" autocomplete="tel" placeholder="07X XXX XXXX"></p>
		<p><label for="f-email">Email <span>(optional)</span></label><input id="f-email" name="email" type="email" maxlength="120" autocomplete="email"></p>
		<p><label for="f-event">Event type</label><select id="f-event" name="event" required><option value="">Choose one</option>
			<?php foreach ( sc_services() as $s ) : ?>
				<option><?php echo esc_html( $s->post_title ); ?></option>
			<?php endforeach; ?>
			<option>Albums and frames</option><option>Something else</option></select></p>
		<p><label for="f-date">Event date <span>(if fixed)</span></label><input id="f-date" name="date" type="date"></p>
		<p><label for="f-place">Location</label><input id="f-place" name="place" maxlength="120" placeholder="Town or venue"></p>
		<?php if ( sc_get( 'packages' ) ) : ?>
		<p class="wide"><label for="f-package">Package</label><select id="f-package" name="package"><option value="">Not sure yet</option>
			<?php foreach ( sc_get( 'packages' ) as $p ) : ?>
				<option <?php selected( $pkg, $p['name'] ); ?>><?php echo esc_html( $p['name'] ); ?></option>
			<?php endforeach; ?></select></p>
		<?php endif; ?>
		<p class="wide"><label for="f-message">Tell us about it</label><textarea id="f-message" name="message" rows="4" required maxlength="2000"></textarea></p>
		<p class="wide check"><input id="f-consent" name="consent" type="checkbox" value="1" required><label for="f-consent">I agree that Shan Clicks Photography may use these details to answer my enquiry, as set out in the <a href="<?php echo esc_url( get_privacy_policy_url() ); ?>">privacy policy</a>.</label></p>
		<p class="wide"><button class="btn" type="submit">Send enquiry</button></p>
		<p class="wide note <?php echo isset( $notes[ $state ] ) ? esc_attr( $notes[ $state ][0] ) : ''; ?>" id="form-note" role="status" tabindex="-1"><?php echo isset( $notes[ $state ] ) ? esc_html( $notes[ $state ][1] ) : ''; ?></p>
	</form>
	<?php
	return array_map( function ( $n ) {
		return $n[1];
	}, $notes );
}

function sc_enquiry_handle() {
	$done = function ( $state ) {
		if ( isset( $_SERVER['HTTP_X_REQUESTED_WITH'] ) ) {
			wp_send_json( array( 'state' => $state ), 'sent' === $state ? 200 : 422 );
		}
		$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
		wp_safe_redirect( add_query_arg( 'enquiry', $state, remove_query_arg( 'enquiry', $back ) ) . '#booking-form' );
		exit;
	};
	if ( ! isset( $_POST['sc_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['sc_nonce'] ), 'sc_enquiry' ) ) {
		$done( 'expired' );
	}
	if ( ! empty( $_POST['website'] ) ) {
		$done( 'sent' ); // A robot filled the hidden field. Nothing is saved.
	}
	$d = array();
	foreach ( array_keys( sc_enquiry_fields() ) as $k ) {
		$v       = isset( $_POST[ $k ] ) && is_string( $_POST[ $k ] ) ? wp_unslash( $_POST[ $k ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		$d[ $k ] = 'message' === $k ? mb_substr( sanitize_textarea_field( $v ), 0, 2000 ) : mb_substr( sanitize_text_field( $v ), 0, 120 );
	}
	if ( '' === $d['name'] || '' === $d['phone'] || '' === $d['event'] || '' === $d['message'] || empty( $_POST['consent'] ) ) {
		$done( 'missing' );
	}
	$digits = strlen( sc_digits( $d['phone'] ) );
	if ( $digits < 9 || $digits > 15 ) {
		$done( 'phone' );
	}
	if ( '' !== $d['email'] && ! is_email( $d['email'] ) ) {
		$done( 'email' );
	}
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'sc_rate_' . substr( wp_hash( $ip . sc_digits( $d['phone'] ) ), 0, 20 );
	$n   = (int) get_transient( $key );
	if ( $n >= 5 ) {
		$done( 'wait' );
	}
	$id = wp_insert_post( array( 'post_type' => 'sc_enquiry', 'post_status' => 'private', 'post_title' => wp_slash( $d['name'] . ' - ' . $d['event'] ) ) );
	if ( ! $id ) {
		$done( 'error' );
	}
	set_transient( $key, $n + 1, HOUR_IN_SECONDS );
	foreach ( $d as $k => $v ) {
		update_post_meta( $id, '_sc_' . $k, wp_slash( $v ) );
	}
	update_post_meta( $id, '_sc_consent', current_time( 'mysql' ) );
	update_post_meta( $id, '_sc_mailed', sc_send_enquiry( $d ) ? 1 : 0 );
	$done( 'sent' );
}
add_action( 'admin_post_sc_enquiry', 'sc_enquiry_handle' );
add_action( 'admin_post_nopriv_sc_enquiry', 'sc_enquiry_handle' );

function sc_send_enquiry( $d, $test = false ) {
	$body = $test ? "This is a test from your website. If you can read it, booking emails work.\n\n" : "New enquiry from the website.\n\n";
	foreach ( sc_enquiry_fields() as $k => $l ) {
		if ( ! empty( $d[ $k ] ) ) {
			$body .= "$l: {$d[$k]}\n";
		}
	}
	if ( ! $test ) {
		$body .= "\nReply on WhatsApp: https://wa.me/" . preg_replace( '/^0/', '94', sc_digits( $d['phone'] ) ) . "\n";
	}
	$head = array();
	if ( ! empty( $d['email'] ) ) {
		$head[] = 'Reply-To: ' . $d['email'];
	}
	$subject = $test ? 'Test email from your website' : 'New booking enquiry: ' . $d['name'] . ', ' . $d['event'];
	return wp_mail( sc_get( 'email' ), $subject, $body, $head );
}

add_action( 'wp_mail_failed', function ( $e ) {
	set_transient( 'sc_mail_error', $e->get_error_message(), HOUR_IN_SECONDS );
} );
add_action( 'phpmailer_init', function ( $m ) {
	if ( ! sc_get( 'smtp_host' ) ) {
		return;
	}
	$m->isSMTP();
	$m->Host       = sc_get( 'smtp_host' );
	$m->Port       = (int) sc_get( 'smtp_port' );
	$m->SMTPAuth   = '' !== sc_get( 'smtp_user' );
	$m->Username   = sc_get( 'smtp_user' );
	$m->Password   = defined( 'SC_SMTP_PASS' ) ? SC_SMTP_PASS : sc_get( 'smtp_pass' );
	$m->SMTPSecure = 465 === $m->Port ? 'ssl' : ( 587 === $m->Port ? 'tls' : '' );
	$m->Timeout    = 15;
} );
add_filter( 'wp_mail_from', function ( $from ) {
	return sc_get( 'smtp_from' ) ? sc_get( 'smtp_from' ) : $from;
} );
add_filter( 'wp_mail_from_name', function ( $n ) {
	return 'WordPress' === $n ? get_bloginfo( 'name' ) : $n;
} );
add_action( 'admin_post_sc_test_mail', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Not allowed.' );
	}
	check_admin_referer( 'sc_test_mail' );
	$ok = sc_send_enquiry( array( 'name' => 'Test', 'event' => 'Test' ), true );
	wp_safe_redirect( admin_url( 'admin.php?page=shan-clicks&tab=email&sc_test=' . ( $ok ? 1 : 0 ) ) );
	exit;
} );

/* Old enquiries are removed, as the privacy policy promises. */
add_action( 'sc_daily', function () {
	foreach ( get_posts( array( 'post_type' => 'sc_enquiry', 'post_status' => 'any', 'numberposts' => 100, 'fields' => 'ids', 'date_query' => array( array( 'before' => sc_get( 'keep_months' ) . ' months ago' ) ) ) ) as $id ) {
		wp_delete_post( $id, true );
	}
} );

/* Columns in the enquiry list */
add_filter( 'manage_sc_enquiry_posts_columns', function () {
	return array( 'cb' => '<input type="checkbox">', 'title' => 'From', 'sc_phone' => 'Phone', 'sc_date' => 'Event date', 'date' => 'Received' );
} );
add_action( 'manage_sc_enquiry_posts_custom_column', function ( $c, $id ) {
	if ( in_array( $c, array( 'sc_phone', 'sc_date' ), true ) ) {
		echo esc_html( get_post_meta( $id, '_' . $c, true ) );
	}
}, 10, 2 );
