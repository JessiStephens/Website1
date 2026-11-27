<?php
/**
 * Page not found.
 *
 * @package Sylvie_Sorrow
 */

get_header();
?>
<article class="ss-panel ss-generic ss-notfound">
	<h1 class="ss-display ss-foil ss-generic__title">This page doesn’t exist</h1>
	<p class="ss-prose">The link may be old or mistyped. Everything you need is one tap away:</p>
	<?php ss_render_midlinks(); ?>
</article>
<?php
get_footer();
