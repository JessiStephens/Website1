<?php
/**
 * Helpers that print the pieces of each page.
 * The words and links themselves live in inc/site-data.php.
 *
 * @package Sylvie_Sorrow
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * URL of a file inside the theme's assets folder.
 *
 * @param string $path Path inside assets/.
 */
function ss_asset( $path ) {
	return get_template_directory_uri() . '/assets/' . ltrim( $path, '/' );
}

/**
 * URL of a page by slug ('home' is the front page). Works with any permalink setting.
 *
 * @param string $slug Page slug.
 */
function ss_url( $slug ) {
	static $cache = array();
	if ( isset( $cache[ $slug ] ) ) {
		return $cache[ $slug ];
	}
	if ( 'home' === $slug ) {
		$url = home_url( '/' );
	} else {
		$page = get_page_by_path( $slug, OBJECT, 'page' );
		$url  = ( $page && 'publish' === $page->post_status ) ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
	}
	$cache[ $slug ] = $url;
	return $url;
}

/**
 * Slug of the page being viewed: 'home', one of the link page slugs, or ''.
 */
function ss_current_slug() {
	if ( is_front_page() ) {
		return 'home';
	}
	if ( is_page() ) {
		return (string) get_post_field( 'post_name', get_queried_object_id() );
	}
	return '';
}

/**
 * Main menu items as slug => label.
 */
function ss_nav_items() {
	$items = array( 'home' => 'Home' );
	foreach ( ss_link_pages() as $slug => $page ) {
		$items[ $slug ] = $page['nav'];
	}
	return $items;
}

/**
 * Print the main menu list.
 */
function ss_render_nav() {
	$current = ss_current_slug();
	echo '<ul>';
	foreach ( ss_nav_items() as $slug => $label ) {
		printf(
			'<li><a href="%1$s"%2$s>%3$s</a></li>',
			esc_url( ss_url( $slug ) ),
			$slug === $current ? ' aria-current="page"' : '',
			esc_html( $label )
		);
	}
	echo '</ul>';
}

/**
 * Print the row of page links that sits in the middle of the home page stats.
 */
function ss_render_midlinks() {
	echo '<nav class="ss-midlinks" aria-label="Find me online">';
	foreach ( ss_link_pages() as $slug => $page ) {
		printf(
			'<a class="ss-pill" href="%1$s">%2$s</a>',
			esc_url( ss_url( $slug ) ),
			esc_html( $page['nav'] )
		);
	}
	echo '</nav>';
}

/**
 * Find a photo. First looks in the WordPress Media Library for an image
 * uploaded with the same file name (e.g. sylvie-portrait.jpg), then in the
 * theme's assets/img folder.
 *
 * @param string $file File name, e.g. sylvie-portrait.jpg.
 * @return array|null Attachment ID, or URL and size, or null if not found.
 */
function ss_find_photo( $file ) {
	static $cache = array();
	if ( array_key_exists( $file, $cache ) ) {
		return $cache[ $file ];
	}
	$found = null;
	$ids   = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'post_mime_type' => 'image',
			'name'           => sanitize_title( pathinfo( $file, PATHINFO_FILENAME ) ),
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);
	if ( $ids ) {
		$found = array( 'id' => (int) $ids[0] );
	} else {
		$path = get_template_directory() . '/assets/img/' . $file;
		if ( is_readable( $path ) ) {
			$size  = getimagesize( $path );
			$found = array(
				'url'    => ss_asset( 'img/' . $file ),
				'width'  => $size ? (int) $size[0] : 0,
				'height' => $size ? (int) $size[1] : 0,
			);
		}
	}
	$cache[ $file ] = $found;
	return $found;
}

/**
 * Print a photo (from the Media Library or the theme). Prints nothing if the
 * photo hasn't been uploaded yet.
 *
 * @param string $file    File name, e.g. sylvie-portrait.jpg.
 * @param string $alt     Alt text.
 * @param string $loading 'lazy' or 'eager'.
 */
function ss_photo( $file, $alt, $loading = 'lazy' ) {
	$photo = ss_find_photo( $file );
	if ( ! $photo ) {
		return;
	}
	if ( isset( $photo['id'] ) ) {
		echo wp_get_attachment_image( // Core function; returns escaped markup.
			$photo['id'],
			'full',
			false,
			array(
				'alt'      => $alt,
				'loading'  => $loading,
				'decoding' => 'async',
			)
		);
		return;
	}
	printf(
		'<img src="%1$s" alt="%2$s"%3$s loading="%4$s" decoding="async">',
		esc_url( $photo['url'] ),
		esc_attr( $alt ),
		$photo['width'] ? sprintf( ' width="%d" height="%d"', $photo['width'], $photo['height'] ) : '',
		esc_attr( $loading )
	);
}

/**
 * Inline SVG icons (static markup).
 *
 * @param string $name Icon name.
 */
function ss_icon( $name ) {
	$icons = array(
		'external' => '<svg class="ss-link__icon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M14 4h6v6"/><path d="M20 4l-9 9"/><path d="M19 14v4a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h4"/></svg>',
		'sunset'   => '<svg class="ss-dream__icon" viewBox="0 0 96 64" width="96" height="64" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M26 38a22 22 0 0 1 44 0"/><path d="M48 6v7M24.7 14.7l4.9 4.9M71.3 14.7l-4.9 4.9M12 38h7M77 38h7"/><path d="M6 46c7-3.5 12-3.5 19 0s12 3.5 19 0 12-3.5 19 0 12 3.5 19 0"/><path d="M18 55c6-3 10-3 16 0s10 3 16 0 10-3 16 0"/></svg>',
	);
	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

/**
 * Print one row in a link list.
 *
 * @param array $link Link data from ss_link_pages().
 */
function ss_render_link( $link ) {
	$name   = isset( $link['name'] ) ? $link['name'] : '';
	$detail = isset( $link['detail'] ) ? $link['detail'] : '';

	if ( ! empty( $link['url'] ) ) {
		printf(
			'<a class="ss-link" href="%1$s" target="_blank" rel="noopener"><span class="ss-link__name">%2$s</span><span class="ss-link__detail">%3$s</span>%4$s<span class="ss-sr"> (opens in a new tab)</span></a>',
			esc_url( $link['url'] ),
			esc_html( $name ),
			esc_html( $detail ),
			ss_icon( 'external' ) // Static SVG markup.
		);
		return;
	}

	echo '<div class="ss-link ss-link--split">';
	printf(
		'<span class="ss-link__name">%1$s</span><span class="ss-link__detail">%2$s</span>',
		esc_html( $name ),
		esc_html( $detail )
	);
	echo '<span class="ss-link__actions">';
	if ( ! empty( $link['phone'] ) ) {
		printf(
			'<a class="ss-chip" href="%1$s" aria-label="%2$s">Call</a><a class="ss-chip" href="%3$s" aria-label="%4$s">Text</a>',
			esc_url( 'tel:' . $link['phone'] ),
			esc_attr( 'Call ' . $detail ),
			esc_url( 'sms:' . $link['phone'] ),
			esc_attr( 'Text ' . $detail )
		);
	}
	if ( ! empty( $link['copy'] ) ) {
		printf(
			'<button type="button" class="ss-chip" data-copy="%1$s">Copy</button>',
			esc_attr( $link['copy'] )
		);
	}
	echo '</span></div>';
}

/**
 * Print a link page (Social media, Content, Payments, Contact).
 *
 * @param string $slug Key from ss_link_pages().
 */
function ss_render_link_page( $slug ) {
	$pages = ss_link_pages();
	if ( ! isset( $pages[ $slug ] ) ) {
		return;
	}
	$page      = $pages[ $slug ];
	$has_photo = ! empty( $page['photo'] ) && ss_find_photo( $page['photo'] );
	?>
	<article class="ss-panel ss-linkpage ss-linkpage--<?php echo esc_attr( $slug ); ?>">
		<header class="ss-linkpage__head">
			<h1 class="ss-display ss-foil ss-linkpage__title"><?php echo esc_html( $page['title'] ); ?></h1>
			<?php if ( ! empty( $page['intro'] ) ) : ?>
				<p class="ss-linkpage__intro"><?php echo esc_html( $page['intro'] ); ?></p>
			<?php endif; ?>
		</header>
		<div class="ss-linkpage__body<?php echo $has_photo ? '' : ' ss-linkpage__body--text'; ?>">
			<?php if ( $has_photo ) : ?>
				<figure class="ss-frame">
					<?php ss_photo( $page['photo'], $page['photo_alt'], 'eager' ); ?>
				</figure>
			<?php endif; ?>
			<ul class="ss-linklist">
				<?php foreach ( $page['links'] as $link ) : ?>
					<li><?php ss_render_link( $link ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</article>
	<?php
}

/**
 * Print the home page: photo and bio, stats four across with the page links
 * in the middle, and the dream date.
 */
function ss_render_home() {
	$brand  = ss_brand();
	$bio    = ss_bio();
	$groups = ss_stats();
	$dream     = ss_dream_date();
	$has_photo = ! empty( $bio['photo'] ) && ss_find_photo( $bio['photo'] );
	?>
	<article class="ss-panel ss-home">
		<section class="ss-intro<?php echo $has_photo ? '' : ' ss-intro--text'; ?>">
			<?php if ( $has_photo ) : ?>
				<figure class="ss-arch">
					<?php ss_photo( $bio['photo'], $bio['photo_alt'], 'eager' ); ?>
				</figure>
			<?php endif; ?>
			<div class="ss-intro__text">
				<h1 class="ss-display ss-foil ss-home__title"><?php echo esc_html( $brand['name'] ); ?></h1>
				<?php foreach ( $bio['paragraphs'] as $i => $paragraph ) : ?>
					<p class="<?php echo 0 === $i ? 'ss-lede' : 'ss-body'; ?>"><?php echo esc_html( $paragraph ); ?></p>
				<?php endforeach; ?>
			</div>
		</section>

		<section class="ss-details" aria-label="About Sylvie">
			<?php foreach ( $groups as $index => $group ) : ?>
				<?php
				if ( 1 === $index ) {
					ss_render_midlinks();
				}
				?>
				<h2 class="ss-details__title"><?php echo esc_html( $group['title'] ); ?></h2>
				<dl class="ss-spec">
					<?php foreach ( $group['items'] as $item ) : ?>
						<div class="ss-spec__item">
							<dt><?php echo esc_html( $item['label'] ); ?></dt>
							<dd>
								<?php if ( ! empty( $item['swatches'] ) ) : ?>
									<span class="ss-swatches" aria-hidden="true">
										<?php foreach ( $item['swatches'] as $hex ) : ?>
											<span style="--swatch: <?php echo esc_attr( $hex ); ?>"></span>
										<?php endforeach; ?>
									</span>
								<?php endif; ?>
								<?php echo esc_html( $item['value'] ); ?>
							</dd>
						</div>
					<?php endforeach; ?>
				</dl>
			<?php endforeach; ?>

			<div class="ss-dream">
				<?php echo ss_icon( 'sunset' ); // Static SVG markup. ?>
				<dl>
					<dt><?php echo esc_html( $dream['label'] ); ?></dt>
					<dd>
						<span class="ss-display ss-dream__title"><?php echo esc_html( $dream['title'] ); ?></span>
						<span class="ss-dream__place"><?php echo esc_html( $dream['place'] ); ?></span>
					</dd>
				</dl>
			</div>
		</section>
	</article>
	<?php
}

/**
 * Print one footer column listing a link page's links.
 *
 * @param string $slug Key from ss_link_pages().
 */
function ss_render_footer_column( $slug ) {
	$pages = ss_link_pages();
	if ( empty( $pages[ $slug ] ) ) {
		return;
	}
	$page = $pages[ $slug ];
	echo '<section class="ss-footer__col">';
	printf(
		'<h2><a href="%1$s">%2$s</a></h2>',
		esc_url( ss_url( $slug ) ),
		esc_html( $page['nav'] )
	);
	echo '<ul>';
	foreach ( $page['links'] as $link ) {
		if ( ! empty( $link['url'] ) ) {
			printf(
				'<li><a href="%1$s" target="_blank" rel="noopener">%2$s</a></li>',
				esc_url( $link['url'] ),
				esc_html( $link['name'] )
			);
		} elseif ( ! empty( $link['phone'] ) ) {
			printf(
				'<li><a href="%1$s">%2$s</a></li>',
				esc_url( 'tel:' . $link['phone'] ),
				esc_html( isset( $link['detail'] ) ? $link['detail'] : $link['name'] )
			);
		}
	}
	echo '</ul></section>';
}
