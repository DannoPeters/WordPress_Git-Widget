# Changelog

## 0.9.0 (2026-12-09)
- Faster pages: the stylesheet loads in `<head>` on pages with a widget in the content or a Beaver Builder
  module (no unstyled flash or layout shift), the script is deferred, images decode asynchronously and the page
  preconnects to GitHub's avatar server.
- Calendar and trend tooltips use one shared, instant tooltip instead of an SVG `<title>` per mark, cutting a
  multi-year calendar from about 5,900 to 3,100 elements.
- Structured data: the profile section adds a schema.org Person (JSON-LD) linking the GitHub, website and X
  accounts. On by default, with a switch in Settings.
- Google Analytics: `gw_view`, `gw_click` and `gw_year_select` events go to the site's own gtag.js or Tag
  Manager when present. On by default, with a switch in Settings.
- New hooks: `gw_page_has_widget`, `gw_schema_person` and `gw_schema_nodes()`, and a `gw:track` DOM event
  on document for every widget view, click and year choice, so add-ons can listen.

## 0.8.0 (2026-12-08)
- New extension points so Git Widget Pro 0.6.0 can add sections and options without changing the free
  code: `gw_sections` (extra sections), `gw_pro_options` (free fallbacks for newer Pro options) and
  `gw_repos_view` (filter, sort or pin the repositories behind Top repositories and Top languages).
- Top repositories hides itself cleanly if a filter leaves no repositories.
- Tests for the new hooks.

## 0.7.1 (2026-11-29)
- Gear spinner: always the logo's dark camera body with a soft white halo behind the whole mark
  (like the logo's blurred white outline), so it reads on light, WP admin dark and Night Vision
  backgrounds alike. The light-bodied spinner variant and the dark-mode swap to it are gone.
- Brand kit synced (dp-brand.css, dp-spinner.svg, dp-icon.svg).

## 0.7.0 (2026-11-29)
- DannoPeters.ca branding on this plugin's admin pages: the camera mark and plugin name in the
  header, the site greens for buttons, links, focus rings, notices, tables and progress bars, crisp
  1px borders and 44px buttons. Styles load only on this plugin's own pages.
- Loading spinners are the DannoPeters.ca camera with its gear turning (a slow pulse when reduced
  motion is on), with a screen-reader label. Correct colours in Night Vision's admin dark mode.
- Front-end widget output is unchanged and stays theme-neutral.

## 0.6.1 (2026-11-29)

- Instant Plugin Updates support: Update URI, Instant Update Branch and Instant Update Artifact headers, a "Build plugin zip" GitHub Action that builds the installable git-widget/ zip on every push, and .gitattributes export-ignore

## 0.6.0 (2026-11-09)

- Update frequency setting: how often GitHub data refreshes (and the preloader re-warms). Free sites refresh at most once a day; Git Widget Pro allows down to every 5 minutes (#34)
- Advanced panel on the settings page showing how often the plugin has fetched from GitHub (last hour, last 24 hours, total, last fetch) (#34)
- Several widgets on a page now share a single fetch per request, and a failed call isn't retried by each widget (#35)

## 0.5.0 (2026-11-08)

- Simpler Beaver Builder settings: each part of the widget has its own Show / Hide switch, and a part's options appear only once it is turned on
- Share a look across widgets: use a widget's own style, a site-wide style (Settings > Git Widget), or match the first widget on the page
- A widget can follow a page-wide year, and a visitor year picker can change the year for every following widget at once (through a ?gw_year= link)
- Optional background preloading so every year and section a visitor might open is already cached: pages never wait on GitHub and switching the year is instant (#33)
- Only ever fetches when the site is actually being viewed, so an idle site makes no GitHub calls at all (#36)
- Warms a few entries at a time, pausing near GitHub's rate limit, and re-warms shortly before the cache expires; with an enable switch, status line and "Prime cache now" on the settings page

## 0.2.1 (2026-10-31)

- Licensed under GPL-3.0-or-later, with one additional term under section 7(b) (see ADDITIONAL-TERMS.md)
- Widgets carry data-gw and data-gw-edition attributes, and pages get a Git Widget generator tag
- The front-end script keeps the credit line readable in the free edition
- When something removes the credit, the administrator sees a dashboard notice that it is required

## 0.2.0 (2026-10-31)

**Free core and Git Widget Pro** (#28)

- The free plugin keeps every section and uses GitHub's own colours
- Pro features need the Git Widget Pro add-on: custom colours for every part, type and card styling, the visitor year picker, the joined all-years calendar and trend chart, and the overview extras. Without Pro those settings are marked (Pro) and quietly fall back, so pages never break
- A small "Git Widget by DannoPeters" line under each widget; Pro removes it
- New hooks for add-ons: gw_is_pro, gw_defaults, gw_atts, gw_widget_style, gw_widget_classes, gw_credit, gw_bb_form, gw_bb_atts
- Every colour in the stylesheet is now a CSS variable (--gw-c-*) with the GitHub colour as its fallback

## 0.1.10 (2026-10-31)

- Overview tile extras, each a separate switch: a tiny trend line, a change badge against the previous period, a highlighted tile (your best figure or one you pick) and links to GitHub (#26)

## 0.1.9 (2026-10-31)

- Small-screen options for the calendar: keep scrolling, or split it into two 6-month rows, joined (months above and below) or with the months between (#24)
- Small-screen options for the year list: multiple rows, one scrolling row (newest first) or a dropdown (#24)
- Activity overview per screen size: tiles per row, text size and full, short or no labels for desktop, tablet and mobile; mobile defaults to two per row with short names (#24)

## 0.1.8 (2026-10-31)

- All-time calendar defaults to one joined block: a band per year, weekdays on the left, months along the top and year labels on the right; separate years remain an option
- Optional chart above the calendar: contributions per year, month or day, as a line (shaded underneath by default) or bars (#22)

## 0.1.7 (2026-10-31)

- Year picker for visitors on the contribution calendar: a dropdown, or a list of years on the left, right or bottom (#20)

## 0.1.6 (2026-10-31)

- Contribution calendar: last 12 months, a specific year, or all time, which stacks one calendar per year on a shared colour scale (#18)

## 0.1.5 (2026-10-31)

- Awesome Mode: the activity overview picks your most impressive stats automatically (new default)
- Beaver Builder: an On/Off switch for every overview stat instead of a scrolling list (#16)

## 0.1.4 (2026-10-31)

- Empty calendar days are transparent with a faint outline, so they look right in dark mode (#13, #14)
- README rewritten and brought up to date (#15)

## 0.1.3 (2026-10-31)

- Activity overview: choose from 19 metrics (contributions, streaks, commits, pull requests opened and merged, issues opened, reviews, stars, forks, repositories, languages, followers, organisations, years on GitHub and more)
- Time frame for the overview: last 12 months, a chosen year, or all time

## 0.1.2 (2026-10-31)

- "View on GitHub" link is now an On/Off switch on the Content tab
- Beaver Builder settings show who made the plugin and where to send suggestions and bug reports

## 0.1.1 (2026-10-31)

- Contribution types work without a token (profile activity overview) and default to GitHub's cross chart
- Bio: runs of two or more underscores become one line break (option to turn off)
- New sections: top languages, top repositories, activity by weekday, running total

## 0.1.0 (2026-10-31)

- Settings page with username, optional token and cache time
- Sections: profile, organisations, contribution calendar, activity overview, contribution types, monthly and yearly charts, achievements
- [git_widget] shortcode and Beaver Builder module; multiple independent widgets per page
- Light/dark friendly styling with an accent colour, and forced light or dark cards
