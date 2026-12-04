<?php
/**
 * Optional custom layout for a form.
 *
 * A layout is HTML stored on the form, with a `{{field:name}}` placeholder
 * wherever a field control must appear. It lets a form keep sections, rows and
 * headings around its fields. Without a layout, the form renders its field list
 * in order, as before.
 *
 * @package Oli_Contact_Form
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Custom layout storage.
 */
class Oli_CF_Layout {

	/**
	 * Post meta key.
	 */
	const META = '_oli_cf_layout';

	/**
	 * Layout saved on a form, or an empty string.
	 *
	 * @param int $form_id Form ID.
	 * @return string
	 */
	public static function for_form( $form_id ) {
		$layout = get_post_meta( (int) $form_id, self::META, true );

		return is_string( $layout ) ? trim( $layout ) : '';
	}

	/**
	 * Save a layout on a form. An empty layout removes it.
	 *
	 * @param int    $form_id Form ID.
	 * @param string $layout  Layout HTML.
	 * @return void
	 */
	public static function save( $form_id, $layout ) {
		$layout = is_string( $layout ) ? trim( $layout ) : '';

		if ( '' === $layout ) {
			delete_post_meta( (int) $form_id, self::META );
			return;
		}

		update_post_meta( (int) $form_id, self::META, wp_slash( $layout ) );
	}
}
