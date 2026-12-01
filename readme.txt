=== xLumen Webchat ===
Contributors: ag21
Tags: webchat, live chat, whatsapp, customer support, widget
Requires at least: 6.3
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 2.4.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add the xLumen site widget (Webchat and WhatsApp) to your WordPress site without editing your theme.

== Description ==

xLumen is a customer service platform: your team answers website chats and WhatsApp conversations in one place, with conversation history and an optional AI agent. This plugin is the official connector between a WordPress site and an xLumen account.

xLumen Webchat puts a site widget of your xLumen account on every public page of your WordPress site. The widget shows the channels chosen in xLumen: the Webchat, where visitors chat with your team, who answer from xLumen, and WhatsApp numbers, which open the conversation on WhatsApp. With more than one channel, visitors click the widget button and pick a channel.

The plugin has a single setting: the site widget key from Site widgets in xLumen. The channels, button appearance and position come from the site widget, and the chat appearance comes from the Webchat channel, so changes made in xLumen show up on the site without touching the plugin.

* Settings > xLumen Webchat: paste the site widget key and save.
* The widget loads on the public pages only, never on the WordPress dashboard.
* Leave the key empty, deactivate or delete the plugin to remove the widget.

You need an xLumen account with a site widget to use this plugin.

== Installation ==

1. In the WordPress dashboard, go to Plugins > Add New, search for "xLumen Webchat", install and activate it. You can also upload the plugin .zip in Plugins > Add New > Upload Plugin.
2. In xLumen, open Site widgets, open your widget and copy the site widget key from the Installation tab.
3. Still in xLumen, add the domain of your WordPress site to the Domains tab of the widget.
4. In WordPress, go to Settings > xLumen Webchat, paste the site widget key and save.

== Frequently Asked Questions ==

= The widget does not show up. What should I check? =

The domain of your site must be in the list of authorized domains of the site widget in xLumen (Domains tab). On a domain that is not authorized, the widget stays hidden and visitors see no error. Also check that the widget is active, that it has at least one active channel and that the site widget key saved in Settings > xLumen Webchat is the current one.

= I regenerated the site widget key in xLumen. What now? =

The old key stops working right away and the widget disappears from the site. Copy the new key from the Installation tab of the widget in Site widgets in xLumen and save it in Settings > xLumen Webchat.

= My theme does not show the widget. =

The widget is loaded in the footer of the page, so the theme must call `wp_footer()`, as WordPress themes are expected to do. Themes that skip it do not load the widget.

= I use a caching or JavaScript optimization plugin. =

After saving the key, clear the page cache so the cached pages include the widget. Plugins that combine, defer or delay JavaScript can break the widget: exclude the `xlumen-webchat` script (the loader from static.xlumen.com.br and the small inline script before it) from those optimizations.

= What happens when I deactivate or delete the plugin? =

Deactivating removes the widget and keeps the saved key, so it comes back when you reactivate the plugin. Deleting the plugin removes the widget and the saved key.

== External services ==

This plugin connects your site to xLumen, a customer service platform by AG21, to display the site widget.

* What: the plugin loads the widget script (loader.js) from https://static.xlumen.com.br. The widget then calls the xLumen API to read the channels and appearance of your site widget and, when the widget has the Webchat, to send and receive chat messages. WhatsApp options open https://wa.me in a new tab only when the visitor clicks them.
* When: on every public page of the site, and only while a site widget key is saved in Settings > xLumen Webchat. Nothing is loaded on the WordPress dashboard or while the key is empty.
* What data: the site widget key and the messages that visitors type in the chat. As with any request, the visitor's browser also sends its IP address, the page address and its user agent to xLumen.

The plugin itself does not collect data and makes no requests of its own; it only adds the widget to your pages.

* Terms of service: https://docs.xlumen.com.br/termos-e-politicas/contrato-termos-de-servico/
* Privacy policy: https://docs.xlumen.com.br/termos-e-politicas/anexo-i-politica-de-privacidade/

== Changelog ==

= 2.4.1 =
* The plugin version no longer follows the Webchat widget version. Still uses Webchat widget 2.4.0.

= 2.4.0 =
* Uses Webchat widget 2.4.0.
* The chat uses its own key, separate from the widget key; the installation key does not change.

= 2.3.0 =
* Uses Webchat widget 2.3.0.
* The first message is asked for on the same screen as the name and phone number: a single send starts the conversation.

= 2.2.0 =
* Uses Webchat widget 2.2.0.
* Adds a full-page chat mode, used by the xLumen chat link.

= 2.1.0 =
* Uses Webchat widget 2.1.0.
* Each channel in the widget keeps its own look: the Webchat option shows the icon and colors of the Webchat channel, and each WhatsApp number can have its own button and icon colors.

= 2.0.0 =
* Uses Webchat widget 2.0.0.
* Uses the site widget key from Site widgets in xLumen and shows the channels chosen there (Webchat and WhatsApp). Keys of the Webchat channel from earlier versions no longer work.

= 1.1.1 =
* Uses Webchat widget 1.1.1.
