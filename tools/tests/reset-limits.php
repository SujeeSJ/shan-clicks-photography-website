<?php
$p = get_option( 'sc_pages' );
update_post_meta( $p['home'], '_sc_seo_title', sc_seed_pages()['home'][2] );
global $wpdb;
// Test data only: rate-limit counters made by the test run.
$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient%sc_rate_%' OR option_name LIKE '_transient%sc_login_%'" );
echo count( get_posts( array( 'post_type' => 'sc_enquiry', 'post_status' => 'private', 'numberposts' => -1 ) ) ), " enquiries saved\n";
