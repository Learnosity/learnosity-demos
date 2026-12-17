#!/usr/bin/env bash
#
# Smoke test for the demo pages.
#
# Starts PHP's built-in server with all errors reported, requests every demo
# page and checks that each one returns HTTP 200 without any PHP warning,
# notice, deprecation or error, in the page or in the server log.
#
# Pages that call external services from PHP (rather than from the browser)
# are skipped so the test needs no network access or credentials.
#
# Usage: tests/smoke/pages_smoke_test.sh        (or: make test)
# Env:   PORT=<port>  port for the temporary server (default 8182)
#        PHP=<binary> PHP binary to run the server with (default php)
#        EXTRA_SKIP_PAGES="<page> ..."  more pages to skip, for sites that serve these demos

set -u

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
PORT="${PORT:-8182}"
PHP="${PHP:-php}"
BASE="http://127.0.0.1:${PORT}"
LOG="$(mktemp)"
BODY="$(mktemp)"

# Not pages: config, partials and endpoints called by other pages.
EXCLUDE_PATTERNS=(
    '/includes/'
    '\.inc\.php$'
    '^www/env_config\.php$'
    '^www/lrn_config\.php$'
    '^www/config_override'
    '^www/custom_404\.php$'
    '^www/analytics/data/xhr\.php$'                        # covered by xhr_smoke_test.sh
    '^www/analytics/data/sessions/responses-feedback-update\.php$'
    '/endpoint\.php$'                                      # called by pages via XHR
    '^www/analytics/data/(itembank|scoring|sessions)/'      # included by analytics/data/index.php
    '^www/analytics/last-score-by-'                         # included by analytics/teacher-centric-reporting.php
    '^www/usecases/gallery/archive/'                        # archived, not linked from any page
)

# Pages that call external services from PHP.
SKIP_PAGES=(
    'www/assessment/adaptive-report.php'                   # Data API
    'www/partners/alchemie.php'                            # fetches partner config
    'www/partners/desmos.php'                              # fetches partner config
    'www/partners/geogebra.php'                            # fetches partner config
    'www/usecases/gallery/index.php'                       # Data API
    'www/usecases/gallery/report.php'                      # Data API
    'www/usecases/feedback/simple-scoring/feedback_report.php' # Data API
)

if [ -n "${EXTRA_SKIP_PAGES:-}" ]; then
    read -r -a extra_skip <<<"$EXTRA_SKIP_PAGES"
    SKIP_PAGES+=("${extra_skip[@]}")
fi

# PHP's own error output, as shown in a page or written to the server log
PAGE_DIAGNOSTIC='(<b>)?(Warning|Notice|Deprecated|Fatal error|Parse error)(</b>)?: .* on line [0-9]+'
LOG_DIAGNOSTIC='PHP (Warning|Notice|Deprecated|Fatal error|Parse error)'

PASS=0
FAIL=0
SKIP=0

cleanup() {
    [ -n "${SERVER_PID:-}" ] && kill "$SERVER_PID" 2>/dev/null
    rm -f "$LOG" "$BODY"
}
trap cleanup EXIT

if curl -s -o /dev/null -m 2 "${BASE}/"; then
    echo "Port ${PORT} is already in use. Re-run with PORT=<free port>." >&2
    exit 2
fi

# opcache is off so compile-time deprecations are reported on every request, not only the first
"$PHP" -d error_reporting=-1 -d display_errors=1 -d log_errors=1 -d opcache.enable=0 \
    -S "127.0.0.1:${PORT}" -t "${ROOT}/www" >"$LOG" 2>&1 &
SERVER_PID=$!

for _ in $(seq 1 50); do
    curl -s -o /dev/null -m 1 "${BASE}/" && break
    sleep 0.1
done
if ! kill -0 "$SERVER_PID" 2>/dev/null; then
    echo "PHP server failed to start:" >&2
    cat "$LOG" >&2
    exit 2
fi

is_excluded() {
    local page="$1" pattern
    for pattern in "${EXCLUDE_PATTERNS[@]}"; do
        [[ "$page" =~ $pattern ]] && return 0
    done
    return 1
}

is_skipped() {
    local page="$1" skip
    for skip in "${SKIP_PAGES[@]}"; do
        [ "$page" = "$skip" ] && return 0
    done
    return 1
}

# Query strings for pages that are normally opened with parameters by another page
query_for() {
    case "$1" in
        www/analytics/liveprogress/assessment_*.php) echo '?user_id=demo_student' ;;
        www/analytics/liveprogress/report.php)       echo '?user_ids=demo_student_1,demo_student_2,demo_student_3,demo_student_4' ;;
        www/usecases/endtoend/assessment.php|www/usecases/endtoend_customquestion/assessment.php)
                                                     echo '?itemIDs=demo-item-1,demo-item-2' ;;
        www/usecases/feedback/*/grading.php|www/usecases/feedback/*/report.php)
                                                     echo '?items=demo-item-1,demo-item-2&session_id=demo-session&student_id=demo_student&activity_id=demo-activity' ;;
        *) echo '' ;;
    esac
}

check_page() {
    local page="$1" url="${BASE}/${1#www/}$(query_for "$1")"
    local log_lines_before status problems=""
    log_lines_before="$(wc -l <"$LOG")"

    status="$(curl -s -m 30 -o "$BODY" -w '%{http_code}' "$url")"
    sleep 0.05

    case "$status" in
        200|301|302) ;;
        *) problems="HTTP ${status}" ;;
    esac
    local new_log
    new_log="$(tail -n +"$((log_lines_before + 1))" "$LOG" | grep -E "$LOG_DIAGNOSTIC" | head -1)"
    if [ -n "$new_log" ]; then
        problems="${problems:+$problems; }${new_log#*] }"
    elif grep -qE "$PAGE_DIAGNOSTIC" "$BODY"; then
        problems="${problems:+$problems; }$(grep -oE "$PAGE_DIAGNOSTIC" "$BODY" | head -1)"
    fi

    if [ -z "$problems" ]; then
        PASS=$((PASS + 1))
        printf 'PASS  %s\n' "$page"
    else
        FAIL=$((FAIL + 1))
        printf 'FAIL  %s\n      %s\n' "$page" "$problems"
    fi
}

while IFS= read -r page; do
    if is_excluded "$page"; then
        continue
    fi
    if is_skipped "$page"; then
        SKIP=$((SKIP + 1))
        printf 'SKIP  %s\n' "$page"
        continue
    fi
    check_page "$page"
done < <(cd "$ROOT" && find www -type f -name '*.php' -not -path 'www/vendor/*' | sort)

echo
echo "${PASS} passed, ${FAIL} failed, ${SKIP} skipped"
[ "$FAIL" -eq 0 ]
