<?php
/**
 * Page footer.
 *
 * @package Sylvie_Sorrow
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$ss_brand = ss_brand();
?>
	</main>
	<footer class="ss-footer">
		<div class="ss-wrap">
			<div class="ss-footer__grid">
				<?php
				ss_render_footer_column( 'social-media' );
				ss_render_footer_column( 'contact' );
				ss_render_footer_column( 'content' );
				?>
			</div>
			<div class="ss-footer__base">
				<p>&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php echo esc_html( $ss_brand['name'] ); ?></p>
				<p>For adults 18+ only.</p>
			</div>
		</div>
	</footer>
	<p class="ss-sr" id="ss-live" role="status" aria-live="polite"></p>
</div>
<?php wp_footer(); ?>
</body>
</html>
