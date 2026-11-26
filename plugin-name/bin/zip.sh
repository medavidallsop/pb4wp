#!/usr/bin/env bash
set -euo pipefail

# dist-archive includes empty directories. Drop .gitkeep placeholders under
# assets/, remove any empty asset folders, zip, then restore tracked keep files.
if [[ -d assets ]]; then
	find assets -type f -name .gitkeep -delete
	find assets -type d -empty -delete
fi

rm -rf zip
mkdir -p zip
wp dist-archive ./ ./zip/

# Restore tracked placeholders (e.g. assets/images/.gitkeep) without bringing
# back built files ignored by git.
if git rev-parse --is-inside-work-tree >/dev/null 2>&1; then
	git checkout -- assets >/dev/null 2>&1 || true
fi
