<?php
/**
 * Plugin Name: Team Member Spotlight
 * Description: Manage and display featured team members with spotlight functionality.
 * Version: 1.0.0
 * Author: Nishant
 * Text Domain: tms
 */

if ( ! defined('ABSPATH') ) exit;

/* -----------------------
 * Constants
 * ----------------------- */
if (!defined('TMS_VERSION')) {
   define('TMS_VERSION', '1.0.0'); // Plugin Version
}

if (!defined('TMS_DIR')) {
    define('TMS_DIR', plugin_dir_path(__FILE__)); // Plugin dir
}

if (!defined('TMS_URL')) {
    define('TMS_URL', plugin_dir_url(__FILE__)); // Plugin url
}

if (!defined('TMS_BASENAME')) {
    define('TMS_BASENAME', basename(TMS_DIR)); // base name
}

if (!defined('TMS_PREFIX')) {
    define('TMS_PREFIX', 'tms'); // Plugin Prefix
}

if (!defined('TMS_VAR_PREFIX')) {
    define('TMS_VAR_PREFIX', '_tms_'); // Variable Prefix
}


global $wpdb;
define('TMS_TABLE', $wpdb->prefix . 'team_member_spotlight'); // table name

/* -----------------------
 * Activation / Deactivation
 * ----------------------- */
register_activation_hook(__FILE__, function(){
    global $wpdb;
    $charset_collate = $wpdb->get_charset_collate();
    $table = TMS_TABLE;

    $sql = "CREATE TABLE {$table} (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        member_name varchar(100) NOT NULL,
        position varchar(100) NOT NULL,
        bio text NOT NULL,
        featured_until datetime DEFAULT NULL,
        PRIMARY KEY  (id)
    ) {$charset_collate};";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta($sql);
    // no sample data; no options — clean activation
});

register_deactivation_hook(__FILE__, function(){
    // No data removal per requirement. Placeholder for future cleanup if needed.
});

/* -----------------------
 * Admin Menu Page
 * ----------------------- */
add_action('admin_menu', function(){
    add_menu_page(
        __('Team Spotlight', 'tms'),
        __('Team Spotlight', 'tms'),
        'edit_posts',
        'tms-team-spotlight',
        'tms_render_admin_page',
        'dashicons-groups',
        58
    );
});

/**
 * Enqueue admin assets for our page only
 */
add_action('admin_enqueue_scripts', function($hook){
    if ($hook !== 'toplevel_page_tms-team-spotlight') return;
    wp_enqueue_script('tms-admin', TMS_URL . 'assets/admin.js', array('jquery'), TMS_VERSION, true);
    wp_localize_script('tms-admin', 'TMS_AJAX', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('tms_add_member_nonce'),
    ));
    // Basic CSS for table
    $css = '
    .tms-wrap{max-width:1100px}
    .tms-form .field{margin-bottom:12px}
    .tms-form input[type=text], .tms-form textarea, .tms-form input[type=datetime-local]{width:100%}
    .tms-table th, .tms-table td{padding:8px 10px;border-bottom:1px solid #eee;vertical-align:top}
    .tms-table{width:100%;border-collapse:collapse;background:#fff}
    .tms-success{margin-top:10px;color:#0a7d00}
    .tms-error{margin-top:10px;color:#a40000}
    ';
    wp_add_inline_style('wp-admin', $css);
});

/**
 * Admin Page Markup
 */
function tms_render_admin_page(){
    if ( ! current_user_can('edit_posts') ) {
        wp_die(__('You do not have permission to access this page.', 'tms'));
    }

    global $wpdb;
    $rows = $wpdb->get_results("SELECT * FROM ".TMS_TABLE." ORDER BY id DESC");
    ?>
    <div class="wrap tms-wrap">
        <h1><?php _e('Team Member Spotlight', 'tms'); ?></h1>

        <h2><?php _e('Add New Member', 'tms'); ?></h2>
        <form id="tms-add-form" class="tms-form" method="post">
            <div class="field">
                <label for="tms_member_name"><strong><?php _e('Member Name', 'tms'); ?></strong></label>
                <input type="text" id="tms_member_name" name="member_name" required>
            </div>

            <div class="field">
                <label for="tms_position"><strong><?php _e('Position', 'tms'); ?></strong></label>
                <input type="text" id="tms_position" name="position" required>
            </div>

            <div class="field">
                <label for="tms_bio"><strong><?php _e('Bio', 'tms'); ?></strong></label>
                <textarea id="tms_bio" name="bio" rows="5" required></textarea>
            </div>

            <div class="field">
                <label for="tms_featured_until">
                    <strong><?php _e('Featured Until', 'tms'); ?></strong><br>
                    <small><?php _e('Must be a future date/time', 'tms'); ?></small>
                </label>
                <input type="datetime-local" id="tms_featured_until" name="featured_until" required>
            </div>

            <input type="hidden" name="action" value="tms_add_member">
            <button type="submit" class="button button-primary"><?php _e('Add Member', 'tms'); ?></button>
            <div id="tms-form-msg"></div>
        </form>

        <hr>

        <h2><?php _e('All Team Members', 'tms'); ?></h2>
        <table class="widefat fixed tms-table">
            <thead>
                <tr>
                    <th><?php _e('ID', 'tms'); ?></th>
                    <th><?php _e('Name', 'tms'); ?></th>
                    <th><?php _e('Position', 'tms'); ?></th>
                    <th><?php _e('Bio', 'tms'); ?></th>
                    <th><?php _e('Featured Until', 'tms'); ?></th>
                </tr>
            </thead>
            <tbody id="tms-table-body">
                <?php if ( $rows ) :
                    foreach ($rows as $r) : ?>
                        <tr>
                            <td><?php echo intval($r->id); ?></td>
                            <td><?php echo esc_html($r->member_name); ?></td>
                            <td><?php echo esc_html($r->position); ?></td>
                            <td><?php echo esc_html(wp_html_excerpt($r->bio, 120, '…')); ?></td>
                            <td>
                                <?php
                                $ts = $r->featured_until ? strtotime($r->featured_until) : 0;
                                echo $ts ? esc_html( date_i18n( get_option('date_format').' '.get_option('time_format'), $ts ) ) : '-';
                                ?>
                            </td>
                        </tr>
                    <?php endforeach;
                else : ?>
                    <tr><td colspan="5"><?php _e('No members yet.', 'tms'); ?></td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php
}

/* -----------------------
 * AJAX: Add Member
 * ----------------------- */
add_action('wp_ajax_tms_add_member', function(){
    if ( ! current_user_can('edit_posts') ) {
        wp_send_json_error(array('message' => __('Permission denied.', 'tms')), 403);
    }

    // Nonce
    check_ajax_referer('tms_add_member_nonce', 'nonce');

    // Sanitize
    $name  = isset($_POST['member_name']) ? sanitize_text_field($_POST['member_name']) : '';
    $pos   = isset($_POST['position']) ? sanitize_text_field($_POST['position']) : '';
    $bio   = isset($_POST['bio']) ? sanitize_textarea_field($_POST['bio']) : '';
    $fu_in = isset($_POST['featured_until']) ? sanitize_text_field($_POST['featured_until']) : '';

    if (!$name || !$pos || !$bio || !$fu_in) {
        wp_send_json_error(array('message' => __('All fields are required.', 'tms')));
    }

    // Convert datetime-local -> Y-m-d H:i:s
    // e.g., "2025-08-20T14:30" → "2025-08-20 14:30:00"
    $fu_in = str_replace('T', ' ', $fu_in);
    if ( strlen($fu_in) === 16 ) $fu_in .= ':00';

    $now_ts = current_time('timestamp'); // site TZ
    $fu_ts  = strtotime($fu_in);

    if ( ! $fu_ts || $fu_ts <= $now_ts ) {
        wp_send_json_error(array('message' => __('Featured Until must be in the future.', 'tms')));
    }

    global $wpdb;
    $ins = $wpdb->insert(
        TMS_TABLE,
        array(
            'member_name'    => $name,
            'position'       => $pos,
            'bio'            => $bio,
            'featured_until' => gmdate('Y-m-d H:i:s', $fu_ts - ( get_option('gmt_offset') * HOUR_IN_SECONDS )),
        ),
        array('%s','%s','%s','%s')
    );

    if ( ! $ins ) {
        wp_send_json_error(array('message' => __('Database insert failed.', 'tms')));
    }

    $id = $wpdb->insert_id;
    // Return a fresh row HTML to append
    $pretty_date = date_i18n( get_option('date_format').' '.get_option('time_format'), $fu_ts );

    ob_start(); ?>
        <tr>
            <td><?php echo intval($id); ?></td>
            <td><?php echo esc_html($name); ?></td>
            <td><?php echo esc_html($pos); ?></td>
            <td><?php echo esc_html(wp_html_excerpt($bio, 120, '…')); ?></td>
            <td><?php echo esc_html($pretty_date); ?></td>
        </tr>
    <?php
    $row_html = ob_get_clean();

    wp_send_json_success(array(
        'message'  => __('Member added successfully.', 'tms'),
        'row_html' => $row_html,
    ));
});

/* -----------------------
 * Shortcode: [team_spotlight count="3" position="developer"]
 * Shows featured members where featured_until > now
 * ----------------------- */
add_shortcode('team_spotlight', function($atts){
    $atts = shortcode_atts(array(
        'count'    => 3,
        'position' => '', // optional filter
    ), $atts, 'team_spotlight');

    $count = max(1, min(50, intval($atts['count'])));
    $pos   = sanitize_text_field($atts['position']);

    global $wpdb;

    $now_mysql = current_time('mysql'); // site TZ

    if ($pos) {
        $sql  = $wpdb->prepare(
            "SELECT * FROM ".TMS_TABLE." WHERE featured_until > %s AND position = %s ORDER BY featured_until ASC LIMIT %d",
            $now_mysql, $pos, $count
        );
    } else {
        $sql  = $wpdb->prepare(
            "SELECT * FROM ".TMS_TABLE." WHERE featured_until > %s ORDER BY featured_until ASC LIMIT %d",
            $now_mysql, $count
        );
    }

    $rows = $wpdb->get_results($sql);

    if ( ! $rows ) {
        return '<p>' . esc_html__('No featured members', 'tms') . '</p>';
    }

    ob_start(); ?>
    <div class="tms-spotlight-grid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:16px;">
        <?php foreach ($rows as $r): ?>
            <div class="tms-card" style="border:1px solid #eee;border-radius:12px;padding:16px;background:#fff;">
                <h3 style="margin:.2rem 0 0.4rem;"><?php echo esc_html($r->member_name); ?></h3>
                <p style="margin:0 0 .4rem;"><em><?php echo esc_html($r->position); ?></em></p>
                <div style="font-size:14px;line-height:1.5;"><?php echo nl2br( esc_html( $r->bio ) ); ?></div>
                <div style="margin-top:.6rem;font-size:12px;opacity:.7;">
                    <?php
                    $ts = $r->featured_until ? strtotime( $r->featured_until ) : 0;
                    if ($ts) {
                        echo esc_html__('Featured until: ', 'tms') . esc_html( date_i18n( get_option('date_format').' '.get_option('time_format'), $ts ) );
                    }
                    ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <?php
    return ob_get_clean();
});
