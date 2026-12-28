# LocalPro Click-to-Call Bar & LocalBusiness Schema

LocalBusiness structured data and a tap-to-call button for phones, set up on one screen.

A free WordPress plugin by [Kelvarion Works](https://kelvarionworks.com/plugins/). GPLv2 or later.

> Read the code before you use it on a site that matters, as you would with any plugin.

## Install

1. In WordPress, go to **Plugins → Add New**, search for "LocalPro Click-to-Call Bar" and install it from [WordPress.org](https://wordpress.org/plugins/kelvarion-localpro-schema-callbar-lite/). Or download `kelvarion-localpro-schema-callbar-lite-v1.0.1.zip` from this repository's **Releases** page: it is the same file.
2. For the ZIP, go to **Plugins → Add New → Upload Plugin**, choose that ZIP and click **Install Now**, then **Activate**.

Use the release ZIP, not GitHub's "Download ZIP" button: that archive has the wrong folder name and WordPress would install it as a different plugin.

Needs WordPress 6.0 or newer and PHP 7.4 or newer. The plugin makes no external requests and collects nothing.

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

## Set up

1. Go to Settings, then LocalPro Lite.
2. Enter your business details and save.
3. Open your site on a phone and check the button calls the right number.

## Frequently Asked Questions

### The call button does not show

It needs a phone number, and it only appears on screens 768 pixels wide or narrower. If you use a caching plugin, clear its cache after saving.

### My SEO plugin already adds business data

Use one source only. Either untick "Structured data" here or turn off the local business feature in the other plugin.

### Will this improve my search ranking?

No one can promise that. It states your details in a format search engines can read.

### Does the plugin send data anywhere?

No. It makes no requests to outside services.

### What happens if I install the Pro version?

This plugin stops printing anything, so you never get two buttons or two sets of data. Pro copies your Lite details when you first activate it. Then you can delete Lite.

## Changelog

### 1.0.1
* Clearer plugin title, tags and short description in the directory. No change to what the plugin does.
* Translation-ready: every text is wrapped for translation, the block editor text is now picked up by translation tools, and a translation template (languages/kelvarion-localpro-schema-callbar-lite.pot) is included.

### 1.0.0
* First release.

## Upgrade Notice

### 1.0.0
First release.

## More

* Other Kelvarion plugins and tools: <https://kelvarionworks.com/plugins/>
* Questions and bug reports: open an issue here, or write to hello@kelvarionworks.com.

## License

GPLv2 or later. See [LICENSE](LICENSE). This repository holds only the free plugin's code.
