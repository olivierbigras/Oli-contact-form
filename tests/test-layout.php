<?php
/**
 * 0.4.2: custom layout rendering.
 *
 * @package Oli_Contact_Form
 */

require_once __DIR__ . '/bootstrap.php';

$fields = array(
	Oli_CF_Fields::make( 'text', 'first_name', 'First name', true ),
	Oli_CF_Fields::make( 'email', 'email', 'Email', true ),
	Oli_CF_Fields::make( 'textarea', 'notes', 'Notes', false ),
	Oli_CF_Fields::make( 'submit', 'submit', 'Send it', false ),
);

$layout = '<div class="section"><h3 class="title">About you</h3><div class="row"><div class="col"><p><label>First name</label><br />{{field:first_name}}</p></div><div class="col"><p><label>Email</label><br />{{ field:email }}</p></div></div></div><script>alert(1)</script><div class="send">{{field:submit}}</div><p>{{field:missing}}</p>';

$html = Oli_CF_Form_Parser::render_layout( $layout, $fields, 7 );

oli_cf_assert_true( false !== strpos( $html, '<h3 class="title">About you</h3>' ), 'layout keeps headings' );
oli_cf_assert_true( false !== strpos( $html, 'name="first_name"' ), 'layout places first_name control' );
oli_cf_assert_true( false !== strpos( $html, 'name="email"' ), 'layout places email control with spaces in placeholder' );
oli_cf_assert_true( false !== strpos( $html, 'oli-cf-submit' ) && false !== strpos( $html, 'Send it' ), 'layout places submit button' );
oli_cf_assert_true( false === strpos( $html, '{{field:' ), 'no placeholder left' );
oli_cf_assert_true( false !== strpos( $html, 'name="notes"' ), 'unplaced field appended' );
oli_cf_assert_true( strpos( $html, 'name="notes"' ) > strpos( $html, 'oli-cf-submit' ), 'unplaced field comes after the layout' );
oli_cf_assert_true( 1 === substr_count( $html, '<input type="email" name="email"' ), 'placed field not duplicated' );

echo "Layout tests passed.\n";
