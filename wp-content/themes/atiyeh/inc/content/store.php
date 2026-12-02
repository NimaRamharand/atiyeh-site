<?php
/**
 * Reading operator-edited content. Everything is stored in one option, `atiyeh_content`
 * (content key => value); a key that was never saved returns its default from fields.php.
 *
 * @package Atiyeh
 */

/** Saved content (all keys). */
function atiyeh_content_saved(): array {
	static $saved = null;
	if ( null === $saved ) {
		$saved = (array) get_option( 'atiyeh_content', array() );
	}
	return $saved;
}

/** Forget the cached option (after saving). */
function atiyeh_content_flush(): void {
	wp_cache_delete( 'atiyeh_content', 'options' );
}

/**
 * Value of a content key: the saved value, or the default when nothing (or an empty value) was saved.
 *
 * @param string $key Content key, e.g. «home.about_title».
 * @return mixed
 */
function atiyeh_c( string $key ) {
	$saved = atiyeh_content_saved();
	$type  = atiyeh_content_fields()[ $key ]['type'] ?? 'text';
	if ( array_key_exists( $key, $saved ) ) {
		// A saved list may be intentionally empty; a saved empty text/image falls back to the default.
		if ( in_array( $type, array( 'repeater', 'lines' ), true ) || ( '' !== $saved[ $key ] && null !== $saved[ $key ] ) ) {
			return $saved[ $key ];
		}
	}
	return atiyeh_content_fields()[ $key ]['default'] ?? '';
}

/** Escaped plain text of a content key. */
function atiyeh_ct( string $key ): string {
	return esc_html( (string) atiyeh_c( $key ) );
}

/**
 * Rows of a repeater key, each row completed with the row fields' keys (missing → '').
 *
 * @param string $key Repeater key.
 * @return array<int, array<string, mixed>>
 */
function atiyeh_rows( string $key ): array {
	$def  = atiyeh_content_fields()[ $key ] ?? array();
	$rows = atiyeh_c( $key );
	$out  = array();
	foreach ( is_array( $rows ) ? $rows : array() as $row ) {
		$clean = array();
		foreach ( array_keys( $def['fields'] ?? array() ) as $f ) {
			$clean[ $f ] = $row[ $f ] ?? '';
		}
		$out[] = $clean;
	}
	return $out;
}

/** Lines value → array of non-empty strings (accepts a saved array or a text block). */
function atiyeh_lines( $value ): array {
	$list = is_array( $value ) ? $value : preg_split( '/\r?\n/', (string) $value );
	return array_values( array_filter( array_map( 'trim', $list ), 'strlen' ) );
}

/**
 * Image URL of an image value: an attachment ID (uploaded by the operator) or a file name in assets/img.
 *
 * @param mixed  $value Value.
 * @param string $size  Attachment size.
 */
function atiyeh_img( $value, string $size = 'large' ): string {
	if ( is_numeric( $value ) && (int) $value > 0 ) {
		return (string) wp_get_attachment_image_url( (int) $value, $size );
	}
	return is_string( $value ) && '' !== $value ? atiyeh_asset( 'img/' . ltrim( $value, '/' ) ) : '';
}

/** Alt text of an image value («» for theme files). */
function atiyeh_img_alt( $value, string $fallback = '' ): string {
	if ( is_numeric( $value ) && (int) $value > 0 ) {
		$alt = (string) get_post_meta( (int) $value, '_wp_attachment_image_alt', true );
		return '' !== $alt ? $alt : $fallback;
	}
	return $fallback;
}

/** Link value → URL: «/path/» is made absolute on the current site; anything else is used as given. */
function atiyeh_link( string $value ): string {
	if ( '' === $value ) {
		return '';
	}
	return str_starts_with( $value, '/' ) ? home_url( $value ) : $value;
}

/** Limited HTML allowed in «html» fields. */
function atiyeh_html_allowed(): array {
	return array(
		'strong' => array(),
		'b'      => array(),
		'em'     => array(),
		'br'     => array(),
		'a'      => array( 'href' => true, 'target' => true, 'rel' => true ),
	);
}

/** Safe output of an «html» field. */
function atiyeh_ch( string $key ): string {
	return wp_kses( (string) atiyeh_c( $key ), atiyeh_html_allowed() );
}
