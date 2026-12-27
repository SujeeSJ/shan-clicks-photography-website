<?php
/* Template Name: Portfolio */
get_header();
sct_head( get_the_title(), 'Real couples, families and celebrations photographed by Shan Clicks.', get_post_thumbnail_id() );
$all  = array();
$rows = array();
foreach ( sc_galleries() as $g ) {
	$rows[ $g->post_name ] = array();
	foreach ( sc_photo_ids( $g->ID ) as $id ) {
		$rows[ $g->post_name ][] = $id;
	}
}
for ( $i = 0; $i < ( $rows ? max( array_map( 'count', $rows ) ) : 0 ); $i++ ) { // Mix the galleries together.
	foreach ( $rows as $slug => $ids ) {
		if ( isset( $ids[ $i ] ) && ! isset( $all[ $ids[ $i ] ] ) ) {
			$all[ $ids[ $i ] ] = $slug;
		}
	}
}
?>
<section class="sec"><div class="wrap wide">
	<div class="filters" role="group" aria-label="Choose a gallery"><button aria-pressed="true" data-f="">All</button>
	<?php foreach ( sc_galleries() as $g ) : if ( ! empty( $rows[ $g->post_name ] ) ) : ?>
		<button aria-pressed="false" data-f="<?php echo esc_attr( $g->post_name ); ?>"><?php echo esc_html( $g->post_title ); ?></button>
	<?php endif; endforeach; ?></div>
	<p class="sr" role="status" id="count"></p>
	<?php sct_grid( $all ); ?>
</div></section>
<?php
get_template_part( 'parts/cta' );
get_footer();
