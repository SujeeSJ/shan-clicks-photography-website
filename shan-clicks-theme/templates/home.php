<?php
/* Template Name: Home */
get_header();
$slides = sc_get( 'hero_slides' );
?>
<section class="hero" aria-label="Welcome">
	<div class="slides">
		<?php foreach ( $slides as $i => $id ) : ?>
			<div class="slide<?php echo 0 === $i ? ' on' : ''; ?>"><?php echo sc_img( $id, '(max-width:800px) 70vw, 64vw', 0 === $i ? array( 'loading' => 'eager', 'fetchpriority' => 'high' ) : array( 'loading' => 'lazy', 'fetchpriority' => 'low' ) ); // phpcs:ignore ?></div>
		<?php endforeach; ?>
	</div>
	<i class="sh a"></i><i class="sh b"></i><i class="sh c"></i><i class="sh d"></i>
	<div class="wrap">
		<h1><span><?php echo esc_html( sc_get( 'hero_1' ) ); ?></span> <span class="big"><?php echo esc_html( sc_get( 'hero_2' ) ); ?></span> <span><?php echo esc_html( sc_get( 'hero_3' ) ); ?></span> <span class="big hot"><?php echo esc_html( sc_get( 'hero_4' ) ); ?></span></h1>
		<p><?php echo esc_html( sc_get( 'hero_text' ) ); ?></p>
		<div class="row">
			<a class="btn" href="<?php echo esc_url( sc_page_url( 'about-contact', '#contact' ) ); ?>"><?php echo sct_icon( 'cal' ); // phpcs:ignore ?><span>Book Your Session</span></a>
			<?php if ( sc_get( 'showreel' ) ) : ?>
				<a class="btn line" data-video href="<?php echo esc_url( sc_get( 'showreel' ) ); ?>" target="_blank" rel="noopener"><?php echo sct_icon( 'play' ); // phpcs:ignore ?><span>Watch Showreel</span></a>
			<?php else : ?>
				<a class="btn line" href="<?php echo esc_url( sc_page_url( 'portfolio' ) ); ?>"><?php echo sct_icon( 'photos' ); // phpcs:ignore ?><span>See Our Work</span></a>
			<?php endif; ?>
		</div>
	</div>
	<?php if ( count( $slides ) > 1 ) : ?><div class="dots" role="group" aria-label="Choose photo"><?php foreach ( $slides as $i => $id ) : ?><button aria-label="Photo <?php echo (int) $i + 1; ?>"<?php echo 0 === $i ? ' aria-current="true"' : ''; ?>></button><?php endforeach; ?></div><?php endif; ?>
	<svg class="wave" viewBox="0 0 1440 90" preserveAspectRatio="none" aria-hidden="true"><path class="w1" d="M0 12C140 14 270 70 420 72 330 84 160 78 0 70z"/><path class="w2" d="M900 62C1090 66 1230 8 1440 20V80H900z"/><path class="w0" d="M0 58C190 40 300 84 470 76 700 64 830 44 1010 58 1180 72 1290 34 1440 52V91H0z"/></svg>
</section>

<section class="sec"><div class="wrap wide">
	<header class="mid"><p class="eye"><span>Our Services</span></p><h2>Photography &amp; Videography</h2></header>
	<?php get_template_part( 'parts/services', null, array( 'home' => true ) ); ?>
</div></section>

<?php $lens = $slides[2] ?? $slides[1] ?? $slides[0] ?? 0; ?>
<?php if ( $lens ) : ?>
<section class="iris" aria-labelledby="iris-h"><div class="iris-in">
	<?php echo sc_img( $lens, '100vw' ); // phpcs:ignore ?>
	<div class="wrap wide"><h2 id="iris-h" data-still>See your day through our lens</h2><a class="btn" href="<?php echo esc_url( sc_page_url( 'portfolio' ) ); ?>"><?php echo sct_icon( 'photos' ); // phpcs:ignore ?><span>Open the portfolio</span></a></div>
</div></section>
<?php endif; ?>

<?php
$pick = array();
foreach ( sc_galleries() as $g ) {
	foreach ( array_slice( sc_photo_ids( $g->ID ), 0, 1 ) as $id ) {
		$pick[ $id ] = $g->post_name;
	}
}
$pick = array_slice( $pick, 0, 10, true );
?>
<section class="sec dark"><div class="wrap wide">
	<header class="split"><h2>Recent work</h2><p>Weddings, birthdays and family ceremonies we have photographed. Press any photo to see it full size.</p><a class="btn line" href="<?php echo esc_url( sc_page_url( 'portfolio' ) ); ?>">Open the portfolio</a></header>
	<?php sct_grid( $pick, 'home' ); ?>
</div></section>

<section class="sec"><div class="wrap duo">
	<?php $album = get_post_thumbnail_id( (int) ( get_option( 'sc_pages', array() )['albums-frames'] ?? 0 ) ); ?>
	<div class="framed" data-in><?php echo $album ? sc_img( $album, '(max-width:800px) 90vw, 440px' ) : ''; // phpcs:ignore ?></div>
	<div data-in><h2>Keep them on your wall, not only on your phone</h2><p>We print albums and frames for the photos you love most. Tell us the size you want and we will send you the price.</p><p class="row"><a class="btn" href="<?php echo esc_url( sc_page_url( 'albums-frames' ) ); ?>">See albums and frames</a></p></div>
</div></section>

<section class="sec tint"><div class="wrap">
	<header class="split"><h2>Packages</h2><p>Three simple starting points. We adjust each one to your event.</p></header>
	<?php sct_packages(); ?>
</div></section>
<?php
get_template_part( 'parts/cta' );
get_footer();
