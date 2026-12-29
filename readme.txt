=== Poplienzo – Homepage Image Popup ===
Contributors: fpinilla
Tags: image popup, homepage popup, posts page, scheduled popup, announcement
Requires at least: 5.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Show an image popup on your homepage and posts page, only between the dates you choose. Optional link and auto-close. No cookies or visitor data.

== Description ==

Announce a sale, an event or a seasonal menu right where visitors arrive. Poplienzo shows one image from your Media Library in a centered popup on your homepage and posts page, and only between the dates you choose.

**No cookies or visitor data.** Poplienzo does not store anything about the people who visit your site.

= Good for =

* A café's weekend brunch or new seasonal menu.
* A workshop's holiday opening hours or closing days.
* An event, a product launch or a limited-time offer.

= Shows where people arrive =

* Works on a static homepage, a homepage that lists your latest posts, and a separate posts page.
* Add one more page on the same site by entering its URL. Matching uses the URL path and ignores query strings and trailing slashes.

= Runs on your dates =

* Set a start date, an end date, or both. The start date is included and the end date is excluded, in your site's time zone.
* Leave both blank to keep the popup running without a schedule.

= Your image, your link =

* Pick any image from the Media Library. Its alt text is used when available.
* Link the image to a destination URL, or show it without a link.

= Closes the way you want =

* Turn on auto-close after 1–3600 seconds, or let visitors close it at their own pace.
* Visitors can use the close button, the Escape key, or scroll down with a mouse wheel or trackpad.

= Simple to set up =

* One settings page under Settings → Poplienzo, with an image preview.
* The popup loads through your theme's wp_footer hook and scales to the available screen.

== Installation ==

1. In WordPress, go to Plugins → Add New Plugin → Upload Plugin and upload the ZIP.
2. Activate Poplienzo – Homepage Image Popup.
3. Go to Settings → Poplienzo, select a Media Library image, then save your settings.

= Upgrading from Portada Pop 1.0.2 =

1. Deactivate Portada Pop and leave it installed so WordPress retains its settings.
2. Upload and activate Poplienzo as a separate plugin. WordPress uses a new plugin folder and file for this release.
3. Open Settings → Poplienzo to verify the copied image, link, timing, extra URL, and dates. On multisite, verify each site that used Portada Pop.

If both plugins are active on a site, Portada Pop continues to run until you deactivate it. Poplienzo copies the old settings on the first request after deactivation and uses its own settings from then on.

== Frequently Asked Questions ==

= Will the popup show on a separate blog posts page? =

Yes. If Settings → Reading uses a static homepage and a separate posts page, the popup can appear on both.

= Can I show the popup for the duration of a campaign? =

Yes. For a campaign on June 10–12 inclusive, choose June 10 as the start date and June 13 as the end date. Both dates follow the site's time zone. Leave both blank to run the popup without a schedule.

= How often does the popup appear? =

It appears on each eligible page load while enabled and within any configured schedule.

= Where does the image alt text come from? =

Poplienzo uses the image's alt text from the Media Library when available.

== Screenshots ==

1. Image popup on the homepage.
2. Poplienzo settings with the selected image and its destination link.
3. Closing behavior, extra page URL, and the start and end dates.
4. Choosing a popup image from the Media Library.
5. The same popup on a phone screen.

== Changelog ==

= 1.0.3 =
* Renamed Portada Pop to Poplienzo – Homepage Image Popup. The plugin slug and text domain are now poplienzo.
* Added a settings import from Portada Pop 1.0.2, an English interface, and a Spanish translation.
* Clarified homepage, posts page, extra page, and scheduling behavior.

= 1.0.2 =
* Added start and end dates, a card-based settings page, and improved URL validation.

= 1.0.1 =
* Minor compatibility fixes.

= 1.0.0 =
* Initial release with an image popup, an optional image link and page URL, and configurable auto-close.

== Upgrade Notice ==

= 1.0.3 =
Deactivate Portada Pop 1.0.2 and leave it installed while activating Poplienzo. Verify the copied settings under Settings → Poplienzo.
