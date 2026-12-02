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
