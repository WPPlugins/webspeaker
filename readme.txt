=== WebSpeaker ===
Contributors: webspeaker
Tags: ai chatbot, customer support, knowledge base, multilingual
Requires at least: 6.3
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html

Give visitors answers in their language, based on your website content. Test the answers in WebSpeaker before publishing the widget.

== Description ==

WebSpeaker answers visitors' questions using your public website content, documentation or help center. Answers come in the visitor's language and link to the pages they are based on.

* A floating chat bubble on every page.
* An optional AI search bar in your site navigation, added with a block or a shortcode.
* Answers in the visitor's language, even when your content is in another language.
* Numbered sources under each answer.
* Optional live support, so your team can reply in the same chat.

Create a project in the WebSpeaker portal, let it index your site and test the answers there first. Then use this plugin to add the widget to WordPress without editing your theme. Appearance and features are configured in the portal.

The plugin requires a WebSpeaker account and project. A free plan is available; paid plans are managed in the WebSpeaker portal.

== Installation ==

1. Install and activate the WebSpeaker plugin.
2. In the WebSpeaker portal, open your project's Widget Settings → Integration and copy the Access Key.
3. In WordPress, open Settings → WebSpeaker, paste the key into Widget key, select Show the widget on the website and save.
4. Visit the public website to check that the widget appears. If needed, clear the page cache and check that your site's domain is allowed under the project's integration settings.

If the widget was previously installed in your theme, through a tag manager or through another plugin, remove that installation before enabling this plugin.

The chat bubble is shown when Floating Chat Bubble is enabled in the project's Widget Settings → Features.

To show the AI search bar in your navigation as well, enable Search Input widget in the same place and put the search bar on the site:

* In a block theme, open Appearance → Editor, edit the header template part and add the WebSpeaker Search block.
* Elsewhere, add the `[webspeaker_search]` shortcode, for example in a Shortcode block or widget, or in a page builder.

Only one search bar is shown per page.

== External Services ==

This plugin connects your site to the hosted [WebSpeaker](https://webspeaker.pro/) service, which serves the widget and answers visitors' questions from your content. Until an administrator enables the widget in Settings → WebSpeaker, the plugin loads nothing from the service and makes no requests to it.

Once the widget is enabled, visitors' browsers connect to:

* `chatbot.webspeaker.pro`, which serves the widget code and its settings and receives chat, feedback and contact requests;
* a WebSpeaker endpoint on Google Cloud Run (`run.app`), which streams answers and live support messages.

What is sent, and when:

* On every page view, the browser downloads the widget. The request contains the project's widget key and standard request information (IP address, user agent and the referring page, which WebSpeaker uses to detect the installation).
* When a visitor sends a question, WebSpeaker receives the question, a random chat session ID, the page URL, the browser language, the user agent, the device type and the screen size. WebSpeaker derives an approximate country from the IP address.
* When a visitor rates an answer or chooses to submit contact details, WebSpeaker receives the rating or the details they entered.

The widget keeps the chat session ID, the sources of recent answers and its window size and position in the visitor's browser storage. The widget code bundles everything it needs and loads no third-party code.

This plugin turns off the widget's optional visitor and engagement statistics. Optional timing telemetry and visitor profiling stay off unless your site explicitly passes the visitor's consent to the widget.

See the [WebSpeaker Privacy Policy](https://webspeaker.pro/privacy-policy) and [Terms of Use](https://webspeaker.pro/terms-conditions).

== Frequently Asked Questions ==

= Does this plugin set the language of the answers? =

No. Visitors can ask questions in different languages and get answers in their language. The language of the WordPress administration screen does not restrict the chatbot.

= Why is the search bar not shown? =

Check that the widget is enabled in Settings → WebSpeaker, that Search Input widget is enabled in the WebSpeaker project, and that the block or shortcode is on the page. The block editor shows only a placeholder; the search bar appears on the public site.

= Does the plugin index my WordPress content? =

No. WebSpeaker indexes your public website from the WebSpeaker portal. The plugin only adds the widget to your pages.

= What happens if I deactivate or delete the plugin? =

Deactivation stops loading the widget and keeps the settings. Deleting the plugin also removes the local settings. Neither action deletes your WebSpeaker project. If you use a page cache, clear it after making these changes.

== Screenshots ==

1. Settings → WebSpeaker: paste the widget key and enable the widget.
2. The WebSpeaker Search block in the site header, in the block theme Site Editor.
3. The search bar in the header and the chat bubble on the public site.
4. An answer with numbered references and the sources panel.

== Changelog ==

= 1.0.0 =
* First public release: chat bubble, the WebSpeaker Search block and the [webspeaker_search] shortcode, and a Settings link in the plugin list.
