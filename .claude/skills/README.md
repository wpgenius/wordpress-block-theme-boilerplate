# Claude Code skills

Claude Code loads these skills automatically when you work in this repo. They
are not part of the theme: `.distignore` leaves `/.claude` out of the zip.

| Skill | What it helps with |
|---|---|
| `wp-block-themes/` | Block theme structure: theme.json (settings, styles, presets), templates and template parts, patterns, style variations, and debugging styles in the Site Editor. |
| `wp-patterns/` | Block patterns: registration from `patterns/`, valid block markup, categories, design tokens from theme.json, accessibility, i18n and escaping. |

## Where they come from

Copied unchanged from [WordPress/agent-skills](https://github.com/WordPress/agent-skills)
(branch `trunk`, folder `skills/`), © WordPress Contributors, licensed
GPL-2.0-or-later (see [LICENSE](LICENSE)).

Synced from upstream commit: `e6d9f2b65f9d18c991c697423268418bf73cd498`

Don't edit them here. The "Agent skills sync" workflow checks upstream every
month and opens a pull request when either skill changed; improvements belong
upstream.
