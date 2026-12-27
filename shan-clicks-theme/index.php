<?php
get_header();
sct_head( is_404() ? 'That page is not here' : 'Shan Clicks Photography', is_404() ? 'The link may be old or mistyped.' : '' );
?>
<section class="sec"><div class="wrap text narrow">
	<?php while ( ! is_404() && have_posts() ) : the_post(); ?><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php the_excerpt(); endwhile; ?>
	<p class="row"><a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">Go to the home page</a><a class="btn line" href="<?php echo esc_url( sc_page_url( 'portfolio' ) ); ?>">See our work</a></p>
</div></section>
<?php
get_footer();
