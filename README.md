[![HIB Countdown](.github/assets/banner-1544x500.png)](https://www.hansivar.no/hib-countdown.html)

# HIB Countdown

Add a countdown timer or flip clock for an event. Set one deadline and choose what appears when time runs out.

[Download the plugin ZIP](https://github.com/hansivarno/hib-countdown/releases/latest/download/hib-countdown.zip) · [User guide](https://www.hansivar.no/hib-countdown.html#how) · [Norsk veiledning](https://www.hansivar.no/no/hib-countdown.html#how) · [Release history](https://github.com/hansivarno/hib-countdown/releases)

WordPress 6.6+ · PHP 8.1+ · English and Norwegian Bokmål

## Features

- Choose a display style and the units to show, from days to seconds.
- Add a heading, description, and optional button.
- Use the site’s time zone to keep visitors on the same schedule.

## Install and update

- **From GitHub with [hub2wp](https://github.com/WP-Autoplugin/hub2wp)** — install `hansivarno/hib-countdown` and keep release tracking enabled to receive updates in WordPress.
- **Manual installation** — download `hib-countdown.zip` above, go to **Plugins → Add New Plugin → Upload Plugin**, select the ZIP and activate it. To get future releases from GitHub, set up tracking in hub2wp or install each new release manually.

Use one update source per installation. The WordPress.org update information in the packaged readme applies to directory installations once available.

## Get started

Check the city under Settings → General → Timezone. Add HIB Countdown and choose a date and time in that zone. Leave the date empty to keep the timer off the public page. Add a heading, description and optional button with its URL. Select a design, choose visible units and decide what replaces the timer when time runs out. Try a past date to preview the ending, then restore the real date.

```text
[hib_countdown target="2030-01-01T00:00" design="flip" heading="New Year" expiry="message" message="Happy New Year!"]
```

Use a future date outside a daylight saving time change. In shortcodes put a T between the date and time. Hidden units roll into the next visible unit. With seconds hidden, 30 seconds remaining shows one minute. If all units are off, seconds are shown. On narrow screens the tiles wrap. Use a single short label or separate singular and plural with a vertical bar, such as Day|Days.

## Screenshots

![A flip clock counts down to the opening of a studio exhibition.](.github/assets/screenshot-1.png)

A flip clock counts down to the opening of a studio exhibition.

![The settings page shows the target date and a live timer preview.](.github/assets/screenshot-2.png)

The settings page shows the target date and a live timer preview.

![The Countdown block in the WordPress editor.](.github/assets/screenshot-3.png)

The Countdown block in the WordPress editor.

![The event countdown on a phone.](.github/assets/screenshot-4.png)

The event countdown on a phone.

## Support and licensing

[Get help from HIB Tools](https://www.hansivar.no/shop/support/) · [Browse HIB Essentials](https://www.hansivar.no/shop/free/)

Released under [GPL-2.0-or-later](LICENSE.txt). See [credits and source information](readme.txt) for bundled libraries and fonts.

Stable tag: 1.0.2
