#!/usr/bin/env bash
set -u
printf '\nArchitecture and OS\n'; uname -m; command -v sw_vers >/dev/null && sw_vers
for cmd in brew php composer mysql git; do
 printf '\n%s\n' "$cmd"; if command -v "$cmd" >/dev/null; then command -v "$cmd"; "$cmd" --version 2>/dev/null | head -n 3; else echo 'NOT FOUND'; fi
done
if command -v php >/dev/null; then printf '\nPHP extensions\n'; php -m; fi
if command -v brew >/dev/null; then printf '\nBrew services\n'; brew services list; fi
if command -v lsof >/dev/null; then printf '\nPorts 3306 and 8080\n'; lsof -nP -iTCP:3306 -sTCP:LISTEN || true; lsof -nP -iTCP:8080 -sTCP:LISTEN || true; fi
