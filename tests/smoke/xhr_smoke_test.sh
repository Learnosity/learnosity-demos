#!/usr/bin/env bash
#
# Smoke test for www/analytics/data/xhr.php (LRN-52744).
#
# Starts PHP's built-in server and checks that bad requests get a generic
# error with the right status code and never leak paths, file names, line
# numbers or PHP warnings. Every request here is rejected before the proxy
# calls the Data API, so no network access or credentials are needed.
#
# Usage: tests/smoke/xhr_smoke_test.sh        (or: make test)
# Env:   PORT=<port>  port for the temporary server (default 8181)

set -u

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
PORT="${PORT:-8181}"
URL="http://127.0.0.1:${PORT}/analytics/data/xhr.php"
DATA_ENDPOINT="https://data.learnosity.com/v1/itembank/items"
LOG="$(mktemp)"
BODY="$(mktemp)"

PASS=0
FAIL=0

cleanup() {
    [ -n "${SERVER_PID:-}" ] && kill "$SERVER_PID" 2>/dev/null
    rm -f "$LOG" "$BODY"
}
trap cleanup EXIT

if curl -s -o /dev/null -m 2 "http://127.0.0.1:${PORT}/"; then
    echo "Port ${PORT} is already in use. Re-run with PORT=<free port>." >&2
    exit 2
fi

php -S "127.0.0.1:${PORT}" -t "${ROOT}/www" >"$LOG" 2>&1 &
SERVER_PID=$!

for _ in $(seq 1 50); do
    curl -s -o /dev/null -m 1 "http://127.0.0.1:${PORT}/" && break
    sleep 0.1
done
if ! kill -0 "$SERVER_PID" 2>/dev/null; then
    echo "PHP server failed to start:" >&2
    cat "$LOG" >&2
    exit 2
fi

# check <name> <expected status> <expected body substring> <curl args...>
check() {
    local name="$1" want_status="$2" want_body="$3"
    shift 3
    local status
    status="$(curl -s -m 20 -o "$BODY" -w '%{http_code}' "$@")"
    local ok=1

    [ "$status" = "$want_status" ] || ok=0
    grep -qF -- "$want_body" "$BODY" || ok=0
    # The response must never disclose paths, file names, line numbers or PHP diagnostics.
    if grep -qiE '\.php|on line|warning|deprecated|notice|stack trace|/srv/|/Users/|/home/' "$BODY"; then
        ok=0
    fi

    if [ "$ok" = 1 ]; then
        PASS=$((PASS + 1))
        printf 'PASS  %s (HTTP %s)\n' "$name" "$status"
    else
        FAIL=$((FAIL + 1))
        printf 'FAIL  %s (want HTTP %s containing "%s", got HTTP %s)\n' "$name" "$want_status" "$want_body" "$status"
        printf '      body: %s\n' "$(head -c 300 "$BODY")"
    fi
}

GENERIC='{"error":"Bad request."}'
REQ='{"limit":1}'

# The reported pentest case: no parameters at all.
check "POST with no parameters"        400 "$GENERIC" -X POST "$URL"
check "GET with no parameters"         400 "$GENERIC" "$URL"

# endpoint validation
check "endpoint is an array"           400 "$GENERIC" -X POST "$URL" --data-urlencode 'endpoint[]=x' --data-urlencode "request=${REQ}"
check "endpoint is not a URL"          400 "$GENERIC" -X POST "$URL" --data-urlencode 'endpoint=not a url' --data-urlencode "request=${REQ}"
check "endpoint has no host"           400 "$GENERIC" -X POST "$URL" --data-urlencode 'endpoint=/relative/path' --data-urlencode "request=${REQ}"

# domain restriction guards
check "wrong host is forbidden"        403 "Forbidden" -X POST "$URL" --data-urlencode 'endpoint=https://evil.example.com/x' --data-urlencode "request=${REQ}"
check "wrong scheme is forbidden"      403 "Forbidden" -X POST "$URL" --data-urlencode 'endpoint=http://data.learnosity.com/v1/x' --data-urlencode "request=${REQ}"
check "userinfo host trick is forbidden" 403 "Forbidden" -X POST "$URL" --data-urlencode 'endpoint=https://data.learnosity.com@evil.example.com/x' --data-urlencode "request=${REQ}"

# request payload validation
check "missing request"                400 "$GENERIC" -X POST "$URL" --data-urlencode "endpoint=${DATA_ENDPOINT}"
check "malformed request JSON"         400 "$GENERIC" -X POST "$URL" --data-urlencode "endpoint=${DATA_ENDPOINT}" --data-urlencode 'request={bad'
check "request JSON is a scalar"       400 "$GENERIC" -X POST "$URL" --data-urlencode "endpoint=${DATA_ENDPOINT}" --data-urlencode 'request=5'

# action validation
check "unknown action"                 400 "$GENERIC" -X POST "$URL" --data-urlencode "endpoint=${DATA_ENDPOINT}" --data-urlencode "request=${REQ}" --data-urlencode 'action=drop'
check "action is an array"             400 "$GENERIC" -X POST "$URL" --data-urlencode "endpoint=${DATA_ENDPOINT}" --data-urlencode "request=${REQ}" --data-urlencode 'action[]=get'

# The server log should hold the detail the client no longer sees.
if grep -qF 'Missing required "endpoint" parameter' "$LOG"; then
    PASS=$((PASS + 1))
    echo "PASS  detail is logged server-side"
else
    FAIL=$((FAIL + 1))
    echo "FAIL  detail is logged server-side (expected log line not found)"
fi

echo
echo "${PASS} passed, ${FAIL} failed"
[ "$FAIL" -eq 0 ]
