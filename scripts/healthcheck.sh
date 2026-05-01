#!/bin/sh
set -eu

base_url="${DEMO_BASE_URL:-http://localhost}"

echo "Checking ${base_url}"

curl -fsS "${base_url}/" >/dev/null
curl -fsS "${base_url}/assets/app.js" >/dev/null
curl -fsS "${base_url}/api/live.php" >/dev/null

echo "Health check passed"
