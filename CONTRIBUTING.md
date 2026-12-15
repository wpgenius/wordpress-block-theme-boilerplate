# Contributing

Thanks for helping improve WordPress Block Theme Boilerplate.

## How a change gets in

Every change starts with an issue, and the changelog of each release is built
from the issues it closes.

1. **Open an issue** (or comment on an existing one) describing the bug or
   the change. For anything large, wait for a reply before you start.
2. **Fork and branch** from `main`. Use a short descriptive branch name, such
   as `fix-footer-spacing` or `evening-variation`.
3. **Make the change** and run the checks below.
4. **Open a pull request** whose description says what changed and includes
   `Closes #<issue number>` (one line per issue). The *Linked issue* check
   fails without it.
5. A maintainer squash-merges it. If the theme itself changed, a new version
   is released automatically.

## Local setup

```bash
composer install
```

```bash
npm ci
```

A WordPress site to try it in: `cp .env.example .env && docker compose up -d`,
then open http://localhost:8000 and activate the theme.

## Checks to run before a pull request

| Command | What it checks |
|---|---|
| `composer lint` | PHP syntax |
| `composer phpcs` | WordPress Coding Standards (`composer phpcbf` fixes most issues) |
| `npm run validate:theme-json` | `theme.json` and `styles/*.json` against the theme.json schema |
| `bin/presubmit/run.sh` | Theme Check, then a `WP_DEBUG` run that renders every template (WordPress Playground, no Docker) |
| `composer make-pot` | Regenerates `languages/*.pot` after a text change (commit the result) |

CI runs the same checks on every pull request.

## Code style

- Follow the [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/);
  PHPCS enforces them.
- Styles go in `theme.json` first; `style.css` only for what theme.json can't express.
- Patterns: every visible string translated and escaped (`esc_html__()`,
  `esc_attr__()`), colours and spacing from the theme.json presets.
- Keep PHP 7.4 compatible (the minimum in `style.css`).
- Don't edit the version in `style.css` or the changelog in `readme.txt`: the
  release workflow writes them.

## Reporting a security issue

Please don't open a public issue. See [SECURITY.md](SECURITY.md).
