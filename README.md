# WordPress block theme boilerplate

A starter kit for WordPress block themes that is ready on day one: a clean,
minimal block theme (templates, template parts, patterns, a style variation,
everything styled from `theme.json`), plus the whole workflow around it
(coding standards, Theme Check, CI, automatic versioned releases and optional
deploys). Rename it with one command and start building.

[![Latest release](https://img.shields.io/github/v/release/wpgenius/wordpress-block-theme-boilerplate)](https://github.com/wpgenius/wordpress-block-theme-boilerplate/releases/latest)
[![Try it in your browser](https://img.shields.io/badge/WordPress_Playground-Try_it_in_your_browser-3858e9?logo=wordpress)](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/wpgenius/wordpress-block-theme-boilerplate/main/.wordpress-org/blueprints/blueprint.json)
[![CI](https://github.com/wpgenius/wordpress-block-theme-boilerplate/actions/workflows/ci.yml/badge.svg)](https://github.com/wpgenius/wordpress-block-theme-boilerplate/actions/workflows/ci.yml)
[![License: GPL v2+](https://img.shields.io/badge/license-GPL--2.0--or--later-blue)](LICENSE)

![The theme's blog page: site title and menu, a list of posts, and a footer](screenshot.png)

## What you get

**A block theme you can keep, change or trim**
- `theme.json` (schema version 3) with a five-colour palette, system font
  stacks (nothing loaded from other sites), a fluid type scale, spacing
  presets and content/wide layout widths.
- Templates for the blog (`home`), `index`, `single`, `page`, `archive`,
  `search` and `404`, plus a "Page without title" custom template; `header`
  and `footer` template parts. All plain block markup, editable in the Site Editor.
- Patterns registered from their file headers in `patterns/`, every string
  translated and escaped: a call to action and a three-column section for the
  inserter, and the theme's own building blocks (list of posts, post meta,
  comments, search form, footer, 404) that templates include.
- An "Evening" style variation in `styles/`, a 1200×900 `screenshot.png`, a
  theme-format `readme.txt` with copyright and resource licences, and a
  translation template in `languages/`.
- A `functions.php` of about 60 lines: `style.css` on the front end and in the
  editor, a version constant, and a pattern category. No build step.

**The workflow around it**
- WordPress Coding Standards, security sniffs, PHP syntax (7.4–8.5), `theme.json` schema
  validation, **Theme Check** (the plugin the WordPress.org theme review uses)
  and a `WP_DEBUG` run that renders every template, all on every pull request.
- **Automatic releases:** merge a pull request and, if the theme changed, a new
  version is tagged, the changelog is written from the closed issues, and a
  zip is published. Docs-only changes don't make a release.
- **Optional deploys** to FTPS or SSH, behind an on/off switch.
- A protected `main` branch, issue-linked pull requests, Dependabot, and a
  one-command GitHub setup.
- A local WordPress in Docker, and a rename script so the first five minutes
  are easy.

It shares its workflow with [wordpress-plugin-boilerplate](https://github.com/wpgenius/wordpress-plugin-boilerplate):
the release, deploy and linked-issue workflows, `.github/scripts/` and
`bin/setup-github.sh` are the same files.

**Using Claude Code?** The [wp-repo-standard](https://github.com/wpgenius/wp-repo-standard)
plugin does the setup for you: `/wp-repo-standard:new` starts a block theme from
this repo, and `/wp-repo-standard:adopt` brings any existing plugin or theme repo
up to the same workflow. See [With Claude Code](#with-claude-code-optional).

## Try it in your browser

[**Open the demo in WordPress Playground**](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/wpgenius/wordpress-block-theme-boilerplate/main/.wordpress-org/blueprints/blueprint.json):
a full WordPress site in your browser with the latest release active and a few
sample posts. You are logged in as admin, so you can open the Site Editor too.
The demo is described in [`.wordpress-org/blueprints/blueprint.json`](.wordpress-org/blueprints/blueprint.json);
for your own theme it works once the repo is public and has a release.

## Requirements

- **To run the theme:** WordPress 6.6 or later and PHP 7.4 or later.
- **To start your own theme:** `git`, `perl` and the [GitHub CLI](https://cli.github.com).
- **For development (optional):** Composer for PHPCS and the translation
  template, Node 22+ (`.nvmrc`) for the `theme.json` check and the
  pre-submission checks (WordPress Playground), Docker for a local site.

## Start a new theme

You need `git`, `perl` (both preinstalled on macOS and Linux) and, for step 4,
the [GitHub CLI](https://cli.github.com) signed in with `gh auth login`.
The examples create a theme called **Acme Studio**; use your own names.

> **Tip:** with Claude Code, `/wp-repo-standard:new` runs all of these steps for
> you (choose "block theme"), including the GitHub repo and its settings. See
> [With Claude Code](#with-claude-code-optional) to install it.

### 1. Get the code

Either click **Use this template** on GitHub and clone your new repo, or clone
this one and start a fresh history. Name the folder after your theme's slug:
WordPress.org and Theme Check expect the folder to match it.

```bash
git clone https://github.com/wpgenius/wordpress-block-theme-boilerplate.git acme-studio
```

```bash
cd acme-studio && rm -rf .git && git init -b main
```

### 2. Rename the theme

From the theme folder, run:

```bash
bin/rename.sh
```

It asks for the theme name, a one-line description and the author, suggests
everything else, shows you the result and asks before changing anything:

```
Your theme:
  Name            Acme Studio
  Slug            acme-studio   (folder, text domain, pattern slugs: acme-studio/...)
  Prefix          acme_studio   (PHP functions, pattern category)   constants: ACME_STUDIO_*
                  acme-studio-*   (style handles)
  Version         reset to 1.0.0, changelog emptied
```

It replaces the slug everywhere it appears: the text domain in PHP and
`style.css`, pattern slugs in pattern headers and in the block markup of
templates and parts (`<!-- wp:pattern {"slug":"acme-studio/posts"} /-->`),
`theme.json`, the translation template (renamed to `languages/acme-studio.pot`),
`composer.json`, `phpcs.xml.dist` and the workflows. It also fills in the
`style.css` header and the copyright lines, and resets the version to 1.0.0.

You can also pass everything at once, e.g. for scripts:

```bash
bin/rename.sh "Acme Studio" --author "Acme Inc" --author-uri https://example.com --github acme/acme-studio --yes
```

See `bin/rename.sh --help` for every option. Afterwards, read through
`style.css` and `readme.txt`, replace `screenshot.png` with your own (see
[Screenshot](#screenshot)), and replace this README with your own.

### 3. Run it locally

The theme runs straight from the checkout; nothing to build. To get a
WordPress site for it, see [Local development](#local-development). You can
also clone straight into an existing site's `wp-content/themes/` folder.

### 4. Publish to GitHub and apply the repo settings

```bash
git add -A && git commit -m "Start Acme Studio from wordpress-block-theme-boilerplate"
```

```bash
gh repo create acme-studio --private --source=. --push
```

```bash
bin/setup-github.sh
```

GitHub templates and clones copy files only, so `bin/setup-github.sh` applies
the settings once: squash-only merges, the release labels (`release:minor`,
`release:major`, `release:skip`, `changelog:skip`) and type labels
(`security`, `enhancement`, `bug`, `fix`, `maintenance`), `DEPLOY_ENABLED=false`,
and a "Protect main" ruleset. The ruleset requires PRs with a linked issue and
passing CI, and lets repo admins and the release workflow (through a
`release-bot` deploy key it creates) bypass it. It needs admin rights on the
repo and is safe to re-run.

> **Private repo on a free GitHub plan?** GitHub enforces rulesets on private
> repos only on paid plans (Pro, Team or Enterprise). On a free plan the script
> stops at the ruleset step and says so; everything else is applied.

The first push to `main` publishes **v1.0.0** ("Initial release") with the
theme zip; the version comes from `style.css`. From then on, every change
follows the flow below: open an issue, branch, PR, merge.

## Theme structure

```
style.css              theme header (name, version, tags, licence) and the few rules theme.json can't express
theme.json             settings (palette, fonts, sizes, spacing, layout) and styles, schema version 3
functions.php          loads style.css, defines the version constant, registers the pattern category
templates/             index, home, single, page, page-no-title, archive, search, 404 (block markup)
parts/                 header, footer (template parts)
patterns/              PHP patterns registered from their file headers (Title, Slug, Categories, Inserter)
styles/evening.json    a style variation
languages/             translation template (.pot)
readme.txt             theme readme: description, FAQ, changelog, copyright and resources
screenshot.png         1200×900, shown in Appearance → Themes and on WordPress.org
```

**Change the look:** edit `theme.json`: colours in `settings.color.palette`,
fonts in `settings.typography`, element and block styles in `styles`. Keep the
palette slugs (`base`, `contrast`, `accent`, `accent-soft`, `muted`) so style
variations and patterns keep working.

**Add a pattern:** create `patterns/<name>.php` with a header
(`Title:`, `Slug: <theme-slug>/<name>`, `Categories:`); WordPress registers it.
Translate and escape every string (`esc_html__()`, `esc_attr__()`), and use
preset colours and spacing, not fixed values. Patterns with `Inserter: no`
are building blocks for templates (`<!-- wp:pattern {"slug":"..."} /-->`),
which is also how a template gets translatable text.

**Changes made in the Site Editor** are saved in the database, not in these
files. To bring them back into the theme, use **Site Editor → Templates →
(template) → ⋮ → Export** or the Create Block Theme plugin's "Save changes to
theme", then commit the files.

### Screenshot

`screenshot.png` is rendered from `.wordpress-org/screenshot.svg` (original
artwork, not shipped) with headless Chrome:

```bash
bin/screenshot.sh
```

Use your own SVG (`bin/screenshot.sh path/to/artwork.svg`) or a capture of
your theme with content you own or that is GPL-compatible, and list it under
`== Resources ==` in `readme.txt`.

## Local development

**WordPress in Docker** (mounts this repo as the theme):

```bash
cp .env.example .env
```

```bash
docker compose up -d
```

WordPress runs at http://localhost:8000 (activate the theme under
Appearance → Themes) and phpMyAdmin at http://localhost:8080. Change
`WP_HTTP_PORT` / `PMA_HTTP_PORT` in `.env` if those ports are taken.

**Checks** (Composer and npm are for development tools only):

```bash
composer install
```

```bash
npm ci
```

| Command | What it does |
|---|---|
| `composer lint` | PHP syntax check |
| `composer phpcs` / `composer phpcbf` | WordPress Coding Standards (check / auto-fix) |
| `composer security` | Every security finding: escaping, input validation and sanitizing, nonces, prepared SQL (`phpcs-security.xml.dist`). For reviews; CI checks only the lines a change touches |
| `npm run validate:theme-json` | `theme.json` and `styles/*.json` against the schema their `$schema` names |
| `composer make-pot` | Regenerate `languages/*.pot` (strings from PHP, patterns, `theme.json` and `style.css`) |
| `bin/presubmit/run.sh` | Theme Check, then a `WP_DEBUG` run on the lowest and newest PHP (WordPress Playground, no Docker). See [Submitting to WordPress.org](#submitting-to-wordpressorg) |

**Claude Code skills.** [`.claude/skills/`](.claude/skills/) holds two skills from
[WordPress/agent-skills](https://github.com/WordPress/agent-skills), which Claude
Code loads in this repo: block themes (theme.json, templates, parts, style
variations) and patterns. A monthly workflow opens a pull request when they
change upstream. They are not part of the theme zip.

**For people and coding agents.** [`REQUIREMENTS.md`](REQUIREMENTS.md) says what the
theme must do (purpose, users, features, out of scope, versions, services, data);
[`AGENTS.md`](AGENTS.md) gives agents the commands, the layout, the theme rules and the
repo rules, and `CLAUDE.md` points Claude Code to it. `bin/rename.sh` gives your theme a
`REQUIREMENTS.md` to fill in. None of them ship.

## How changes ship

```
issue  →  branch  →  pull request (Closes #N)  →  squash merge to main  →  automatic release  →  deploy (if enabled)
```

- **`main` is protected.** Changes go through pull requests, merged with squash.
  Repository admins can still bypass the rules (e.g. a quick edit on GitHub).
- **Every PR closes an issue** (you can switch this off:
  `bin/setup-github.sh --linked-issue off`). The *Linked issue* check fails a
  PR whose description has no `Closes #N`. One request with several changes =
  one issue per change, delivered in one PR.
- **Props Bot** comments on each PR with the people to credit; nothing is added to
  the commit by itself. It sends their GitHub usernames and the repo's name to
  WordPress.org. Delete `.github/workflows/props-bot.yml` to stop it.
- **CI** runs on every PR and must pass before merging: PHP 7.4–8.5 syntax,
  PHPCS, the security sniffs, `theme.json` schema, Theme Check, and the
  pre-submission `WP_DEBUG` run. The **Security** job fails only on security errors
  in lines the PR adds or edits (`.github/scripts/security-check.sh`), so a theme
  with older findings isn't stuck; it can't see a check that was removed, so it
  doesn't replace a review. Keep `Tested up to` in `style.css` and `readme.txt` at the latest
  WordPress: bump it after testing each new version.
- **Releases are automatic.** On each merge to `main`, the
  [Release workflow](.github/workflows/release.yml):
  1. releases only if the theme zip would change: it compares the package
     (everything [`.distignore`](.distignore) doesn't exclude) with the last
     release. Docs, CI and config changes don't release;
  2. bumps the version: patch by default, or minor/major when the PR has the
     `release:minor` / `release:major` label;
  3. writes the new version into `style.css` and the changelog into
     `readme.txt`, and commits that to `main`;
  4. tags the commit and publishes a GitHub release with the theme zip
     (`releases/latest/download/<slug>.zip`).

  Forks make no releases, unless the fork sets the repo variable
  `RELEASE_ON_FORK` to `true`.
- **Deploys are off by default.** See below.

**The changelog.** Each release adds an entry like this to `readme.txt`:

```
= 1.4.0 - 2026-11-28 =

* Enhancement: Add a portfolio template
* Fix: Footer links are hard to read in the Evening style
* Maintenance: Tested up to WordPress 7.2
```

- One line per issue the release's PRs closed, using the **issue title**.
  Titles are what users read: write them for users.
- Give each issue **one type label**; the line gets its prefix: `security` →
  Security, `enhancement` → Enhancement, `bug` or `fix` → Fix, `maintenance` →
  Maintenance. Lines are grouped in that order.
- **`changelog:skip`** hides an issue's line, not the release (dev-only issues).
- **`release:skip`** on a PR holds the change back: it ships, with its line,
  in the next release. Use it for edits that change the zip but don't need to
  go out alone, such as `readme.txt` wording.
- In repos with the linked-issue rule off, the PR title is the line and the
  PR's labels give the type.

## Submitting to WordPress.org

1. Run `bin/rename.sh`, and name the folder after the slug.
2. In `style.css` and `readme.txt`: your own name (not one already in the
   directory; the boilerplate's name is only a placeholder), `Tested up to` = the latest WordPress, tags from the
   [allowed list](https://make.wordpress.org/themes/handbook/review/required/theme-tags/),
   a `Theme URI` that differs from `Author URI`, your WordPress.org username in
   `Contributors`, and every bundled image or font under `== Resources ==` with
   its licence.
3. Run the checks on the theme as it ships:

   ```bash
   bin/presubmit/run.sh
   ```

   Theme Check (results by type: REQUIRED, WARNING, RECOMMENDED, INFO), then
   a clean site with `WP_DEBUG` on the lowest and newest PHP: no output on
   activation, every block in the templates, parts and patterns registered,
   every referenced pattern and part present, and home, single, page,
   archive, search and 404 rendered by their templates with no PHP notice.
   Results are in `release/presubmit/`.
4. Upload the release zip (from the GitHub release) at
   [wordpress.org/themes/upload](https://wordpress.org/themes/upload/). Updates
   are uploaded the same way, with a higher `Version`; themes have no SVN to
   deploy to.

## Deploys

The [Deploy workflow](.github/workflows/deploy.yml) runs after each release
while the repo variable `DEPLOY_ENABLED` is `true`. Choose the target with
`DEPLOY_METHOD`:

| `DEPLOY_METHOD` | Target | Settings (variables / secrets) |
|---|---|---|
| `ftps` | FTP with TLS (shared hosting) | `FTP_PORT`, `FTP_REMOTE_PATH`, `FTP_SSL_VERIFY` / `FTP_HOST`, `FTP_USERNAME`, `FTP_PASSWORD` |
| `ssh` | rsync over SSH | `SSH_PORT`, `SSH_REMOTE_PATH`, `SSH_DELETE` / `SSH_HOST`, `SSH_USER`, `SSH_PRIVATE_KEY`, `SSH_KNOWN_HOSTS` |

Point the remote path at the theme's folder, e.g.
`/var/www/example.com/wp-content/themes/acme-studio`. The `wporg` method is
for plugins only (it commits to plugin SVN); for a theme it stops with an
error that says to upload the zip instead.

**Several merges in a row deploy once.** Each merge still makes its own
release, but an automatic deploy first waits `DEPLOY_DELAY_MINUTES` (repo
variable, default 15; `0` deploys straight away) and then deploys only if its
release is still the latest. Manual runs don't wait.

To test the connection without uploading, run **Deploy** manually from the
Actions tab with *deploy* unticked.

The manual run's *assets_only* option uploads WordPress.org directory images
to plugin SVN, so it is for plugins: in a theme it stops with an error. A
theme's only image is `screenshot.png`, which ships in the zip.

The zip's folder name is the repo name; set the repo variable `PLUGIN_SLUG`
(the name is shared with the plugin boilerplate) when the theme's slug differs.

## Bring an existing plugin or theme up to the standard

### With Claude Code (optional)

The Claude Code plugin **[wp-repo-standard](https://github.com/wpgenius/wp-repo-standard)**
does it for you. Install it from the
[Claude plugin directory](https://claude.ai/customize/plugins/id/79b782a9-6c8c-41f9-bef5-64db744f573e%40anthropic-plugin-directory) (Verified), or from its marketplace:

```bash
claude plugin marketplace add wpgenius/wp-repo-standard
```

```bash
claude plugin install wp-repo-standard@wpgenius
```

| Command | What it does |
|---|---|
| `/wp-repo-standard:new` | Asks plugin, classic theme or block theme, and starts from the matching starter (this repo for a block theme): renamed, version 1.0.0, the GitHub repo and its settings. |
| `/wp-repo-standard:adopt` | Brings the current plugin or theme repo up to this standard in one pull request (one issue per change). |
| `/wp-repo-standard:submit` | Gets a plugin or theme through WordPress.org review. For themes: the Theme Review handbook's required items, the Theme Unit Test, replies on the Trac ticket and the zip uploads. |
| `/wp-repo-standard:assets` | Directory images for plugins (a theme's image is `screenshot.png`). |

### By hand

See "Bring an existing plugin or theme up to the standard" in the
[plugin boilerplate's README](https://github.com/wpgenius/wordpress-plugin-boilerplate#bring-an-existing-plugin-or-theme-up-to-the-standard):
the steps are the same, with `style.css` (`Theme Name:`) at the repo root and
the version kept in `style.css`.

## Repo files

| Path | Purpose |
|---|---|
| `readme.txt` | Theme readme; the changelog is maintained by the release workflow |
| `.distignore` | What stays out of the zip and deploys (and so never triggers a release) |
| `.github/` | CI, release, deploy, linked-issue check, skills sync, Props Bot, Dependabot |
| `bin/rename.sh` | Turns the boilerplate into your theme (names, slug, prefix, version) |
| `bin/setup-github.sh` | One-time GitHub settings for a new repo |
| `bin/presubmit/` | Theme Check and the `WP_DEBUG` run, in WordPress Playground |
| `bin/validate-theme-json.mjs` | `theme.json` schema validation |
| `bin/screenshot.sh`, `.wordpress-org/screenshot.svg` | Renders `screenshot.png` |
| `.wordpress-org/blueprints/blueprint.json` | The Playground demo |
| `REQUIREMENTS.md`, `AGENTS.md`, `CLAUDE.md` | What the theme must do; instructions for coding agents (not shipped) |
| `.claude/skills/` | WordPress skills for Claude Code (from WordPress/agent-skills; not shipped) |
| `CONTRIBUTING.md`, `SECURITY.md`, `.github/ISSUE_TEMPLATE/` | How to contribute and report security issues |
| `docker-compose.yml`, `.env.example` | Local WordPress + MariaDB + phpMyAdmin |
| `composer.json`, `phpcs.xml.dist`, `package.json` | Dev tools: coding standards, translation template, schema check |
| `phpcs-security.xml.dist`, `.github/scripts/security-check.sh` | Security sniffs only: CI's Security job (changed lines) and `composer security` (all) |

## License

GPL-2.0-or-later. See [LICENSE](LICENSE).
