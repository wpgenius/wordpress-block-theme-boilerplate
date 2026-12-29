#!/usr/bin/env bash
# Turns this boilerplate into your own block theme: renames the theme, its
# slug and text domain (also inside block markup, pattern slugs, theme.json
# and the translation template), the PHP prefix, and resets the version to
# 1.0.0. Shows what it will do and asks before changing anything.
#
#   bin/rename.sh                    # asks a few questions
#   bin/rename.sh "Acme Studio"      # works out the rest from the name
#
# Options (all optional; you are asked for the important ones if left out):
#   --prefix PREFIX      Short prefix for PHP functions, constants and handles (e.g. acme_studio)
#   --description TEXT   One-line description for style.css and readme.txt
#   --author NAME        Author name
#   --author-uri URL     Author website
#   --theme-uri URL      Theme website (must differ from the author website)
#   --contributors NAME  Your WordPress.org username(s), comma separated (readme.txt)
#   --github OWNER/REPO  GitHub repository (for links in the README, templates and composer.json)
#   --yes                Don't ask for confirmation (for scripts)
#
# Run it once, from the theme folder, right after cloning. The theme's folder
# name must match the slug: WordPress.org and Theme Check expect it.
set -euo pipefail

cd "$(dirname "${BASH_SOURCE[0]}")/.."

OLD_SLUG=wordpress-block-theme-boilerplate
OLD_NAME='WordPress Block Theme Boilerplate'
OLD_REPO=wpgenius/wordpress-block-theme-boilerplate
OLD_AUTHOR='Team WPGenius'
OLD_AUTHOR_URI='https://wpgenius.in'

die() { printf 'Error: %s\n' "$*" >&2; exit 1; }

grep -q "^Text Domain: $OLD_SLUG\$" style.css 2>/dev/null || die "style.css has no 'Text Domain: $OLD_SLUG'. This looks already renamed, or this is not the boilerplate folder."
command -v perl >/dev/null || die "perl is required (it comes with macOS and Linux)."

# ---------------------------------------------------------------- arguments
NAME="" FUNC="" DESCRIPTION="" AUTHOR="" AUTHOR_URI="" THEME_URI="" CONTRIBUTORS="" GITHUB="" YES=0
while [ $# -gt 0 ]; do
	case "$1" in
		--prefix) FUNC=${2:-}; shift 2 ;;
		--description) DESCRIPTION=${2:-}; shift 2 ;;
		--author) AUTHOR=${2:-}; shift 2 ;;
		--author-uri) AUTHOR_URI=${2:-}; shift 2 ;;
		--theme-uri) THEME_URI=${2:-}; shift 2 ;;
		--contributors) CONTRIBUTORS=${2:-}; shift 2 ;;
		--github) GITHUB=${2:-}; shift 2 ;;
		--yes|-y) YES=1; shift ;;
		-h|--help) sed -n '2,22p' "$0" | sed 's/^# \{0,1\}//'; exit 0 ;;
		-*) die "unknown option $1 (see bin/rename.sh --help)" ;;
		*) [ -z "$NAME" ] || die "give the theme name once, in quotes: bin/rename.sh \"Acme Studio\""; NAME=$1; shift ;;
	esac
done

interactive=0
if [ -t 0 ] && [ "$YES" -eq 0 ]; then interactive=1; fi

ask() { # ask VAR "Question" "default"
	local answer
	if [ "$interactive" -eq 1 ]; then
		if [ -n "$3" ]; then read -r -p "$2 [$3]: " answer; else read -r -p "$2: " answer; fi
		printf -v "$1" '%s' "${answer:-$3}"
	else
		printf -v "$1" '%s' "$3"
	fi
}

# Name helpers (perl, so they behave the same on macOS and Linux).
slugify() { printf '%s' "$1" | perl -pe '$_=lc; s/[^a-z0-9]+/-/g; s/^-+|-+$//g'; }
snake()   { printf '%s' "$1" | perl -pe '$_=lc; s/[^a-z0-9]+/_/g; s/^_+|_+$//g; s/^(\d)/t$1/'; }

# ---------------------------------------------------------------- questions
if [ -z "$NAME" ]; then
	[ "$interactive" -eq 1 ] || die "give the theme name: bin/rename.sh \"Acme Studio\""
	echo "Let's name your theme. Press Enter to accept the suggestion in [brackets]."
	echo
	while [ -z "$NAME" ]; do ask NAME "Theme name (e.g. Acme Studio)" ""; done
fi

[ -n "$DESCRIPTION" ]  || ask DESCRIPTION "One-line description" ""
[ -n "$AUTHOR" ]       || ask AUTHOR "Author (you or your company)" ""
[ -n "$AUTHOR_URI" ]   || ask AUTHOR_URI "Author website (optional)" ""
[ -n "$CONTRIBUTORS" ] || ask CONTRIBUTORS "Your WordPress.org username (optional; for readme.txt)" ""
[ -n "$GITHUB" ]       || ask GITHUB "GitHub repository, owner/name (optional)" ""

SLUG=$(slugify "$NAME")
[ -n "$FUNC" ] || FUNC=$(snake "$NAME")
FUNC=$(snake "$FUNC")
CONST=$(printf '%s' "$FUNC" | tr '[:lower:]' '[:upper:]')
# Hyphenated form, for style handles and CSS classes.
KEBAB=$(printf '%s' "$FUNC" | tr '_' '-')

[ -n "$SLUG" ] && [ -n "$FUNC" ] || die "the name must contain letters or numbers."
case "$FUNC" in wp_*|wordpress*|_*) die "the prefix '$FUNC' is reserved; pass another with --prefix" ;; esac
if [ -n "$GITHUB" ]; then
	[[ "$GITHUB" =~ ^[A-Za-z0-9_.-]+/[A-Za-z0-9_.-]+$ ]] || die "--github must look like owner/name"
fi
# WordPress.org usernames: lowercase letters, numbers, - and _, comma separated.
CONTRIBUTORS=$(printf '%s' "$CONTRIBUTORS" | tr '[:upper:]' '[:lower:]' | perl -pe 's/[^a-z0-9_,-]+//g; s/,+/, /g; s/^[, ]+|[, ]+$//g')
[ -n "$THEME_URI" ] || { [ -n "$GITHUB" ] && THEME_URI="https://github.com/$GITHUB"; } || true
if [ -n "$THEME_URI" ] && [ -n "$AUTHOR_URI" ] && [ "$THEME_URI" = "$AUTHOR_URI" ]; then
	die "the theme website and the author website must differ (WordPress.org rule)"
fi
YEAR=$(date +%Y)
folder=$(basename "$PWD")

# ---------------------------------------------------------------- confirm
cat <<EOF

Your theme:
  Name            $NAME
  Slug            $SLUG   (folder, text domain, pattern slugs: $SLUG/...)
  Prefix          $FUNC   (PHP functions, pattern category)   constants: ${CONST}_*
                  $KEBAB-*   (style handles)
  Author          ${AUTHOR:-(unchanged)}${AUTHOR_URI:+  <$AUTHOR_URI>}
  Theme URI       ${THEME_URI:-(unchanged)}
  Contributors    ${CONTRIBUTORS:-(not set: readme.txt gets a placeholder to replace)}
  GitHub          ${GITHUB:-(not set)}
  Version         reset to 1.0.0, changelog emptied

EOF
if [ "$folder" != "$SLUG" ]; then
	echo "Note: this folder is '$folder'. Rename it to '$SLUG' afterwards: the theme's"
	echo "      folder must match its slug (Theme Check warns otherwise)."
	echo
fi
if [ "$YES" -eq 0 ]; then
	[ -t 0 ] || die "run it in a terminal to confirm, or add --yes"
	read -r -p "Rename everything now? [y/N] " ok
	case "$ok" in y|Y|yes|YES) ;; *) echo "Nothing changed."; exit 0 ;; esac
fi

# ---------------------------------------------------------------- rename
export NAME SLUG CONST FUNC KEBAB GITHUB OLD_SLUG OLD_NAME OLD_REPO OLD_AUTHOR OLD_AUTHOR_URI
export DESCRIPTION AUTHOR AUTHOR_URI THEME_URI CONTRIBUTORS YEAR

# Every text file: style.css, readme.txt, functions.php, theme.json and
# styles/*.json, templates/ and parts/ (block markup), patterns/ (slugs and
# text domain), languages/*.pot, composer.json, package.json, phpcs.xml.dist,
# the workflows and the presubmit scripts.
files=$(grep -rlI --exclude-dir={.git,.claude,vendor,node_modules,release} \
	--exclude={README.md,composer.lock,package-lock.json,rename.sh,'.*cache'} \
	-e "$OLD_SLUG" -e "$OLD_NAME" -ie mytheme . || true)

if [ -n "$files" ]; then
	printf '%s\n' "$files" | while IFS= read -r f; do
		perl -pi -e '
			s/\Q$ENV{OLD_REPO}\E/$ENV{GITHUB}/g if length $ENV{GITHUB};
			s/\Q$ENV{OLD_SLUG}\E/$ENV{SLUG}/g;
			s/\Q$ENV{OLD_NAME}\E/$ENV{NAME}/g;
			s/MYTHEME/$ENV{CONST}/g;
			s/mytheme-/$ENV{KEBAB}-/g;          # style handles
			s/mytheme/$ENV{FUNC}/g;
		' "$f"
	done
fi

# package-lock.json repeats the package name (top level and packages[""]).
if [ -f package-lock.json ]; then
	perl -pi -e 's/"name": "\Q$ENV{OLD_SLUG}\E"/"name": "$ENV{SLUG}"/' package-lock.json
fi

# The "Rename script" CI job belongs to the boilerplate only. Left in, it
# would try to rename an already renamed theme and fail.
if [ -f .github/workflows/ci.yml ]; then
	perl -0pi -e '
		s/^  rename:\n.*?(?=^  \S)//ms;
		s/^(\s*needs: \[[^\]]*?), rename(\b)/$1$2/m;
		s/^# In the boilerplate itself it also renames a copy and checks the result\.\n//m;
	' .github/workflows/ci.yml
fi

# AGENTS.md: the lines about the boilerplate itself go.
if [ -f AGENTS.md ]; then
	perl -0pi -e 's/^<!-- Boilerplate only \(start\) -->\n.*?^<!-- Boilerplate only \(end\) -->\n\n?//msg' AGENTS.md
fi

# REQUIREMENTS.md describes the boilerplate; your theme starts with the headings.
if [ -f REQUIREMENTS.md ]; then
	cat >REQUIREMENTS.md <<EOF
# Requirements: $NAME

What this theme must do, for the people and the coding agents who change it.
Keep it short and true; update it in the same pull request as a change it describes.
Replace each line in brackets.

## Purpose

[What kind of site it is for and what it should look and feel like, in two or
three sentences.]

## Users

[Who uses it: site visitors, editors, administrators, developers.]

## Must-have features

- [Each template, pattern and style variation it can't ship without.]

## Out of scope

- [What it deliberately doesn't do. Custom blocks, post types and shortcodes
  belong in a plugin.]

## Supported versions

- WordPress 6.6 or later (\`Requires at least\`), tested up to the latest release.
- PHP 7.4 or later (\`Requires PHP\`).

## Dependencies and outside services

- [Plugins it works with, bundled fonts, images and libraries with their licences,
  and every outside service it calls: what is sent and when. "None" is an answer.]

## Data stored

- [Options or theme mods it creates. "None" is an answer.]
EOF
fi

if [ -f "languages/$OLD_SLUG.pot" ]; then
	git mv -f "languages/$OLD_SLUG.pot" "languages/$SLUG.pot" 2>/dev/null || mv "languages/$OLD_SLUG.pot" "languages/$SLUG.pot"
fi

# style.css header and copyright line.
perl -pi -e '
	s/^(Description:[ \t]+).*/$1$ENV{DESCRIPTION}/ if length $ENV{DESCRIPTION};
	s/^(Author:[ \t]+).*/$1$ENV{AUTHOR}/ if length $ENV{AUTHOR};
	s/^(Author URI:[ \t]+).*/$1$ENV{AUTHOR_URI}/ if length $ENV{AUTHOR_URI};
	s/^(Theme URI:[ \t]+).*/$1$ENV{THEME_URI}/ if length $ENV{THEME_URI};
	s/^(Version:[ \t]+)\S+/${1}1.0.0/;
	s/\(C\) \d{4} \Q$ENV{OLD_AUTHOR}\E/(C) $ENV{YEAR} $ENV{AUTHOR}/ if length $ENV{AUTHOR};
' style.css

if [ -f readme.txt ]; then
	# Never keep the boilerplate author's WordPress.org username.
	CONTRIB=${CONTRIBUTORS:-your-wordpress-org-username} perl -pi -e 's/^(Contributors:[ \t]*).*/$1$ENV{CONTRIB}/i' readme.txt
	perl -0pi -e '
		s/^(== Changelog ==[ \t]*\n).*?(?=^== |\z)/$1\n/ms;
		s/\(C\) \d{4} \Q$ENV{OLD_AUTHOR}\E/(C) $ENV{YEAR} $ENV{AUTHOR}/g if length $ENV{AUTHOR};
	' readme.txt
	if [ -n "$DESCRIPTION" ]; then
		perl -0pi -e 's/^(=== .* ===\n(?:[^\n]+\n)*\n)[^\n]*\n/$1$ENV{DESCRIPTION}\n/' readme.txt
	fi
fi

# The translation template repeats the style.css header: take each value from
# there, so the two match whichever options were given. `composer make-pot`
# rebuilds the whole file.
if [ -f "languages/$SLUG.pot" ]; then
	perl -0pi -e '
		BEGIN {
			local $/ = "\n";
			open my $h, "<", "style.css" or die "style.css: $!";
			while (<$h>) { $v{$1} ||= $2 if /^(Theme Name|Theme URI|Description|Author|Author URI):[ \t]*(.*?)\s*$/; }
			for (keys %v) { ($q{$_} = $v{$_}) =~ s/(["\\])/\\$1/g; }
		}
		s/^# Copyright \(C\) \d{4} .*$/# Copyright (C) $ENV{YEAR} $v{Author}/m if length $ENV{AUTHOR};
		s/^"Project-Id-Version: .*$/"Project-Id-Version: $q{"Theme Name"} 1.0.0\\n"/m;
		s/^(#\. (Theme Name|Theme URI|Description|Author|Author URI) of the theme\n(?:#.*\n)*msgid )(.*)$/$1 . (length $q{$2} ? "\"$q{$2}\"" : $3)/gme;
	' "languages/$SLUG.pot"
fi

# composer.json and package.json describe the theme too.
PKG_DESCRIPTION=${DESCRIPTION:-$NAME, a WordPress block theme.}
export PKG_DESCRIPTION
for f in composer.json package.json; do
	if [ -f "$f" ]; then
		perl -pi -e 'BEGIN { ($d = $ENV{PKG_DESCRIPTION}) =~ s/(["\\])/\\$1/g } s/^(\s*"description": ")[^"]*(")/$1$d$2/ if $. < 8' "$f"
	fi
done

# composer.json package name: owner/slug.
if [ -n "$GITHUB" ] && [ -f composer.json ]; then
	owner=$(printf '%s' "${GITHUB%/*}" | tr '[:upper:]' '[:lower:]')
	OWNER=$owner perl -pi -e 's#"name": "[^"]*/\Q$ENV{SLUG}\E"#"name": "$ENV{OWNER}/$ENV{SLUG}"#' composer.json
fi

left=$(grep -rIl --exclude-dir={.git,.claude,vendor,node_modules,release} --exclude={composer.lock,package-lock.json,rename.sh,README.md,'.*cache'} \
	-e "$OLD_SLUG" -e "$OLD_NAME" -ie mytheme . || true)

cat <<EOF
Done. "$NAME" is ready in this folder.

Next:
  1. Read through style.css and readme.txt (description, tags, Contributors = your
     WordPress.org username, Copyright and Resources) and adjust the wording.
  2. Replace screenshot.png with your theme's own (1200x900). The source of the
     boilerplate's is .wordpress-org/screenshot.svg; bin/screenshot.sh renders it.
  3. Replace README.md with your own (it still describes the boilerplate).
  4. Try it: cp .env.example .env && docker compose up -d, then open http://localhost:8000
     (or run bin/presubmit/run.sh for Theme Check and a WP_DEBUG run, no Docker needed).
  5. Publish it: see "Publish to GitHub" in the boilerplate README.
EOF
if [ "$folder" != "$SLUG" ]; then
	echo
	echo "Note: rename this folder to '$SLUG' (cd .. && mv '$folder' '$SLUG')."
fi
if [ -n "$left" ]; then
	echo
	echo "Note: these files still mention the boilerplate; check them by hand:"
	printf '  %s\n' $left
fi
if [ -z "$CONTRIBUTORS" ] && [ -f readme.txt ]; then
	echo
	echo "Note: set 'Contributors:' in readme.txt to your WordPress.org username"
	echo "      (it now holds a placeholder), or delete the line for a private theme."
fi
