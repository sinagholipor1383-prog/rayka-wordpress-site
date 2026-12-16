#!/usr/bin/env bash
#
# Build the installable WordPress theme ZIP.
#
# Produces rayka.zip at the repository root, containing the theme folder with
# no development files. This is what a site owner uploads through
# Appearance → Themes → Add New → Upload Theme.

set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
THEME_DIR="$ROOT/wordpress-theme/rayka"
OUT="$ROOT/rayka.zip"

if [ ! -d "$THEME_DIR" ]; then
	echo "Theme directory not found: $THEME_DIR" >&2
	exit 1
fi

rm -f "$OUT"

cd "$ROOT/wordpress-theme"
zip -r "$OUT" rayka \
	-x '*/node_modules/*' \
	-x '*/vendor/*' \
	-x '*/.git/*' \
	-x '*.DS_Store' \
	-x '*/composer.json' \
	-x '*/composer.lock'

echo
echo "Built: $OUT"
unzip -l "$OUT" | tail -n 3