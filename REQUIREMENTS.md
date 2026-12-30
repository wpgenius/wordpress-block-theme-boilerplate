# Requirements

What this project must do, for the people and the coding agents who change it.
Keep it short and true; update it in the same pull request as a change it describes.

## Purpose

A starter kit for WordPress block themes: a small, complete theme styled from
`theme.json`, plus the tooling around it (coding standards, Theme Check, automatic
releases, deploys, WordPress.org pre-submission checks). `bin/rename.sh` turns a copy
into a new theme.

## Users

- Developers starting a new block theme from it.
- Maintainers bringing an existing block theme up to the standard (the
  `wp-repo-standard` Claude Code plugin copies its tooling).

## Must-have features

- A theme that works and passes every check as it is: templates for the blog, index,
  single, page, page without title, archive, search and 404; header and footer parts.
- Patterns for the inserter (call to action, three-column section) and for the
  templates' own text, all translated and escaped.
- Every template and part editable in the Site Editor; colours, fonts, sizes and
  spacing set in `theme.json`; one style variation.
- Theme Check with nothing required, warned or recommended, and no PHP notice with
  `WP_DEBUG` on.
- CI on every pull request; versioned releases and changelog made automatically
  from the issues each change closes; deploys behind an on/off switch.

## Out of scope

- Plugin territory: custom blocks, post types, shortcodes and settings pages.
- A build step, or a design for one particular site: the look is there to be replaced.
- Classic themes (PHP templates), which have a starter of their own.

## Supported versions

- WordPress 6.6 or later (`Requires at least`), tested up to the latest release.
- PHP 7.4 to 8.5 (`Requires PHP`).
- Node.js 22 or later for the development checks.

## Dependencies and outside services

- No runtime dependencies beyond WordPress; Composer and npm packages are for
  development only and don't ship.
- The theme does not connect to any outside service. Fonts are system fonts.
- In the GitHub repo, the Props Bot workflow sends contributors' GitHub usernames
  and the repo's name to WordPress.org, to credit them on pull requests.

## Data stored

- None of its own. Changes made in the Site Editor are saved by WordPress in the
  database, not in the theme's files.
