<?php
/**
 * Page header: age gate, top ribbon, name and menu.
 *
 * @package Sylvie_Sorrow
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$ss_brand = ss_brand();
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script data-no-optimize="1" data-no-defer="1" data-cfasync="false">
/* Skip the age gate for visitors who already confirmed they're 18+ (saved for 30 days). */
(function (d) {
	d.className += ' ss-js';
	var ok = false;
	try { ok = /(?:^|;\s*)ss_age_ok=1/.test(document.cookie); } catch (e) {}
	if (!ok) { try { var t = +localStorage.getItem('ss_age_ok'); ok = t > 0 && Date.now() - t < 2592e6; } catch (e) {} }
	if (ok) { d.className += ' ss-age-ok'; }
})(document.documentElement);
</script>
<?php wp_head(); ?>
</head>
<body <?php body_class( 'ss' ); ?>>
<?php wp_body_open(); ?>
<div class="ss-sky" aria-hidden="true">
	<span class="ss-sky__wash"></span>
	<span class="ss-sky__sheen"></span>
	<span class="ss-sky__glitter"></span>
	<span class="ss-sky__glitter ss-sky__glitter--b"></span>
</div>
<?php get_template_part( 'parts/age-gate' ); ?>
<div class="ss-site" id="ss-site">
	<a class="ss-skip" href="#main">Skip to content</a>
	<a class="ss-ribbon" href="<?php echo esc_url( $ss_brand['ribbon_url'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $ss_brand['ribbon_text'] ); ?></a>
	<header class="ss-header">
		<div class="ss-wrap ss-header__row">
			<a class="ss-wordmark" href="<?php echo esc_url( ss_url( 'home' ) ); ?>"><?php echo esc_html( $ss_brand['name'] ); ?></a>
			<button class="ss-navtoggle" type="button" aria-controls="ss-nav" aria-expanded="false">
				<span class="ss-navtoggle__bars" aria-hidden="true"></span>
				<span>Menu</span>
			</button>
			<nav class="ss-nav" id="ss-nav" aria-label="Main">
				<?php ss_render_nav(); ?>
			</nav>
		</div>
	</header>
	<main id="main" class="ss-main ss-wrap">
