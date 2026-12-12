<?php
/**
 * Pictures for items, collections and terms without an image.
 *
 * Where there is no thumbnail, the Tainacan plugin shows a gray square or a gray
 * icon. The theme draws its own picture of the kind of file instead: image,
 * audio, video, PDF, text, spreadsheet, presentation, compressed file, 3D model,
 * link, other file or no document. The pictures have no text, so they need no
 * translation, and no color of their own: a thin gray drawing on a faint
 * translucent gray, with the Tainacan symbol in gray as a watermark, which sits
 * on light and dark backgrounds and on any palette.
 * They are SVG drawn by the theme on request, and nothing in the plugin is
 * touched:
 *
 * - PHP: filter tainacan-get-the-mime-type-icon (item page, attachments,
 *   relationship metadata, terms);
 * - JavaScript: filter tainacan_get_the_mime_type_icon of wp.hooks (lists of
 *   items and blocks), plus a swap of the gray square that some blocks of the
 *   plugin write straight in the page;
 * - the templates of the theme (grid view mode, threads beside the item).
 *
 * Icons adapted from Lucide (https://lucide.dev), ISC license.
 *
 * @package tainacan-interface
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * How the pictures are drawn: 'line' (the theme's neutral drawings) or
 * 'original' (the pictures of the plugin).
 *
 * @return string
 */
function tainacan_interface_placeholder_mode() {
	return (string) tainacan_interface_opt( 'placeholder_style' );
}

/**
 * Whether the theme draws the pictures.
 *
 * @return bool
 */
function tainacan_interface_placeholder_on() {
	return 'original' !== tainacan_interface_placeholder_mode();
}

/**
 * The kinds of file the theme draws.
 *
 * @return array Kind => true.
 */
function tainacan_interface_placeholder_kinds() {
	return array_fill_keys( array( 'image', 'audio', 'video', 'pdf', 'text', 'sheet', 'slides', 'archive', 'model', 'url', 'attachment', 'empty' ), true );
}

/**
 * Which kind each document type or MIME type is. The same table goes to the
 * JavaScript, so both sides agree.
 *
 * @return array 'exact' => value => kind; 'prefix' => start => kind.
 */
function tainacan_interface_placeholder_rules() {
	return array(
		'exact'  => array(
			''                                        => 'empty',
			'empty'                                   => 'empty',
			'image'                                   => 'image',
			'audio'                                   => 'audio',
			'video'                                   => 'video',
			'text'                                    => 'text',
			'url'                                     => 'url',
			'embed'                                   => 'url',
			'attachment'                              => 'attachment',
			'application/pdf'                         => 'pdf',
			'text/csv'                                => 'sheet',
			'text/tab-separated-values'               => 'sheet',
			'application/msword'                      => 'text',
			'application/rtf'                         => 'text',
			'application/epub+zip'                    => 'text',
			'application/json'                        => 'text',
			'application/xml'                         => 'text',
			'application/vnd.oasis.opendocument.text' => 'text',
			'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'text',
			'application/vnd.ms-excel'                => 'sheet',
			'application/vnd.oasis.opendocument.spreadsheet' => 'sheet',
			'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'sheet',
			'application/vnd.ms-powerpoint'           => 'slides',
			'application/vnd.oasis.opendocument.presentation' => 'slides',
			'application/vnd.openxmlformats-officedocument.presentationml.presentation' => 'slides',
			'application/zip'                         => 'archive',
			'application/x-zip-compressed'            => 'archive',
			'application/vnd.rar'                     => 'archive',
			'application/x-rar-compressed'            => 'archive',
			'application/x-7z-compressed'             => 'archive',
			'application/x-tar'                       => 'archive',
			'application/gzip'                        => 'archive',
			'application/x-gzip'                      => 'archive',
		),
		'prefix' => array(
			'image/' => 'image',
			'audio/' => 'audio',
			'video/' => 'video',
			'model/' => 'model',
			'text/'  => 'text',
		),
	);
}

/**
 * The kind of a document type or MIME type.
 *
 * @param string $mime Document type ('empty', 'url', 'text') or MIME type.
 * @return string Kind.
 */
function tainacan_interface_placeholder_kind( $mime ) {
	$mime  = strtolower( trim( (string) $mime ) );
	$rules = tainacan_interface_placeholder_rules();
	if ( isset( $rules['exact'][ $mime ] ) ) {
		return $rules['exact'][ $mime ];
	}
	foreach ( $rules['prefix'] as $start => $kind ) {
		if ( 0 === strpos( $mime, $start ) ) {
			return $kind;
		}
	}
	return 'attachment';
}

/**
 * Whether a size name of the plugin is the small one (40px in the plugin).
 *
 * @param string $size Size as the plugin passes it ('_small', 'tainacan-small', 'thumbnail'...).
 * @return bool
 */
function tainacan_interface_placeholder_is_small( $size ) {
	return in_array( (string) $size, array( '_small', 'small', 'tainacan-small', 'thumbnail' ), true );
}

/**
 * The icon of a kind, drawn on a 24 x 24 grid with strokes.
 *
 * @param string $kind Kind.
 * @return string SVG shapes, constant markup of this file.
 */
function tainacan_interface_placeholder_icon( $kind ) {
	$file = '<path d="M14.5 2H6.5a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h11a2 2 0 0 0 2-2V7z"/><path d="M14 2v4.5a1 1 0 0 0 1 1h4.5"/>';

	switch ( $kind ) {
		case 'image':
			return '<rect x="3" y="3" width="18" height="18" rx="2.5"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.1-3.1a2 2 0 0 0-2.8 0L6 21"/>';
		case 'audio':
			return '<path d="M2.5 10.5v3"/><path d="M6.5 7v10"/><path d="M10.5 3.5v17"/><path d="M14.5 8v8"/><path d="M18.5 5.5v13"/><path d="M22 10.5v3"/>';
		case 'video':
			return '<rect x="2" y="4" width="20" height="16" rx="3"/><path d="M10 9.2v5.6a.5.5 0 0 0 .76.43l4.6-2.8a.5.5 0 0 0 0-.86l-4.6-2.8a.5.5 0 0 0-.76.43z" fill="currentColor"/>';
		case 'pdf':
			return '<path d="M16 2h-5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V7z"/><path d="M16 2v4a1 1 0 0 0 1 1h4"/><path d="M5.5 7.5V20a2 2 0 0 0 2 2h9"/><path d="M12.5 11.5h5"/><path d="M12.5 14.5h5"/>';
		case 'text':
			return $file . '<path d="M8.5 12.5h7"/><path d="M8.5 16h7"/><path d="M8.5 9h2.5"/>';
		case 'sheet':
			return $file . '<rect x="7.5" y="11" width="9" height="7" rx="0.6"/><path d="M7.5 14.5h9"/><path d="M12 11v7"/>';
		case 'slides':
			return '<path d="M2 3.5h20"/><path d="M20.5 3.5v10.5a2 2 0 0 1-2 2h-13a2 2 0 0 1-2-2V3.5"/><path d="m7.5 21 4.5-5 4.5 5"/><path d="M8 11.5l2.5-2.5 2 2 3.5-3.5"/>';
		case 'archive':
			return '<rect x="2" y="3" width="20" height="5" rx="1.2"/><path d="M4 8v11a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8"/><path d="M10 12h4"/>';
		case 'model':
			return '<path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/>';
		case 'url':
			return '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>';
		case 'attachment':
			return '<path d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.57a2 2 0 0 1-2.83-2.83l8.49-8.48"/>';
		default:
			return '<rect x="3" y="3" width="18" height="18" rx="2.5" stroke-dasharray="3.2 2.6"/><circle cx="9" cy="9" r="1.8"/><path d="m21 15-3.1-3.1a2 2 0 0 0-2.8 0L6 21"/>';
	}
}

/**
 * The symbol of the Tainacan brand, in one gray at three opacities: the three
 * tones of the brand manual (#a5cdd7, #7db9c3, #55a0af) become three depths of
 * the same gray, so the mark keeps its overlapping petals and has no color.
 * Drawn from assets/images/logo.svg (box x 262 to 313, y 0 to 54).
 *
 * @return string SVG shapes, constant markup of this file.
 */
function tainacan_interface_placeholder_mark() {
	return '<path fill-opacity="0.09" d="M289.442 23.553c3.225.85 6.654 2.06 10.253 3.738.999.466 1.941.949 2.828 1.446 7.426-8.261 8.249-15.995 3.032-21.212l-.004-.003-.003-.004c-5.222-5.222-12.965-4.393-21.235 3.052.478.859.943 1.768 1.392 2.731 1.677 3.598 2.887 7.028 3.737 10.252z"/><path fill-opacity="0.14" d="M268.543 35.115c-1.505 5.142-1.698 9.148-1.698 11.113 1.942 0 5.958-.194 11.122-1.709a48.457 48.457 0 0 1-4.993-4.497 48.305 48.305 0 0 1-4.431-4.907z"/><path fill-opacity="0.09" d="M274.736 21.827c2.059-3.151 4.65-6.414 7.913-9.676a43.829 43.829 0 0 1 1.663-1.58c-5.182-9.303-12.005-12.502-18.541-9.454l-.004.002-.005.002c-7.14 3.329-8.791 11.711-3.479 23.102l.142.298a37.71 37.71 0 0 1-.158-.425c1.983-.723 6.347-2.068 12.469-2.269zM302.522 28.737a43.4 43.4 0 0 1-1.6 1.686c-3.289 3.289-6.58 5.895-9.758 7.961-.215 6.056-1.547 10.375-2.263 12.344a37.71 37.71 0 0 1-.425-.158l.298.142c11.391 5.312 19.772 3.661 23.102-3.479l.002-.005.002-.004c3.036-6.514-.13-13.311-9.358-18.487z"/><path fill-opacity="0.14" d="M262.267 24.095c.048.132.101.274.158.425.815 2.141 2.594 6.104 6.118 10.595l.067-.228c1.15-3.855 3.038-8.332 6.126-13.06-6.122.201-10.486 1.546-12.469 2.268z"/><path fill-opacity="0.19" d="M289.442 23.553c-5.583-1.472-10.55-1.863-14.706-1.727-3.089 4.728-4.976 9.206-6.126 13.06l-.067.228a48.527 48.527 0 0 0 4.43 4.907 48.561 48.561 0 0 0 4.993 4.497l.231-.068c3.83-1.145 8.275-3.017 12.966-6.067.149-4.18-.235-9.19-1.721-14.83z"/><path fill-opacity="0.14" d="M289.442 23.553c-.85-3.225-2.06-6.654-3.738-10.253a42.863 42.863 0 0 0-1.392-2.731 43.829 43.829 0 0 0-1.663 1.58c-3.263 3.263-5.854 6.525-7.913 9.676 4.156-.135 9.123.257 14.706 1.728zM291.164 38.384c-4.691 3.05-9.136 4.922-12.966 6.067l-.231.068c4.455 3.479 8.382 5.241 10.509 6.051.151.057.293.11.425.158.716-1.969 2.047-6.288 2.263-12.344zM300.922 30.423a43.4 43.4 0 0 0 1.6-1.686 42.787 42.787 0 0 0-2.828-1.446c-3.598-1.678-7.028-2.888-10.253-3.738 1.487 5.639 1.87 10.649 1.722 14.831 3.179-2.066 6.47-4.672 9.759-7.961z"/>';
}

/**
 * The picture of a kind, as SVG: no text and no color of its own. A soft gray
 * gradient, the Tainacan symbol as a watermark behind it,
 * and the icon of the kind at the center.
 *
 * @param string $kind  Kind.
 * @param bool   $small The small version (40px): no watermark, bigger icon, thicker line.
 * @return string SVG document.
 */
function tainacan_interface_placeholder_svg( $kind, $small = false ) {
	$kinds = tainacan_interface_placeholder_kinds();
	$kind  = isset( $kinds[ $kind ] ) ? $kind : 'empty';
	$icon  = tainacan_interface_placeholder_icon( $kind );

	// Mid gray, at partial opacity: the same picture reads on white and on near black.
	$svg  = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 300 300" width="300" height="300" aria-hidden="true">';
	$svg .= '<defs><linearGradient id="tt2-ph-bg" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#808080" stop-opacity="0.05"/><stop offset="1" stop-color="#808080" stop-opacity="0.14"/></linearGradient></defs>';
	$svg .= '<rect width="300" height="300" fill="url(#tt2-ph-bg)"/>';
	if ( $small ) {
		$svg .= '<g transform="translate(78 78) scale(6)" fill="none" stroke="#808080" stroke-opacity="0.85" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" color="#808080">' . $icon . '</g>';
		return $svg . '</svg>';
	}
	// The symbol as a watermark, 4.2 times its size in the logo, centered (x 43 to 257, y 37 to 263).
	$svg .= '<g transform="translate(43 37) scale(4.2) translate(-262 0)" fill="#808080">' . tainacan_interface_placeholder_mark() . '</g>';
	// The icon over it, between y 117 and 183: a 16:9 crop of the square (y 66 to 234) shows it all, and it still reads on a 70px tile.
	$svg .= '<g transform="translate(117 117) scale(2.75)" fill="none" stroke="#808080" stroke-opacity="0.95" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" color="#808080">' . $icon . '</g>';
	return $svg . '</svg>';
}

/**
 * Version of the pictures in their address: changes with the theme.
 *
 * @return string
 */
function tainacan_interface_placeholder_version() {
	return substr( md5( TAINACAN_INTERFACE_VERSION . '|' . tainacan_interface_placeholder_mode() ), 0, 8 );
}

/**
 * Address of a picture.
 *
 * @param string $kind          Kind, or '__KIND__' for the template of the JavaScript.
 * @param string $size          's' (small) or 'm'; '__SIZE__' for the template.
 * @param int    $collection_id Unused: the pictures are the same everywhere. Kept for callers.
 * @return string
 */
function tainacan_interface_placeholder_url( $kind, $size = 'm', $collection_id = 0 ) {
	unset( $collection_id );
	return add_query_arg(
		array(
			'tt2-ph' => $kind,
			's'      => $size,
			'v'      => tainacan_interface_placeholder_version(),
		),
		home_url( '/' )
	);
}

/**
 * The collection of the page, 0 outside a collection.
 *
 * @return int
 */
function tainacan_interface_placeholder_collection() {
	return function_exists( 'tainacan_get_collection_id' ) ? (int) tainacan_get_collection_id() : 0;
}

/**
 * Address of the picture of an item without thumbnail, by its document.
 *
 * @param int  $item_id Item.
 * @param bool $small   The small version.
 * @return string '' when the theme does not draw the pictures.
 */
function tainacan_interface_item_placeholder( $item_id, $small = false ) {
	if ( ! tainacan_interface_placeholder_on() || ! class_exists( '\Tainacan\Entities\Item' ) ) {
		return '';
	}
	$item = new \Tainacan\Entities\Item( (int) $item_id );
	return tainacan_interface_placeholder_url( tainacan_interface_placeholder_kind( $item->get_document_mimetype() ), $small ? 's' : 'm' );
}

/**
 * Filter of the plugin: its picture for a document type becomes the theme's.
 *
 * @param string $src        Address of the picture of the plugin.
 * @param string $mime_type  Document type or MIME type.
 * @param string $image_size Size ('', '_medium', '_small').
 * @return string
 */
function tainacan_interface_placeholder_filter( $src, $mime_type = '', $image_size = '' ) {
	if ( ! tainacan_interface_placeholder_on() ) {
		return $src;
	}
	return tainacan_interface_placeholder_url(
		tainacan_interface_placeholder_kind( $mime_type ),
		tainacan_interface_placeholder_is_small( $image_size ) ? 's' : 'm'
	);
}
add_filter( 'tainacan-get-the-mime-type-icon', 'tainacan_interface_placeholder_filter', 10, 3 );

/**
 * Serves a picture: ?tt2-ph=<kind>&s=<s|m>&v=<version>.
 * Read-only and public; the address changes when the picture changes, so the
 * browser keeps it for a year.
 */
function tainacan_interface_placeholder_serve() {
	$kind = sanitize_key( tainacan_interface_query_arg( 'tt2-ph' ) );
	if ( '' === $kind || is_admin() ) {
		return;
	}
	$kinds = tainacan_interface_placeholder_kinds();
	if ( ! isset( $kinds[ $kind ] ) ) {
		status_header( 404 );
		exit;
	}
	$size  = tainacan_interface_query_arg( 's' );
	$small = ( 's' === $size );
	$svg   = tainacan_interface_placeholder_svg( $kind, $small );

	status_header( 200 );
	header( 'Content-Type: image/svg+xml; charset=utf-8' );
	header( 'Cache-Control: public, max-age=31536000, immutable' );
	header( 'X-Content-Type-Options: nosniff' );
	header( "Content-Security-Policy: default-src 'none'; style-src 'unsafe-inline'" );
	// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- an SVG image, not HTML: wp_kses() would need an SVG allow-list for markup this file builds from constants; it has no text and no value from the request.
	echo $svg; // tnc-check-ignore TNC-S05: an SVG image, not HTML; escaped where it is built (see the line above).
	exit;
}
add_action( 'init', 'tainacan_interface_placeholder_serve', 1 );

/**
 * Whether the page may show pictures drawn by the JavaScript of the plugin: the
 * block editor, the Tainacan pages (lists, collection, item, term) and the pages
 * with Tainacan blocks.
 *
 * @return bool
 */
function tainacan_interface_placeholder_needs_script() {
	$needed = is_admin() || tainacan_interface_is_list_page() || tainacan_interface_placeholder_collection() > 0;
	if ( ! $needed && is_singular() ) {
		$needed = false !== strpos( (string) get_post_field( 'post_content', get_queried_object_id() ), '<!-- wp:tainacan/' );
	}

	/**
	 * Filters whether the page loads the script of the pictures for what has no image.
	 *
	 * @param bool $needed Whether the page needs it.
	 */
	return (bool) apply_filters( 'tainacan_interface_placeholder_script', $needed );
}

/**
 * The JavaScript side: the filter of wp.hooks for the lists and blocks of the
 * plugin, and the swap of the gray square some blocks write in the page.
 */
function tainacan_interface_placeholder_script() {
	if ( ! tainacan_interface_placeholder_on() || ! tainacan_interface_placeholder_needs_script() ) {
		return;
	}
	wp_enqueue_script( 'tainacan-interface-placeholders', get_template_directory_uri() . '/assets/js/placeholders.js', array( 'wp-hooks' ), TAINACAN_INTERFACE_VERSION, false );
	wp_add_inline_script(
		'tainacan-interface-placeholders',
		'window.tainacanInterfacePlaceholders = ' . wp_json_encode(
			array_merge(
				tainacan_interface_placeholder_rules(),
				array( 'url' => tainacan_interface_placeholder_url( '__KIND__', '__SIZE__' ) )
			)
		) . ';',
		'before'
	);
}
add_action( 'wp_enqueue_scripts', 'tainacan_interface_placeholder_script' );
add_action( 'enqueue_block_editor_assets', 'tainacan_interface_placeholder_script' );
