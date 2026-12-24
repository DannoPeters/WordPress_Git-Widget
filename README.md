# Git Widget for WordPress

I wanted my GitHub activity on my own website without screenshots that go stale the day after I take them, so I built this. Git Widget pulls your profile, contribution calendar, charts, achievements and more straight from GitHub and drops them into any page. It works as a Beaver Builder module or a simple `[git_widget]` shortcode, and Gutenberg and Elementor are next on the list.

<p align="center">
  <img src="docs/screenshots/profile.png" alt="Profile card with organisations" width="48%">
  <img src="docs/screenshots/achievements.png" alt="Achievement badges" width="48%">
</p>
<p align="center">
  <img src="docs/screenshots/calendar.png" alt="Contribution calendar, light" width="100%">
  <img src="docs/screenshots/calendar-dark.png" alt="Contribution calendar, dark" width="100%">
</p>
<p align="center">
  <img src="docs/screenshots/overview.png" alt="Activity overview tiles and contribution types chart" width="100%">
  <img src="docs/screenshots/languages.png" alt="Top languages donut and top repositories" width="100%">
</p>

<sub>Rendered from the sample data in <code>dev/sample.json</code>. Regenerate with <code>dev/screenshots.sh</code>.</sub>

## What it Does

Pick any of these sections, in any order, in one widget or spread across several:

- **Profile:** your photo, name, bio, company, location, website, followers and repositories
- **Organisations:** the orgs you publicly belong to, as little logo chips
- **Contribution calendar:** the familiar green squares, in your accent colour, with empty days left transparent so it looks right in dark mode. Show the last 12 months, a specific year, or all time, which stacks a full calendar for every year you've been on GitHub. All time is one joined block by default (a band per year, year labels on the right), or separate calendars if you prefer. Add a chart of contributions per year, month or day above it, as a line (with optional shading) or bars. You can also let visitors flip between years themselves with a dropdown or a list of years beside or below the calendar
- **Activity overview:** tiles with your stats for the last 12 months, a specific year, or all time. Leave it in Awesome Mode and it picks your most impressive numbers for you, or choose your own
- **Contribution types:** commits vs pull requests vs issues vs code reviews, as GitHub's cross chart or a bar
- **Contributions per month** and **per year:** bar charts
- **Contributions over time:** a running total, because watching a line go up is very satisfying
- **Activity by day of the week:** find out if you really are a Thursday person
- **Top languages:** a donut chart in GitHub's own language colours
- **Top repositories:** cards with stars, forks, language and last update
- **Achievements:** your badges, tiers and all (x2, x3...)

Every widget is independent. Put your bio card in the sidebar and your activity charts in the main column, each with its own settings.

## How to Install

1. Download the latest zip and upload it under **Plugins > Add New > Upload Plugin**.
2. Go to **Settings > Git Widget** and enter your GitHub username.
3. Optional: add a GitHub token. A fine-grained token with no permissions at all is enough, since it only reads public data. It gives exact contribution type counts and yearly totals. Everything else works without one.

GitHub data is cached (6 hours by default) so your pages stay quick. If you want fresh numbers right now, hit **Refresh GitHub data now**.

## Beaver Builder

Drag in the **GitHub Widget** module (you'll find it under *Git Widget*).

- **Content:** sections, username (it uses the one from settings if you leave it blank), heading, the View on GitHub switch, how underscores in your bio are handled, activity overview metrics and time frame, year, and how many repositories or languages to list
- **Style:** accent colour, background (match the page, light card or dark card), stacked or side-by-side layout, and the contribution types chart style

## Shortcode

Same options, typed out:

```text
[git_widget sections="profile,organisations"]
[git_widget sections="overview,calendar" theme="dark" accent="#8250df" title="This year on GitHub"]
[git_widget sections="overview" metrics="contributions,commits,merged_prs,stars,forks" period="all"]
[git_widget sections="languages,repositories" count="4"]
```

| Attribute | Default | Values |
|---|---|---|
| `sections` | `profile` | Comma-separated: `profile`, `organisations`, `calendar`, `overview`, `types`, `monthly`, `yearly`, `cumulative`, `weekdays`, `languages`, `repositories`, `achievements` |
| `user` | from settings | Any GitHub username |
| `title` | none | A heading above the widget |
| `year` | last 12 months | e.g. `2025` |
| `period` | last 12 months | `last`, `year` or `all` (activity overview) |
| `calendar_picker` | `off` | `dropdown` or `list` lets visitors switch between the last 12 months, each year and all years |
| `picker_position` | `right` | Where the year list goes: `left`, `right` or `bottom` |
| `picker_small` | `wrap` | The year list on small screens: `wrap` (multiple rows), `scroll` (one row, newest first) or `dropdown` |
| `tiles_cols_d` / `_t` / `_m` | `auto`, `auto`, `2` | Overview tiles per row on desktop, tablet and mobile: `auto`, `1`, `2`, `3`, `4` or `6` |
| `tiles_size_d` / `_t` / `_m` | `normal`, `normal`, `small` | Tile text size: `normal`, `small` or `smaller` |
| `tiles_text_d` / `_t` / `_m` | `full`, `full`, `short` | Tile labels: `full` ("Contributions"), `short` ("Contribs") or `none` (numbers only) |
| `tile_spark` | `no` | `yes` adds a tiny month-by-month trend line to contribution, active day and streak tiles |
| `tile_change` | `no` | `yes` adds a +12% style badge compared with the year before (not for all time) |
| `tile_highlight` | `off` | `auto` highlights your strongest figure, or name a metric (like `longest_streak`) to highlight that one |
| `tile_links` | `no` | `yes` makes each tile link to the matching page on GitHub |
| `cal_small` | `scroll` | The calendar on small screens: `scroll`, `fused` (two 6-month rows pressed together, months above and below) or `between` (two rows with the months in between) |
| `all_layout` | `joined` | All-time calendar as one `joined` block or `separate` years |
| `calendar_chart` | `off` | Chart above the calendar: `year`, `month` or `day` |
| `chart_style` | `line` | `line` or `bar` |
| `chart_fill` | `yes` | Shade under the line (`yes` or `no`) |
| `calendar_period` | last 12 months | `last`, `year` or `all` (contribution calendar; `all` shows one calendar per year) |
| `metrics` | `awesome` | `awesome`, or a comma-separated list from below |
| `awesome_count` | `6` | How many stats Awesome Mode shows (2 to 12) |
| `years` | `6` | Years in the yearly chart (1 to 20) |
| `count` | `6` | Repositories or languages to list |
| `accent` | `#2da44e` | Any hex colour |
| `theme` | `auto` | `auto`, `light` or `dark` |
| `layout` | `stack` | `stack` or `grid` |
| `types_style` | `axes` | `axes` (cross chart) or `bar` |
| `bio_breaks` | `yes` | `yes` turns runs of underscores in your bio into a line break, `no` shows them as typed |
| `show_link` | `yes` | `yes` or `no` |

## Activity Overview Metrics

By default the overview runs in **Awesome Mode**: it compares each of your numbers with what counts as a strong result on GitHub (1,000 contributions a year, 100 stars, a 30 day streak and so on) and shows the ones you shine at most, always starting with your contributions. Prefer to pick? In Beaver Builder switch *Which stats* to *Choose my own* and flip on whatever you like, or list them in the shortcode:

`contributions`, `active_days`, `current_streak`, `longest_streak`, `daily_average`, `busiest_day`, `commits`, `pull_requests`, `merged_prs`, `issues_opened`, `reviews`, `stars`, `forks`, `repositories`, `languages`, `followers`, `following`, `organisations`, `member_since`

Stars, forks, repositories, languages, followers, following, organisations and years on GitHub are always today's numbers. The rest follow the time frame you pick.

## A Note on Bios

GitHub bios are one long line, so a lot of us pad them with underscores to push text onto the next line. Git Widget treats any run of two or more underscores (`__` or `___________`) as a single line break. If you actually want the underscores, switch it off.

## How the Data is Fetched

- Profile, organisations and repositories: the GitHub REST API
- Calendar: GitHub GraphQL when you have a token, otherwise GitHub's public contributions page
- Commit, pull request, issue and review counts: GitHub search, which works without a token
- Contribution type percentages without a token: the Activity overview on your GitHub profile (turn it on under **GitHub > Settings > Public profile**)
- Achievements: your public profile page, since GitHub doesn't have an API for them

## Speed, Search Engines and Analytics

- **Fast pages:** GitHub data is cached (and can be preloaded, below), so drawing a widget takes a few milliseconds. On pages where the widget is in the content or a Beaver Builder module, the stylesheet loads in `<head>`, so nothing flashes unstyled or jumps when it arrives. The script is deferred, images decode off the main thread, and the page preconnects to GitHub's avatar server. Calendar and trend tooltips come from one shared element rather than an SVG `<title>` per day, which roughly halves the DOM of a multi-year calendar. Theme templates that always show a widget (a sidebar, a footer) can return true from the `gw_page_has_widget` filter to get the early stylesheet too.
- **Structured data:** a widget with the profile section adds a schema.org `Person` (name, picture, bio, employer, location, followers) to the page as JSON-LD, and links your GitHub, website and X accounts as the same person (`sameAs`), which helps search engines connect them. It's printed once per page however many widgets you have. If your SEO plugin already describes you as the site's author, turn it off under **Settings > Git Widget**, or adjust it with the `gw_schema_person` filter.
- **Google Analytics:** if your site already runs Google Analytics (gtag.js) or Google Tag Manager, widgets send `gw_view` (scrolled into view, with its sections), `gw_click` (any link, with the section it was in, its URL and text) and `gw_year_select` (a visitor picked a year). Every event carries `widget_user`. Git Widget never loads an analytics script itself, your consent setup still applies, and you can switch it off under **Settings > Git Widget**. In GA4, register `widget_section` and `widget_user` as custom dimensions to report on them.

## Development

Want to poke at it without a WordPress install? Run `php dev/preview.php > preview.html` and open it. You'll get every section rendered with sample data, side by side on a light and a dark background.

The tests run the same way, outside WordPress and without the network:

```sh
composer install      # PHPUnit, dev only
vendor/bin/phpunit
dev/screenshots.sh    # regenerates the screenshots above (needs Chrome)
GW_TOKEN=... php dev/capture-sample.php USERNAME   # refresh dev/sample.json with a real account
```

CI lints every PHP file and runs the tests on PHP 7.4 to 8.4.

## Feedback

Made by [@DannoPeters](https://github.com/DannoPeters) in 🇨🇦. Suggestions and bug reports are very welcome, either as an [issue](https://github.com/DannoPeters/WordPress_Git-Widget/issues) or through [DannoPeters.ca](https://dannopeters.ca).

## License

GPL-2.0-or-later.

## Free and Pro

Everything in this repo is free and stays free: every section, every chart, the phone-friendly layouts and the shortcode. It uses GitHub's own colours and puts a small "Git Widget by DannoPeters" line under each widget.

**Git Widget Pro** is a separate add-on you install next to this one. It unlocks:

- your own colour for every part of the widget (text, borders, cards, numbers, each calendar level, charts, badges, the year picker and more), set site-wide or per widget
- font, text size, corner radius and card style (outline, filled, shadow or flat)
- the visitor year picker, the joined all-years calendar and the trend chart above it
- overview extras: trend lines, change badges, a highlighted tile and links to GitHub
- extra sections: Highlights (best day, week and month, streaks), Recent activity and repository Topics
- repository control (sort, pin, hide, filter by topic), language bars and exclusions, and count-up numbers
- the repository / organisation stats widget
- no credit line

If Pro is ever removed, widgets don't break. The Pro settings just fall back to the free behaviour.

### For add-on builders

The core exposes filters so add-ons can plug in: `gw_is_pro`, `gw_defaults`, `gw_atts`, `gw_widget_style`, `gw_widget_classes`, `gw_credit`, `gw_bb_form`, `gw_bb_atts`, `gw_sections` (add a section; define `gw_section_{key}( $user, $a )` to draw it), `gw_pro_options` (free fallbacks for add-on options) , `gw_repos_view` (filter, sort or pin repositories), `gw_page_has_widget` (load the stylesheet in `<head>`) and `gw_schema_person` (the profile's structured data); `gw_schema_nodes( $node )` adds a schema.org node of your own to the page's JSON-LD. Every colour is a CSS variable (`--gw-c-text`, `--gw-c-cal1`, `--gw-c-chart` and friends) that falls back to the GitHub colour.

## Preloading (keeping the cache warm)

GitHub data is cached so pages stay fast. You can also let the plugin keep that cache warm in the background, under Settings > Git Widget:

- It warms every year and section a visitor could open, so nothing waits on GitHub and switching the year is instant.
- It only fetches when the site is being viewed. No visitors, no calls, so an idle site never touches GitHub.
- It warms a few entries at a time, pauses if GitHub's rate limit is close, and re-warms shortly before the cache expires.
- There's a live status line and a "Prime cache now" button if you want to warm a chunk straight away.

## Licence

Git Widget is free software under the [GNU GPL, version 3 or later](LICENSE), with one additional term allowed by section 7(b): the "Git Widget by DannoPeters" credit under each widget has to stay visible, with its link. Restyle it however you like, just don't remove or hide it. The full wording is in [ADDITIONAL-TERMS.md](ADDITIONAL-TERMS.md). Sites with a Git Widget Pro licence don't need the credit.

If the credit is removed, the plugin restores it and, in the WordPress dashboard, lets the site's administrator know it's required.

## Sharing a look and a year across widgets

If a page has several widgets, you usually want them to match. Each widget's **Match other widgets** setting can be:

- **Use this widget's own style** (default)
- **Match the site style** — one look set on Settings > Git Widget (and, with Pro, its colours on Settings > Git Widget Pro)
- **Match the first widget on this page** — the rest of the page follows the first one

A widget's **year** can likewise be its own or **follow the page**. Turn on *Picking a year updates the page* on a calendar's year picker, and when a visitor picks a year it reloads with `?gw_year=` so every widget set to follow the page shows that year together.

## How this was built

I use AI collaborative coding, code review and unit testing as part of my workflow, and all three were used in the creation and maintenance of this repo. The design, direction and final say are mine.

