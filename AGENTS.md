# Instructions for coding agents

Read this before changing anything. What the theme must do is in
[REQUIREMENTS.md](REQUIREMENTS.md); how to use and set it up is in README.md.

<!-- Boilerplate only (start) -->
This repo is the boilerplate itself: a starter kit for block themes that follows the
repo standard. Changes here reach every theme made from it, and `bin/rename.sh` must
keep working on them (CI's "Rename script" job renames a copy and checks it). The
release, deploy and linked-issue workflows, `.github/scripts/` and
`bin/setup-github.sh` are the same files as in the plugin boilerplate: change them
there first, then copy them here.
<!-- Boilerplate only (end) -->

## Before changing theme code

Read `.claude/skills/wp-block-themes` (theme.json, templates, parts, style
variations, debugging). Before adding or editing a pattern, read
`.claude/skills/wp-patterns` too (headers, block markup, design tokens, escaping).

## Commands

| Command | What it does |
|---|---|
| `composer install` / `npm ci` | Install the development tools |
| `composer lint` | PHP syntax of every file |
| `composer phpcs` / `composer phpcbf` | WordPress Coding Standards / fix what can be fixed |
| `composer security` | Every security finding (escaping, input, nonces, SQL) |
| `npm run validate:theme-json` | `theme.json` and `styles/*.json` against their schema |
| `composer make-pot` | Refresh the translation template in `languages/`; commit it after text changes |
| `bin/presubmit/run.sh` | Theme Check, then every template rendered with `WP_DEBUG` (WordPress Playground) |
| `bin/screenshot.sh` | Render `screenshot.png` from its SVG source |

There is no build step. Run lint, PHPCS, the theme.json check and
`bin/presubmit/run.sh` before opening a pull request; CI runs all of them, plus the
security sniffs on the lines a change touches.

## Layout

- `style.css`: theme header, and the few rules theme.json can't express.
- `theme.json`: settings (palette, fonts, sizes, spacing, layout) and styles.
- `functions.php`: loads `style.css` and registers the pattern category.
- `templates/`, `parts/`: block markup (HTML, no PHP).
- `patterns/`: PHP patterns, registered from their file headers.
- `styles/`: style variations. `languages/`: translation template.
- `bin/`: developer scripts. `.github/`: CI, release and deploy workflows.
- `.distignore` decides what ships: anything not listed there is in the zip.

## Theme rules

- No plugin territory: custom blocks, post types, taxonomies, shortcodes, settings
  pages and anything a site must keep after switching themes belong in a plugin.
- Styles go in `theme.json` first. Use its presets for colours, spacing and font
  sizes, not fixed values, and keep the palette slugs: patterns and style variations
  use them.
- Text a visitor reads goes in a pattern, translated and escaped (`esc_html__()`,
  `esc_attr__()`, `esc_url()` for links). Templates and parts are HTML and can't be
  translated, so they include the pattern (`Inserter: no` for theme building blocks).
- Pattern slugs start with the text domain: `wordpress-block-theme-boilerplate/<name>`.
- Load nothing from other sites (fonts, scripts, images), and list every bundled
  image or font with its licence under `== Resources ==` in `readme.txt`.

## Rules for this repo

- Every change starts with a GitHub issue, one per change, with a type label
  (`enhancement`, `bug`, `security`, `maintenance`).
- Work on a branch and open a pull request that closes the issues (`Closes #N`,
  one line each). It is squash-merged; `main` is protected.
- Releases are automatic: a merge that changes the shipped files makes one. Never
  edit the version in `style.css` or the changelog in `readme.txt` by hand; the
  changelog comes from the closed issues' titles.
- Escape output late; validate and sanitize any input. Prefix PHP functions
  and constants with `mytheme`, and style handles with `mytheme-`.
- No credits to an AI tool in commits or pull requests, and never write the
  phrases that skip CI in a pull request title or body.
