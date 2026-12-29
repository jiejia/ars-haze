# ARS Haze

ARS Haze is a light, airy WordPress podcast theme: clear white pages with a soft blue, pink and mint haze in the corners, floating rounded cards, frosted pills and black round buttons, plus a matching night mode. Paired with the [A Ripple Song](https://github.com/jiejia/a-ripple-song) plugin it becomes a full podcast site; on its own it works as a clean blog theme.

![ARS Haze home page](screenshot.png)

## Overview

The A Ripple Song plugin owns the podcast data, RSS feed and site-wide player; the theme lays them out as a podcast home page, an episode archive and episode pages.

## Features

- `Landing page` template built from the `Home Top` widget area, with bundled widgets for the carousel, episode rail and grid, topic cards, hosts and guests, episode list and transcript excerpt.
- Episode archive with topic sidebar, sorting, and list / grid views.
- Episode pages with play, share, favorite and download actions, plus Summary / Chapters / Transcript tabs.
- Swup page transitions, so playback never stops while browsing.
- Light, dark and follow-system color modes.
- Header / footer menus, nested dropdowns, mobile drawer, and Lucide menu icons via an `icon-{name}` class.
- Image or bundled-icon logo, search dialog and subscribe dialog.
- Translation-ready, with English and Simplified Chinese included.

## Recommended Plugin

- [A Ripple Song](https://github.com/jiejia/a-ripple-song) turns on the podcast features and brings the site-wide player. It has no skin made for Haze yet, so activating the theme keeps the current `Player Style` setting; pick the one you like in the plugin settings.

## Installation

### Release package

1. Download `ars-haze.zip` from the latest [GitHub Release](https://github.com/jiejia/ars-haze/releases).
2. In WordPress, go to `Appearance > Themes > Add New > Upload Theme`, upload the zip and activate it.
3. Click `Create and set as homepage` in the notice shown after activation to use the landing page as your home page.
4. Arrange the landing page in `Appearance > Widgets > Home Top`, and set colors and footer text in `Appearance > Customize > Haze`.

### Runtime requirements

- WordPress `6.6+`
- PHP `8.2+`

## Development

```bash
npm install
```

Build production assets:

```bash
npm run build
```

Watch CSS or JS:

```bash
npm run watch:css
npm run watch:js
```

Regenerate translation files (requires WP-CLI):

```bash
npm run i18n
```

Build the theme zip, or release a new version:

```bash
npm run package
npm run release X.Y.Z
```

## Tech Stack

- [Tailwind CSS](https://tailwindcss.com/)
- [daisyUI](https://daisyui.com/)
- [Alpine.js](https://alpinejs.dev/)
- [Swup](https://swup.js.org/)
- [esbuild](https://esbuild.github.io/)
- [Lucide](https://lucide.dev/)

## Project Structure

- `app/` contains theme logic: setup, assets, Customizer, navigation, widgets and the plugin integration.
- `resources/templates/` contains PHP templates for layouts, sections, cards and episode views.
- `resources/assets/` contains CSS, JS, icons and images.
- `resources/lang/` contains translation files.
- `bin/` contains build, package, i18n and release scripts.

## Links

- Repository: [github.com/jiejia/ars-haze](https://github.com/jiejia/ars-haze)
- Website: [aripplesong.com](https://aripplesong.com/)

## Languages

- [English](README.md)
- [简体中文](README.zh.md)

## License

Released under the [GNU General Public License v3.0](LICENSE).
