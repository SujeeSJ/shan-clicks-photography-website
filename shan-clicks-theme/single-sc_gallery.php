<?php
get_header();
$ids = sc_photo_ids( get_the_ID() );
sct_head( get_the_title(), get_the_excerpt(), get_post_thumbnail_id() ? get_post_thumbnail_id() : ( $ids ? $ids[0] : 0 ) );
?>
<section class="sec"><div class="wrap wide">
	<nav class="filters" aria-label="Galleries"><a href="<?php echo esc_url( sc_page_url( 'portfolio' ) ); ?>">All</a>
	<?php foreach ( sc_galleries() as $g ) : ?>
		<a href="<?php echo esc_url( get_permalink( $g ) ); ?>"<?php echo get_the_ID() === $g->ID ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $g->post_title ); ?></a>
	<?php endforeach; ?></nav>
	<?php $ids ? sct_grid( array_fill_keys( $ids, get_post()->post_name ) ) : print '<p>Photos are being added to this gallery.</p>'; ?>
	<p class="row mid"><?php sct_wa_btn( 'Ask about ' . strtolower( get_the_title() ), sc_wa_for( get_the_title() ) ); ?></p>
</div></section>
<?php
get_footer();
