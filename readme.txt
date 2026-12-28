=== LocalPro Click-to-Call Bar & LocalBusiness Schema ===
Contributors: kelvarion
Tags: click to call, call button, local business, json-ld, structured data
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A tap-to-call button for phones and LocalBusiness structured data for plumbers, roofers and other local businesses. No JavaScript.

== Description ==

For plumbers, roofers, electricians, cleaners and other local businesses. Fill in one screen and the plugin adds two things to your site.

**LocalBusiness structured data (JSON-LD)**

* Your business type, name, phone, email, address, website, logo and price range
* 14 business types, including HVACBusiness, Plumber, RoofingContractor and Electrician
* Can be switched off if another plugin already describes your business

**A call button on phones**

* Fixed to the bottom of the screen, with your own button text
* 48 pixel tap target, with room for the iPhone home indicator
* Hidden on screens wider than 768 pixels and when printing

**Small and private**

* No JavaScript on your site
* No requests to outside services, no tracking, no account
* No credit link or branding on your site
* One setting in the database, removed when you delete the plugin

Nothing is added to your site until you enter a business name, phone number or address.

Structured data helps search engines read your details. It does not guarantee a ranking or a rich result.

**Pro version.** A separate paid plugin adds opening hours, service areas, a second button, your own colors and a desktop layout. See [kelvarionworks.com/plugins](https://kelvarionworks.com/plugins/). This free plugin is complete on its own and has no locked features.

== Installation ==

1. In your WordPress admin go to Plugins, then Add New, and search for "Kelvarion LocalPro". Or upload the ZIP there.
2. Activate the plugin.
3. Go to Settings, then LocalPro Lite.
4. Enter your business details and save.
5. Open your site on a phone and check the button calls the right number.

== Frequently Asked Questions ==

= The call button does not show =

It needs a phone number, and it only appears on screens 768 pixels wide or narrower. If you use a caching plugin, clear its cache after saving.

= My SEO plugin already adds business data =

Use one source only. Either untick "Structured data" here or turn off the local business feature in the other plugin.

= Will this improve my search ranking? =

No one can promise that. It states your details in a format search engines can read.

= Does the plugin send data anywhere? =

No. It makes no requests to outside services.

= What happens if I install the Pro version? =

This plugin stops printing anything, so you never get two buttons or two sets of data. Pro copies your Lite details when you first activate it. Then you can delete Lite.

== Screenshots ==

1. The call button on a phone.
2. The settings screen.

= Can I translate it? =

Yes. All text is translation-ready (text domain `kelvarion-localpro-schema-callbar-lite`, template in `languages/`). Translations are contributed at translate.wordpress.org and WordPress downloads them for your language automatically. The plugin ships no translation of its own.

== Changelog ==

= 1.0.1 =
* Clearer plugin title, tags and short description in the directory. No change to what the plugin does.
* Translation-ready: every text is wrapped for translation, the block editor text is now picked up by translation tools, and a translation template (languages/kelvarion-localpro-schema-callbar-lite.pot) is included.

= 1.0.0 =
* First release.

== Upgrade Notice ==

= 1.0.0 =
First release.
