<?php
/**
 * ================================================================
 *  YOUR SITE'S TEXT, STATS AND LINKS
 * ================================================================
 *  Everything you'd normally want to change lives in this file.
 *
 *  To edit: WordPress admin > Appearance > Theme File Editor >
 *  choose "inc/site-data.php" from the list on the right.
 *
 *   - Only change the words between the 'single quotes'.
 *   - Need an apostrophe in your text? Use a curly one ( ’ ) or type \'
 *   - Keep every comma, bracket and quote mark where it is.
 *   - Click "Update File". WordPress checks the file before saving,
 *     so a typo won't take your site down.
 *
 *  Each link has a 'name' (the label), an optional 'detail' (the
 *  smaller text on the right) and a 'url' (where it goes).
 * ================================================================
 *
 * @package Sylvie_Sorrow
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Site-wide details.
 */
function ss_brand() {
	return array(
		'name'        => 'Sylvie Sorrow',
		'description' => 'Sylvie Sorrow: alternative style, tattoos, piercings and a split tongue. Find my social media, content sites, payment options and contact info.',
		'ribbon_text' => 'Follow my free OnlyFans',
		'ribbon_url'  => 'https://onlyfans.com/sylvie_sorrow_free',
		'leave_url'   => 'https://www.google.com/',
	);
}

/**
 * Home page introduction.
 */
function ss_bio() {
	return array(
		'photo'      => 'sylvie-portrait.jpg',
		'photo_alt'  => 'Sylvie in a white beanie and clear glasses, wearing a white bikini, with tattooed arms',
		'paragraphs' => array(
			'I’m Sylvie Sorrow, and I provide in-person companionship and BDSM/Domination sessions in YOUR city!',
			'I’ve been turning heads and making dreams come true for years. I have a very alternative style, with lots of tattoos, some piercings, and a split tongue!',
		),
	);
}

/**
 * Home page stats, shown four across. The page links sit between
 * the first and second group.
 */
function ss_stats() {
	return array(
		array(
			'title' => 'The basics',
			'items' => array(
				array( 'label' => 'Height', 'value' => '5′ 4″' ),
				array( 'label' => 'Age', 'value' => '25' ),
				array( 'label' => 'Bust', 'value' => '34 DD' ),
				array( 'label' => 'Dress size', 'value' => 'US 5' ),
				array( 'label' => 'Shoe size', 'value' => 'US 7.5' ),
				array( 'label' => 'Hair', 'value' => 'Blonde, naturally brunette' ),
				array( 'label' => 'Eyes', 'value' => 'Green with an orange halo' ),
				array( 'label' => 'Surgeries', 'value' => 'Breast augmentation & orchiectomy' ),
			),
		),
		array(
			'title' => 'Getting to know me',
			'items' => array(
				array( 'label' => 'Background', 'value' => 'Small town in the Northwest USA' ),
				array( 'label' => 'Education', 'value' => 'Addiction science' ),
				array( 'label' => 'Available to', 'value' => 'Men, women & couples of all kinds' ),
				array( 'label' => 'Hobbies & fun', 'value' => 'Fashion, hiking, sailing, travelling & reading' ),
				array( 'label' => 'Favorite cuisines', 'value' => 'Japanese, Cajun & Greek' ),
				array( 'label' => 'Favorite drinks', 'value' => 'Ciders, milk tea, lemonades & sweet tea' ),
				array( 'label' => 'Favorite flowers', 'value' => 'Honeysuckle, snapdragons & peonies' ),
				array(
					'label'    => 'Favorite colors',
					'value'    => 'Purple, teal, pink & black',
					'swatches' => array( '#7b2fbe', '#1fb5a8', '#ff5fb0', '#0a0a0a' ),
				),
			),
		),
	);
}

/**
 * The dream date line at the bottom of the home page.
 */
function ss_dream_date() {
	return array(
		'label' => 'Dream date',
		'title' => 'Sunset at Cala Rossa',
		'place' => 'Favignana, Sicily',
	);
}

/**
 * The link pages. The key on the left of each block (for example
 * 'social-media') is the page's web address, so leave those as they are.
 */
function ss_link_pages() {
	return array(
		'social-media' => array(
			'nav'         => 'Social media',
			'title'       => 'Social Media',
			'intro'       => 'Follow me everywhere I post.',
			'description' => 'Follow Sylvie Sorrow on Facebook, TikTok, X and Instagram.',
			'photo'       => 'sylvie-lounging.jpg',
			'photo_alt'   => 'Sylvie lying across a bed with her feet kicked up, showing her split tongue',
			'links'       => array(
				array(
					'name' => 'Facebook',
					'url'  => 'https://www.facebook.com/share/192rAspbRQ/',
				),
				array(
					'name'   => 'TikTok',
					'detail' => '@s0rry_silly',
					'url'    => 'https://www.tiktok.com/@s0rry_silly',
				),
				array(
					'name'   => 'X',
					'detail' => '@SylvieSorrow',
					'url'    => 'https://x.com/SylvieSorrow',
				),
				array(
					'name'   => 'Instagram',
					'detail' => '@s0rry_silly',
					'url'    => 'https://www.instagram.com/s0rry_silly?hvrq=MXB4a3VweG56bDE2Ng==',
				),
			),
		),
		'content'      => array(
			'nav'         => 'Content',
			'title'       => 'All of My Content Sites',
			'intro'       => 'Every place you can find my content.',
			'description' => 'All of Sylvie Sorrow’s content sites: OnlyFans, Fansly, ManyVids and SextPanther.',
			'photo'       => 'sylvie-playful.jpg',
			'photo_alt'   => 'Sylvie leaning toward the camera with her split tongue out',
			'links'       => array(
				array(
					'name'   => 'Free OnlyFans',
					'detail' => '@sylvie_sorrow_free',
					'url'    => 'https://onlyfans.com/sylvie_sorrow_free',
				),
				array(
					'name'   => 'Subscription OnlyFans',
					'detail' => '@sylvie_sorrow',
					'url'    => 'https://onlyfans.com/sylvie_sorrow',
				),
				array(
					'name'   => 'Fansly',
					'detail' => '@sylvie_sorrow',
					'url'    => 'https://fansly.com/sylvie_sorrow',
				),
				array(
					'name'   => 'ManyVids',
					'detail' => 'SylvieSorrow',
					'url'    => 'https://sylviesorrow.manyvids.com',
				),
				array(
					'name'   => 'SextPanther',
					'detail' => '@sylviesorrow',
					'url'    => 'https://www.sextpanther.com/sylviesorrow',
				),
			),
		),
		'payments'     => array(
			'nav'         => 'Payments',
			'title'       => 'Payments Accepted',
			'intro'       => 'Tap an app to open it. For Zelle, copy the name below.',
			'description' => 'Ways to pay Sylvie Sorrow: Cash App, Venmo, PayPal, Revolut and Zelle.',
			'photo'       => 'sylvie-back.jpg',
			'photo_alt'   => 'Sylvie from behind, red and blue hair tucked under a white beanie',
			'links'       => array(
				array(
					'name'   => 'Cash App',
					'detail' => '$SylvieSorrow',
					'url'    => 'https://cash.app/$SylvieSorrow',
				),
				array(
					'name' => 'Venmo',
					'url'  => 'https://venmo.com/code?user_id=3109401544097792392&created=1795729579',
				),
				array(
					'name' => 'PayPal',
					'url'  => 'https://www.paypal.com/paypalme/jessiXXXsunshine',
				),
				array(
					'name'   => 'Revolut',
					'detail' => '@sylvie_sorrow',
					'url'    => 'https://revolut.me/sylvie_sorrow',
				),
				array(
					'name'   => 'Zelle',
					'detail' => 'PDXbabesLLC',
					'copy'   => 'PDXbabesLLC',
				),
			),
		),
		'contact'      => array(
			'nav'         => 'Contact',
			'title'       => 'Contact Info',
			'intro'       => 'Message me on whichever app you like best.',
			'description' => 'Reach Sylvie Sorrow on Telegram, WhatsApp, Signal or by phone.',
			'photo'       => 'sylvie-glance.jpg',
			'photo_alt'   => 'Sylvie looking back over her tattooed shoulder',
			'links'       => array(
				array(
					'name'   => 'Telegram',
					'detail' => '@SylvieS0rr0w',
					'url'    => 'https://t.me/SylvieS0rr0w',
				),
				array(
					'name'   => 'WhatsApp',
					'detail' => '+1 208-602-1092',
					'url'    => 'https://wa.me/12086021092?s=t',
				),
				array(
					'name' => 'Signal',
					'url'  => 'https://signal.me/#eu/aa-n4n69sye3bhX1VcEtVBHHW76h8pa4AZ0AtnB91KObe7RipE1A_L_a8eK1AMY5',
				),
				array(
					'name'   => 'Phone',
					'detail' => '208-602-1092',
					'phone'  => '+12086021092',
				),
			),
		),
	);
}
