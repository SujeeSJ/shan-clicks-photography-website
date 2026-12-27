<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'style', 'script', 'gallery', 'caption' ) );
	add_theme_support( 'editor-styles' );
} );
add_action( 'wp_enqueue_scripts', function () {
	$v = function ( $f ) {
		return filemtime( get_theme_file_path( $f ) );
	};
	wp_enqueue_style( 'shan-clicks', get_theme_file_uri( 'assets/site.css' ), array(), $v( 'assets/site.css' ) );
	wp_enqueue_script( 'shan-clicks', get_theme_file_uri( 'assets/site.js' ), array(), $v( 'assets/site.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	$late = array( 'strategy' => 'defer', 'in_footer' => true );
	$need = array( 'shan-clicks' );
	foreach ( array( 'gsap', 'ScrollTrigger', 'SplitText' ) as $lib ) {
		wp_enqueue_script( "sct-$lib", get_theme_file_uri( "assets/gsap/$lib.min.js" ), 'gsap' === $lib ? array() : array( 'sct-gsap' ), $v( "assets/gsap/$lib.min.js" ), $late );
		$need[] = "sct-$lib";
	}
	wp_enqueue_script( 'sct-motion', get_theme_file_uri( 'assets/motion.js' ), $need, $v( 'assets/motion.js' ), $late );
	wp_dequeue_style( 'global-styles' );
	wp_dequeue_style( 'classic-theme-styles' );
	if ( ! is_page() || ! get_queried_object() || '' === get_queried_object()->post_content ) {
		wp_dequeue_style( 'wp-block-library' );
	}
}, 20 );
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
add_filter( 'emoji_svg_url', '__return_false' );
add_action( 'wp_head', function () {
	foreach ( array( 'marcellus', 'mulish' ) as $f ) {
		echo '<link rel="preload" href="' . esc_url( get_theme_file_uri( "assets/fonts/$f.woff2" ) ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	}
	echo '<meta name="theme-color" content="' . ( function_exists( 'sc_get' ) && 'gold' === sc_get( 'palette' ) ? '#131211' : '#3a3839' ) . '">' . "\n";
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" href="' . esc_url( get_theme_file_uri( 'assets/img/icon.png' ) ) . '">' . "\n";
	}
}, 2 );
add_filter( 'body_class', function ( $c ) {
	$c[] = 'pal-' . ( function_exists( 'sc_get' ) ? sc_get( 'palette' ) : 'red' );
	return $c;
} );
/* The design needs the plugin. Say so plainly if it is switched off. */
add_action( 'template_redirect', function () {
	if ( ! function_exists( 'sc_get' ) ) {
		wp_die( 'This website is being updated. Please call or WhatsApp +94 75 680 7296.', 'Shan Clicks Photography', array( 'response' => 503 ) );
	}
}, 0 );
add_action( 'admin_notices', function () {
	if ( ! function_exists( 'sc_get' ) ) {
		echo '<div class="notice notice-error"><p>Turn on the <strong>Shan Clicks Core</strong> plugin. The website cannot show without it.</p></div>';
	}
} );

function sct_icon( $n ) {
	$p = array(
		'pin'     => '<path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.800 12 21 12 21z"/><circle cx="12" cy="9.500" r="2.500"/>',
		'phone'   => '<path d="M6.500 3.500 9 4l1.200 4-2 1.600a13 13 0 0 0 6.200 6.200l1.600-2 4 1.200.5 2.500c.2 1.500-1 3-2.500 3A15.500 15.500 0 0 1 3.500 6c0-1.500 1.500-2.700 3-2.500z"/>',
		'mail'    => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/>',
		'cal'     => '<rect x="3.500" y="5" width="17" height="15.500" rx="2"/><path d="M3.500 10h17M8 3v4M16 3v4M8 13.500h.01M12 13.500h.01M16 13.500h.01M8 17h.01M12 17h.01"/>',
		'play'    => '<circle cx="12" cy="12" r="9.500"/><path d="m10 8.500 5.500 3.500-5.500 3.500z" fill="currentColor"/>',
		'photos'  => '<rect x="3" y="6" width="14" height="13" rx="2"/><path d="M7 3h12a2 2 0 0 1 2 2v11M3 16l4-4 6 7"/>',
		'chev'    => '<path d="m6 9 6 6 6-6"/>',
		'left'    => '<path d="m15 5-7 7 7 7"/>',
		'right'   => '<path d="m9 5 7 7-7 7"/>',
		'x'       => '<path d="M5 5l14 14M19 5 5 19"/>',
		'menu'    => '<path d="M3 7h18M3 12h18M3 17h18"/>',
		'check'   => '<path d="m5 12.500 4.500 4.500L19 7.500"/>',
		'rings'   => '<circle cx="8.500" cy="14.500" r="5.500"/><circle cx="15.500" cy="14.500" r="5.500"/><path d="m7 5 1.500 2L10 5 8.500 3zM14 5l1.500 2L17 5l-1.500-2z"/>',
		'cake'    => '<path d="M4 20v-6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v6M2.500 20h19M8 12V8.500M12 12V8.500M16 12V8.500M8 5.500V5M12 5.500V5M16 5.500V5M4 16c1.300 1.300 2.700 1.300 4 0 1.300 1.300 2.700 1.300 4 0 1.300 1.300 2.700 1.300 4 0 1.300 1.300 2.700 1.300 4 0"/>',
		'lotus'   => '<path d="M12 19c-3-2-4-5-4-8 0-2.500 2-5 4-7 2 2 4 4.500 4 7 0 3-1 6-4 8zM8.200 9C6.500 8.300 4.800 8.200 3.500 8.500c.3 3.500 2 9 8.500 10.500 6.500-1.500 8.200-7 8.500-10.500-1.300-.3-3-.2-4.700.5"/>',
		'cradle'  => '<path d="M4 10h16l-2 7H6zM3 21c5-2.500 13-2.500 18 0M8 17v2M16 17v2M4 10c0-4 3-6 7-6v6"/>',
		'leaf'    => '<path d="M20 4C10 4 5 9 5 15c0 2 1 4 1 4s2 1 4 1c6 0 10-6 10-16zM4 21C7 15 11 11 15 9"/>',
		'camera'  => '<path d="M4 8h3l1.500-2.500h7L17 8h3a1 1 0 0 1 1 1v9.500a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9a1 1 0 0 1 1-1z"/><circle cx="12" cy="13.500" r="3.800"/>',
		'heart'   => '<path d="M12 20S3.500 15 3.500 9.200A4.700 4.700 0 0 1 12 6.500a4.700 4.700 0 0 1 8.500 2.700C20.500 15 12 20 12 20z"/>',
		'glass'   => '<path d="M7 3h10l-1 6a4 4 0 0 1-8 0zM12 13v7M8.500 20.500h7M7.500 6.500h9"/>',
		'baby'    => '<circle cx="12" cy="12" r="8.500"/><path d="M9 11h.01M15 11h.01M9.500 15c1.500 1.300 3.500 1.300 5 0M12 3.500c-1.500 1-1 3 .5 3"/>',
	);
	$b = array( // Brand marks are solid shapes.
		'whatsapp'  => '<path d="M12 2.200a9.700 9.700 0 0 0-8.300 14.700L2.300 21.800l5-1.300A9.700 9.700 0 1 0 12 2.200zm0 17.700a8 8 0 0 1-4.100-1.100l-.3-.2-3 .8.8-2.900-.2-.3A8 8 0 1 1 12 19.900zm4.400-6c-.2-.1-1.400-.7-1.600-.8-.2-.1-.4-.1-.5.100l-.8.9c-.1.2-.3.200-.5.100a6.600 6.600 0 0 1-3.300-2.900c-.2-.4.200-.4.700-1.300v-.4l-.7-1.800c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.300 3 3 0 0 0-.9 2.200c0 1.300.9 2.500 1.100 2.700.1.200 1.900 2.900 4.500 4 1.700.7 2.300.8 3.200.6.5-.1 1.400-.6 1.600-1.100.2-.6.200-1.100.1-1.200z"/>',
		'facebook'  => '<path d="M22 12a10 10 0 1 0-11.600 9.900v-7H7.900V12h2.500V9.800c0-2.500 1.500-3.900 3.800-3.900 1.100 0 2.200.2 2.200.2v2.500h-1.200c-1.200 0-1.600.8-1.600 1.500V12h2.700l-.4 2.900h-2.300v7A10 10 0 0 0 22 12z"/>',
		'instagram' => '<path fill-rule="evenodd" d="M7.500 2h9A5.500 5.500 0 0 1 22 7.500v9a5.500 5.500 0 0 1-5.500 5.500h-9A5.500 5.500 0 0 1 2 16.500v-9A5.500 5.500 0 0 1 7.500 2zm0 2A3.500 3.500 0 0 0 4 7.500v9A3.500 3.500 0 0 0 7.500 20h9a3.500 3.500 0 0 0 3.500-3.500v-9A3.500 3.500 0 0 0 16.500 4zM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10zm0 2a3 3 0 1 0 0 6 3 3 0 0 0 0-6zm5.200-3.400a1.200 1.200 0 1 1 0 2.400 1.200 1.200 0 0 1 0-2.400z"/>',
		'youtube'   => '<path fill-rule="evenodd" d="M21.600 7.200a2.500 2.500 0 0 0-1.800-1.800C18.200 5 12 5 12 5s-6.200 0-7.800.4a2.500 2.500 0 0 0-1.800 1.800C2 8.800 2 12 2 12s0 3.200.4 4.800a2.500 2.500 0 0 0 1.800 1.800C5.800 19 12 19 12 19s6.200 0 7.800-.4a2.500 2.500 0 0 0 1.800-1.800c.4-1.600.4-4.800.4-4.800s0-3.200-.4-4.800zM10 15V9l5.200 3z"/>',
		'tiktok'    => '<path d="M16.500 2h-3.300v13.300a2.700 2.700 0 1 1-2.700-2.700c.3 0 .5 0 .8.1V9.300a6 6 0 1 0 5.200 6V8.700a7.500 7.500 0 0 0 4.300 1.400V6.800a4.400 4.400 0 0 1-4.300-4.800z"/>',
	);
	if ( isset( $b[ $n ] ) ) {
		return '<svg class="i" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">' . $b[ $n ] . '</svg>';
	}
	return '<svg class="i" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ( isset( $p[ $n ] ) ? $p[ $n ] : $p['camera'] ) . '</svg>';
}
function sct_wa_btn( $label, $url = '', $class = 'btn wa' ) {
	echo '<a class="' . esc_attr( $class ) . '" href="' . esc_url( $url ? $url : sc_wa() ) . '" target="_blank" rel="noopener">' . sct_icon( 'whatsapp' ) . '<span>' . esc_html( $label ) . '</span></a>'; // phpcs:ignore WordPress.Security.EscapeOutput
}
function sct_social() {
	foreach ( array( 'facebook' => 'Facebook', 'instagram' => 'Instagram', 'youtube' => 'YouTube', 'tiktok' => 'TikTok' ) as $k => $l ) {
		if ( sc_get( $k ) ) {
			echo '<a href="' . esc_url( sc_get( $k ) ) . '" target="_blank" rel="noopener" aria-label="' . esc_attr( $l ) . '">' . sct_icon( $k ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
	}
}
/** Photo grid whose photos open full size. $items: id => gallery slug. */
function sct_grid( $items, $class = '' ) {
	echo '<div class="grid ' . esc_attr( $class ) . '" data-lightbox>';
	foreach ( $items as $id => $cat ) {
		$full = wp_get_attachment_image_src( $id, 'full' );
		if ( ! $full ) {
			continue;
		}
		$r = round( $full[1] / max( 1, $full[2] ), 3 );
		echo '<a href="' . esc_url( $full[0] ) . '" data-cat="' . esc_attr( $cat ) . '" style="--r:' . esc_attr( $r ) . '" data-w="' . (int) $full[1] . '" data-h="' . (int) $full[2] . '">' . sc_img( $id, '(max-width:700px) 60vw, ' . min( 960, (int) ( $r * 420 ) ) . 'px', array( 'style' => '' ) ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</div>';
}
function sct_head( $title, $text = '', $photo = 0 ) {
	?>
	<section class="phead">
		<?php if ( $photo ) : ?><div class="phead-img"><?php echo sc_img( $photo, '(max-width:800px) 100vw, 60vw', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'alt' => '' ) ); // phpcs:ignore ?></div><?php endif; ?>
		<div class="wrap"><h1><?php echo esc_html( $title ); ?></h1><?php if ( $text ) : ?><p><?php echo esc_html( $text ); ?></p><?php endif; ?></div>
	</section>
	<?php
}
function sct_rates( $group, $title ) {
	$rows = array_filter( sc_get( 'rates' ), function ( $r ) use ( $group ) {
		return $r['group'] === $group;
	} );
	if ( ! $rows ) {
		return;
	}
	echo '<div class="rates"><h3>' . esc_html( $title ) . '</h3><ul>';
	foreach ( $rows as $r ) {
		echo '<li><div><b>' . esc_html( $r['item'] ) . '</b><span>' . esc_html( $r['note'] ) . '</span></div><a href="' . esc_url( sc_wa_for( $r['item'] ) ) . '" target="_blank" rel="noopener" aria-label="' . esc_attr( 'Ask about ' . $r['item'] . ' on WhatsApp' ) . '">' . esc_html( sc_price( $r['price'] ) ) . '</a></li>';
	}
	echo '</ul></div>';
}
function sct_packages() {
	echo '<div class="packs">';
	foreach ( sc_get( 'packages' ) as $p ) {
		echo '<article class="' . ( $p['best'] ? 'best' : '' ) . '"><h3>' . esc_html( $p['name'] ) . '</h3><p class="price">' . esc_html( sc_price( $p['price'] ) ) . '</p><ul>';
		foreach ( array_filter( array_map( 'trim', explode( "\n", $p['items'] ) ) ) as $li ) {
			echo '<li>' . sct_icon( 'check' ) . esc_html( $li ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</ul>';
		sct_wa_btn( 'Ask on WhatsApp', sc_wa_for( $p['name'], 'Package' ) );
		echo '<a class="plain" href="' . esc_url( add_query_arg( 'package', rawurlencode( $p['name'] ), sc_page_url( 'about-contact' ) ) . '#contact' ) . '">Use the booking form</a></article>';
	}
	echo '</div><p class="pnote">' . esc_html( sc_get( 'price_note' ) ) . '</p>';
}
