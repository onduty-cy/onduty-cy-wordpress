# On-duty Pharmacies Cyprus

A WordPress plugin that shows today's or tomorrow's on-duty pharmacies in Cyprus, by district, on your own site. Each entry has the address, a tap-to-call phone number and a directions link.

The data is the official duty rota of the Pharmaceutical Services, Ministry of Health, Republic of Cyprus, republished as open data by [onduty.cy](https://onduty.cy/).

## Features

- Nicosia, Limassol, Larnaca, Paphos and Famagusta, or all districts together.
- Switches to the new duty day at 08:00 Cyprus time, whatever the site's time zone.
- Shows the legal walk-in hours (until 22:00 in winter, 23:00 in summer), then by phone until 08:00.
- Greek, English, Russian, Ukrainian, Polish, Hebrew and Arabic, with right-to-left layout where needed.
- A block, a classic widget and a shortcode.
- No JavaScript on the front end, one small stylesheet, no tracking, no cookies, no account and no API key.
- Keeps the last good copy of the rota, so the box keeps working if the service is briefly unreachable.

## Requirements

- WordPress 6.5 or later
- PHP 7.4 or later

## Installation

1. Download `onduty-cy.zip` from the [latest release](https://github.com/onduty-cy/onduty-cy-wordpress/releases/latest). The repository's own "Download ZIP" works too, but installs under a different folder name.
2. In WordPress, go to Plugins > Add New > Upload Plugin and upload the zip.
3. Activate "On-duty Pharmacies Cyprus".

Site-wide defaults are under Settings > On-duty Pharmacies.

## Usage

**Block:** add the "On-duty Pharmacies" block and choose the district, day and language in the sidebar.

**Widget:** Appearance > Widgets > "On-duty Pharmacies Cyprus".

**Shortcode:**

```
[onduty_cy district="paf"]
```

| Attribute | Values | Default |
|---|---|---|
| `district` | `nic`, `lim`, `lar`, `paf`, `fam`, `all` | from settings |
| `day` | `today`, `tomorrow` | `today` |
| `limit` | most pharmacies per district, `0` for all | `0` |
| `lang` | `el`, `en`, `ru`, `uk`, `pl`, `he`, `ar` | from settings: the site language if supported, else English |
| `title` | any text | an automatic heading, such as "On-duty pharmacies today in Paphos" |

## External service

The plugin downloads one public JSON file, `https://onduty.cy/api/days.json`, from your server: the first time the box is shown, then at most once every 30 minutes while it is in use. Visitors' browsers never contact onduty.cy. No visitor data, cookies or personal data are sent.

- Terms of use: https://onduty.cy/en/terms/
- Privacy policy: https://onduty.cy/en/privacy/
- Source data: Pharmaceutical Services, Ministry of Health, Republic of Cyprus, [CC BY 4.0](https://www.data.gov.cy/el/dataset/katalogos-diimereyonton-farmakeion). The source line is always shown, as the licence requires.

This plugin is independent of the Ministry of Health.

## Translations

The `languages` folder holds the translation sources (`.po`) and the compiled files WordPress loads (`.l10n.php`) for Greek, Russian, Ukrainian, Polish, Hebrew and Arabic. English is the source language.

## Releases

Each release on GitHub has `onduty-cy.zip` attached, built from the tagged code. To make one:

1. Raise the version in `onduty-cy.php` (`Version:`) and in `readme.txt` (`Stable tag:`), and add a line under `== Changelog ==`.
2. Publish a GitHub release with the tag `vX.Y.Z` matching that version.

The release workflow checks the version, attaches the zip, and also publishes the release to WordPress.org when the `SVN_USERNAME` and `SVN_PASSWORD` repository secrets are set.

## License

GPL-2.0-or-later. See [LICENSE](LICENSE).
