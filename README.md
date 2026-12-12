# Lystral

A WordPress block theme built around *liquid glass* components: a header that turns into a glass pill as you scroll, frosted cards, aurora backdrops, a slider, and glass styles for the core blocks. Dark by default, with a light variation.

Everything is edited from the site editor. There is no page builder, no jQuery and no Customizer options.

![Demo home page in the dark theme](docs/screenshots/home-hero.jpg)

## Contents

- [Screenshots](#screenshots)
- [Requirements](#requirements)
- [Installation](#installation)
- [What is included](#what-is-included)
- [Blocks](#blocks)
- [Lystral Sliders (companion plugin)](#lystral-sliders-companion-plugin)
- [Lystral Compare (companion plugin)](#lystral-compare-companion-plugin)
- [Glass styles for core blocks](#glass-styles-for-core-blocks)
- [Templates, parts and patterns](#templates-parts-and-patterns)
- [Customization](#customization)
- [Accessibility and browser support](#accessibility-and-browser-support)
- [Development](#development)
- [Translations](#translations)
- [Repository layout](#repository-layout)
- [Known limitations](#known-limitations)
- [License](#license)

## Screenshots

All of them come from the local demo in this repository (`npm run playground`) and are regenerated with `npm run screenshots`.

| | |
|---|---|
| ![Header shrunk into a glass pill](docs/screenshots/glass-cards.jpg) **Header on scroll.** It narrows and turns to glass. | ![Light variation](docs/screenshots/light-hero.jpg) **Light variation.** Same components, different tokens. |
| ![Glass slider](docs/screenshots/slider.jpg) **Glass slider.** Arrows, dots and a pause button. | ![Glass styles on core blocks](docs/screenshots/core-blocks.jpg) **Core blocks.** Buttons, columns and cards with glass styles. |
| ![Testimonials in glass panels](docs/screenshots/testimonials.jpg) **Testimonials.** The Quote block with the Glass style. | ![Frequently asked questions](docs/screenshots/faq.jpg) **Questions.** The Details block with the Glass style. |
| ![Call to action and footer](docs/screenshots/cta-footer.jpg) **Call to action and footer.** | ![Light variation, cards](docs/screenshots/light-glass-cards.jpg) **Light variation on scroll.** |

The editor shows the same glass as the site, with each block's settings in the sidebar:

![Block editor with the Glass card block selected](docs/screenshots/editor.jpg)

On mobile:

<p>
  <img src="docs/screenshots/mobile.jpg" alt="Home page on mobile" width="300">
  <img src="docs/screenshots/mobile-menu.jpg" alt="Mobile menu open" width="300">
</p>

## Requirements

- WordPress 6.7 or later.
- PHP 8.0 or later.
- For development: Node.js 20 or later.

## Installation

### From a zip

1. Download `lystral.zip` from the repository's [Releases](https://github.com/JMBargueno/lystral-wp-theme/releases), or build it yourself with `npm run zip` (see [Development](#development)).
2. In WordPress go to **Appearance → Themes → Add New Theme → Upload Theme** and upload the zip.
3. Activate **Lystral**.

### From source

The installable theme is the `lystral/` folder. `lystral/build/` is not in the repository, so build before copying it:

```bash
npm install
npm run build
```

Then copy `lystral/` into `wp-content/themes/` and activate the theme. The optional [Lystral Sliders](#lystral-sliders-companion-plugin) and [Lystral Compare](#lystral-compare-companion-plugin) plugins are the `lystral-sliders/` and `lystral-compare/` folders, built by the same command.

## What is included

- **A complete `theme.json` v3**: palette, gradients, duotones, fluid typography, a spacing scale, shadows, and styles for elements and core blocks.
- **Four blocks of its own**: Glass header, Glass card, Aurora backdrop and Glass slider.
- **Glass styles** for 24 core blocks, picked from each block's *Styles* panel.
- **11 templates, 5 template parts and 24 patterns.**
- **A light style variation** next to the default dark one.
- **Local fonts**: Outfit for headings and Manrope for text, both variable and served by the theme. Nothing is loaded from third parties.
- **A Spanish translation** (`es_ES`) of every string, including the block controls in the editor.

## Blocks

They appear in the inserter under the **Lystral** category.

### Glass header (`lystral/glass-header`)

A container for the logo, the navigation and buttons. At the very top of the page it is wide and transparent; once you scroll it narrows into a glass pill. On mobile the menu opens full screen on a glass panel.

| Setting | What it does | Default |
|---|---|---|
| Shrink on scroll | Turns the wide bar into a pill once the page scrolls | On |
| Width at the top | Maximum width of the bar at the top of the page | 1280 px |
| Glass pill width | Width once it has shrunk | 980 px |
| Distance from the top | Gap between the bar and the top of the window | 12 px |
| Blur | Strength of the glass blur | 14 px |

It sticks both inside the *Header* template part and when placed straight into a page's content (useful with the *Blank page* template). Right before a Cover block it floats over the cover instead of pushing it down, so a cover with a height of `100vh` fills the screen exactly.

Without JavaScript the header always shows in its glass state.

### Glass card (`lystral/glass-card`)

A frosted container for any block.

| Setting | What it does | Default |
|---|---|---|
| Blur | Strength of the blur | 16 px |
| Glass tint and tint strength | Tints the glass with a palette color or a custom one | No tint |
| Cursor spotlight | A soft light follows the pointer across the card | Off |
| Lift on hover | The card rises slightly | Off |
| Card link | Makes the whole card clickable, with an accessible label and an option to open in a new tab | No link |

It also supports text and link color, typography, padding, margin, minimum height, border radius, and wide or full alignment.

### Aurora backdrop (`lystral/aurora`)

A section with blurred orbs of light drifting slowly behind its content. Glass needs something to refract, and this block provides it.

| Setting | What it does | Default |
|---|---|---|
| Aurora colors | The color of each of the three lights | The three accent colors of the palette |
| Intensity | Opacity of the lights | 55% |
| Animate | Slow drift of the lights | On |
| Fix to the viewport | The lights stay put while the page scrolls | Off |

### Glass slider (`lystral/slider`)

A carousel where every slide is a regular block: Image, Video, Cover or Group. Add slides with the **Add slide** button in the block toolbar, and move between them in the editor with the arrows in that same toolbar.

| Setting | What it does | Default |
|---|---|---|
| Rotate automatically | Advances to the next slide on its own | On |
| Seconds on each slide | From 2 to 15 | 5 |
| Transition | Slide or fade | Slide |
| Shape | 16:9, 21:9, 3:2, 4:3, 1:1, 4:5, or follow the content height | 16:9 |
| Show arrows / Show dots | Glass controls on top of the slider | On |
| Accessible name | Text read by screen readers | "Slides" |

Behavior:

- It is driven by arrows, dots, swiping and the arrow keys.
- Rotation stops on hover, on keyboard focus, when the slider is off screen, and for visitors who prefer reduced motion. It includes a pause button.
- While a video that is not looping is playing, the slider waits for it to finish.
- The caption of an image or a video is shown as a glass chip on the slide.
- Without JavaScript it is a strip that scrolls horizontally.

## Lystral Sliders (companion plugin)

`lystral-sliders/` is an optional plugin that adds a **Sliders** section to the admin, so sliders of photos and videos are managed in one place instead of inside each page.

- **Sliders → Add slider**: give it a name, press **Add photos or videos** and pick several at once from the Media Library. Drag them by the handle or the thumbnail, or use the arrows, to change the order; write a caption for each one if you want; remove the ones you no longer need. Publish it: drafts are not shown on the site.
- **Videos** play in the browser's own player, and each one has a playback mode:
  - *With controls*: the visitor presses play, and the slider waits while it plays.
  - *Plays on its own*: starts muted when its slide is shown; the slider moves on once it ends.
  - *In a loop*: plays muted over and over, like a moving photo, while the slider keeps its pace.

  Every mode keeps the controls, so visitors can always pause or unmute. A video's featured image, if it has one, is used as its poster. Keep videos short and compressed: they are served as uploaded.
- **Saved slider block** (`lystral-sliders/slider`): choose one of the sliders and set autoplay, seconds on each slide, transition, shape, arrows and dots. The editor shows a live preview, and **Edit photos** in the toolbar opens the slider in a new tab.
- **Shortcode**: `[lystral_slider id="123"]`, with optional `autoplay="0"`, `interval="8"`, `transition="fade"`, `ratio="4/3"` (or `auto`), `arrows="0"`, `dots="0"` and `align="wide"`. The slider's edit screen and the slider list show it ready to copy.

When the Lystral theme is active, sliders render with the theme's [glass slider](#glass-slider-lystralslider): each photo is an Image block and each video a Video block, and the caption is the glass chip. With any other theme they fall back to a strip that scrolls horizontally, so content does not break when the theme changes.

Changing a slider updates every page that shows it. Photos and videos deleted from the Media Library drop out of the slider on their own.

Install it like any plugin: upload `lystral-sliders.zip` (built with `npm run zip`) in **Plugins → Add New Plugin → Upload Plugin**, or copy the built `lystral-sliders/` folder into `wp-content/plugins/`. It requires WordPress 6.7 and PHP 8.0, and is translated into Spanish.

## Lystral Compare (companion plugin)

`lystral-compare/` is an optional plugin with one block, **Before and after** (`lystral-compare/before-after`): two photos on top of each other and a divider the visitor drags to reveal one or the other. Useful for transformations, renovations or retouching.

- **Add it** from the inserter (it is in *Media*), then pick the "before" and the "after" photo, uploading them or choosing them from the Media Library. Change either one later with **Replace "before"** and **Replace "after"** in the block toolbar.
- **Drag the divider on the selected block** to choose where it starts, or set it in the sidebar.

| Setting | What it does | Default |
|---|---|---|
| Shape | 4:5, 3:4, 1:1, 4:3, 3:2, 16:9, or the same as the "after" photo. Both photos are cropped to fill it | 4:5 |
| Divider starts at | Where the divider sits when the page loads, from 0 to 100% | 50% |
| Show labels | Pills in the top corners | On, "Before" and "After" |
| "Before" / "After" label | Their text; leave one empty to hide it | Before, After |
| Accent color | Colors the "after" label, the arrows on the divider and the keyboard focus ring. Any palette color or a custom one | The theme's accent color |
| Alternative text | A description of each photo | The one in the Media Library |

It also supports border radius, margin, and wide or full alignment.

Behavior:

- Visitors drag with the mouse, a finger or a pen, or click anywhere on the photo. A vertical swipe on a phone still scrolls the page.
- With the keyboard it is a slider: arrows move it 2% (10% with Shift), Page Up and Page Down 10%, Home and End to either edge. Screen readers hear how much of the "before" photo is shown.
- Without JavaScript the two photos show split at the starting position.
- Without an accent color of its own it uses the theme's accent color, and the theme's radius when Lystral is active, with its own fallbacks under any other theme.

Install it like Lystral Sliders: upload `lystral-compare.zip` (built with `npm run zip`), or copy the built `lystral-compare/` folder into `wp-content/plugins/`. It requires WordPress 6.7 and PHP 8.0, and is translated into Spanish.

## Glass styles for core blocks

Pick them in the block's **Styles** panel.

| Style | Blocks |
|---|---|
| **Glass** | Group, Columns, Column, Button, Navigation, Quote, Pullquote, Details, Table, Search, Media & Text, Social Icons, Code, Preformatted, List, Query Pagination |
| **Tinted glass** | Group, Column, Button |
| **Glass outline** | Group, Column |
| **Glass panel** | Cover |
| **Glass frame** | Image |
| **Glass cards** | Post Template |
| **Glass pills** | Tag Cloud, Post Terms |
| **Glass pill** | Paragraph |
| **Gradient text** | Heading |
| **Checkmarks**, **Plain** | List |
| **Glow** | Separator |

Each core block's CSS lives in its own file and is only loaded on pages where that block appears.

## Templates, parts and patterns

**Templates**

| Template | Use |
|---|---|
| `index`, `home`, `archive`, `search`, `404` | Listings, blog, search and not found |
| `page`, `single` | Standard page and post |
| `single-with-sidebar` | Post with a sidebar |
| `page-no-title` | Page without a visible title |
| `page-landing` | Full-width canvas with header and footer, for landing pages |
| `page-blank` | No header or footer; the page brings everything |

There is no `front-page.html` on purpose: the front page is whichever page you choose in **Settings → Reading**, with the template you prefer.

**Template parts**: `header`, `header-minimal`, `footer`, `footer-minimal`, `sidebar`.

**Patterns** (categories *Lystral*, *Lystral: heroes*, *Lystral: sections* and *Lystral: posts*):

- Heroes: centered, and split with a glass card.
- Sections: logos, features, steps, stats, slider, testimonials, pricing, questions, call to action, contact and team.
- Posts: grid, list, blog heading, comments and search form.
- Structure: header, minimal header, footer, minimal footer, sidebar and 404.

Pattern copy is placeholder text, meant to be replaced.

## Customization

### From the editor

**Appearance → Editor → Styles** is where you change the palette, typography and spacing, and switch between the dark and light variations. Changing the `accent`, `accent-2` and `accent-3` colors is enough to give the theme a different identity: buttons, links, gradients and auroras all derive from them.

### Glass tokens

All the glass comes from `settings.custom.glass` in `lystral/theme.json`, exposed as the CSS variables `--wp--custom--glass--*`:

| Token | What it controls |
|---|---|
| `fill` | The glass fill (a translucent gradient) |
| `tint` | The base tint |
| `edge` | Border color of small elements |
| `border` | The gradient of the 1 px border on panels |
| `sheen` | The top highlight |
| `shadow` | Outer shadow and inner highlights |
| `blur`, `saturate`, `brightness` | The filter applied to whatever is behind |
| `solid` | The opaque color that replaces glass in fallbacks |
| `highlight` | The color of the cursor spotlight |

A style variation only has to redefine these tokens and the palette; `lystral/styles/light.json` is the example.

### How the glass is built

There are two recipes in `lystral/assets/css/glass.css`:

- **Panels** (cards, groups, the header): the blur sits on a `::before` and the gradient border on a `::after` cut out with a mask. The element itself has no `backdrop-filter`, so glass can be nested inside glass and children can use `position: fixed`.
- **Elements** (buttons, pills, controls): background, border and filter go directly on the element.

## Accessibility and browser support

- If the browser does not support `backdrop-filter`, glass becomes an almost opaque surface.
- With `prefers-reduced-transparency`, surfaces are opaque.
- With `prefers-reduced-motion`, animations, slider rotation and aurora drift are turned off.
- With `forced-colors` (high contrast), borders use system colors.
- The slider controls and the whole-card link have accessible labels, and keyboard focus is visible.

## Development

```bash
npm install
npm run build
npm run playground
```

`npm run playground` starts a throwaway WordPress at `http://127.0.0.1:9400` with [WordPress Playground](https://wordpress.github.io/wordpress-playground/), with no PHP or database to install. It mounts the theme and the Lystral Sliders and Lystral Compare plugins, activates them, switches the site to Spanish and imports the content in `demo/`: a home page made of patterns, a page with every pattern, a kitchen sink of core blocks, a few posts, and a "Saved slider" page that shows a demo slider (four generated gradients and a short clip from `demo/media/`) through the block and the shortcode, and a "Before and after" page with the comparison block in four variations. Every start begins from scratch.

| Command | What it does |
|---|---|
| `npm run build` | Builds the theme's blocks (`src/blocks` into `lystral/build/blocks`) and the plugins' blocks (`src/lystral-sliders` into `lystral-sliders/build`, `src/lystral-compare` into `lystral-compare/build`). |
| `npm run build:theme` / `npm run build:sliders` / `npm run build:compare` | Builds only one of them. |
| `npm run start` / `npm run start:sliders` / `npm run start:compare` | Rebuilds the theme's or a plugin's blocks on save. |
| `npm run playground` | Starts the local demo WordPress. |
| `npm run lint:js` | Lints the blocks' JavaScript. |
| `npm run lint:css` | Lints the blocks' SCSS and the theme's and plugin's CSS. |
| `npm run i18n` | Regenerates `lystral/languages`, `lystral-sliders/languages` and `lystral-compare/languages` from `i18n/`. |
| `npm run fonts` | Copies the variable fonts from `@fontsource` into `lystral/assets/fonts`. |
| `npm run screenshots` | Retakes the screenshots in `docs/screenshots` (with the demo running). |
| `npm run zip` | Produces `lystral.zip`, `lystral-sliders.zip` and `lystral-compare.zip`, ready to upload to WordPress. |

To cut a release: `npm run build`, `npm run i18n` and `npm run zip`, in that order.

`npm run screenshots` switches the demo to English while it runs and puts the language back afterwards. It uses an installed Chrome or Edge. If it is not in a usual location, point to it with the `CHROME_PATH` environment variable.

The `demo/local/` folder is ignored by git. If `demo/local/setup.php` exists, the demo runs it on start; use it to keep test pages of your own out of the repository.

## Translations

The source is in English and the text domain is `lystral`. The Spanish translation is kept in a single file, `i18n/es_ES.json`, keyed by the original text (or `context|text` when a string has context).

`npm run i18n` scans the theme, reports untranslated strings, and writes the `.po`, `.mo`, `.l10n.php` and the JSON files the block editor loads into `lystral/languages`. To add another language, create `i18n/<locale>.json` with the same keys.

The plugins work the same way with the text domains `lystral-sliders` and `lystral-compare`: their translations are in `i18n/<plugin>/<locale>.json` and are written to `<plugin>/languages`.

## Repository layout

```
lystral/                 The installable theme
├─ style.css             Theme header
├─ theme.json            Palette, typography, spacing, glass tokens and block styles
├─ functions.php         Loads inc/*
├─ inc/                  Setup, block registration, block styles and pattern categories
├─ assets/css/           base.css, glass.css and one CSS file per core block in blocks/
├─ assets/fonts/         Local variable fonts
├─ templates/  parts/    Templates and template parts
├─ patterns/             PHP patterns with translatable copy
├─ styles/               Style variations (light.json)
└─ languages/            Generated translations
lystral-sliders/         The companion plugin
├─ lystral-sliders.php   Plugin header, loads inc/*
├─ inc/                  Sliders post type, admin screen, rendering, block and shortcode
├─ assets/               Admin screen script and styles, fallback styles
└─ languages/            Generated translations
lystral-compare/         The before and after plugin
├─ lystral-compare.php   Plugin header and block registration
└─ languages/            Generated translations
src/blocks/              Sources of the theme's own blocks
src/lystral-sliders/     Source of the plugin's Saved slider block
src/lystral-compare/     Source of the Before and after block
src/shared/              Utilities shared between blocks
demo/                    Content for the local demo
i18n/                    Translation sources (the plugins' in i18n/lystral-sliders/ and i18n/lystral-compare/)
scripts/                 Fonts, translations, screenshots and packaging
docs/screenshots/        The screenshots in this README
blueprint.json           WordPress Playground blueprint
```

## Known limitations

- **The blocks live in the theme.** If you switch themes, content built with them stops rendering. For the same reason the wordpress.org theme directory would not accept it as is: blocks are required to ship in a plugin there. `src/blocks` is kept separate so moving them to a plugin is straightforward.
- **There is no form block.** WordPress does not ship one either; contact forms need a plugin.
- **`backdrop-filter` has a paint cost.** Many large glass surfaces over animated backgrounds can be noticeable on modest hardware.
- **After a video ends, the slider moves on at its next check**, up to one interval later, not the moment the video ends.
- The accessibility fallbacks are implemented but have not been verified with browser emulation.

## License

GPL-2.0-or-later. See [LICENSE](LICENSE).

The [Outfit](https://github.com/Outfitio/Outfit-Fonts) and [Manrope](https://github.com/sharanda/manrope) fonts are distributed under the SIL Open Font License 1.1; details are in `lystral/readme.txt`.
