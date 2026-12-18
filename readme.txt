=== HIB Countdown ===
Contributors: hansivar
Tags: countdown, countdown timer, flip clock, event
Requires at least: 6.6
Tested up to: 7.2
Requires PHP: 8.1
Stable tag: 1.0.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add a countdown timer or flip clock for an event. Set one deadline and choose what appears when time runs out.

== Description ==

An event page needs to answer two questions. How much time do I have, and what happens when registration closes? Set the deadline and the next step together.

**Features**

* Choose a display style and the units to show, from days to seconds.
* Add a heading, description, and optional button.
* Use the site’s time zone to keep visitors on the same schedule.

**Ways to use it**

* Use Retro Flip Clock for a New Year celebration with seconds visible.
* Set Event to replace early registration with a link to the regular ticket page.

**Getting started**

Check the city under Settings → General → Timezone. Add HIB Countdown and choose a date and time in that zone. Leave the date empty to keep the timer off the public page. Add a heading, description and optional button with its URL. Select a design, choose visible units and decide what replaces the timer when time runs out. Try a past date to preview the ending, then restore the real date.

**Shortcode example**

`[hib_countdown target="2030-01-01T00:00" design="flip" heading="New Year" expiry="message" message="Happy New Year!"]`

Use a future date outside a daylight saving time change. In shortcodes put a T between the date and time. Hidden units roll into the next visible unit. With seconds hidden, 30 seconds remaining shows one minute. If all units are off, seconds are shown. On narrow screens the tiles wrap. Use a single short label or separate singular and plural with a vertical bar, such as Day|Days.

[Read the HIB Countdown guide](https://www.hansivar.no/hib-countdown.html#how)

**Privacy**

All features work locally without sharing. See External services for optional, private website sharing.

== External services ==

Website sharing is optional and off by default. Only an administrator who checks the consent box and selects Share once sends the website domain (no URL path), plugin identifier and a random removal key to HIB Tools at plugins.hansivar.no. This lets the developer privately see where this plugin is used. There is no background reporting. The service records the submission time and a hash of the key. It expires after 90 days. To remove it sooner, choose Withdraw and delete submission in this plugin before uninstalling. A withdrawal sends the same three fields to identify your own submission. Uninstalling alone does not contact the service.

[Service terms](https://www.hansivar.no/shop/terms/) · [Privacy policy](https://www.hansivar.no/shop/privacy/)

== Installation ==

1. Install HIB Countdown from Plugins > Add New Plugin or upload the plugin ZIP.
2. Activate it and open HIB Tools > Countdown in your dashboard.
3. Review the defaults in the live preview and save your changes. Add the HIB Countdown block or use the shortcode above to place it in a post or page.

== Frequently Asked Questions ==

= Does every visitor get the same deadline? =

Yes. The date comes from WordPress and the counter compares it with the current clock, including after a tab has been in the background. Visitors can switch to the exact end date.

= What happens at zero? =

Hide everything, keep the tiles at zero, display a message, show a button with its own URL, or replace the entire timer with text. A missing end link falls back to the message.

= Can I keep the retro style without movement? =

The flip clock switches numbers without rotating its leaves when the visitor prefers reduced motion.

= What happens if I deactivate or delete the plugin? =

Deactivation keeps your settings. To remove them on deletion, select Erase settings in Plugin preferences and save before deleting the plugin.

== Screenshots ==

1. A flip clock counts down to the opening of a studio exhibition.
2. The settings page shows the target date and a live timer preview.
3. The Countdown block in the WordPress editor.
4. The event countdown on a phone.

== Changelog ==

= 1.0.2 =

* Add optional, private website sharing for site administrators. Sharing is off by default.
* Allow administrators to withdraw submissions or let them expire after 90 days.
* Use WordPress.org updates and keep the settings page focused on this plugin.

= 1.0.1 =

* Use literal translation strings and validate settings before preview and save.
* Improve handling of labels, form attributes, and save confirmations.
* Load component styles inside the block editor canvas.

= 1.0.0 =

* First public release of HIB Countdown.
* Count down to an actual event and choose what visitors see once the deadline has passed.
* Includes US English and Norwegian Bokmål.

== Upgrade Notice ==

= 1.0.2 =

This edition uses WordPress.org updates. Existing settings and content are preserved when you replace the previous HIB edition in place.

== Credits ==

Developed by Hans Ivar Bendiksen, HIB Tools. The settings panel uses Fraunces and Inter under the SIL Open Font License 1.1. Both license notices are included in the fonts folder.

== Source code ==

The PHP, JavaScript, and CSS are included in this plugin. No build step is required to use it.
