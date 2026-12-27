<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
/** Photos: file => array( alt text, face position, gallery ). */
function sc_seed_photos() {
	$p = array();
	foreach ( array(
		'hindu-weddings|hindu-wedding-couple-lamps|Hindu bride and groom in garlands beside glowing lamps|18% 40%',
		'hindu-weddings|hindu-wedding-bride-temple|Bride in an orange silk saree in front of a temple tower at dusk|55% 65%',
		'hindu-weddings|hindu-wedding-couple-mandapam|Bride and groom seated under a carved wedding mandapam|58% 45%',
		'hindu-weddings|hindu-wedding-fire-ritual|Bride and groom smiling during a Hindu wedding ritual|40% 50%',
		'hindu-weddings|hindu-wedding-bride-golden-veil|Smiling bride under a glowing golden veil|60% 45%',
		'hindu-weddings|hindu-wedding-blessing|Bride with folded hands receiving a blessing in the mandapam|55% 70%',
		'hindu-weddings|hindu-wedding-groom-ritual|Groom smiling as elders perform a wedding ritual|75% 55%',
		'hindu-weddings|hindu-wedding-bride-floating-lamps|Bride seated above floating lamps and lotus flowers|50% 25%',
		'hindu-weddings|hindu-wedding-bride-temple-steps|Bride in orange silk resting on red temple steps|25% 40%',
		'hindu-weddings|hindu-wedding-bride-evening-light|Bride in a purple saree looking up in evening light|60% 45%',
		'hindu-weddings|hindu-wedding-bride-jewellery|Bride looking down, showing her gold jewellery|60% 35%',
		'hindu-weddings|hindu-wedding-bride-smile|Smiling bride in a purple silk saree|45% 40%',
		'hindu-weddings|hindu-wedding-bride-details|Nine close details of a bride and her jewellery|50% 50%',
		'christian-weddings|wedding-couple-quiet-moment|Bride and groom resting their foreheads together in warm lamplight|50% 45%',
		'christian-weddings|wedding-bride-smiling-bouquet|Smiling bride in a white gown holding a bouquet|60% 42%',
		'christian-weddings|wedding-bride-under-veil|Close portrait of a bride looking out from under her veil|65% 25%',
		'christian-weddings|wedding-groom-portrait|Groom in a black suit seated against a red-lit wall|40% 48%',
		'christian-weddings|wedding-bride-staircase|Bride below a steel staircase, reflected in the floor|70% 55%',
		'christian-weddings|wedding-bride-looking-down|Bride looking down at her bouquet in a dark room|55% 50%',
		'christian-weddings|wedding-groom-monochrome|Black and white double portrait of a groom|50% 35%',
		'receptions|reception-couple-golden-light|Couple with foreheads touching beside flowers in golden light|80% 52%',
		'receptions|reception-couple-lotus-garlands|Couple wearing lotus garlands in front of a red reception stage|50% 28%',
		'receptions|reception-couple-bouquet|Couple in a navy suit and red lehenga holding a pink bouquet|50% 35%',
		'receptions|reception-bride-garden|Bride in red with her eyes closed in a sunlit garden|50% 65%',
		'receptions|reception-couple-two-frames|Two romantic frames of a couple in a navy suit and red lehenga|50% 50%',
		'pre-shoots|preshoot-couple-red-gown-beach|Couple on the beach with a red gown flying in the wind|50% 35%',
		'pre-shoots|preshoot-beach-panel-three|Couple in white walking along the shore|85% 50%',
		'pre-shoots|preshoot-arms-open|Couple in white with arms open at the edge of the sea|50% 62%',
		'pre-shoots|preshoot-couple-by-the-sea|Our Love Story pre-shoot design with a couple facing the sea|50% 70%',
		'pre-shoots|preshoot-love-composite|All you need is love pre-shoot design|50% 25%',
		'pre-shoots|preshoot-beach-story|A Beach Shoot Story, four frames of a couple by the sea|50% 50%',
		'proposals|proposal-floral-arch-sparklers|Couple under a floral arch on the beach with sparklers|50% 55%',
		'proposals|proposal-hug-by-the-sea|Couple hugging by the sea after a proposal|45% 55%',
		'proposals|proposal-beach-arch|Couple standing under a flower arch by the sea|50% 65%',
		'proposals|proposal-kiss-monochrome|Black and white proposal photo with friends taking pictures|50% 60%',
		'puberty-ceremonies|puberty-sunglasses-silk-saree|Girl in a purple silk saree and jewellery lowering her sunglasses|45% 32%',
		'puberty-ceremonies|puberty-bouquet-golden-light|Girl in a purple and gold saree with a bouquet at golden hour|50% 45%',
		'puberty-ceremonies|puberty-through-the-veil|Smiling girl in jewellery seen through a white veil|50% 35%',
		'birthdays|birthday-family-at-dusk|Parents lifting their laughing daughter against an evening sky|65% 62%',
		'birthdays|birthday-family-in-the-park|Parents hugging their baby son in a green park|38% 45%',
		'birthdays|birthday-family-blue-balloons|Family sitting on the grass with blue birthday balloons|45% 55%',
		'birthdays|birthday-pink-bicycle|Three beach photos of a little girl with a pink bike|50% 45%',
		'newborns|newborn-sleeping|Newborn asleep on a soft white blanket|50% 45%',
		'newborns|newborn-pink-flower|Sleeping baby wearing a large pink flower headband|50% 45%',
		'newborns|newborn-tiny-foot|A baby foot resting on a father\'s chest|50% 50%',
		'mom-to-be|mom-to-be-henna-baby-socks|Parents\' hands with henna holding tiny lilac baby socks|50% 50%',
		'mom-to-be|mom-to-be-coming-soon-beach|Expecting couple on the beach with a coming soon board|50% 65%',
		'portraits|portrait-bridal-green-saree|Portrait of a smiling woman in a green silk saree and gold jewellery|50% 28%',
	) as $row ) {
		list( $g, $file, $alt, $focus ) = explode( '|', $row );
		$p[ $file ] = array( $alt, $focus, $g );
	}
	return $p;
}
function sc_seed_galleries() {
	return array(
		'hindu-weddings'     => array( 'Hindu weddings', 'Garlands, lamps and every ritual in the mandapam.', 'Hindu Wedding Photography in Trincomalee | Shan Clicks', 'Hindu wedding photographs by Shan Clicks Photography, Trincomalee: bridal portraits, mandapam rituals and couples. Message us on WhatsApp.' ),
		'christian-weddings' => array( 'Christian weddings', 'Quiet looks, big smiles and the details in between.', 'Christian Wedding Photography in Trincomalee | Shan Clicks', 'Christian wedding photographs by Shan Clicks Photography, Trincomalee. View the gallery and message us on WhatsApp to check your date.' ),
		'receptions'         => array( 'Receptions', 'Garlands, colour and golden light with family around you.', 'Reception Photography in Trincomalee | Shan Clicks', 'Reception and couple photographs by Shan Clicks Photography, Trincomalee. See real work and enquire about your date.' ),
		'pre-shoots'         => array( 'Pre-shoots', 'Couple sessions by the sea before the big day.', 'Pre-shoot Photography by the Sea | Shan Clicks', 'Pre-wedding couple sessions on the beach by Shan Clicks Photography, Trincomalee, with designed save the date photos.' ),
		'proposals'          => array( 'Proposals', 'The question, the answer and the hug that follows.', 'Proposal Photography on the Beach | Shan Clicks', 'Beach proposal photographs by Shan Clicks Photography, Trincomalee. See real proposals and enquire on WhatsApp.' ),
		'puberty-ceremonies' => array( 'Puberty ceremonies', 'Silk, jewellery and flowers, photographed with care.', 'Puberty Ceremony Photography | Shan Clicks', 'Puberty ceremony photographs by Shan Clicks Photography in Trincomalee, Sri Lanka. See the gallery and book on WhatsApp.' ),
		'birthdays'          => array( 'Birthdays', 'First birthdays and family fun, indoors or outside.', 'Birthday Photography in Trincomalee | Shan Clicks', 'Birthday and family photographs by Shan Clicks Photography, Trincomalee. View real sessions and enquire on WhatsApp.' ),
		'newborns'           => array( 'Newborns', 'Sleepy faces and tiny feet, kept forever.', 'Newborn Photography in Trincomalee | Shan Clicks', 'Gentle newborn photographs by Shan Clicks Photography in Trincomalee, Sri Lanka. View the gallery and enquire.' ),
		'mom-to-be'          => array( 'Mom to be', 'The happy wait, photographed for the two of you.', 'Maternity Photography in Trincomalee | Shan Clicks', 'Maternity and mom to be photographs by Shan Clicks Photography, Trincomalee. View the gallery and book on WhatsApp.' ),
		'portraits'          => array( 'Portraits', 'Bridal, model and personal portraits.', 'Portrait Photography in Trincomalee | Shan Clicks', 'Bridal, model and personal portraits by Shan Clicks Photography, Trincomalee. View the gallery and enquire.' ),
	);
}
function sc_seed_services() {
	// title, text, icon, gallery, photo, on home page
	return array(
		array( 'Wedding Photography', 'Your ceremony, your people and the quiet moments between them.', 'rings', 'hindu-weddings', 'hindu-wedding-couple-lamps', 1 ),
		array( 'Birthday Photography', 'First birthdays, family parties and outdoor cake days.', 'cake', 'birthdays', 'birthday-family-at-dusk', 1 ),
		array( 'Puberty Ceremony', 'The silk, the jewellery and the celebration with family.', 'lotus', 'puberty-ceremonies', 'puberty-sunglasses-silk-saree', 1 ),
		array( 'Cradle Ceremony', 'Your newborn and the family gathered to bless them.', 'cradle', 'newborns', 'newborn-sleeping', 1 ),
		array( 'Haldi Ceremony', 'Turmeric, flowers and plenty of laughter.', 'leaf', '', '', 1 ),
		array( 'Portrait Sessions', 'Bridal, model and personal portraits.', 'camera', 'portraits', 'wedding-bride-under-veil', 1 ),
		array( 'Reception Photography', 'Stage, garlands and couple photos for your reception.', 'glass', 'receptions', 'reception-couple-lotus-garlands', 0 ),
		array( 'Pre-shoot Sessions', 'A relaxed couple session before the wedding, by the sea or in a garden.', 'heart', 'pre-shoots', 'preshoot-couple-red-gown-beach', 0 ),
		array( 'Newborn and Mom to Be', 'Maternity sessions and gentle first photos of your baby.', 'baby', 'mom-to-be', 'mom-to-be-henna-baby-socks', 0 ),
	);
}
function sc_seed_pages() {
	return array(
		'home'              => array( 'Home', '', 'Wedding and Event Photographer in Trincomalee | Shan Clicks', 'Wedding, birthday, puberty ceremony and portrait photography and videography in Trincomalee, Sri Lanka. See our work and book on WhatsApp.', 'reception-couple-golden-light' ),
		'portfolio'         => array( 'Portfolio', '', 'Portfolio: Weddings, Birthdays and Portraits | Shan Clicks', 'Real photographs by Shan Clicks Photography, Trincomalee: weddings, receptions, pre-shoots, birthdays, puberty ceremonies, newborns and portraits.', 'wedding-bride-smiling-bouquet' ),
		'services-packages' => array( 'Services & Packages', '', 'Photography Services and Packages in Trincomalee | Shan Clicks', 'Photography and videography services and packages for weddings, birthdays and family ceremonies in Trincomalee. Ask for a price on WhatsApp.', 'reception-couple-lotus-garlands' ),
		'albums-frames'     => array( 'Albums & Frames', '', 'Photo Albums and Frames in Trincomalee | Shan Clicks', 'Printed wedding and event albums, table frames and wall frames from Shan Clicks Photography, Trincomalee. Ask for sizes and prices.', 'reception-couple-bouquet' ),
		'about-contact'     => array( 'About & Contact', "Shan Clicks Photography is a photography and videography business in Sivapuri, Trincomalee. We photograph weddings, receptions, birthdays, puberty ceremonies, newborns and portraits.\n\nEvery photo on this website is our own work, made with families and couples who trusted us with their day.\n\nTell us your date and what you have in mind. We will answer on WhatsApp, by phone or by email.", 'About and Contact | Shan Clicks Photography, Trincomalee', 'Contact Shan Clicks Photography at No. 27 Sivapuri, Trincomalee. WhatsApp +94 75 680 7296 or send the booking form.', 'preshoot-arms-open' ),
		'privacy-policy'    => array( 'Privacy Policy', '', 'Privacy Policy | Shan Clicks Photography', 'How Shan Clicks Photography collects, uses, keeps and deletes the details you send through this website.', '' ),
	);
}
function sc_privacy_text() {
	$h = function ( $t ) {
		return "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">$t</h2>\n<!-- /wp:heading -->\n";
	};
	$p = function ( $t ) {
		return "<!-- wp:paragraph -->\n<p>$t</p>\n<!-- /wp:paragraph -->\n";
	};
	return $p( 'This page explains what Shan Clicks Photography does with the details you give us through this website. Last updated: ' . date_i18n( 'j F Y' ) . '.' )
		. $h( 'What we collect' ) . $p( 'When you send the booking form we receive your name, phone number, event type and message, and, if you add them, your email address, event date, location and chosen package. We also record the time you gave consent.' )
		. $h( 'Why we use it' ) . $p( 'We use these details only to answer your enquiry, prepare a price and arrange your booking. We do not sell them or use them for advertising.' )
		. $h( 'Where it is kept' ) . $p( 'Enquiries are stored in this website and sent to our email account. Only the people who run Shan Clicks Photography, and the hosting and email providers that keep the service running, can reach them.' )
		. $h( 'How long we keep it' ) . $p( 'Enquiries are deleted from the website after 12 months. Records of a confirmed booking may be kept longer where we need them for our accounts.' )
		. $h( 'WhatsApp, Facebook and Google Maps' ) . $p( 'Buttons on this website can open WhatsApp, Facebook or Google Maps. When you use them, those companies handle your details under their own privacy policies.' )
		. $h( 'Cookies' ) . $p( 'Visitors do not need an account and we do not use advertising or tracking cookies. If a map or video is shown on a page, its provider may set its own cookies.' )
		. $h( 'Photographs of people' ) . $p( 'We ask clients before we show their photographs, and a parent or guardian before we show a child. If you are in a photo on this website and want it removed, tell us and we will take it down.' )
		. $h( 'Your choices' ) . $p( 'You can ask to see, correct or delete the details we hold about you, or withdraw your consent, at any time.' )
		. $h( 'Contact' ) . $p( 'Shan Clicks Photography, No. 27 Sivapuri, Trincomalee, Sri Lanka. Email shanclicks97@gmail.com or call +94 75 680 7296.' );
}

function sc_seed_find( $file ) {
	$q = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_sc_seed', 'meta_value' => $file ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	return $q ? (int) $q[0] : 0;
}
function sc_page_url( $slug, $hash = '' ) {
	$pages = get_option( 'sc_pages', array() );
	return ( isset( $pages[ $slug ] ) ? get_permalink( $pages[ $slug ] ) : home_url( "/$slug/" ) ) . $hash;
}

/** Runs one setup step. Safe to run again: it never overwrites existing work. */
function sc_setup_step( $i ) {
	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	$photos = sc_seed_photos();
	$files  = array_keys( $photos );
	$total  = count( $files ) + 1;
	if ( $i < count( $files ) ) {
		$f = $files[ $i ];
		if ( ! sc_seed_find( $f ) ) {
			$tmp = wp_tempnam( $f );
			copy( SC_DIR . "seed/$f.webp", $tmp );
			$id = media_handle_sideload( array( 'name' => "shan-clicks-$f-" . strtolower( wp_generate_password( 6, false ) ) . '.webp', 'tmp_name' => $tmp ), 0 );
			if ( is_wp_error( $id ) ) {
				return $id;
			}
			update_post_meta( $id, '_sc_seed', $f );
			update_post_meta( $id, '_wp_attachment_image_alt', $photos[ $f ][0] );
			update_post_meta( $id, '_sc_focus', $photos[ $f ][1] );
			wp_update_post( array( 'ID' => $id, 'post_title' => $photos[ $f ][0] ) );
		}
		return array( 'done' => $i + 1, 'total' => $total, 'label' => 'Adding photo ' . ( $i + 1 ) . ' of ' . count( $files ) );
	}
	if ( ! get_option( 'sc_ready' ) ) {
		$n = 0;
		$g_ids = array();
		foreach ( sc_seed_galleries() as $slug => $g ) {
			$ids = array();
			foreach ( $photos as $f => $p ) {
				if ( $p[2] === $slug ) {
					$ids[] = sc_seed_find( $f );
				}
			}
			$id = wp_insert_post( array( 'post_type' => 'sc_gallery', 'post_status' => 'publish', 'post_title' => $g[0], 'post_name' => $slug, 'post_excerpt' => $g[1], 'menu_order' => ++$n ) );
			update_post_meta( $id, '_sc_ids', implode( ',', array_filter( $ids ) ) );
			update_post_meta( $id, '_sc_seo_title', $g[2] );
			update_post_meta( $id, '_sc_seo_desc', $g[3] );
			$g_ids[ $slug ] = $id;
		}
		foreach ( sc_seed_services() as $k => $s ) {
			$id = wp_insert_post( array( 'post_type' => 'sc_service', 'post_status' => 'publish', 'post_title' => $s[0], 'post_excerpt' => $s[1], 'menu_order' => $k + 1 ) );
			update_post_meta( $id, '_sc_icon', $s[2] );
			update_post_meta( $id, '_sc_link', $s[3] ? $g_ids[ $s[3] ] : 0 );
			update_post_meta( $id, '_sc_home', $s[5] ? '1' : '' );
			if ( $s[4] ) {
				set_post_thumbnail( $id, sc_seed_find( $s[4] ) );
			}
		}
		$pages = array();
		foreach ( sc_seed_pages() as $slug => $p ) {
			$content = 'privacy-policy' === $slug ? sc_privacy_text() : ( $p[1] ? '<!-- wp:paragraph --><p>' . str_replace( "\n\n", "</p><!-- /wp:paragraph -->\n<!-- wp:paragraph --><p>", $p[1] ) . '</p><!-- /wp:paragraph -->' : '' );
			$old     = get_posts( array( 'post_type' => 'page', 'name' => $slug, 'post_status' => array( 'publish', 'draft' ), 'numberposts' => 1 ) );
			$data    = array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $p[0], 'post_name' => $slug, 'post_content' => $content );
			if ( $old && 'draft' === $old[0]->post_status ) {
				$data['ID'] = $old[0]->ID; // The unused draft that WordPress makes.
			}
			$id = $old && 'publish' === $old[0]->post_status ? $old[0]->ID : wp_insert_post( wp_slash( $data ) );
			if ( 'privacy-policy' !== $slug ) {
				update_post_meta( $id, '_wp_page_template', "templates/$slug.php" );
			}
			update_post_meta( $id, '_sc_seo_title', $p[2] );
			update_post_meta( $id, '_sc_seo_desc', $p[3] );
			if ( $p[4] ) {
				set_post_thumbnail( $id, sc_seed_find( $p[4] ) );
			}
			$pages[ $slug ] = $id;
		}
		update_option( 'sc_pages', $pages );
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $pages['home'] );
		update_option( 'wp_page_for_privacy_policy', $pages['privacy-policy'] );
		update_option( 'blogname', 'Shan Clicks Photography' );
		update_option( 'blogdescription', 'Photography and videography in Trincomalee, Sri Lanka' );
		update_option( 'timezone_string', 'Asia/Colombo' );
		update_option( 'default_comment_status', 'closed' );
		$s                = get_option( 'sc_settings', array() );
		$s['hero_slides'] = array_map( 'sc_seed_find', array( 'reception-couple-golden-light', 'hindu-wedding-couple-mandapam', 'wedding-couple-quiet-moment' ) );
		update_option( 'sc_settings', $s );
		foreach ( array( 'hello-world' => 'post', 'sample-page' => 'page' ) as $slug => $type ) {
			$x = get_page_by_path( $slug, OBJECT, $type );
			if ( $x && $x->post_modified === $x->post_date ) {
				wp_trash_post( $x->ID );
			}
		}
		if ( wp_get_theme( 'shan-clicks-theme' )->exists() ) {
			switch_theme( 'shan-clicks-theme' );
		}
		global $wp_rewrite;
		$wp_rewrite->set_permalink_structure( '/%postname%/' );
		sc_register_types();
		flush_rewrite_rules();
		update_option( 'sc_ready', 1 );
	}
	return array( 'done' => $total, 'total' => $total, 'label' => 'Finished' );
}

add_action( 'wp_ajax_sc_setup', function () {
	check_ajax_referer( 'sc_setup' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( 'Not allowed.' );
	}
	$r = sc_setup_step( isset( $_POST['step'] ) ? absint( $_POST['step'] ) : 0 );
	is_wp_error( $r ) ? wp_send_json_error( $r->get_error_message() ) : wp_send_json_success( $r );
} );
add_action( 'admin_menu', function () {
	if ( ! get_option( 'sc_ready' ) ) {
		add_submenu_page( 'shan-clicks', 'First-time setup', 'First-time setup', 'manage_options', 'shan-clicks-setup', function () {
			echo '<div class="wrap"><h1>First-time setup</h1><p>This adds the photos, galleries, services and pages, and turns on the Shan Clicks design. It takes a minute or two. Keep this page open.</p>';
			if ( ! wp_get_theme( 'shan-clicks-theme' )->exists() ) {
				echo '<div class="notice notice-error inline"><p>Install the Shan Clicks theme ZIP first (Appearance, Themes, Add New, Upload Theme).</p></div></div>';
				return;
			}
			echo '<p><button class="button button-primary button-hero" id="sc-setup" data-nonce="' . esc_attr( wp_create_nonce( 'sc_setup' ) ) . '" data-home="' . esc_url( home_url( '/' ) ) . '">Set up my website</button></p><div class="sc-bar"><i></i></div><p id="sc-setup-out" role="status"></p></div>';
		} );
	}
} );
add_action( 'admin_notices', function () {
	if ( ! get_option( 'sc_ready' ) && current_user_can( 'manage_options' ) && ( ! isset( $_GET['page'] ) || 'shan-clicks-setup' !== $_GET['page'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		echo '<div class="notice notice-info"><p><strong>Shan Clicks:</strong> one step left. <a href="' . esc_url( admin_url( 'admin.php?page=shan-clicks-setup' ) ) . '">Set up my website</a></p></div>';
	}
} );
