# Shared helpers for the scripts. Source it: . scripts/lib.sh

# retry <attempts> <command...>: network downloads (wordpress.org) fail now and then; retry them.
retry() {
	local attempts="$1" n=1
	shift
	until "$@"; do
		if [ "$n" -ge "$attempts" ]; then
			echo "Failed after $attempts attempts: $*" >&2
			return 1
		fi
		echo "Attempt $n failed, retrying in $((n * 5))s: $*" >&2
		sleep $((n * 5))
		n=$((n + 1))
	done
}

# load_env <file>: exports the KEY=VALUE lines of an env file literally, without shell expansion.
# Sourcing the file instead would run it as shell code: a password with a space, a $ or $(...) in it
# would break the script or execute.
load_env() {
	local line key value
	while IFS= read -r line || [ -n "$line" ]; do
		case "$line" in '' | '#'*) continue ;; esac
		key="${line%%=*}"
		value="${line#*=}"
		case "$key" in '' | *[!A-Za-z0-9_]*) continue ;; esac
		case "$value" in
			\"*\") value="${value#\"}"; value="${value%\"}" ;;
			\'*\') value="${value#\'}"; value="${value%\'}" ;;
		esac
		export "$key=$value"
	done < "$1"
}
