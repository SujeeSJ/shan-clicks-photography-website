<?php
/* Template Name: About and Contact */
get_header();
$sea = get_page_by_path( 'pre-shoots', OBJECT, 'sc_gallery' );
$sea = $sea ? sc_photo_ids( $sea->ID ) : array();
sct_head( 'About Shan Clicks', 'A photography and videography business in Sivapuri, Trincomalee.', isset( $sea[1] ) ? $sea[1] : 0 );
?>
<section class="sec"><div class="wrap duo about">
	<div class="framed" data-in><?php echo sc_img( get_post_thumbnail_id(), '(max-width:800px) 90vw, 480px' ); // phpcs:ignore ?></div>
	<div class="text" data-in><?php the_post(); the_content(); ?><p class="row"><?php sct_wa_btn( 'Chat on WhatsApp' ); ?><a class="btn line" href="<?php echo esc_url( sc_page_url( 'portfolio' ) ); ?>">See our work</a></p></div>
</div></section>
<section class="sec tint" id="contact"><div class="wrap contact">
	<div><h2>Contact and booking</h2>
		<ul class="reach">
			<li><?php echo sct_icon( 'whatsapp' ); // phpcs:ignore ?><div><b>WhatsApp</b><a href="<?php echo esc_url( sc_wa() ); ?>" target="_blank" rel="noopener"><?php echo esc_html( sc_get( 'phone1' ) ); ?></a><a href="<?php echo esc_url( sc_wa( '', true ) ); ?>" target="_blank" rel="noopener"><?php echo esc_html( sc_get( 'phone2' ) ); ?></a></div></li>
			<li><?php echo sct_icon( 'phone' ); // phpcs:ignore ?><div><b>Call</b><a href="tel:+<?php echo esc_attr( sc_digits( sc_get( 'phone1' ) ) ); ?>"><?php echo esc_html( sc_local( sc_get( 'phone1' ) ) ); ?></a><a href="tel:+<?php echo esc_attr( sc_digits( sc_get( 'phone2' ) ) ); ?>"><?php echo esc_html( sc_local( sc_get( 'phone2' ) ) ); ?></a></div></li>
			<li><?php echo sct_icon( 'mail' ); // phpcs:ignore ?><div><b>Email</b><a href="mailto:<?php echo esc_attr( sc_get( 'email' ) ); ?>"><?php echo esc_html( sc_get( 'email' ) ); ?></a></div></li>
			<li><?php echo sct_icon( 'pin' ); // phpcs:ignore ?><div><b>Studio address</b><span><?php echo esc_html( sc_get( 'address' ) ); ?></span><a href="<?php echo esc_url( sc_get( 'map_link' ) ); ?>" target="_blank" rel="noopener">Open in Google Maps</a></div></li>
			<?php if ( sc_get( 'facebook' ) ) : ?><li><?php echo sct_icon( 'facebook' ); // phpcs:ignore ?><div><b>Facebook</b><a href="<?php echo esc_url( sc_get( 'facebook' ) ); ?>" target="_blank" rel="noopener">Shan Clicks Photography</a></div></li><?php endif; ?>
		</ul>
	</div>
	<div class="panel"><h3>Booking form</h3><?php $sc_notes = sc_booking_form(); ?></div>
</div></section>
<script>window.scNotes=<?php echo wp_json_encode( $sc_notes, JSON_HEX_TAG ); ?></script>
<?php if ( sc_get( 'map_embed' ) ) : ?>
<section class="map"><iframe src="<?php echo esc_url( sc_get( 'map_embed' ) ); ?>" title="Map to Shan Clicks Photography" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe></section>
<?php endif;
get_footer();
