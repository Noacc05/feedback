<?php
/**
 * Plugin Name: Feedback Core
 * Description: Safe starter plugin for Feedback site features.
 * Version: 1.1.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: Feedback
 * License: GPL-2.0-or-later
 * Text Domain: feedback-core
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FEEDBACK_CORE_VERSION', '1.1.0' );

function feedback_core_loaded() {
	load_plugin_textdomain( 'feedback-core', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
}
add_action( 'plugins_loaded', 'feedback_core_loaded' );

/** Content types used by the magazine's issue archive and release schedule. */
function feedback_core_register_content_types() {
	register_post_type(
		'feedback_issue',
		array(
			'labels' => array(
				'name' => __( 'Issues', 'feedback-core' ),
				'singular_name' => __( 'Issue', 'feedback-core' ),
				'add_new_item' => __( 'Add New Issue', 'feedback-core' ),
				'edit_item' => __( 'Edit Issue', 'feedback-core' ),
			),
			'public' => true,
			'has_archive' => true,
			'rewrite' => array( 'slug' => 'issues' ),
			'menu_icon' => 'dashicons-book-alt',
			'show_in_rest' => true,
			'supports' => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
		)
	);

	register_post_type(
		'feedback_release',
		array(
			'labels' => array(
				'name' => __( 'Release Schedule', 'feedback-core' ),
				'singular_name' => __( 'Release', 'feedback-core' ),
				'add_new_item' => __( 'Add Release', 'feedback-core' ),
				'edit_item' => __( 'Edit Release', 'feedback-core' ),
			),
			'public' => true,
			'has_archive' => false,
			'rewrite' => array( 'slug' => 'release' ),
			'menu_icon' => 'dashicons-calendar-alt',
			'show_in_rest' => true,
			'supports' => array( 'title', 'editor', 'excerpt', 'revisions' ),
		)
	);

	register_post_type(
		'feedback_team_member',
		array(
			'labels' => array(
				'name' => __( 'Team Members', 'feedback-core' ),
				'singular_name' => __( 'Team Member', 'feedback-core' ),
				'add_new_item' => __( 'Add Team Member', 'feedback-core' ),
				'edit_item' => __( 'Edit Team Member', 'feedback-core' ),
			),
			'public' => true,
			'has_archive' => false,
			'rewrite' => array( 'slug' => 'team' ),
			'menu_icon' => 'dashicons-groups',
			'show_in_rest' => true,
			'supports' => array( 'title', 'editor', 'thumbnail', 'revisions' ),
		)
	);

	register_post_meta( 'feedback_issue', '_feedback_issue_pdf_url', array(
		'type' => 'string',
		'single' => true,
		'sanitize_callback' => 'esc_url_raw',
		'show_in_rest' => true,
		'auth_callback' => function() { return current_user_can( 'edit_posts' ); },
	) );
	register_post_meta( 'feedback_release', '_feedback_release_date', array(
		'type' => 'string',
		'single' => true,
		'sanitize_callback' => 'sanitize_text_field',
		'show_in_rest' => true,
		'auth_callback' => function() { return current_user_can( 'edit_posts' ); },
	) );
	register_post_meta( 'feedback_team_member', '_feedback_team_pronouns', array(
		'type' => 'string',
		'single' => true,
		'sanitize_callback' => 'sanitize_text_field',
		'show_in_rest' => true,
		'auth_callback' => function() { return current_user_can( 'edit_posts' ); },
	) );
}
add_action( 'init', 'feedback_core_register_content_types' );

function feedback_core_add_editorial_meta_boxes() {
	add_meta_box( 'feedback-issue-pdf', __( 'Issue PDF', 'feedback-core' ), 'feedback_core_issue_pdf_field', 'feedback_issue', 'normal', 'high' );
	add_meta_box( 'feedback-release-date', __( 'Release Date', 'feedback-core' ), 'feedback_core_release_date_field', 'feedback_release', 'normal', 'high' );
	add_meta_box( 'feedback-team-pronouns', __( 'Pronouns', 'feedback-core' ), 'feedback_core_team_pronouns_field', 'feedback_team_member', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'feedback_core_add_editorial_meta_boxes' );

function feedback_core_issue_pdf_field( $post ) {
	wp_nonce_field( 'feedback_core_save_editorial_meta', 'feedback_core_editorial_nonce' );
	$pdf_url = get_post_meta( $post->ID, '_feedback_issue_pdf_url', true );
	?>
	<p><label for="feedback-issue-pdf-url"><?php esc_html_e( 'PDF download URL', 'feedback-core' ); ?></label></p>
	<input type="url" id="feedback-issue-pdf-url" name="feedback_issue_pdf_url" value="<?php echo esc_attr( $pdf_url ); ?>" class="widefat" placeholder="https://…">
	<p class="description"><?php esc_html_e( 'Upload the PDF in Media, copy its file URL, and paste it here.', 'feedback-core' ); ?></p>
	<?php
}

function feedback_core_release_date_field( $post ) {
	wp_nonce_field( 'feedback_core_save_editorial_meta', 'feedback_core_editorial_nonce' );
	$release_date = get_post_meta( $post->ID, '_feedback_release_date', true );
	?>
	<p><label for="feedback-release-date"><?php esc_html_e( 'Publication date', 'feedback-core' ); ?></label></p>
	<input type="date" id="feedback-release-date" name="feedback_release_date" value="<?php echo esc_attr( $release_date ); ?>" class="widefat">
	<?php
}

function feedback_core_team_pronouns_field( $post ) {
	wp_nonce_field( 'feedback_core_save_editorial_meta', 'feedback_core_editorial_nonce' );
	$pronouns = get_post_meta( $post->ID, '_feedback_team_pronouns', true );
	?>
	<p><label for="feedback-team-pronouns"><?php esc_html_e( 'Pronouns (optional)', 'feedback-core' ); ?></label></p>
	<input type="text" id="feedback-team-pronouns" name="feedback_team_pronouns" value="<?php echo esc_attr( $pronouns ); ?>" class="widefat" placeholder="they / them">
	<?php
}

function feedback_core_save_editorial_meta( $post_id ) {
	if ( ! isset( $_POST['feedback_core_editorial_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['feedback_core_editorial_nonce'] ) ), 'feedback_core_save_editorial_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	$post_type = get_post_type( $post_id );
	if ( 'feedback_issue' === $post_type && isset( $_POST['feedback_issue_pdf_url'] ) && current_user_can( 'edit_post', $post_id ) ) {
		update_post_meta( $post_id, '_feedback_issue_pdf_url', esc_url_raw( wp_unslash( $_POST['feedback_issue_pdf_url'] ) ) );
	}
	if ( 'feedback_release' === $post_type && isset( $_POST['feedback_release_date'] ) && current_user_can( 'edit_post', $post_id ) ) {
		$date = sanitize_text_field( wp_unslash( $_POST['feedback_release_date'] ) );
		$date_parts = array_map( 'intval', explode( '-', $date ) );
		$is_valid_date = 3 === count( $date_parts ) && checkdate( $date_parts[1], $date_parts[2], $date_parts[0] );
		update_post_meta( $post_id, '_feedback_release_date', $is_valid_date ? $date : '' );
	}
	if ( 'feedback_team_member' === $post_type && isset( $_POST['feedback_team_pronouns'] ) && current_user_can( 'edit_post', $post_id ) ) {
		update_post_meta( $post_id, '_feedback_team_pronouns', sanitize_text_field( wp_unslash( $_POST['feedback_team_pronouns'] ) ) );
	}
}
add_action( 'save_post', 'feedback_core_save_editorial_meta' );
