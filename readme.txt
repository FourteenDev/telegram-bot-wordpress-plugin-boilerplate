=== Telegram Bot WordPress Plugin Boilerplate ===
Contributors: FourteenDev, Koorosh14
Tags: boilerplate, wordpress-plugin, starter, telegram-bot
Stable tag: 3.5.0
Requires at least: 5.5
Tested up to: 7.2
Requires PHP: 8.0
License: MIT
License URI: https://opensource.org/license/mit/

A scalable and advanced WordPress boilerplate plugin for connecting a Telegram bot to your website.

== Description ==

A scalable and advanced WordPress boilerplate plugin for connecting a Telegram bot to your website.

Libraries used: PHP Telegram Bot (https://GitHub.com/php-telegram-bot/core)

= Requirements =

* PHP: 8.0 or higher
* WordPress: 5.5 or higher
* Composer: For dependency management

== Installation ==

1. Download the plugin.
2. Do a four-step CASE-SENSITIVE find and replace in all the codes:
	- Search for `TelegramPluginBoilerplate` to capture the namespaces.
	- Search for `FDTBWPB` to capture the constants.
	- Search for `fdtbwpb` to capture option name and slugs.
	- Search for `telegram-plugin-boilerplate` to capture the text domains.
3. Update the header in `plugin.php` with your own information.
4. Run `composer install` in the plugin root.

== Setup ==

= Create Bot =

Create a bot with @BotFather and copy the token.

= Plugin Setup =

1. Enable the plugin
2. Copy bot's token and username (with `@`) in the plugin's settings
3. Open the options-permalink.php page so that the API endpoints get refreshed

= Use getUpdates method (Local) =

To test the bot on a local environment, add this constant to your wp-config.php file:

define('WP_ENVIRONMENT_TYPE', 'local');

And use this endpoint to handle the updates (e.g. each time you message the bot):

https://{WEBSITE.COM}/wp-json/fdtbwpb/v1/get-message-polling

= Set Webhook (Production) =

To enable your bot for a production website, set the bot's webhook to the get-message endpoint:

https://api.telegram.org/bot{TOKEN}/setWebhook?url=https://{WEBSITE.COM}/wp-json/fdtbwpb/v1/get-message

= Redirect requests (proxy) =

If your server can't access Telegram, you can use a middleman server to redirect requests:
- Change CURLOPT_URL's value in forward.php
- Upload forward.php and forward-to-telegram.php to your middleman server
- Use forward's URL as bot's webhook
- Copy the forward-to-telegram's full link in the plugin's settings

== Frequently Asked Questions ==

= Where can I find the bot's error log? =

The bot's error log is located here:

wp-content/plugins/telegram-plugin-boilerplate/logs/

= Where can I find more examples and documentation? =

More examples and sample code, methods, and classes are available in the base WordPress Plugin Boilerplate repository: https://github.com/FourteenDev/wordpress-plugin-boilerplate

== Translating the Plugin ==

1. Open terminal in the plugin root, and run this command to generate the POT file with WP-CLI:
	$ wp i18n make-pot . languages/telegram-plugin-boilerplate.pot

2. Create translations with PoEdit:
	- Open PoEdit and choose "Create new translation" or "New from POT file".
	- Select `languages/telegram-plugin-boilerplate.pot`.
	- Choose your target language locale, for example `de_DE` for German.
	- Translate each string.
	- Save the file as `languages/telegram-plugin-boilerplate-de_DE.po`.
	- PoEdit will automatically generate `languages/telegram-plugin-boilerplate-de_DE.mo`.

3. Keep translations up to date:
	- After adding or changing strings, regenerate the POT file.
	- Reopen the updated POT in PoEdit and choose "Update from POT file" to update your translations.

== License ==

This project is licensed under the MIT License - see the LICENSE file for details.

== Changelog ==

See the full changelog: [CHANGELOG.md](https://github.com/FourteenDev/telegram-bot-wordpress-plugin-boilerplate/blob/main/CHANGELOG.md)

== Upgrade Notice ==

= 3.5.0 =
Update to the latest boilerplate version.
