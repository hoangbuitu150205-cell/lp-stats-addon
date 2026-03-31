<?php
/**
 * Plugin Name: LearnPress Stats Dashboard
 * Description: Plugin thống kê LearnPress
 * Version: 1.0
 * Author: Hoang
 */
if (!defined('ABSPATH')) exit;
function lp_total_courses() {
    return wp_count_posts('lp_course')->publish;
}
function lp_total_students() {
    global $wpdb;

    $table = $wpdb->prefix . 'learnpress_user_items';

    $count = $wpdb->get_var("
        SELECT COUNT(DISTINCT user_id)
        FROM $table
        WHERE item_type = 'lp_course'
    ");

    return $count;
}
function lp_total_completed() {
    global $wpdb;

    $table = $wpdb->prefix . 'learnpress_user_items';

    $count = $wpdb->get_var("
        SELECT COUNT(*)
        FROM $table
        WHERE status = 'completed'
        AND item_type = 'lp_course'
    ");

    return $count;
}
function lp_stats_dashboard_widget() {
    wp_add_dashboard_widget(
        'lp_stats_widget',
        'LearnPress Stats',
        'lp_stats_display'
    );
}

add_action('wp_dashboard_setup', 'lp_stats_dashboard_widget');

function lp_stats_display() {
    echo "<p><b>Tổng khóa học:</b> " . lp_total_courses() . "</p>";
    echo "<p><b>Tổng học viên:</b> " . lp_total_students() . "</p>";
    echo "<p><b>Hoàn thành:</b> " . lp_total_completed() . "</p>";
}
function lp_stats_shortcode() {
    ob_start();
    ?>
    <div>
        <h3>Thống kê LearnPress</h3>
        <p>Tổng khóa học: <?php echo lp_total_courses(); ?></p>
        <p>Tổng học viên: <?php echo lp_total_students(); ?></p>
        <p>Hoàn thành: <?php echo lp_total_completed(); ?></p>
    </div>
    <?php
    return ob_get_clean();
}

add_shortcode('lp_total_stats', 'lp_stats_shortcode');