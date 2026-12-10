<?php
/**
 * Plugin Name: WP Google Authorship
 * Plugin URI: https://mer.vin/google-plus-author
 * Description: Google Plus Profile Picture appear in Google Search. Very easy to implement. Just 4 step process. Including Google authorship for multiple authors and multisite.
 * Version: 2.1.1
 * Requires at least: 5.0
 * Requires PHP: 7.4
 * Author: Mervin Praison
 * Author URI: https://mer.vin
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: google-plus-author
 *
 * @package WP Google Authorship
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'GOOGLE_PLUS_AUTHOR_VERSION', '2.1.1' );

/**
 * Echoes the Google Authorship link for the current post author.
 */
function google_plus_author() {
	echo wp_kses(
		google_plus_author_short(),
		array(
			'a' => array(
				'href'  => array(),
				'rel'   => array(),
				'title' => array(),
			),
		)
	);
}

/**
 * Returns the escaped Google Authorship link HTML ([googleplusauthor]).
 *
 * @return string
 */
function google_plus_author_short() {
	global $post;

	if ( ! $post || ! isset( $post->ID ) ) {
		return '';
	}

	$author_id            = get_post_field( 'post_author', $post->ID );
	$gplus_author_name    = (string) get_the_author_meta( 'prefname', $author_id );
	$gplus_author_display = (string) get_the_author_meta( 'display_name', $author_id );
	$gplus_author_url     = (string) get_the_author_meta( 'gplusauthor', $author_id );

	$authorizing = ( '' !== $gplus_author_name ) ? $gplus_author_name : $gplus_author_display;
	$rel         = is_author() ? 'author' : 'me';

	return sprintf(
		'<a href="%s" rel="%s" title="%s">%s</a>',
		esc_url( $gplus_author_url ),
		esc_attr( $rel ),
		esc_attr(
			sprintf(
				/* translators: %s: author name */
				__( 'Google Plus Profile for %s', 'google-plus-author' ),
				$authorizing
			)
		),
		esc_html( $authorizing )
	);
}

add_shortcode( 'googleplusauthor', 'google_plus_author_short' );
add_action( 'show_user_profile', 'google_plus_author_profile_fields' );
add_action( 'edit_user_profile', 'google_plus_author_profile_fields' );

/**
 * Renders the Google Plus profile fields on user profile screens.
 *
 * @param WP_User $user User object being edited.
 */
function google_plus_author_profile_fields( $user ) {
	wp_nonce_field( 'gplus_author_update', 'gplus_author_nonce' );
	?>
	<h3><?php esc_html_e( 'Google Plus profile information', 'google-plus-author' ); ?></h3>

	<table class="form-table">
		<tr>
			<th><label for="gplusauthor"><?php esc_html_e( 'Google Plus Profile URL', 'google-plus-author' ); ?></label></th>
			<td>
				<input type="text" name="gplusauthor" id="gplusauthor" value="<?php echo esc_attr( (string) get_the_author_meta( 'gplusauthor', $user->ID ) ); ?>" class="regular-text" /><br />
				<span class="description"><?php esc_html_e( 'Please enter your Google Plus Profile URL. (with "https://plus.google.com/1234567890987654321")', 'google-plus-author' ); ?></span>
			</td>
		</tr>
		<tr>
			<th><label for="prefname"><?php esc_html_e( 'Preferred Name', 'google-plus-author' ); ?></label></th>
			<td>
				<input type="text" name="prefname" id="prefname" value="<?php echo esc_attr( (string) get_the_author_meta( 'prefname', $user->ID ) ); ?>" class="regular-text" /><br />
				<span class="description"><?php esc_html_e( 'Enter Your Preferred Name', 'google-plus-author' ); ?></span>
			</td>
		</tr>
	</table>
	<?php
}

add_action( 'personal_options_update', 'google_plus_author_profile_save' );
add_action( 'edit_user_profile_update', 'google_plus_author_profile_save' );

/**
 * Saves Google Plus profile fields on profile update.
 *
 * @param int $user_id User ID being saved.
 * @return bool|void
 */
function google_plus_author_profile_save( $user_id ) {
	if ( ! isset( $_POST['gplus_author_nonce'] ) ) {
		return false;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['gplus_author_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'gplus_author_update' ) ) {
		return false;
	}

	if ( ! current_user_can( 'edit_user', $user_id ) ) {
		return false;
	}

	if ( isset( $_POST['gplusauthor'] ) ) {
		update_user_meta( $user_id, 'gplusauthor', esc_url_raw( wp_unslash( $_POST['gplusauthor'] ) ) );
	}
	if ( isset( $_POST['prefname'] ) ) {
		update_user_meta( $user_id, 'prefname', sanitize_text_field( wp_unslash( $_POST['prefname'] ) ) );
	}
}
