<?php
/**
 * Files of the item: what kind each one is, and how the PDF document shows.
 *
 * The gallery and its lightbox are the Tainacan ones. The theme only changes
 * how a PDF document appears in the page, with no PDF library of its own:
 * on a computer the browser's own reader, in a frame that follows the width
 * of the page; on phones and tablets, where browsers do not show a PDF inside
 * a page (Chrome on Android) or show it as one long column (Safari on iOS),
 * the cover of the PDF and buttons that open it in the device's own reader
 * or download it. Without JavaScript the cover and a link are shown.
 *
 * @package tainacan-interface
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * What kind of file this is, from its MIME type.
 *
 * Images the browser cannot draw (TIFF, HEIC) count as images only when
 * WordPress generated a drawable size for them.
 *
 * @param string $mime  MIME type.
 * @param string $path  File path (for the .pdf fallback).
 * @param bool   $sized Whether WordPress generated intermediate sizes.
 * @return string image|video|audio|pdf|other
 */
function tainacan_interface_file_kind( $mime, $path, $sized ) {
	$drawable = array( 'image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/avif', 'image/bmp', 'image/svg+xml' );

	if ( 'application/pdf' === $mime || ( '' === $mime && '.pdf' === strtolower( substr( $path, -4 ) ) ) ) {
		return 'pdf';
	}
	if ( 0 === strpos( $mime, 'image/' ) ) {
		return in_array( $mime, $drawable, true ) || $sized ? 'image' : 'other';
	}
	if ( 0 === strpos( $mime, 'video/' ) ) {
		return 'video';
	}
	if ( 0 === strpos( $mime, 'audio/' ) ) {
		return 'audio';
	}
	return 'other';
}

/**
 * Description of one attachment, or null when it has no URL.
 *
 * @param int $attachment_id Attachment ID.
 * @return array|null { id, kind, url, src, filename }
 */
function tainacan_interface_file_describe( $attachment_id ) {
	$url = wp_get_attachment_url( $attachment_id );
	if ( ! is_string( $url ) || '' === $url ) {
		return null;
	}

	$mime  = (string) get_post_mime_type( $attachment_id );
	$path  = (string) wp_parse_url( $url, PHP_URL_PATH );
	$path  = rawurldecode( $path );
	$meta  = wp_get_attachment_metadata( $attachment_id );
	$sized = is_array( $meta ) && ! empty( $meta['sizes'] ) && is_array( $meta['sizes'] );
	$kind  = tainacan_interface_file_kind( $mime, $path, $sized );
	$src   = $url;

	if ( 'image' === $kind && ! in_array( $mime, array( 'image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/avif', 'image/svg+xml' ), true ) ) {
		// TIFF, HEIC, BMP: show the generated JPEG, keep the original for download.
		$large = wp_get_attachment_image_src( $attachment_id, 'large' );
		if ( is_array( $large ) && ! empty( $large[0] ) ) {
			$src = $large[0];
		}
	}

	return array(
		'id'       => (int) $attachment_id,
		'kind'     => $kind,
		'url'      => $url,
		'src'      => $src,
		'filename' => '' !== $path ? wp_basename( $path ) : $url,
	);
}

/**
 * Cover of a PDF: the preview WordPress made of the file, the item's
 * thumbnail, or the theme's "no image" drawing.
 *
 * @param int $attachment_id PDF attachment ID.
 * @param int $item_id       Item post ID.
 * @return string URL, may be empty.
 */
function tainacan_interface_pdf_cover( $attachment_id, $item_id ) {
	$preview = wp_get_attachment_image_src( $attachment_id, 'large' );
	if ( is_array( $preview ) && ! empty( $preview[0] ) ) {
		return $preview[0];
	}
	$thumbnail = get_the_post_thumbnail_url( $item_id, 'large' );
	if ( is_string( $thumbnail ) && '' !== $thumbnail ) {
		return $thumbnail;
	}
	return function_exists( 'tainacan_interface_placeholder_url' ) ? (string) tainacan_interface_placeholder_url( 'pdf', 'm' ) : '';
}

/**
 * The PDF document of the item page: the browser's reader on a computer, the
 * cover and two buttons on a touch screen.
 *
 * The actions are buttons, not links: Tainacan takes the first link of a
 * gallery slide as the trigger of its lightbox. Without JavaScript the link
 * stays in <noscript>.
 *
 * Steps aside when the Memorial COVID Toolkit already replaces the document.
 *
 * @param string $html Document HTML from Tainacan.
 * @param mixed  $item Item entity.
 * @return string
 */
function tainacan_interface_pdf_document( $html, $item ) {
	if ( defined( 'MCTK_VERSION' ) || ! tainacan_interface_is_item_page() ) {
		return $html;
	}
	if ( ! $item instanceof \Tainacan\Entities\Item || (int) $item->get_id() !== (int) get_queried_object_id() || 'attachment' !== $item->get_document_type() ) {
		return $html;
	}
	if ( post_password_required( $item->get_id() ) ) {
		return $html;
	}

	$file = tainacan_interface_file_describe( (int) $item->get_document() );
	if ( ! $file || 'pdf' !== $file['kind'] ) {
		return $html;
	}

	wp_enqueue_style( 'tainacan-interface-pdf' );
	wp_enqueue_script( 'tainacan-interface-pdf' );

	$cover = tainacan_interface_pdf_cover( $file['id'], (int) $item->get_id() );

	ob_start();
	?>
	<div class="tt2-pdf swiper-no-swiping" data-tt2-pdf data-src="<?php echo esc_url( $file['url'] ); ?>" data-title="<?php echo esc_attr( $file['filename'] ); ?>">
		<?php if ( '' !== $cover ) : ?>
			<img class="tt2-pdf__cover" src="<?php echo esc_url( $cover ); ?>" alt="" decoding="async">
		<?php endif; ?>
		<div class="tt2-pdf__actions" hidden>
			<button type="button" class="wp-element-button tt2-pdf__open" data-tt2-pdf-open><?php esc_html_e( 'Open the PDF', 'tainacan-interface' ); ?></button>
			<?php if ( ! get_theme_mod( 'tainacan_single_item_hide_download_document', false ) ) : ?>
				<button type="button" class="wp-element-button tt2-pdf__download" data-tt2-pdf-download><?php esc_html_e( 'Download', 'tainacan-interface' ); ?></button>
			<?php endif; ?>
		</div>
		<noscript>
			<p class="tt2-pdf__fallback"><a href="<?php echo esc_url( $file['url'] ); ?>" target="_blank" rel="noopener">
			<?php
			/* translators: %s: file name of the PDF. */
			echo esc_html( sprintf( __( 'Open the PDF: %s', 'tainacan-interface' ), $file['filename'] ) );
			?>
			</a></p>
		</noscript>
	</div>
	<?php
	return (string) ob_get_clean();
}
add_filter( 'tainacan-get-the-document', 'tainacan_interface_pdf_document', 20, 2 );

/**
 * Registers the small script and style of the PDF document; the filter above
 * enqueues them only on an item page whose document is a PDF.
 */
function tainacan_interface_pdf_register() {
	$uri = get_template_directory_uri();
	wp_register_style( 'tainacan-interface-pdf', $uri . '/assets/css/pdf-document.css', array(), TAINACAN_INTERFACE_VERSION );
	wp_register_script( 'tainacan-interface-pdf', $uri . '/assets/js/pdf-document.js', array(), TAINACAN_INTERFACE_VERSION, true );
	wp_localize_script(
		'tainacan-interface-pdf',
		'tainacanInterfacePdf',
		array(
			/* translators: %s: file name of the PDF. */
			'frameTitle' => __( 'PDF: %s', 'tainacan-interface' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'tainacan_interface_pdf_register', 5 );
