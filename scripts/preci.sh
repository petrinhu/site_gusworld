#!/usr/bin/env bash
# scripts/preci.sh - privacy gate that runs before every `git push`.
#
# To turn it on: scripts/instalar-gancho.sh (writes a one-line .git/hooks/pre-push
# that calls .githooks/pre-push, which calls this script). Do NOT use
# `git config core.hooksPath .githooks`: it overrides the global core.hooksPath and
# turns the global hooks off in this repository.
#
# The tests do NOT run here: the CI runs them (.github/workflows/ci.yml). The minor's
# name can only be checked on this machine, because the list never leaves it.
#
#   1. versioned secret
#   2. minor's name
#
# Reads the tracked files of the tree, not the history. Shows only the file name,
# never the line. A scan that cannot be done BLOCKS the push.

set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT"
source "$ROOT/scripts/lib-hygiene.sh"

die(){ printf 'HIGIENE: %s Push abortado.\n' "$*" >&2; exit 1; }

# Blocks the push when a tracked file matches the pattern, or when the search itself fails.
barrar() { # subject pattern [git grep option...]
  local assunto="$1" padrao="$2" arquivos rc=0
  shift 2
  arquivos="$(git grep -IlE "$@" -e "$padrao" -- . 2>/dev/null)" || rc=$?
  case $rc in
    0) printf '%s\n' "$arquivos" | sed 's/^/    /' >&2; die "$assunto no(s) arquivo(s) acima." ;;
    1) ;; # nothing found
    *) die "a busca de $assunto falhou (git grep saiu $rc)." ;;
  esac
}

echo "[1/2] segredo..."
barrar 'possivel segredo' 'sk-[A-Za-z0-9]{10,}|api[_-]?key\s*[:=]|BEGIN (RSA |EC |OPENSSH )?PRIVATE KEY|token\s*=|senha\s*=|password\s*=|AKIA[0-9A-Z]{16}'

echo "[2/2] nome de menor..."
ERE="$(hygiene_name_ere)" || die "scripts/.name-blocklist ausente ou vazia, nao da para conferir o nome (peca a lista ao lider)."
barrar 'nome de menor' "$ERE" -i

echo "ALL GREEN"
