<?php
/**
 * Any other page you add in WordPress (it shows the page's own content).
 *
 * @package Sylvie_Sorrow
 */

get_header();
?>
<article class="ss-panel ss-generic">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<h1 class="ss-display ss-foil ss-generic__title"><?php the_title(); ?></h1>
		<div class="ss-prose"><?php the_content(); ?></div>
	<?php endwhile; ?>
</article>
<?php
get_footer();
