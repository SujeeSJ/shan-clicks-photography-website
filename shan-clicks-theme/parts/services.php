<div class="cards">
<?php foreach ( sc_services( ! empty( $args['home'] ) ) as $s ) :
	$g   = (int) get_post_meta( $s->ID, '_sc_link', true );
	$url = empty( $args['home'] ) && $g ? get_permalink( $g ) : ( empty( $args['home'] ) ? sc_wa_for( $s->post_title ) : sc_page_url( 'services-packages', '#' . $s->post_name ) );
	$t   = explode( ' ', $s->post_title, 2 );
	$has = has_post_thumbnail( $s->ID );
	?>
	<a class="card<?php echo $has ? '' : ' none'; ?>" href="<?php echo esc_url( $url ); ?>" data-in>
		<span class="pic"><?php echo $has ? sc_img( get_post_thumbnail_id( $s->ID ), '(max-width:600px) 50vw, (max-width:1000px) 33vw, 260px' ) : file_get_contents( get_theme_file_path( 'assets/img/marigold.svg' ) ); // phpcs:ignore ?></span>
		<span class="lab"><?php echo sct_icon( get_post_meta( $s->ID, '_sc_icon', true ) ); // phpcs:ignore ?><span><b><?php echo esc_html( $t[0] ); ?></b> <?php echo esc_html( isset( $t[1] ) ? $t[1] : '' ); ?></span></span>
	</a>
<?php endforeach; ?>
</div>
