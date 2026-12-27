<?php
$pages = get_option( 'sc_pages', array() );
$photo = isset( $pages['portfolio'] ) ? get_post_thumbnail_id( $pages['portfolio'] ) : 0;
?>
<section class="cta"><?php if ( $photo ) : ?><div class="cta-img"><?php echo sc_img( $photo, '(max-width:800px) 100vw, 55vw', array( 'alt' => '' ) ); // phpcs:ignore ?></div><?php endif; ?>
	<div class="wrap"><h2>Tell us your date</h2><p>Send the date, place and event type. We will tell you if we are free and what it costs.</p>
	<p class="row"><?php sct_wa_btn( 'Book on WhatsApp' ); ?><a class="btn line" href="<?php echo esc_url( sc_page_url( 'about-contact', '#contact' ) ); ?>">Use the booking form</a></p></div></section>
