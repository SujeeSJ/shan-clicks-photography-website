<?php
/* Template Name: Albums and Frames */
get_header();
sct_head( get_the_title(), 'Printed albums for the shelf and frames for the wall.', get_post_thumbnail_id() );
$w = array();
foreach ( sc_galleries() as $g ) {
	$w[ $g->post_name ] = sc_photo_ids( $g->ID );
}
$at = function ( $g, $i ) use ( $w ) {
	return isset( $w[ $g ][ $i ] ) ? sc_img( $w[ $g ][ $i ], '(max-width:800px) 45vw, 420px' ) : '';
};
// phpcs:disable WordPress.Security.EscapeOutput
?>
<section class="sec"><div class="wrap duo rev">
	<div data-in><h2>Albums</h2><p>Your best photos, printed and bound so the family can sit down and look through them together.</p><?php sct_rates( 'albums', 'Album prices' ); ?></div>
	<div class="abook" data-in role="img" aria-label="Design preview of an open photo album"><div><?php echo $at( 'christian-weddings', 0 ); ?></div><div><?php echo $at( 'christian-weddings', 1 ) . $at( 'christian-weddings', 2 ); ?></div></div>
</div></section>
<section class="wall" aria-label="Design preview of framed photos"><div class="wrap">
	<div class="fr l"><?php echo $at( 'receptions', 0 ); ?></div><div class="fr m"><?php echo $at( 'birthdays', 0 ); ?></div><div class="fr s"><?php echo $at( 'newborns', 1 ); ?></div>
</div><p>Our photos shown in a frame preview. Ask us to see finished frames.</p></section>
<section class="sec"><div class="wrap duo">
	<div data-in><h2>Frames</h2><p>From a small frame for the desk to a large one for the living room. Choose the photo and we will help with the size.</p><p class="row"><?php sct_wa_btn( 'Ask about albums and frames', sc_wa_for( 'Albums and frames' ) ); ?></p></div>
	<div data-in><?php sct_rates( 'frames', 'Frame prices' ); ?><p class="pnote">Tell us the size you want and we will confirm the price.</p></div>
</div></section>
<?php
get_template_part( 'parts/cta' );
get_footer();
