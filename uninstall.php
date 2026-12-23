<?php
// If uninstall not called from WordPress, exit
if (!defined('WP_UNINSTALL_PLUGIN')) exit;

// Delete options
delete_option('fdtbwpb_options');
delete_option('fdtbwpb_db_version');

// Delete user meta data
// global $wpdb;
// $wpdb->query("DELETE FROM `{$wpdb->usermeta}` WHERE `meta_key` LIKE '_fdtbwpb_%';");

// Delete transients
// $wpdb->query("DELETE FROM `{$wpdb->options}` WHERE `option_name` LIKE '_transient_fdtbwpb_%';");

// Delete tables
// $wpdb->query("DROP TABLE IF EXISTS `{$wpdb->prefix}fdtbwpb_user`;");
// $wpdb->query("DROP TABLE IF EXISTS `{$wpdb->prefix}fdtbwpb_chat`;");
// $wpdb->query("DROP TABLE IF EXISTS `{$wpdb->prefix}fdtbwpb_user_chat`;");
// $wpdb->query("DROP TABLE IF EXISTS `{$wpdb->prefix}fdtbwpb_inline_query`;");
// $wpdb->query("DROP TABLE IF EXISTS `{$wpdb->prefix}fdtbwpb_chosen_inline_result`;");
// $wpdb->query("DROP TABLE IF EXISTS `{$wpdb->prefix}fdtbwpb_message`;");
// $wpdb->query("DROP TABLE IF EXISTS `{$wpdb->prefix}fdtbwpb_bot_message`;");
// $wpdb->query("DROP TABLE IF EXISTS `{$wpdb->prefix}fdtbwpb_edited_message`;");
// $wpdb->query("DROP TABLE IF EXISTS `{$wpdb->prefix}fdtbwpb_callback_query`;");
// $wpdb->query("DROP TABLE IF EXISTS `{$wpdb->prefix}fdtbwpb_shipping_query`;");
// $wpdb->query("DROP TABLE IF EXISTS `{$wpdb->prefix}fdtbwpb_pre_checkout_query`;");
// $wpdb->query("DROP TABLE IF EXISTS `{$wpdb->prefix}fdtbwpb_poll`;");
// $wpdb->query("DROP TABLE IF EXISTS `{$wpdb->prefix}fdtbwpb_poll_answer`;");
// $wpdb->query("DROP TABLE IF EXISTS `{$wpdb->prefix}fdtbwpb_chat_member_updated`;");
// $wpdb->query("DROP TABLE IF EXISTS `{$wpdb->prefix}fdtbwpb_chat_join_request`;");
// $wpdb->query("DROP TABLE IF EXISTS `{$wpdb->prefix}fdtbwpb_telegram_update`;");
// $wpdb->query("DROP TABLE IF EXISTS `{$wpdb->prefix}fdtbwpb_conversation`;");
// $wpdb->query("DROP TABLE IF EXISTS `{$wpdb->prefix}fdtbwpb_request_limiter`;");
// $wpdb->query("DROP TABLE IF EXISTS `{$wpdb->prefix}fdtbwpb_chat_list`;");
// $wpdb->query("DROP TABLE IF EXISTS `{$wpdb->prefix}fdtbwpb_chat_messages`;");

// Clear scheduled events
// wp_clear_scheduled_hook('fdtbwpb_cleanup');
