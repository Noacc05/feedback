<?php
/**
 * Plugin Name: Feedback Core
 * Description: Core magazine features for Feedback: Issues, Release Schedule, Team Members, and 1-Click Page Setup.
 * Version: 1.3.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: Feedback
 * License: GPL-2.0-or-later
 * Text Domain: feedback-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FEEDBACK_CORE_VERSION', '1.3.0' );

/**
 * Load plugin textdomain.
 */
function feedback_core_loaded() {
	load_plugin_textdomain( 'feedback-core', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
}
add_action( 'plugins_loaded', 'feedback_core_loaded' );

/**
 * Register custom post types and meta for Feedback Magazine.
 */
function feedback_core_register_content_types() {
	// 1. Issues CPT
	register_post_type(
		'feedback_issue',
		array(
			'labels' => array(
				'name'               => __( 'Issues', 'feedback-core' ),
				'singular_name'      => __( 'Issue', 'feedback-core' ),
				'add_new_item'       => __( 'Add New Issue', 'feedback-core' ),
				'edit_item'          => __( 'Edit Issue', 'feedback-core' ),
				'all_items'          => __( 'All Issues', 'feedback-core' ),
				'search_items'       => __( 'Search Issues', 'feedback-core' ),
			),
			'public'       => true,
			'has_archive'  => true,
			'rewrite'      => array( 'slug' => 'issues' ),
			'menu_icon'    => 'dashicons-book-alt',
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
		)
	);

	// 2. Release Schedule CPT
	register_post_type(
		'feedback_release',
		array(
			'labels' => array(
				'name'          => __( 'Release Schedule', 'feedback-core' ),
				'singular_name' => __( 'Release', 'feedback-core' ),
				'add_new_item'  => __( 'Add Release', 'feedback-core' ),
				'edit_item'     => __( 'Edit Release', 'feedback-core' ),
				'all_items'     => __( 'All Releases', 'feedback-core' ),
			),
			'public'       => true,
			'has_archive'  => false,
			'rewrite'      => array( 'slug' => 'release' ),
			'menu_icon'    => 'dashicons-calendar-alt',
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'excerpt', 'revisions' ),
		)
	);

	// 3. Team Members CPT
	register_post_type(
		'feedback_team_member',
		array(
			'labels' => array(
				'name'          => __( 'Team Members', 'feedback-core' ),
				'singular_name' => __( 'Team Member', 'feedback-core' ),
				'add_new_item'  => __( 'Add Team Member', 'feedback-core' ),
				'edit_item'     => __( 'Edit Team Member', 'feedback-core' ),
				'all_items'     => __( 'All Team Members', 'feedback-core' ),
			),
			'public'       => true,
			'has_archive'  => false,
			'rewrite'      => array( 'slug' => 'team' ),
			'menu_icon'    => 'dashicons-groups',
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'thumbnail', 'page-attributes', 'revisions' ),
		)
	);

	// Meta registrations
	register_post_meta( 'feedback_issue', '_feedback_issue_pdf_url', array(
		'type'              => 'string',
		'single'            => true,
		'sanitize_callback' => 'esc_url_raw',
		'show_in_rest'      => true,
		'auth_callback'     => function() { return current_user_can( 'edit_posts' ); },
	) );

	register_post_meta( 'feedback_issue', '_feedback_issue_number', array(
		'type'              => 'string',
		'single'            => true,
		'sanitize_callback' => 'sanitize_text_field',
		'show_in_rest'      => true,
		'auth_callback'     => function() { return current_user_can( 'edit_posts' ); },
	) );

	register_post_meta( 'feedback_issue', '_feedback_issue_date', array(
		'type'              => 'string',
		'single'            => true,
		'sanitize_callback' => 'sanitize_text_field',
		'show_in_rest'      => true,
		'auth_callback'     => function() { return current_user_can( 'edit_posts' ); },
	) );

	register_post_meta( 'feedback_release', '_feedback_release_date', array(
		'type'              => 'string',
		'single'            => true,
		'sanitize_callback' => 'sanitize_text_field',
		'show_in_rest'      => true,
		'auth_callback'     => function() { return current_user_can( 'edit_posts' ); },
	) );

	register_post_meta( 'feedback_team_member', '_feedback_team_pronouns', array(
		'type'              => 'string',
		'single'            => true,
		'sanitize_callback' => 'sanitize_text_field',
		'show_in_rest'      => true,
		'auth_callback'     => function() { return current_user_can( 'edit_posts' ); },
	) );
}
add_action( 'init', 'feedback_core_register_content_types' );

/**
 * Editorial meta boxes.
 */
function feedback_core_add_editorial_meta_boxes() {
	add_meta_box( 'feedback-issue-details', __( 'Issue Details (PDF & Date)', 'feedback-core' ), 'feedback_core_issue_meta_field', 'feedback_issue', 'normal', 'high' );
	add_meta_box( 'feedback-release-date', __( 'Release Publication Date', 'feedback-core' ), 'feedback_core_release_date_field', 'feedback_release', 'normal', 'high' );
	add_meta_box( 'feedback-team-pronouns', __( 'Team Member Pronouns', 'feedback-core' ), 'feedback_core_team_pronouns_field', 'feedback_team_member', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'feedback_core_add_editorial_meta_boxes' );

function feedback_core_issue_meta_field( $post ) {
	wp_nonce_field( 'feedback_core_save_editorial_meta', 'feedback_core_editorial_nonce' );
	$pdf_url   = get_post_meta( $post->ID, '_feedback_issue_pdf_url', true );
	$issue_num = get_post_meta( $post->ID, '_feedback_issue_number', true );
	$issue_dt  = get_post_meta( $post->ID, '_feedback_issue_date', true );
	?>
	<table class="form-table" style="max-width: 650px;">
		<tr>
			<th scope="row"><label for="feedback-issue-number"><strong><?php esc_html_e( 'Issue Label / Number:', 'feedback-core' ); ?></strong></label></th>
			<td>
				<input type="text" id="feedback-issue-number" name="feedback_issue_number" value="<?php echo esc_attr( $issue_num ); ?>" class="regular-text" placeholder="FB#1">
				<p class="description"><?php esc_html_e( 'Displayed as "Issue: FB#1" or "New Issue: FB#1" on covers.', 'feedback-core' ); ?></p>
			</td>
		</tr>
		<tr>
			<th scope="row"><label for="feedback-issue-date"><strong><?php esc_html_e( 'Display Date:', 'feedback-core' ); ?></strong></label></th>
			<td>
				<input type="text" id="feedback-issue-date" name="feedback_issue_date" value="<?php echo esc_attr( $issue_dt ); ?>" class="regular-text" placeholder="MM/DD/YY">
				<p class="description"><?php esc_html_e( 'Format like MM/DD/YY or January 2026.', 'feedback-core' ); ?></p>
			</td>
		</tr>
		<tr>
			<th scope="row"><label for="feedback-issue-pdf-url"><strong><?php esc_html_e( 'PDF Download URL:', 'feedback-core' ); ?></strong></label></th>
			<td>
				<input type="url" id="feedback-issue-pdf-url" name="feedback_issue_pdf_url" value="<?php echo esc_attr( $pdf_url ); ?>" class="widefat" placeholder="https://example.com/wp-content/uploads/issue-1.pdf">
				<p class="description"><?php esc_html_e( 'Upload the print-ready PDF under Media -> Add New, copy its File URL, and paste it here.', 'feedback-core' ); ?></p>
			</td>
		</tr>
	</table>
	<?php
}

function feedback_core_release_date_field( $post ) {
	wp_nonce_field( 'feedback_core_save_editorial_meta', 'feedback_core_editorial_nonce' );
	$release_date = get_post_meta( $post->ID, '_feedback_release_date', true );
	?>
	<p>
		<label for="feedback-release-date"><strong><?php esc_html_e( 'Release / Drop Date:', 'feedback-core' ); ?></strong></label><br>
		<input type="date" id="feedback-release-date" name="feedback_release_date" value="<?php echo esc_attr( $release_date ); ?>" class="regular-text">
	</p>
	<p class="description"><?php esc_html_e( 'This date determines the calendar highlight on the Schedule page and the chronological order in the UPCOMING section.', 'feedback-core' ); ?></p>
	<?php
}

function feedback_core_team_pronouns_field( $post ) {
	wp_nonce_field( 'feedback_core_save_editorial_meta', 'feedback_core_editorial_nonce' );
	$pronouns = get_post_meta( $post->ID, '_feedback_team_pronouns', true );
	?>
	<p>
		<label for="feedback-team-pronouns"><strong><?php esc_html_e( 'Pronouns (optional):', 'feedback-core' ); ?></strong></label><br>
		<input type="text" id="feedback-team-pronouns" name="feedback_team_pronouns" value="<?php echo esc_attr( $pronouns ); ?>" class="regular-text" placeholder="they / them">
	</p>
	<p class="description"><?php esc_html_e( 'Displayed directly under the member name on the Team & Contact page.', 'feedback-core' ); ?></p>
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

	if ( 'feedback_issue' === $post_type && current_user_can( 'edit_post', $post_id ) ) {
		if ( isset( $_POST['feedback_issue_pdf_url'] ) ) {
			update_post_meta( $post_id, '_feedback_issue_pdf_url', esc_url_raw( wp_unslash( $_POST['feedback_issue_pdf_url'] ) ) );
		}
		if ( isset( $_POST['feedback_issue_number'] ) ) {
			update_post_meta( $post_id, '_feedback_issue_number', sanitize_text_field( wp_unslash( $_POST['feedback_issue_number'] ) ) );
		}
		if ( isset( $_POST['feedback_issue_date'] ) ) {
			update_post_meta( $post_id, '_feedback_issue_date', sanitize_text_field( wp_unslash( $_POST['feedback_issue_date'] ) ) );
		}
	}

	if ( 'feedback_release' === $post_type && isset( $_POST['feedback_release_date'] ) && current_user_can( 'edit_post', $post_id ) ) {
		$date = sanitize_text_field( wp_unslash( $_POST['feedback_release_date'] ) );
		update_post_meta( $post_id, '_feedback_release_date', $date );
	}

	if ( 'feedback_team_member' === $post_type && isset( $_POST['feedback_team_pronouns'] ) && current_user_can( 'edit_post', $post_id ) ) {
		update_post_meta( $post_id, '_feedback_team_pronouns', sanitize_text_field( wp_unslash( $_POST['feedback_team_pronouns'] ) ) );
	}
}
add_action( 'save_post', 'feedback_core_save_editorial_meta' );

/**
 * =========================================================================
 * WORDPRESS UI DASHBOARD MENU & 1-CLICK STARTER SETUP
 * =========================================================================
 */
function feedback_core_admin_menu() {
	add_menu_page(
		__( 'Feedback Magazine', 'feedback-core' ),
		__( 'Feedback Mag', 'feedback-core' ),
		'manage_options',
		'feedback-magazine',
		'feedback_core_admin_dashboard_page',
		'dashicons-book-alt',
		4
	);

	add_submenu_page(
		'feedback-magazine',
		__( 'Pages & Setup Guide', 'feedback-core' ),
		__( 'Pages & Setup', 'feedback-core' ),
		'manage_options',
		'feedback-magazine',
		'feedback_core_admin_dashboard_page'
	);
}
add_action( 'admin_menu', 'feedback_core_admin_menu' );

/**
 * Handle 1-click creation of the 5 pages and primary menu.
 */
function feedback_core_handle_setup_action() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Unauthorized user', 'feedback-core' ) );
	}
	check_admin_referer( 'feedback_setup_pages_nonce' );

	feedback_core_create_starter_pages_and_menu();

	wp_safe_redirect( admin_url( 'admin.php?page=feedback-magazine&setup_success=1' ) );
	exit;
}
add_action( 'admin_post_feedback_setup_pages', 'feedback_core_handle_setup_action' );

/**
 * Create or restore the 5 pages, templates, menu, and sample content.
 */
function feedback_core_create_starter_pages_and_menu() {
	// 1. Home Page
	$home_page = get_page_by_path( 'home' );
	if ( ! $home_page ) {
		$home_id = wp_insert_post( array(
			'post_title'   => 'Home',
			'post_name'    => 'home',
			'post_content' => 'Lorem ipsum dolor sit amet consectetur adipiscing elit. Qui maxime aliqua tempore cumque velit cum. Sint imperdiet veniam et laborum in fugiat dolorum est animi cumque. Quibusdam aliqua labore dolor ex esse repellendus aliquip quos molestias irure laborum. Dolore aliqua est quod occaecat aliquip assumenda.',
			'post_status'  => 'publish',
			'post_type'    => 'page',
		) );
	} else {
		$home_id = $home_page->ID;
	}
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $home_id );

	// 2. Read Articles Page
	$articles_page = get_page_by_path( 'articles' );
	if ( ! $articles_page ) {
		$articles_id = wp_insert_post( array(
			'post_title'   => 'Read Articles',
			'post_name'    => 'articles',
			'post_status'  => 'publish',
			'post_type'    => 'page',
		) );
	} else {
		$articles_id = $articles_page->ID;
	}
	update_post_meta( $articles_id, '_wp_page_template', 'page-read-articles.php' );
	update_option( 'page_for_posts', $articles_id );

	// 3. Issue Archive Page
	$issues_page = get_page_by_path( 'issues' );
	if ( ! $issues_page ) {
		$issues_id = wp_insert_post( array(
			'post_title'   => 'Issue Archive',
			'post_name'    => 'issues',
			'post_status'  => 'publish',
			'post_type'    => 'page',
		) );
	} else {
		$issues_id = $issues_page->ID;
	}
	update_post_meta( $issues_id, '_wp_page_template', 'page-issue-archive.php' );

	// 4. Release Schedule Page
	$sched_page = get_page_by_path( 'schedule' );
	if ( ! $sched_page ) {
		$sched_id = wp_insert_post( array(
			'post_title'   => 'Schedule',
			'post_name'    => 'schedule',
			'post_status'  => 'publish',
			'post_type'    => 'page',
		) );
	} else {
		$sched_id = $sched_page->ID;
	}
	update_post_meta( $sched_id, '_wp_page_template', 'page-release-schedule.php' );

	// 5. Team & Contact Page
	$team_page = get_page_by_path( 'team-contact' );
	if ( ! $team_page ) {
		$team_id = wp_insert_post( array(
			'post_title'   => 'Team & Contact',
			'post_name'    => 'team-contact',
			'post_content' => '',
			'post_status'  => 'publish',
			'post_type'    => 'page',
		) );
	} else {
		$team_id = $team_page->ID;
	}
	update_post_meta( $team_id, '_wp_page_template', 'page-team-contact.php' );

	// 6. Create Navigation Menu & Assign to primary location
	$menu_name = 'Primary Menu';
	$menu_exists = wp_get_nav_menu_object( $menu_name );
	if ( ! $menu_exists ) {
		$menu_id = wp_create_nav_menu( $menu_name );
		// Add the 4 items
		wp_update_nav_menu_item( $menu_id, 0, array(
			'menu-item-title'     => 'READ ARTICLES',
			'menu-item-object-id' => $articles_id,
			'menu-item-object'    => 'page',
			'menu-item-type'      => 'post_type',
			'menu-item-status'    => 'publish',
		) );
		wp_update_nav_menu_item( $menu_id, 0, array(
			'menu-item-title'     => 'ISSUE ARCHIVE',
			'menu-item-object-id' => $issues_id,
			'menu-item-object'    => 'page',
			'menu-item-type'      => 'post_type',
			'menu-item-status'    => 'publish',
		) );
		wp_update_nav_menu_item( $menu_id, 0, array(
			'menu-item-title'     => 'SCHEDULE',
			'menu-item-object-id' => $sched_id,
			'menu-item-object'    => 'page',
			'menu-item-type'      => 'post_type',
			'menu-item-status'    => 'publish',
		) );
		wp_update_nav_menu_item( $menu_id, 0, array(
			'menu-item-title'     => 'TEAM/CONTACT',
			'menu-item-object-id' => $team_id,
			'menu-item-object'    => 'page',
			'menu-item-type'      => 'post_type',
			'menu-item-status'    => 'publish',
		) );

		$locations = get_theme_mod( 'nav_menu_locations' );
		if ( ! is_array( $locations ) ) {
			$locations = array();
		}
		$locations['primary'] = $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}

	// 7. Seed Sample Issue FB#1 if none exists
	$existing_issues = get_posts( array( 'post_type' => 'feedback_issue', 'numberposts' => 1 ) );
	if ( empty( $existing_issues ) ) {
		$issue_id = wp_insert_post( array(
			'post_title'   => 'Issue: FB#1',
			'post_content' => 'First official issue of Feedback Magazine. Includes scene interviews, DIY record reviews, and local underground tour dates.',
			'post_status'  => 'publish',
			'post_type'    => 'feedback_issue',
		) );
		update_post_meta( $issue_id, '_feedback_issue_number', 'FB#1' );
		update_post_meta( $issue_id, '_feedback_issue_date', '01/30/26' );
		update_post_meta( $issue_id, '_feedback_issue_pdf_url', home_url( '/wp-content/themes/grunge/feedback.pdf' ) );
	}

	// 8. Seed Sample Releases if none exist
	$existing_releases = get_posts( array( 'post_type' => 'feedback_release', 'numberposts' => 1 ) );
	if ( empty( $existing_releases ) ) {
		for ( $i = 1; $i <= 4; $i++ ) {
			$r_id = wp_insert_post( array(
				'post_title'   => "Upcoming Release #{$i}",
				'post_content' => 'Lorem ipsum dolor sit amet consectetur adipiscing elit. Qui maxime aliqua tempore cumque velit cum. Sint imperdiet venia',
				'post_status'  => 'publish',
				'post_type'    => 'feedback_release',
			) );
			update_post_meta( $r_id, '_feedback_release_date', '2026-01-30' );
		}
	}

	// 9. Seed Sample Team Members if none exist
	$existing_team = get_posts( array( 'post_type' => 'feedback_team_member', 'numberposts' => 1 ) );
	if ( empty( $existing_team ) ) {
		for ( $i = 1; $i <= 3; $i++ ) {
			$t_id = wp_insert_post( array(
				'post_title'   => 'NAME',
				'post_content' => "alksjdldkjajsd\nlkjaslkdjlakjs\ndlkajsdlkjaslk\ndjalkjsdlkajsd\nlkjasdlkjaslkd",
				'post_status'  => 'publish',
				'post_type'    => 'feedback_team_member',
				'menu_order'   => $i,
			) );
			update_post_meta( $t_id, '_feedback_team_pronouns', 'PRONOUNS' );
		}
	}

	// Flush rewrite rules for /issues/
	flush_rewrite_rules();
}

/**
 * Render the Feedback Magazine Admin Dashboard.
 */
function feedback_core_admin_dashboard_page() {
	$home_page     = get_page_by_path( 'home' );
	$articles_page = get_page_by_path( 'articles' );
	$issues_page   = get_page_by_path( 'issues' );
	$sched_page    = get_page_by_path( 'schedule' );
	$team_page     = get_page_by_path( 'team-contact' );

	$all_exist = $home_page && $articles_page && $issues_page && $sched_page && $team_page;
	?>
	<div class="wrap feedback-admin-wrap" style="max-width: 1000px;">
		<h1 style="font-size: 2rem; margin-bottom: 0.5rem;">🎸 Feedback Magazine Control Center</h1>
		<p class="description" style="font-size: 1.05rem; margin-bottom: 1.5rem;">
			Manage the 5 zine pages, upload PDF issues, update the release schedule, edit team profiles, and customize contact info.
		</p>

		<?php if ( isset( $_GET['setup_success'] ) ) : ?>
			<div class="notice notice-success is-dismissible">
				<p><strong>✅ Success!</strong> All 5 pages, templates, primary navigation menu, and starter content have been generated and configured.</p>
			</div>
		<?php endif; ?>

		<!-- 1-CLICK SETUP CARD -->
		<div class="card" style="padding: 1.5rem; margin-bottom: 2rem; border-left: 4px solid #0073aa;">
			<h2>⚡ 1-Click Page & Menu Setup</h2>
			<p>
				Click below to automatically create or verify the 5 pages in WordPress (<strong>Home</strong>, <strong>Read Articles</strong>, <strong>Issue Archive</strong>, <strong>Schedule</strong>, and <strong>Team & Contact</strong>) and link them to the 3D taped navigation bar.
			</p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="feedback_setup_pages" />
				<?php wp_nonce_field( 'feedback_setup_pages_nonce' ); ?>
				<button type="submit" class="button button-primary button-hero">
					<?php echo $all_exist ? '⚡ Re-Sync / Restore Magazine Pages & Menu' : '🚀 Generate All 5 Magazine Pages & Menu Now'; ?>
				</button>
			</form>
		</div>

		<!-- PAGES DIRECTORY -->
		<div class="card" style="padding: 1.5rem; margin-bottom: 2rem;">
			<h2>📄 Where the 5 Pages Live in WordPress</h2>
			<table class="widefat striped" style="margin-top: 1rem;">
				<thead>
					<tr>
						<th><strong>Page Title</strong></th>
						<th><strong>URL Path</strong></th>
						<th><strong>Assigned Template</strong></th>
						<th><strong>Status</strong></th>
						<th><strong>Action</strong></th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td><strong>Home</strong> (Page 1)</td>
						<td><code>/</code></td>
						<td>Front Page (<code>front-page.php</code>)</td>
						<td><?php echo $home_page ? '<span style="color:green;">✅ Created</span>' : '<span style="color:red;">❌ Missing</span>'; ?></td>
						<td>
							<?php if ( $home_page ) : ?>
								<a href="<?php echo esc_url( get_edit_post_link( $home_page->ID ) ); ?>" class="button button-small">Edit Content</a>
								<a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" class="button button-small">View Live</a>
							<?php else : ?>
								<em>Click Generate above</em>
							<?php endif; ?>
						</td>
					</tr>
					<tr>
						<td><strong>Read Articles</strong> (Page 2)</td>
						<td><code>/articles/</code></td>
						<td>Read Articles (<code>page-read-articles.php</code>)</td>
						<td><?php echo $articles_page ? '<span style="color:green;">✅ Created</span>' : '<span style="color:red;">❌ Missing</span>'; ?></td>
						<td>
							<?php if ( $articles_page ) : ?>
								<a href="<?php echo esc_url( get_edit_post_link( $articles_page->ID ) ); ?>" class="button button-small">Edit Page</a>
								<a href="<?php echo esc_url( get_permalink( $articles_page->ID ) ); ?>" target="_blank" class="button button-small">View Live</a>
							<?php else : ?>
								<em>Click Generate above</em>
							<?php endif; ?>
						</td>
					</tr>
					<tr>
						<td><strong>Issue Archive</strong> (Page 3)</td>
						<td><code>/issues/</code></td>
						<td>Issue Archive (<code>page-issue-archive.php</code>)</td>
						<td><?php echo $issues_page ? '<span style="color:green;">✅ Created</span>' : '<span style="color:red;">❌ Missing</span>'; ?></td>
						<td>
							<?php if ( $issues_page ) : ?>
								<a href="<?php echo esc_url( get_edit_post_link( $issues_page->ID ) ); ?>" class="button button-small">Edit Page</a>
								<a href="<?php echo esc_url( get_permalink( $issues_page->ID ) ); ?>" target="_blank" class="button button-small">View Live</a>
							<?php else : ?>
								<em>Click Generate above</em>
							<?php endif; ?>
						</td>
					</tr>
					<tr>
						<td><strong>Release Schedule</strong> (Page 4)</td>
						<td><code>/schedule/</code></td>
						<td>Release Schedule (<code>page-release-schedule.php</code>)</td>
						<td><?php echo $sched_page ? '<span style="color:green;">✅ Created</span>' : '<span style="color:red;">❌ Missing</span>'; ?></td>
						<td>
							<?php if ( $sched_page ) : ?>
								<a href="<?php echo esc_url( get_edit_post_link( $sched_page->ID ) ); ?>" class="button button-small">Edit Page</a>
								<a href="<?php echo esc_url( get_permalink( $sched_page->ID ) ); ?>" target="_blank" class="button button-small">View Live</a>
							<?php else : ?>
								<em>Click Generate above</em>
							<?php endif; ?>
						</td>
					</tr>
					<tr>
						<td><strong>Team & Contact</strong> (Page 5)</td>
						<td><code>/team-contact/</code></td>
						<td>Team & Contact (<code>page-team-contact.php</code>)</td>
						<td><?php echo $team_page ? '<span style="color:green;">✅ Created</span>' : '<span style="color:red;">❌ Missing</span>'; ?></td>
						<td>
							<?php if ( $team_page ) : ?>
								<a href="<?php echo esc_url( get_edit_post_link( $team_page->ID ) ); ?>" class="button button-small">Edit Page</a>
								<a href="<?php echo esc_url( get_permalink( $team_page->ID ) ); ?>" target="_blank" class="button button-small">View Live</a>
							<?php else : ?>
								<em>Click Generate above</em>
							<?php endif; ?>
						</td>
					</tr>
				</tbody>
			</table>
		</div>

		<!-- WHERE TO FILL OUT CUSTOM INFO GUIDE -->
		<div class="card" style="padding: 1.5rem;">
			<h2>✍️ How to Fill Out Your Custom Magazine Info</h2>
			<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-top: 1rem;">
				
				<div style="background: #f9f9f9; padding: 1.25rem; border: 1px solid #ddd; border-radius: 4px;">
					<h3 style="margin-top: 0;">📚 1. Issues & PDF Downloads</h3>
					<p>Manage all magazine issues shown on the homepage and Issue Archive.</p>
					<ul>
						<li>Go to <strong><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=feedback_issue' ) ); ?>">Issues -> All Issues</a></strong>.</li>
						<li>Click <strong><a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=feedback_issue' ) ); ?>">Add New Issue</a></strong>.</li>
						<li>Set the <strong>Featured Image</strong> (this becomes the zine cover).</li>
						<li>Fill in the <strong>Issue Details</strong> box:
							<ul style="margin-left: 15px;">
								<li><em>Issue Label / Number</em>: e.g. <code>FB#1</code></li>
								<li><em>Display Date</em>: e.g. <code>MM/DD/YY</code> or <code>01/30/26</code></li>
								<li><em>PDF Download URL</em>: Upload PDF to Media, copy URL, and paste it here.</li>
							</ul>
						</li>
					</ul>
				</div>

				<div style="background: #f9f9f9; padding: 1.25rem; border: 1px solid #ddd; border-radius: 4px;">
					<h3 style="margin-top: 0;">📅 2. Release Schedule & Calendar</h3>
					<p>Controls the circled date on the January calendar and the UPCOMING list.</p>
					<ul>
						<li>Go to <strong><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=feedback_release' ) ); ?>">Release Schedule -> All Releases</a></strong>.</li>
						<li>Click <strong><a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=feedback_release' ) ); ?>">Add Release</a></strong>.</li>
						<li>Enter the release title & show/drop description.</li>
						<li>Set the <strong>Publication Date</strong> (e.g. <code>2026-01-30</code>). The Schedule calendar will automatically circle this day!</li>
					</ul>
				</div>

				<div style="background: #f9f9f9; padding: 1.25rem; border: 1px solid #ddd; border-radius: 4px;">
					<h3 style="margin-top: 0;">👥 3. Team Members</h3>
					<p>Displays the circular portraits, pronouns, and bios on the Team & Contact page.</p>
					<ul>
						<li>Go to <strong><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=feedback_team_member' ) ); ?>">Team Members -> All Team Members</a></strong>.</li>
						<li>Click <strong><a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=feedback_team_member' ) ); ?>">Add Team Member</a></strong>.</li>
						<li>Title: Member Name (e.g. <code>ALEX RIVERA</code>).</li>
						<li><strong>Featured Image</strong>: Upload the circular portrait photo.</li>
						<li><strong>Pronouns</strong>: e.g. <code>THEY / THEM</code> or <code>SHE / HER</code>.</li>
						<li>Main Editor: Bio paragraph.</li>
					</ul>
				</div>

				<div style="background: #f9f9f9; padding: 1.25rem; border: 1px solid #ddd; border-radius: 4px;">
					<h3 style="margin-top: 0;">⚙️ 4. Contact Info & Branding</h3>
					<p>Customize email, Instagram handle, and homepage headings in live preview.</p>
					<ul>
						<li>Open <strong><a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[section]=grunge_feedback_section' ) ); ?>">Appearance -> Customize -> Feedback Magazine Settings</a></strong>.</li>
						<li>Change:
							<ul style="margin-left: 15px;">
								<li><em>Business Inquiry Email</em>: (default: <code>inquiry@feedbackmag.net</code>)</li>
								<li><em>Instagram Link</em>: (default: <code>https://instagram.com/feedbackmag</code>)</li>
								<li><em>GryphLife Org Name</em>: (default: <code>Feedback Magazine</code>)</li>
								<li><em>Intro Title</em>: (default: <code>WHAT'S FEEDBACK</code>)</li>
							</ul>
						</li>
						<li>To change the concert background photo: go to <strong><a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[section]=header_image' ) ); ?>">Appearance -> Customize -> Header Media</a></strong>.</li>
					</ul>
				</div>

			</div>
		</div>

	</div>
	<?php
}

/**
 * Show admin notice if pages are missing to help the user.
 */
function feedback_core_admin_notice_missing_pages() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( $screen && 'toplevel_page_feedback-magazine' === $screen->id ) {
		return;
	}
	$home_page = get_page_by_path( 'home' );
	if ( ! $home_page ) {
		?>
		<div class="notice notice-warning is-dismissible">
			<p>
				<strong>🎸 Feedback Magazine:</strong> Your 5 zine pages and taped navigation bar are not set up yet.
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=feedback-magazine' ) ); ?>" class="button button-primary" style="margin-left: 8px;">
					Open Feedback Control Center & Setup Pages
				</a>
			</p>
		</div>
		<?php
	}
}
add_action( 'admin_notices', 'feedback_core_admin_notice_missing_pages' );
