=== Export Without Shortcodes ===
Contributors: giuse
Stable tag: 0.0.1
Tested up to: 5.7
Requires at least: 4.6
Tags: exporting, export
Requires PHP: 5.6
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

During the exporting process it converts the shortcodes to pure HTML.


== Description ==


After activation when you export your content, it runs all the shortcodes during the exporting process.

The exported file will not have any more something that looks like [vc_row]...[/vc_row], but the related HTML output.

It's useful if you want to export the blog posts that were edited with a page builder, but you don't want anymore the same page builder on the new website.

You can even use it on the same website if you want to convert the content of a page builder to pure HTML.

If a plugin introduces a specific shortcode, and you want to convert that shortcode to pure HTML, then that plugin has to be active during the exporting process.

No settings for this plugin, it just works when you export the content from Tools => Export.
