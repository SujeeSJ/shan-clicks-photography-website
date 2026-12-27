<?php
get_header();
the_post();
sct_head( get_the_title() );
?>
<section class="sec"><div class="wrap text narrow"><?php the_content(); ?></div></section>
<?php
get_footer();
