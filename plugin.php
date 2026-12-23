<?php

/**
 * Plugin Name:       Telegram Bot WordPress Plugin Boilerplate
 * Plugin URI:        https://GitHub.com/FourteenDev/telegram-bot-wordpress-plugin-boilerplate
 * Description:       A boilerplate plugin for connecting a Telegram bot to your WordPress website.
 * Version: 	      3.5.0
 * Requires at least: 5.5
 * Requires PHP:      8.0
 * Author:            Fourteen Development
 * Author URI:        https://Fourteen.dev/
 * License:           MIT
 * License URI:       https://opensource.org/license/mit/
 * Text Domain:       telegram-plugin-boilerplate
 * Domain Path:       /languages
 */

use TelegramPluginBoilerplate\Container;
use TelegramPluginBoilerplate\Core;

if (!defined('ABSPATH')) return;

define('FDTBWPB_VERSION', '3.5.0');
define('FDTBWPB_FILE', __FILE__);
define('FDTBWPB_URL', plugin_dir_url(FDTBWPB_FILE));
define('FDTBWPB_DIR', plugin_dir_path(FDTBWPB_FILE));
define('FDTBWPB_BASENAME', plugin_basename(FDTBWPB_FILE));
define('FDTBWPB_MENUS_SLUG', 'fdtbwpb');
define('FDTBWPB_OPTIONS_KEY_DB_VERSION', 'fdtbwpb_db_version');

require_once 'vendor/autoload.php';
require_once 'functions.php';

// Uncomment this to check for a required plugin/function before calling the core class
/* if (!function_exists('get_field'))
{
	add_action('admin_notices', function ()
	{
		?>
		<div class="notice notice-error">
			<p><?php esc_html_e('TelegramPluginBoilerplate: Please enable ACF plugin!', 'telegram-plugin-boilerplate'); ?></p>
		</div>
		<?php
	});
	return;
} */

// Initialize container and bind Core class
$fdtbwpbContainer = new Container();
$fdtbwpbContainer->singleton(Container::class, function() use ($fdtbwpbContainer) { return $fdtbwpbContainer; });
$fdtbwpbContainer->singleton(Core::class);

// Initialize the core
$core = $fdtbwpbContainer->make(Core::class);

/**
 * Returns the core class of the plugin.
 *
 * @global	Container	$fdtbwpbContainer
 *
 * @return	Core|null
 */
function fdtbwpb(): Core|null
{
	global $fdtbwpbContainer;
	if (!$fdtbwpbContainer) return null; // Happens only when activating the plugin

	return $fdtbwpbContainer->make(Core::class);
}
fdtbwpb();
