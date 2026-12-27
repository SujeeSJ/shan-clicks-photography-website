<?php
/* Template Name: Services and Packages */
get_header();
sct_head( get_the_title(), 'Photography and videography for the days your family will talk about for years.', get_post_thumbnail_id() );
?>
<section class="sec"><div class="wrap svcs">
	<?php foreach ( sc_services() as $s ) : $g = (int) get_post_meta( $s->ID, '_sc_link', true ); $has = has_post_thumbnail( $s->ID ); ?>
	<article id="<?php echo esc_attr( $s->post_name ); ?>" data-in>
		<div class="pic<?php echo $has ? '' : ' none'; ?>"><?php echo $has ? sc_img( get_post_thumbnail_id( $s->ID ), '(max-width:700px) 92vw, 400px' ) : file_get_contents( get_theme_file_path( 'assets/img/marigold.svg' ) ); // phpcs:ignore ?></div>
		<h2><?php echo sct_icon( get_post_meta( $s->ID, '_sc_icon', true ) ) . esc_html( $s->post_title ); // phpcs:ignore ?></h2>
		<p><?php echo esc_html( $s->post_excerpt ); ?></p>
		<p class="links"><?php if ( $g ) : ?><a href="<?php echo esc_url( get_permalink( $g ) ); ?>">See photos</a><?php endif; ?><a href="<?php echo esc_url( sc_wa_for( $s->post_title ) ); ?>" target="_blank" rel="noopener">Ask on WhatsApp</a></p>
	</article>
	<?php endforeach; ?>
</div></section>
<section class="sec tint" id="packages"><div class="wrap">
	<header class="split"><h2>Packages</h2><p>Three simple starting points. We adjust each one to your event.</p></header>
	<?php sct_packages(); sct_rates( 'services', 'Price list' ); ?>
</div></section>
<section class="sec"><div class="wrap">
	<header class="split"><h2>How booking works</h2></header>
	<ol class="steps"><li><b>Send your date</b>Use WhatsApp or the booking form. Tell us the event, date and place.</li><li><b>Get your price</b>We tell you if we are free and send a price for what you need.</li><li><b>Confirm the plan</b>We agree the hours, places and photos that matter most to you.</li></ol>
</div></section>
<?php
get_template_part( 'parts/cta' );
get_footer();
