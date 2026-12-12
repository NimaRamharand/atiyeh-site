<?php
/**
 * پیشخوان ← «محتوای سایت»: one screen per group in fields.php. Editors (and admins) can use it.
 * Each screen saves only its own keys; «بازگشت به متن اولیه» deletes them so the defaults show again.
 *
 * @package Atiyeh
 */

const ATIYEH_CONTENT_CAP = 'edit_pages';

add_action(
	'admin_menu',
	static function (): void {
		$groups = atiyeh_content_groups();
		$first  = array_key_first( $groups );
		add_menu_page( 'محتوای سایت', 'محتوای سایت', ATIYEH_CONTENT_CAP, 'atiyeh-content-' . $first, 'atiyeh_content_screen', 'dashicons-edit-page', 3 );
		foreach ( $groups as $slug => $group ) {
			add_submenu_page( 'atiyeh-content-' . $first, $group['title'], $group['title'], ATIYEH_CONTENT_CAP, 'atiyeh-content-' . $slug, 'atiyeh_content_screen' );
		}
	}
);

/** Group slug of the current screen, or ''. */
function atiyeh_content_current_group(): string {
	$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$slug = str_starts_with( $page, 'atiyeh-content-' ) ? substr( $page, 15 ) : '';
	return isset( atiyeh_content_groups()[ $slug ] ) ? $slug : '';
}

add_action(
	'admin_enqueue_scripts',
	static function (): void {
		if ( '' === atiyeh_content_current_group() ) {
			return;
		}
		wp_enqueue_media();
		$css = ATIYEH_DIR . '/assets/css/admin-content.css';
		$js  = ATIYEH_DIR . '/assets/js/admin-content.js';
		wp_enqueue_style( 'atiyeh-admin-content', atiyeh_asset( 'css/admin-content.css' ), array(), (string) filemtime( $css ) );
		wp_enqueue_script( 'atiyeh-admin-content', atiyeh_asset( 'js/admin-content.js' ), array( 'jquery' ), (string) filemtime( $js ), true );
	}
);

// Save / reset (runs before output so it can redirect).
add_action(
	'admin_init',
	static function (): void {
		if ( empty( $_POST['atiyeh_content_group'] ) ) {
			return;
		}
		$slug = sanitize_key( wp_unslash( $_POST['atiyeh_content_group'] ) );
		$group = atiyeh_content_groups()[ $slug ] ?? null;
		if ( ! $group || ! current_user_can( ATIYEH_CONTENT_CAP ) || ! check_admin_referer( 'atiyeh_content_' . $slug ) ) {
			wp_die( 'دسترسی مجاز نیست.' );
		}
		$saved = (array) get_option( 'atiyeh_content', array() );
		$reset = ! empty( $_POST['atiyeh_reset'] );
		$input = isset( $_POST['atiyeh'] ) ? (array) wp_unslash( $_POST['atiyeh'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- sanitised per field below.
		foreach ( $group['fields'] as $key => $def ) {
			if ( $reset ) {
				unset( $saved[ $key ] );
				continue;
			}
			$saved[ $key ] = atiyeh_content_sanitize( $def, $input[ $key ] ?? null );
		}
		update_option( 'atiyeh_content', $saved, false );
		wp_safe_redirect( add_query_arg( array( 'page' => 'atiyeh-content-' . $slug, 'updated' => $reset ? 'reset' : 'saved' ), admin_url( 'admin.php' ) ) );
		exit;
	}
);

/**
 * Sanitises one submitted value for a field definition.
 *
 * @param array $def   Field definition.
 * @param mixed $value Raw value.
 * @return mixed
 */
function atiyeh_content_sanitize( array $def, $value ) {
	switch ( $def['type'] ) {
		case 'repeater':
			$rows = array();
			foreach ( is_array( $value ) ? $value : array() as $raw ) {
				$row   = array();
				$empty = true;
				foreach ( $def['fields'] as $f => $fdef ) {
					$row[ $f ] = atiyeh_content_sanitize( $fdef, $raw[ $f ] ?? null );
					if ( ! in_array( $fdef['type'], array( 'icon', 'select' ), true ) && '' !== $row[ $f ] && array() !== $row[ $f ] ) {
						$empty = false;
					}
				}
				if ( ! $empty ) {
					$rows[] = $row;
				}
			}
			if ( ! empty( $def['max'] ) ) {
				$rows = array_slice( $rows, 0, (int) $def['max'] );
			}
			return $rows;
		case 'textarea':
			return sanitize_textarea_field( (string) $value );
		case 'html':
			return wp_kses( trim( (string) $value ), atiyeh_html_allowed() );
		case 'url':
			$value = trim( (string) $value );
			return '' === $value ? '' : ( str_starts_with( $value, '/' ) || str_starts_with( $value, '#' ) ? sanitize_text_field( $value ) : esc_url_raw( $value ) );
		case 'image':
			// Attachment ID, or a theme file name that was there before (kept unchanged).
			$value = (string) $value;
			return ctype_digit( $value ) ? (int) $value : sanitize_file_name( $value );
		case 'icon':
			return array_key_exists( (string) $value, atiyeh_icon_choices() ) ? (string) $value : 'check';
		case 'select':
			return array_key_exists( (string) $value, $def['options'] ) ? (string) $value : (string) array_key_first( $def['options'] );
		case 'lines':
			return array_map( 'sanitize_text_field', atiyeh_lines( (string) $value ) );
		default:
			return sanitize_text_field( (string) $value );
	}
}

/** The admin screen. */
function atiyeh_content_screen(): void {
	$slug  = atiyeh_content_current_group();
	$group = atiyeh_content_groups()[ $slug ] ?? null;
	if ( ! $group ) {
		return;
	}
	$updated = isset( $_GET['updated'] ) ? sanitize_key( wp_unslash( $_GET['updated'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	echo '<div class="wrap atiyeh-content">';
	printf( '<h1>محتوای سایت: %s</h1>', esc_html( $group['title'] ) );
	if ( 'saved' === $updated ) {
		echo '<div class="notice notice-success is-dismissible"><p>ذخیره شد. برای دیدن تغییر، صفحه سایت را تازه کنید.</p></div>';
	} elseif ( 'reset' === $updated ) {
		echo '<div class="notice notice-info is-dismissible"><p>متن‌های این بخش به حالت اولیه برگشت.</p></div>';
	}
	printf( '<p class="description atiyeh-content__intro">%s</p>', esc_html( $group['desc'] ) );
	echo '<form method="post" action="">';
	wp_nonce_field( 'atiyeh_content_' . $slug );
	printf( '<input type="hidden" name="atiyeh_content_group" value="%s">', esc_attr( $slug ) );
	foreach ( $group['fields'] as $key => $def ) {
		echo '<div class="atiyeh-field atiyeh-field--' . esc_attr( $def['type'] ) . '">';
		printf( '<label class="atiyeh-field__label" for="%s">%s</label>', esc_attr( atiyeh_content_id( $key ) ), esc_html( $def['label'] ) );
		atiyeh_content_input( $def, 'atiyeh[' . $key . ']', atiyeh_c( $key ), atiyeh_content_id( $key ) );
		if ( ! empty( $def['help'] ) ) {
			printf( '<p class="description">%s</p>', esc_html( $def['help'] ) );
		}
		echo '</div>';
	}
	echo '<p class="submit atiyeh-content__actions">';
	submit_button( 'ذخیره تغییرات', 'primary', 'submit', false );
	echo ' <button type="submit" name="atiyeh_reset" value="1" class="button atiyeh-reset" data-confirm="همه متن‌ها و تصاویر این صفحه به حالت اولیه برگردند؟">بازگشت به متن اولیه</button>';
	echo '</p></form></div>';
}

/** HTML id for a field name. */
function atiyeh_content_id( string $name ): string {
	return 'atiyeh-' . preg_replace( '/[^a-z0-9_-]+/i', '-', $name );
}

/**
 * Prints the input for one field.
 *
 * @param array  $def   Field definition.
 * @param string $name  Input name.
 * @param mixed  $value Current value.
 * @param string $id    Element id.
 */
function atiyeh_content_input( array $def, string $name, $value, string $id ): void {
	switch ( $def['type'] ) {
		case 'repeater':
			echo '<div class="atiyeh-repeater" data-max="' . (int) ( $def['max'] ?? 0 ) . '">';
			echo '<div class="atiyeh-repeater__rows">';
			foreach ( is_array( $value ) ? array_values( $value ) : array() as $i => $row ) {
				atiyeh_content_row( $def, $name, (string) $i, (array) $row );
			}
			echo '</div>';
			echo '<template class="atiyeh-repeater__template">';
			atiyeh_content_row( $def, $name, '__i__', array() );
			echo '</template>';
			echo '<button type="button" class="button atiyeh-repeater__add">+ افزودن ردیف</button>';
			echo '</div>';
			return;
		case 'textarea':
		case 'html':
			printf( '<textarea class="large-text" rows="%3$d" id="%1$s" name="%2$s">%4$s</textarea>', esc_attr( $id ), esc_attr( $name ), 'html' === $def['type'] ? 6 : 3, esc_textarea( (string) $value ) );
			return;
		case 'lines':
			printf( '<textarea class="large-text" rows="5" id="%1$s" name="%2$s">%3$s</textarea>', esc_attr( $id ), esc_attr( $name ), esc_textarea( implode( "\n", atiyeh_lines( $value ) ) ) );
			return;
		case 'url':
			printf( '<input type="text" dir="ltr" class="regular-text" id="%1$s" name="%2$s" value="%3$s" placeholder="/services/ یا https://…">', esc_attr( $id ), esc_attr( $name ), esc_attr( (string) $value ) );
			return;
		case 'image':
			$url = atiyeh_img( $value, 'medium' );
			echo '<div class="atiyeh-image">';
			printf( '<input type="hidden" id="%1$s" name="%2$s" value="%3$s" data-default="">', esc_attr( $id ), esc_attr( $name ), esc_attr( (string) $value ) );
			printf( '<span class="atiyeh-image__preview">%s</span>', $url ? '<img src="' . esc_url( $url ) . '" alt="">' : '<em>بدون تصویر</em>' );
			echo '<button type="button" class="button atiyeh-image__pick">انتخاب تصویر</button> <button type="button" class="button-link atiyeh-image__clear">حذف تصویر</button>';
			echo '</div>';
			return;
		case 'icon':
		case 'select':
			$options = 'icon' === $def['type'] ? atiyeh_icon_choices() : $def['options'];
			printf( '<select id="%1$s" name="%2$s">', esc_attr( $id ), esc_attr( $name ) );
			foreach ( $options as $k => $label ) {
				printf( '<option value="%1$s"%2$s>%3$s</option>', esc_attr( $k ), selected( (string) $value, (string) $k, false ), esc_html( $label ) );
			}
			echo '</select>';
			if ( 'icon' === $def['type'] ) {
				printf( '<span class="atiyeh-icon-preview" aria-hidden="true">%s</span>', atiyeh_icon( (string) $value ?: 'check', 20 ) ); // phpcs:ignore WordPress.Security.EscapeOutput
			}
			return;
		default:
			printf( '<input type="text" class="large-text" id="%1$s" name="%2$s" value="%3$s">', esc_attr( $id ), esc_attr( $name ), esc_attr( (string) $value ) );
	}
}

/**
 * One repeater row.
 *
 * @param array  $def  Repeater definition.
 * @param string $name Base input name.
 * @param string $i    Row index.
 * @param array  $row  Row values.
 */
function atiyeh_content_row( array $def, string $name, string $i, array $row ): void {
	echo '<div class="atiyeh-row">';
	echo '<div class="atiyeh-row__tools"><span class="atiyeh-row__n"></span>';
	echo '<button type="button" class="button-link atiyeh-row__up" aria-label="بالا">▲</button>';
	echo '<button type="button" class="button-link atiyeh-row__down" aria-label="پایین">▼</button>';
	echo '<button type="button" class="button-link atiyeh-row__remove">حذف ردیف</button></div>';
	echo '<div class="atiyeh-row__fields">';
	foreach ( $def['fields'] as $f => $fdef ) {
		$field_name = $name . '[' . $i . '][' . $f . ']';
		$field_id   = atiyeh_content_id( $field_name );
		echo '<div class="atiyeh-subfield atiyeh-subfield--' . esc_attr( $fdef['type'] ) . '">';
		printf( '<label for="%s">%s</label>', esc_attr( $field_id ), esc_html( $fdef['label'] ) );
		atiyeh_content_input( $fdef, $field_name, $row[ $f ] ?? ( 'icon' === $fdef['type'] ? 'check' : '' ), $field_id );
		echo '</div>';
	}
	echo '</div></div>';
}

/**
 * The «محتوای سایت» screen that holds a page's texts, or '' for pages whose text is in the editor.
 */
function atiyeh_content_group_for_page( int $post_id ): string {
	if ( $post_id && (int) get_option( 'page_on_front' ) === $post_id ) {
		return 'home';
	}
	$map = array( 'about' => 'about', 'company' => 'company', 'management' => 'team', 'licenses' => 'licenses', 'org-chart' => 'org', 'careers' => 'careers', 'contact' => 'contact', 'request' => 'contact', 'services' => 'services' );
	return $map[ (string) get_post_field( 'post_name', $post_id ) ] ?? '';
}

// Front end: admin-bar link to the matching content screen.
add_action(
	'admin_bar_menu',
	static function ( WP_Admin_Bar $bar ): void {
		if ( is_admin() || ! current_user_can( ATIYEH_CONTENT_CAP ) ) {
			return;
		}
		$group = is_front_page() ? 'home' : ( is_page() ? atiyeh_content_group_for_page( get_queried_object_id() ) : '' );
		if ( $group ) {
			$bar->add_node( array( 'id' => 'atiyeh-content', 'title' => 'ویرایش متن‌های این صفحه', 'href' => admin_url( 'admin.php?page=atiyeh-content-' . $group ) ) );
		}
	},
	80
);

// Page editor: on pages built by the theme, say where their texts and images are edited.
add_action(
	'enqueue_block_editor_assets',
	static function (): void {
		$screen = get_current_screen();
		$post   = get_post();
		if ( ! $screen || 'page' !== $screen->post_type || ! $post ) {
			return;
		}
		$group = atiyeh_content_group_for_page( (int) $post->ID );
		if ( ! $group ) {
			return;
		}
		$title = atiyeh_content_groups()[ $group ]['title'] ?? '';
		$msg   = 'متن‌ها و تصاویر این صفحه از منوی «محتوای سایت ← ' . $title . '» ویرایش می‌شوند.'
			. ( 'services' === $group ? ' متن و تصویر هر کارت خدمت در زیربرگه همان خدمت است (برگه‌ها ← خدمات ← نام خدمت).' : '' )
			. ' این‌جا فقط عنوان، «خلاصه» (متن زیر عنوان بالای صفحه) و «تصویر شاخص» (تصویر بالای صفحه) اثر دارد؛ متنی که در بدنه بنویسید، به‌عنوان مقدمه بالای صفحه نمایش داده می‌شود.';
		$js    = sprintf(
			'wp.domReady(function(){wp.data.dispatch("core/notices").createNotice("info",%s,{id:"atiyeh-content-where",isDismissible:false,actions:[{label:%s,url:%s}]});});',
			wp_json_encode( $msg ),
			wp_json_encode( 'رفتن به «محتوای سایت ← ' . $title . '»' ),
			wp_json_encode( admin_url( 'admin.php?page=atiyeh-content-' . $group ) )
		);
		wp_add_inline_script( 'wp-notices', $js );
	}
);
