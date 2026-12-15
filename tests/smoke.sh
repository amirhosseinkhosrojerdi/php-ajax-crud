#!/usr/bin/env bash
# End-to-end check against the running stack: docker compose up -d --wait && tests/smoke.sh
set -euo pipefail

BASE="${BASE_URL:-http://localhost:8080}"
JAR="$(mktemp)"
trap 'rm -f "$JAR"' EXIT

fail() { echo "FAIL: $*" >&2; exit 1; }
status() { curl -s -o /dev/null -w '%{http_code}' -b "$JAR" "$@"; }

# the page sets the session cookie and contains the CSRF token
TOKEN=$(curl -s -c "$JAR" "$BASE/" | sed -n 's/.*name="csrf-token" content="\([0-9a-f]*\)".*/\1/p')
[ -n "$TOKEN" ] || fail "no CSRF token on the page"

list() { curl -s -b "$JAR" -H 'Content-Type: application/json' -d "$1" "$BASE/api/users/list.php"; }

list '{"draw":1,"start":0,"length":5}' | grep -q '"recordsTotal":12' || fail "list: expected 12 seeded users"
list '{"draw":1,"start":0,"length":5}' | grep -q '"draw":1' || fail "list: draw not echoed"
list '{"draw":2,"start":0,"length":5,"search":{"value":"karimi"}}' | grep -q '"recordsFiltered":1' || fail "search"
list '{"draw":3,"start":0,"length":1,"order":[{"column":4,"dir":"desc"}]}' | grep -q '"age":52' || fail "order by age"
list '{"order":[{"column":"1; DROP TABLE users","dir":"asc"}]}' | grep -q '"recordsTotal":12' || fail "order whitelist"

[ "$(status -F firstname=A -F lastname=B -F email=a@example.com -F age=20 "$BASE/api/users/save.php")" = 403 ] \
    || fail "save without CSRF token should be 403"

save() { curl -s -b "$JAR" -H "X-CSRF-Token: $TOKEN" "$@" "$BASE/api/users/save.php"; }

save -F firstname=Test -F lastname=User -F email=test@example.com -F age=20 | grep -q '"User added."' || fail "create"
save -F firstname=Test -F lastname=User -F email=bad -F age=20 | grep -q '"email"' || fail "e-mail validation"
save -F firstname=Dup -F lastname=User -F email=sara@example.com -F age=20 | grep -q 'already registered' || fail "duplicate e-mail"

printf '<?php echo 1;' > /tmp/evil.jpg
save -F firstname=X -F lastname=Y -F email=x@example.com -F age=20 -F image=@/tmp/evil.jpg | grep -q 'Only JPEG' \
    || fail "fake image accepted"
rm -f /tmp/evil.jpg

ID=$(list '{"search":{"value":"test@example.com"}}' | sed -n 's/.*"id":\([0-9]*\).*/\1/p')
curl -s -b "$JAR" "$BASE/api/users/show.php?id=$ID" | grep -q '"email":"test@example.com"' || fail "show"
[ "$(status "$BASE/api/users/show.php?id=99999")" = 404 ] || fail "missing user should be 404"

save -F id="$ID" -F firstname=Edited -F lastname=User -F email=test@example.com -F age=21 | grep -q 'User updated' || fail "update"

curl -s -b "$JAR" -H "X-CSRF-Token: $TOKEN" -H 'Content-Type: application/json' -d "{\"id\":$ID}" \
    "$BASE/api/users/delete.php" | grep -q 'User deleted' || fail "delete"
[ "$(status -X GET "$BASE/api/users/delete.php")" = 405 ] || fail "GET on delete should be 405"

echo "smoke tests passed"
