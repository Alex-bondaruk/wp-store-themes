#!/usr/bin/env bash
# Spec traceability check: every acceptance criterion of an "Implemented" spec must be
# referenced by a test (its ID appears under tests/ as a whole word) or be marked "manual: <reason>".
# An ID that only a comment mentions passes with a warning.
# Also fails on duplicate criterion IDs and on specs without a valid Status line.
# Usage: scripts/check-specs.sh
set -euo pipefail
cd "$(dirname "$0")/.."

fail=0
shopt -s nullglob
specs=(docs/specs/[0-9][0-9][0-9][0-9]-*.md)

if [ ${#specs[@]} -eq 0 ]; then
	echo "No specs found in docs/specs/."
	exit 0
fi

for spec in "${specs[@]}"; do
	status="$(sed -n 's/^- Status: *//p' "$spec" | head -n1)"
	case "$status" in
		Draft|Approved|Implemented|Superseded*) ;;
		*) echo "FAIL $spec: missing or invalid 'Status' line ('$status')"; fail=1; continue ;;
	esac

	dups="$(grep -oE '^\| S[0-9]{4}-AC[0-9]+ ' "$spec" | sort | uniq -d || true)"
	if [ -n "$dups" ]; then
		echo "FAIL $spec: duplicate criterion IDs: $dups"
		fail=1
	fi

	[ "$status" = "Implemented" ] || { echo "skip $spec (status: $status)"; continue; }

	count=0
	while IFS='|' read -r _ id _ verified _; do
		id="$(echo "$id" | xargs)"
		verified="$(echo "$verified" | tr -d '`' | xargs)"
		[ -n "$id" ] || continue
		count=$((count + 1))
		case "$verified" in
			manual:*) echo "ok   $id (manual)"; continue ;;
		esac
		# The ID must stand alone: S0001-AC1 is not covered by a mention of S0001-AC10.
		mentions="$(grep -rhE -- "${id}([^0-9]|\$)" tests/ || true)"
		if [ -z "$mentions" ]; then
			echo "FAIL $id in $spec: no test under tests/ mentions it"
			fail=1
		elif ! printf '%s\n' "$mentions" | grep -qvE '^[[:space:]]*(//|\*|/\*|#)'; then
			# Only comments name it: allowed (a shared test can verify several themes), but visible.
			echo "warn $id (mentioned in comments only)"
		else
			echo "ok   $id"
		fi
	done < <(grep -E '^\| S[0-9]{4}-AC[0-9]+ ' "$spec")

	if [ "$count" -eq 0 ]; then
		echo "FAIL $spec: Implemented spec has no acceptance criteria"
		fail=1
	fi
done

exit "$fail"
