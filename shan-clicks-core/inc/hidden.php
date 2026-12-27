<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/* While the website is hidden, visitors get a Coming soon page. People who can edit see everything. */
function sc_is_hidden() {
	return sc_get( 'hidden' ) && ! current_user_can( 'edit_pages' );
}
add_action( 'template_redirect', function () {
	if ( ! sc_is_hidden() || is_robots() || is_favicon() ) {
		return;
	}
	nocache_headers();
	status_header( 503 );
	header( 'Retry-After: 86400' );
	header( 'X-Robots-Tag: noindex' );
	header( 'Content-Type: text/html; charset=UTF-8' );
	$logo = get_theme_file_path( 'assets/img/logo-light.webp' );
	?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
<title>Shan Clicks Photography | Coming soon</title>
<style>body{margin:0;min-height:100vh;display:grid;place-items:center;background:#3a3839;color:#f6f2ee;font:17px/1.6 Georgia,serif;text-align:center}main{padding:24px}img{width:min(300px,70vw);height:auto}h1{font-weight:400;font-size:clamp(32px,7vw,52px);line-height:1.1;margin:28px 0 12px}p{margin:0 0 28px}a{display:inline-block;background:#0c6b3b;color:#fff;text-decoration:none;padding:13px 24px;border-radius:8px;font:700 16px system-ui,sans-serif}</style></head>
<body><main>
<?php if ( file_exists( $logo ) ) : ?><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/logo-light.webp' ) ); ?>" alt="Shan Clicks Photography"><?php endif; ?>
<h1>Our new website is coming soon</h1>
<p>Photography and videography in Trincomalee, Sri Lanka</p>
<a href="<?php echo esc_url( sc_wa() ); ?>">Book on WhatsApp</a>
</main></body></html>
	<?php
	exit;
}, 0 );
/* The same rule for the data address that apps read. */
add_filter( 'rest_authentication_errors', function ( $r ) {
	return ! $r && sc_is_hidden() ? new WP_Error( 'sc_hidden', 'Coming soon.', array( 'status' => 401 ) ) : $r;
} );
add_action( 'admin_notices', function () {
	if ( sc_get( 'hidden' ) && current_user_can( 'manage_options' ) ) {
		echo '<div class="notice notice-warning"><p><strong>The website is hidden.</strong> Visitors see a Coming soon page. <a href="' . esc_url( admin_url( 'admin.php?page=shan-clicks&tab=public' ) ) . '">Open the website</a></p></div>';
	}
} );
/* Clear saved copies of pages when settings change. */
add_action( 'update_option_sc_settings', function () {
	do_action( 'litespeed_purge_all' );
} );
/* Browsers and the host's cache must ask for a fresh page each time. Without this the host keeps pages for a week, so new prices stay unseen and the booking form's security code runs out. Photos and other files are still cached. */
add_action( 'send_headers', function () {
	if ( ! headers_sent() && ! is_user_logged_in() ) {
		header( 'Cache-Control: private, no-cache, max-age=0' );
		header( 'Expires: Thu, 01 Jan 1970 00:00:00 GMT' );
	}
} );
