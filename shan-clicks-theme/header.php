<?php
$now  = is_page() ? array_search( get_queried_object_id(), get_option( 'sc_pages', array() ), true ) : ( is_singular( 'sc_gallery' ) ? 'portfolio' : '' );
$link = function ( $slug, $label, $hash = '', $key = '' ) use ( $now ) {
	$on = $now === ( $key ? $key : $slug ) && '#contact' !== $hash;
	return '<a href="' . esc_url( ( 'home' === $slug ? home_url( '/' ) : sc_page_url( $slug ) ) . $hash ) . '"' . ( $on ? ' class="on" aria-current="page"' : '' ) . '>' . esc_html( $label ) . '</a>';
};
$sub = function ( $label, $html ) {
	return '<button class="more" aria-expanded="false" aria-label="' . esc_attr( "Show $label" ) . '">' . sct_icon( 'chev' ) . '</button><ul>' . $html . '</ul>';
};
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>document.documentElement.className='js'</script>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main">Skip to content</a>
<div class="top"><div class="wrap">
	<a href="<?php echo esc_url( sc_get( 'map_link' ) ); ?>" target="_blank" rel="noopener"><?php echo sct_icon( 'pin' ); // phpcs:ignore ?><span><?php echo esc_html( sc_get( 'address' ) ); ?></span></a>
	<div class="tels"><?php echo sct_icon( 'phone' ); // phpcs:ignore ?>
		<a href="tel:+<?php echo esc_attr( sc_digits( sc_get( 'phone1' ) ) ); ?>"><?php echo esc_html( sc_local( sc_get( 'phone1' ) ) ); ?></a>
		<a href="tel:+<?php echo esc_attr( sc_digits( sc_get( 'phone2' ) ) ); ?>"><?php echo esc_html( sc_local( sc_get( 'phone2' ) ) ); ?></a>
		<span class="soc"><?php sct_social(); ?></span></div>
</div></div>
<header class="site"><div class="wrap">
	<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Shan Clicks Photography, home"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/logo-dark.webp' ) ); ?>" width="760" height="294" alt=""></a>
	<button class="burger" aria-expanded="false" aria-controls="nav" aria-label="Menu"><?php echo sct_icon( 'menu' ) . sct_icon( 'x' ); // phpcs:ignore ?></button>
	<nav id="nav" aria-label="Main"><ul>
		<?php
		$g = '';
		foreach ( sc_galleries() as $x ) {
			$g .= '<li><a href="' . esc_url( get_permalink( $x ) ) . '">' . esc_html( $x->post_title ) . '</a></li>';
		}
		$s = '';
		foreach ( sc_services() as $x ) {
			$s .= '<li><a href="' . esc_url( sc_page_url( 'services-packages', '#' . $x->post_name ) ) . '">' . esc_html( $x->post_title ) . '</a></li>';
		}
		// phpcs:disable WordPress.Security.EscapeOutput
		echo '<li>' . $link( 'home', 'Home' ) . '</li>';
		echo '<li>' . $link( 'about-contact', 'About' ) . '</li>';
		echo '<li class="has">' . $link( 'portfolio', 'Portfolio' ) . $sub( 'galleries', $g ) . '</li>';
		echo '<li class="has">' . $link( 'services-packages', 'Services' ) . $sub( 'services', $s ) . '</li>';
		echo '<li>' . $link( 'services-packages', 'Packages', '#packages', 'none' ) . '</li>';
		echo '<li>' . $link( 'albums-frames', 'Albums & Frames' ) . '</li>';
		echo '<li>' . $link( 'about-contact', 'Contact', '#contact' ) . '</li>';
		// phpcs:enable
		?>
	</ul><a class="btn book" href="<?php echo esc_url( sc_page_url( 'about-contact', '#contact' ) ); ?>"><?php echo sct_icon( 'cal' ); // phpcs:ignore ?><span>Book Now</span></a></nav>
</div></header>
<main id="main">
