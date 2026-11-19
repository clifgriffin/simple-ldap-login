<?php
/** Legacy filter checks, loaded by run.php after the authentication and LDAP checks. */

use SimpleLdapLogin\Settings;

list( $settings ) = sll_auth_setup();
$compat = new SimpleLDAPLogin( $settings );
add_filter( 'sll_get_setting', static function ( $value, $key ) { return 'base_dn' === $key ? 'dc=filtered' : $value; }, 10, 2 );
check( 'dc=filtered' === $compat->get_setting( 'base_dn' ), 'The legacy settings object passes the value and key to sll_get_setting.' );

list( , $client ) = sll_auth_setup();
$client->result = new WP_Error( 'sll_credentials', 'LDAP rejected the password.' );
sll_add_fallback( 'username' );
add_filter( 'sll_force_ldap', static function ( $recovery ) { check( true === $recovery, 'sll_force_ldap receives the legacy administrator exception.' ); return false; } );
check( is_wp_error( apply_filters( 'authenticate', null, 'admin', 'password' ) ), 'sll_force_ldap can remove the legacy administrator exception.' );

foreach ( array( false, true ) as $exclusive ) {
	list( , $client ) = sll_auth_setup( array( 'high_security' => ! $exclusive ) );
	$client->result = new WP_Error( 'sll_credentials', 'LDAP rejected the password.' );
	sll_add_fallback( 'username' );
	add_filter( 'sll_remove_default_authentication_hook', static function ( $value ) use ( $exclusive ) { check( ! $exclusive === $value, 'The legacy fallback filter receives the configured policy.' ); return $exclusive; } );
	$result = apply_filters( 'authenticate', null, 'alice', 'password' );
	check( $exclusive ? is_wp_error( $result ) : $result instanceof WP_User, 'The legacy fallback filter can allow or block local password login.' );
}

list( , $client ) = sll_auth_setup( array( 'create_users' => true, 'ol_login' => 'uid' ) );
$client->result = array( 'dn' => 'uid=New-User,dc=example,dc=com', 'uid' => array( 'New-User' ) );
$user_data_calls = 0;
add_filter( 'sll_user_data', static function ( $data ) use ( &$user_data_calls ) {
	++$user_data_calls;
	check( array() === array_diff( array( 'user_pass', 'user_login', 'user_nicename', 'user_email', 'display_name', 'first_name', 'last_name', 'user_url', 'role' ), array_keys( $data ) ), 'sll_user_data receives every legacy account field.' );
	check( 'new-user' === $data['user_nicename'], 'sll_user_data receives the lowercase LDAP login attribute as user_nicename.' );
	$data['user_nicename'] = 'filtered-name';
	$data['role'] = 'editor';
	return $data;
} );
check( apply_filters( 'authenticate', null, 'New-User', 'password' ) instanceof WP_User && 'filtered-name' === $GLOBALS['sll_test_inserted']['user_nicename'] && 'editor' === $GLOBALS['sll_test_inserted']['role'], 'sll_user_data changes reach account creation.' );
apply_filters( 'authenticate', null, 'New-User', 'password' );
check( 1 === $user_data_calls, 'sll_user_data runs only when an account is created.' );

$paths = SLL_TEST_PAID ? array( 'password', 'sso' ) : array( 'password' );
foreach ( $paths as $path ) {
	foreach ( array( array( true, true ), array( true, false ), array( false, true ) ) as list( $bound, $allowed ) ) {
		$client = SimpleLdapLogin\sll_ldap_setup( array( 'sso_search_user' => 'cn=reader,dc=example,dc=com', 'sso_search_user_password' => SimpleLdapLogin\Secrets::encrypt( 'secret' ) ) );
		$GLOBALS['sll_test_ldap']['bind_results'] = array( $bound );
		$GLOBALS['sll_test_ldap']['responses'][] = SimpleLdapLogin\sll_entries( array( 'dn' => 'uid=alice,dc=example,dc=com' ) );
		$seen = array();
		add_filter( 'sll_ldap_auth', static function ( $result ) use ( &$seen, $allowed ) { $seen[] = $result; return $allowed; } );
		$result = 'sso' === $path ? $client->authenticate_sso( 'alice' ) : $client->authenticate( 'alice', 'password' );
		check( array( $bound ) === $seen, 'sll_ldap_auth receives the actual bind result once for ' . $path . '.' );
		check( $bound && $allowed ? is_array( $result ) : is_wp_error( $result ), 'sll_ldap_auth can deny ' . $path . ' but cannot permit a failed bind.' );
	}
}

foreach ( array( false, true ) as $member ) {
	$client = SimpleLdapLogin\sll_ldap_setup( array( 'groups' => array( 'staff' ) ) );
	$GLOBALS['sll_test_ldap']['responses'] = array( SimpleLdapLogin\sll_entries( array( 'dn' => 'uid=alice,dc=example,dc=com' ) ), $member ? SimpleLdapLogin\sll_entries( array( 'dn' => 'cn=staff,dc=example,dc=com' ) ) : array( 'count' => 0 ) );
	$seen = array();
	add_filter( 'sll_user_has_groups', static function ( $result ) use ( &$seen, $member ) { $seen[] = $result; return ! $member; } );
	$result = $client->authenticate( 'alice', 'password' );
	check( array( $member ) === $seen && ( $member ? is_wp_error( $result ) && 'sll_groups' === $result->get_error_code() : is_array( $result ) ), 'sll_user_has_groups can allow or deny group access.' );
}

list( , $client ) = sll_auth_setup( array( 'user_meta_data' => array( array( 'telephoneNumber', 'phone', 'number' ) ) ) );
$client->result['telephonenumber'] = array( '(555) 123-4567' );
$metadata_calls = 0;
$metadata_expected = SLL_TEST_PAID ? array( 'phone' => '5551234567' ) : array();
add_filter( 'sll_user_meta_data', static function ( $values ) use ( &$metadata_calls, &$metadata_expected ) {
	++$metadata_calls;
	check( $metadata_expected === $values, 'sll_user_meta_data receives mapped values only with a licensed paid package.' );
	$values['phone'] = 'filtered';
	return $values;
} );
apply_filters( 'authenticate', null, 'alice', 'password' );
check( 1 === $metadata_calls && 'filtered' === get_user_meta( 1, 'phone_ldap', true ) && 'filtered' === get_user_meta( 1, 'phone_wp', true ), 'The metadata filter updates both legacy suffix keys in every edition.' );
$metadata_expected = array();
foreach ( array( 'expired', 'inactive', 'missing' ) as $status ) {
	$GLOBALS['sll_test_options']['sll_pro_license']['status'] = $status;
	if ( 'missing' === $status ) { unset( $GLOBALS['sll_test_options']['sll_pro_license'] ); }
	$before = $metadata_calls;
	apply_filters( 'authenticate', null, 'alice', 'password' );
	check( $before + 1 === $metadata_calls, 'The metadata filter runs with a ' . $status . ' license.' );
}

list( , $client ) = sll_auth_setup();
unset( $GLOBALS['sll_test_options']['sll_pro_license'] );
add_filter( 'sll_user_meta_data', static function ( $values ) { check( array() === $values, 'The metadata filter runs without saved mappings.' ); return array( 'custom' => 'callback value' ); } );
apply_filters( 'authenticate', null, 'alice', 'password' );
check( 'callback value' === get_user_meta( 1, 'custom_ldap', true ) && 'callback value' === get_user_meta( 1, 'custom_wp', true ), 'An integration can supply metadata without saved mappings or a license.' );
update_user_meta( 1, 'custom_wp', 'local edit' );
apply_filters( 'authenticate', null, 'alice', 'password' );
check( 'local edit' === get_user_meta( 1, 'custom_wp', true ), 'The shared filter keeps local edits while its value is unchanged.' );

list( , $client ) = sll_auth_setup( array( 'meta_data_suffix_wp' => 'capabilities' ) );
add_filter( 'sll_user_meta_data', static function () { return array( 'wp' => 'administrator', 'invalid' => array( 'nested' ) ); } );
apply_filters( 'authenticate', null, 'alice', 'password' );
check( array() === $GLOBALS['sll_test_meta'], 'The shared metadata filter rejects protected keys and non-scalar values.' );
list( , $client ) = sll_auth_setup();
add_filter( 'sll_user_meta_data', static function () { return false; } );
check( apply_filters( 'authenticate', null, 'alice', 'password' ) instanceof WP_User && array() === $GLOBALS['sll_test_meta'], 'A metadata filter can skip writes by returning false.' );

echo "Legacy filter checks passed.\n";
