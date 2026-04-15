=== KO Divi Media Library Captions ===
Contributors: ko
Tags: divi, captions, media library, image captions
Requires at least: 5.8
Tested up to: 6.6
Stable tag: 1.0.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Forces Divi Image modules to show captions ONLY when a real WordPress Media Library caption exists (and removes Divi's title-based captions otherwise).

== Description ==
Divi can output a caption element that uses the image Title (often the filename), even when you only want captions from the Media Library "Caption" field.

This plugin:
- Extracts the attachment ID from the image class (wp-image-{ID})
- Fetches the real Media Library caption (wp_get_attachment_caption)
- Replaces any existing Divi caption text with the real caption
- Removes the caption element entirely if the Media Library caption is empty

== Installation ==
1. Upload the ZIP via Plugins > Add New > Upload Plugin
2. Activate "KO Divi Media Library Captions"
3. Add captions in Media Library (Edit image -> Caption)
4. Front-end will show captions only for images that truly have them

== Changelog ==
= 1.0.2 =
- Replace Divi's title-based captions with real Media Library captions
- Remove caption elements when Media Library caption is empty
