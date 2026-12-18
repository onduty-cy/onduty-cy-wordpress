=== onduty.cy ===
Contributors: ondutycy
Tags: pharmacy, cyprus, on-duty, health, widget
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Show today's or tomorrow's on-duty pharmacies in Cyprus on your site, by district, in seven languages. Block, widget and shortcode.

== Description ==

Guests, patients and residents often ask "which pharmacy is open tonight?". This plugin answers on your own site: the pharmacies on duty today (or tomorrow) in Nicosia, Limassol, Larnaca, Paphos or Famagusta, with address, a tap-to-call phone number and directions.

* Comes from the official duty rota of the Pharmaceutical Services, Ministry of Health, Republic of Cyprus.
* Changes over by itself at 08:00 every morning, when the duty day changes. Nothing to update by hand.
* Shows the legal walk-in hours: 08:00 to 22:00 in winter and 08:00 to 23:00 in summer, then by phone until 08:00.
* Greek, English, Russian, Ukrainian, Polish, Hebrew and Arabic, right to left where needed. Follows your site's language or one you choose.
* A block for the block editor, a classic widget and a shortcode.
* Fast and light: no JavaScript on your pages, one small stylesheet, and the list is stored on your site so pages never wait for another server.
* Keeps the last good copy, so the box still works if the service is briefly unreachable.
* No tracking, no cookies, no account and no API key.

Typical places: hotels and holiday rentals, clinics and doctors' surgeries, care homes, municipalities and community councils, schools and news sites.

= Usage =

* **Block:** add the "On-duty Pharmacies" block and pick the district, day and language in the sidebar.
* **Widget:** Appearance > Widgets > "On-duty Pharmacies Cyprus".
* **Shortcode:** `[onduty_cy district="paf"]`. District codes: `nic`, `lim`, `lar`, `paf`, `fam`, or `all`. Options: `day="tomorrow"`, `limit="3"`, `lang="en"` (`el`, `en`, `ru`, `uk`, `pl`, `he`, `ar`), `title="Pharmacies near the hotel"`.

Site-wide defaults are under Settings > On-duty Pharmacies.

== External services ==

This plugin downloads the public duty rota from onduty.cy, a free, independent service that republishes the Ministry of Health's official rota as open data.

* What is requested: https://onduty.cy/api/days.json (a public JSON file with the on-duty pharmacies for the coming days).
* When: the first time the box is shown, then at most once every 30 minutes while it is in use, from your server. Visitors' browsers never contact onduty.cy.
* What is sent: a normal web request. The request identifies the plugin version and your site's address in its user agent. No visitor data, cookies or personal data are sent.
* Terms of use: https://onduty.cy/en/terms/ . Privacy policy: https://onduty.cy/en/privacy/ .
* The data itself: Pharmaceutical Services, Ministry of Health, Republic of Cyprus, published under CC BY 4.0 at https://www.data.gov.cy/el/dataset/katalogos-diimereyonton-farmakeion .

"Directions" links open Google Maps in a new tab only when a visitor taps them.

== Frequently Asked Questions ==

= How often does the list change? =

The duty day runs from 08:00 to 08:00. The box switches to the new day at 08:00 Cyprus time, whatever your site's time zone is.

= What if the rota changes during the day? =

The plugin checks for a new copy at most every 30 minutes, so changes reach your site within half an hour. For anything urgent visitors should still phone before going, which the box says.

= Does it work with caching plugins? =

Yes. If your page cache keeps pages for longer than a few hours, exclude the pages that show the box, or set the cache to clear by 08:00.

= Is there a link back to onduty.cy? =

Only if you turn it on under Settings > On-duty Pharmacies. The source line for the Ministry of Health data is always shown, as its licence requires.

= Is this an official Ministry of Health plugin? =

No. It shows the Ministry's published rota but is independent of the Ministry.

== Screenshots ==

1. Today's on-duty pharmacies in Paphos, in English.
2. The same box in Arabic, right to left.

== Changelog ==

= 1.0.2 =
* Plugin URI now points to the plugin page on onduty.cy.

= 1.0.1 =
* Plugin name is now "onduty.cy", the name of the service it comes from. Tested with WordPress 7.2.

= 1.0.0 =
* First release: block, widget and shortcode, seven languages, 08:00 changeover, cached with a last good copy.
