<?php
/**
 * Fallback template (blog posts, archives and anything else).
 *
 * @package Sylvie_Sorrow
 */

get_header();
?>
<article class="ss-panel ss-generic">
	<?php if ( have_posts() ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<section class="ss-generic__entry">
				<h2 class="ss-display ss-foil ss-generic__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
				<div class="ss-prose"><?php the_excerpt(); ?></div>
			</section>
		<?php endwhile; ?>
	<?php else : ?>
		<h1 class="ss-display ss-foil ss-generic__title">Nothing here yet</h1>
		<p class="ss-prose"><a href="<?php echo esc_url( ss_url( 'home' ) ); ?>">Go to the home page</a></p>
	<?php endif; ?>
</article>
<?php
get_footer();
