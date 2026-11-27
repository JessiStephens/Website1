<?php
/**
 * 18+ age gate shown on a visitor's first visit.
 *
 * @package Sylvie_Sorrow
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$ss_brand = ss_brand();
?>
<div class="ss-gate" id="ss-gate" role="dialog" aria-modal="true" aria-labelledby="ss-gate-title" aria-describedby="ss-gate-text">
	<div class="ss-gate__card">
		<p class="ss-display ss-foil ss-gate__brand"><?php echo esc_html( $ss_brand['name'] ); ?></p>
		<h2 class="ss-gate__title" id="ss-gate-title">Adults only</h2>
		<p class="ss-gate__text" id="ss-gate-text">This site contains adult content. Enter only if you’re 18 or older, or the age of majority where you live.</p>
		<div class="ss-gate__actions">
			<button type="button" class="ss-btn ss-btn--foil" data-age-enter>I’m 18 or older</button>
			<a class="ss-btn ss-btn--ghost" href="<?php echo esc_url( $ss_brand['leave_url'] ); ?>">Leave</a>
		</div>
		<p class="ss-gate__note">Your answer is saved on this device for 30 days.</p>
		<noscript><p class="ss-gate__note">Turn on JavaScript in your browser to enter this site.</p></noscript>
	</div>
</div>
