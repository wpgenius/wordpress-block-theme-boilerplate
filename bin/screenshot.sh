#!/usr/bin/env bash
# Renders screenshot.png (1200x900, the size WordPress.org asks for) from an
# SVG with headless Chrome. Draw your own artwork or use a capture of your
# theme: whatever it shows must be yours or GPL-compatible (list it under
# "Resources" in readme.txt).
#
#   bin/screenshot.sh                         # .wordpress-org/screenshot.svg
#   bin/screenshot.sh path/to/artwork.svg
#
# Chrome: set CHROME to its binary if it is not found.
set -euo pipefail

cd "$(dirname "${BASH_SOURCE[0]}")/.."
src=${1:-.wordpress-org/screenshot.svg}
[ -f "$src" ] || { echo "No $src" >&2; exit 1; }

chrome=${CHROME:-}
if [ -z "$chrome" ]; then
	for c in "/Applications/Google Chrome.app/Contents/MacOS/Google Chrome" google-chrome google-chrome-stable chromium chromium-browser; do
		if command -v "$c" >/dev/null 2>&1 || [ -x "$c" ]; then chrome=$c; break; fi
	done
fi
[ -n "$chrome" ] || { echo "Chrome not found; set CHROME=/path/to/chrome" >&2; exit 1; }

"$chrome" --headless=new --disable-gpu --hide-scrollbars --force-device-scale-factor=1 \
	--window-size=1200,900 --screenshot="$PWD/screenshot.png" "file://$PWD/$src" >/dev/null 2>&1
echo "Wrote screenshot.png from $src"
