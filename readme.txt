=== GeoDirectory Multilingual ===
Contributors: stiofansisland, paoltaia, ayecode
Donate link: https://www.ko-fi.com/stiofan
Tags: geodirectory, geodirectory multilingual, localization, language, multilingual, translation, WPML
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 2.3.13
License: GPLv3
License URI: http://www.gnu.org/licenses/gpl-3.0.html

Allows running your directory fully multilingual with GeoDirectory and WPML.

== Description ==

The plugin allows building your directory fully multilingual with [GeoDirectory](https://wordpress.org/plugins/geodirectory/) & [WPML](http://wpml.org/).

= Key Features =

* Translates all GeoDirectory listings
* Translates GeoDirectory listing taxonomies(categories & tags)
* Translates listing custom fields
* Translates GeoDirectory options

== Installation ==

1. Upload 'geodir-multilingual' directory to the '/wp-content/plugins/' directory
2. Activate the plugin "GeoDirectory Multilingual" through the 'Plugins' menu in WordPress

= Minimum Requirements =

* WordPress 6.0 or later
* GeoDirectory 2.8.150 or later - https://wordpress.org/plugins/geodirectory/
* WPML 5.0 or later - https://wpml.org/

GeoDirectory Multilingual supports all three WPML versions (Multilingual Blog, Multilingual CMS & Multilingual Agency).

= With Multilingual Blog =
Multilingual Blog is WPML basic version that allows only basic translations.

= With Multilingual CMS or Multilingual Agency =
Multilingual CMS or Multilingual Agency are WPML premium versions that allows advance translations features.

Following WPML addons are supported with WPML premium version.
* WPML Multilingual CMS 5.0 or later
* WPML String Translation 5.0 or later (required for string translations)
* WPML Media Translation 5.0 or later (required for media translations)

== Changelog ==

= 2.3.13 - 2026-12-31 =
* Copy content from English option is not working with WPML 6.x - FIXED

= 2.3.12 - 2026-12-10 =
* Show dismissible admin notice recommending GeoDirectory Multilingual when WPML is active - ADDED
* Category and tag links show untranslated CPT slug in translated languages - FIXED
* Improved security with better input validation, sanitization, output escaping - FIXED/SECURITY

= 2.3.11 - 2026-01-22 =
* Fix conflicts with fusion builder template query - FIXED

= 2.3.10 - 2025-11-20 =
* Directory theme footer recent posts shows items from all languages - FIXED

= 2.3.9 - 2025-06-19 =
* Link posts dropdown shows posts from all languages - FIXED

= 2.3.8 - 2025-02-05 =
* WordPress 6.7 compatibility check - CHANGED

= 2.3.7 - 2024-04-04 =
* Woo translated package product don't published on order completed - FIXED

= 2.3.6 - 2024-03-05 =
* Admin edit language user setting is not working as expected - FIXED

= 2.3.5 - 2024-02-08 =
* Fallback links translation breaks add listing links on UWP provide page - FIXED

= 2.3.4 - 2023-12-07 =
* Link frontend edit url to main post for duplicate translation post - CHANGED
* Show add listing preview in respective language - FIXED

= 2.3.3 - 2023-08-31 =
* Fallback links translation breaks add listing links - FIXED

= 2.3.2 - 2023-08-10 =
* Changes for add listing pretty permalinks - CHANGED

= 2.3.1 - 2023-04-19 =
* Allow street2 field translation with WPML translation editor - CHANGED

= 2.3 - 2023-03-16 =
* Changes for AUI Bootstrap 5 compatibility - ADDED
* Setup street2 field for auto translation - CHANGED

= 2.2 =
* Review rating not properly duplicated on location-less post - FIXED
* Sometime featured image missing for auto translated post - FIXED

= 2.1.0.2 =
* Allow switch duplicate translation to translate independently from frontend - ADDED
* Prevent the block/widget class loading when not required - CHANGED

= 2.1.0.1 =
* GeoDirectory Ninja forms confirm message are not translated - FIXED
* WPML Advance Editor compatibility - ADDED
* WPML configuration file functionality - ADDED

= 2.1.0.0 =
* Register some dynamic strings for WPML translation - CHANGED
* Changes for AyeCode UI compatibility - CHANGED

= 2.0.1.0 =
* Import for translated category not working - FIXED

= 2.0.0.10 =
* Map is not working on listing preview page - FIXED
* Language code in CPT slug results in unexpected slug translation - FIXED
* Duplicate event post does not duplicates event schedules - FIXED

= 2.0.0.9 =
* Rewrite rules conflict with translated location page slug - FIXED
* Unable to set source language post in import post - FIXED
* BuddyPress profile favorite listings tab shows error - FIXED
* Sometimes pagination & feed not working on category pages - FIXED

= 2.0.0.8 =
* Listing featured media duplication with recent WPML version - FIXED
* Old post shows 404 error if categories translated after posts creation - FIXED

= 2.0.0.7 =
* GD Archive Item page translation is not working properly - FIXED

= 2.0.0.6 =
* Favorites listings count is not working - FIXED
* Shows wrong term counts for non-default language - FIXED

= 2.0.0.5 =
* Sometimes map shows markers from different language - FIXED

= 2.0.0.4 =
* Unable to switch language on search page - FIXED

= 2.0.0.3 =
* Unable to duplicate custom file fields attachments - FIXED

= 2.0.0.2 =
* Duplicate page translation fix - FIXED

= 2.0.0.1 =
* Listing url goes to 404 for translated slug - FIXED

= 2.0.0.0 =
* Add update ID so it can be installed from extension screen - ADDED.
* Version jump to v2 to represent GDv2 compatibility - CHANGED

= 1.0.0.0-beta =
* Initial release.
