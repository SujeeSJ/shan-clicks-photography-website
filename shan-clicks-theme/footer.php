</main>
<footer class="foot"><div class="wrap">
	<div><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/logo-light.webp' ) ); ?>" width="760" height="294" alt="Shan Clicks Photography" loading="lazy">
		<p>Photography and videography in Trincomalee, Sri Lanka.</p><p class="soc"><?php sct_social(); ?></p></div>
	<nav aria-label="Footer"><h2>Pages</h2>
		<?php foreach ( sc_seed_pages() as $slug => $p ) : ?>
			<a href="<?php echo esc_url( 'home' === $slug ? home_url( '/' ) : sc_page_url( $slug ) ); ?>"><?php echo esc_html( $p[0] ); ?></a>
		<?php endforeach; ?></nav>
	<div><h2>Contact</h2>
		<?php foreach ( array( 'phone1', 'phone2' ) as $k ) : ?>
			<a href="<?php echo esc_url( sc_wa( '', 'phone2' === $k ) ); ?>" target="_blank" rel="noopener"><?php echo sct_icon( 'whatsapp' ) . esc_html( sc_get( $k ) ); // phpcs:ignore ?></a>
		<?php endforeach; ?>
		<a href="mailto:<?php echo esc_attr( sc_get( 'email' ) ); ?>"><?php echo sct_icon( 'mail' ) . esc_html( sc_get( 'email' ) ); // phpcs:ignore ?></a>
		<a href="<?php echo esc_url( sc_get( 'map_link' ) ); ?>" target="_blank" rel="noopener"><?php echo sct_icon( 'pin' ) . esc_html( sc_get( 'address' ) ); // phpcs:ignore ?></a></div>
	<p class="copy">&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> Shan Clicks Photography. All photographs are our own work.</p>
</div></footer>
<?php sct_wa_btn( 'Chat on WhatsApp', '', 'float' ); ?>
<?php wp_footer(); ?>
</body>
</html>
