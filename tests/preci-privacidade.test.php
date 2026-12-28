<?php

declare(strict_types=1);

/**
 * tests/preci-privacidade.test.php - the privacy gate that runs before every push
 * (.githooks/pre-push and scripts/preci.sh) and the name check of scripts/deploy.sh,
 * in throwaway repositories. Nothing is deployed. The name on the list is invented: the real list never leaves its machine and is never read here.
 *   php tests/preci-privacidade.test.php
 */

require __DIR__ . '/apoio/afirmar.php';

const RAIZ = __DIR__ . '/..';
const NOME = 'Zebulino';

putenv('HYGIENE_BLOCKLIST'); // only in this process: the gate has to find the list by itself

/** @return array{int, string} exit code and output */
function sh(string $cmd): array
{
    $saida = [];
    exec('GIT_CONFIG_GLOBAL=/dev/null GIT_CONFIG_SYSTEM=/dev/null ' . $cmd . ' 2>&1', $saida, $rc);
    return [$rc, implode("\n", $saida)];
}

/** Repository with the real gate, one versioned page and the given list (null: no list). */
function repo_com_gate(string $dir, ?string $lista, string $pagina): void
{
    mkdir($dir . '/.githooks', 0700, true);
    mkdir($dir . '/scripts');
    foreach (['.githooks/pre-push', 'scripts/preci.sh', 'scripts/lib-hygiene.sh'] as $f) {
        copy(RAIZ . '/' . $f, $dir . '/' . $f);
        chmod($dir . '/' . $f, 0755);
    }
    // stand-in for the suite: leaves a mark if the gate still calls it
    file_put_contents($dir . '/scripts/testes.sh', "#!/bin/sh\ntouch \"\$(dirname \"\$0\")/../suite-ran\"\n");
    chmod($dir . '/scripts/testes.sh', 0755);
    file_put_contents($dir . '/.gitignore', "scripts/.name-blocklist\nsuite-ran\n");
    file_put_contents($dir . '/pagina.txt', $pagina);
    if ($lista !== null) {
        file_put_contents($dir . '/scripts/.name-blocklist', $lista);
    }
    $d = escapeshellarg($dir);
    sh("git init -q -b main {$d}");
    sh("git -C {$d} add -A");
    [$rc, $out] = sh("git -C {$d} -c user.name=t -c user.email=t@t commit -q -m inicial");
    eq(0, $rc, 'toy repository committed: ' . $out);
}

/** @return array{int, string} */
function rodar_gancho(string $dir): array
{
    return sh('cd ' . escapeshellarg($dir) . ' && ./.githooks/pre-push');
}

$base = sys_get_temp_dir() . '/preci-priv-' . bin2hex(random_bytes(4));
mkdir($base, 0700);
register_shutdown_function(static fn() => sh('rm -rf ' . escapeshellarg($base)));
$lista = "# comment\n" . NOME . "\n";

// 1. clean content passes, without running the test suite
repo_com_gate($base . '/limpo', $lista, "nothing to see\n");
[$rc, $out] = rodar_gancho($base . '/limpo');
eq(0, $rc, 'clean repository passes: ' . $out);
verdadeiro(!file_exists($base . '/limpo/suite-ran'), 'the gate does not run the test suite');

// 2. a list that is missing, empty or broken cannot prove anything: it blocks
foreach (['missing' => null, 'empty' => "# only a comment\n", 'broken' => NOME . "(\n"] as $caso => $conteudo) {
    repo_com_gate("{$base}/lista-{$caso}", $conteudo, "nothing to see\n");
    [$rc] = rodar_gancho("{$base}/lista-{$caso}");
    eq(1, $rc, "list {$caso}: push blocked");
}

// 3. the name blocks, alone or beside an ordinary word, and never shows up in the output
foreach (['sozinho' => NOME, 'com-palavra-comum' => 'a diagonal of ' . strtoupper(NOME)] as $caso => $linha) {
    repo_com_gate("{$base}/nome-{$caso}", $lista, $linha . "\n");
    [$rc, $out] = rodar_gancho("{$base}/nome-{$caso}");
    eq(1, $rc, "name {$caso}: push blocked");
    verdadeiro(str_contains($out, 'pagina.txt'), "name {$caso}: says which file");
    verdadeiro(stripos($out, NOME) === false, "name {$caso}: the output does not carry the name");
}

// 4. a secret blocks, and its value never shows up in the output
$valor = 'abc' . '123' . 'xyz';
repo_com_gate($base . '/segredo', $lista, 'pass' . 'word = ' . $valor . "\n");
[$rc, $out] = rodar_gancho($base . '/segredo');
eq(1, $rc, 'secret: push blocked');
verdadeiro(str_contains($out, 'pagina.txt'), 'secret: says which file');
verdadeiro(!str_contains($out, $valor), 'secret: the output does not carry the value');

// 5. a linked worktree has no list of its own: it uses the one in the main tree
$principal = $base . '/principal';
repo_com_gate($principal, $lista, "nothing to see\n");
[$rc, $out] = sh('git -C ' . escapeshellarg($principal) . ' worktree add -q -b outro ' . escapeshellarg($base . '/ligada'));
eq(0, $rc, 'linked worktree created: ' . $out);
[$rc, $out] = rodar_gancho($base . '/ligada');
eq(0, $rc, 'clean linked worktree passes: ' . $out);
file_put_contents($base . '/ligada/pagina.txt', NOME . "\n");
[$rc] = rodar_gancho($base . '/ligada');
eq(1, $rc, 'name in the linked worktree: push blocked');

// 6. the name check of deploy.sh. Only that block runs, cut from the script: never the deploy itself.
preg_match('/^# --- 2\. higiene.*?(?=^# --- 3\.)/ms', (string) file_get_contents(RAIZ . '/scripts/deploy.sh'), $m);
$bloco = $m[0] ?? '';
verdadeiro(str_contains($bloco, 'hygiene_name_ere'), 'deploy: the name check was found in the script');
verdadeiro(preg_match('/\b(rsync|ssh|curl)\b/', $bloco) === 0, 'deploy: the block that runs here reaches no server');
foreach ([
    'clean' => [$lista, 'a diagonal line', 0],
    'name-alone' => [$lista, NOME, 1],
    'name-beside-ordinary-word' => [$lista, 'a diagonal of ' . NOME, 1],
    'broken-list' => [NOME . "(\n", 'nothing to see', 1],
    'missing-list' => [null, 'nothing to see', 1],
] as $caso => [$conteudo, $linha, $esperado]) {
    $dir = "{$base}/deploy-{$caso}";
    repo_com_gate($dir, $conteudo, "nothing to see\n");
    foreach (['public_html', 'src', 'data'] as $pasta) {
        mkdir("{$dir}/{$pasta}");
    }
    file_put_contents($dir . '/src/pagina.php', $linha . "\n");
    file_put_contents($dir . '/bloco.sh', "set -euo pipefail\nROOT=\"\$PWD\"\ndie(){ echo \"\$*\" >&2; exit 1; }\n" . $bloco);
    [$rc, $out] = sh('cd ' . escapeshellarg($dir) . ' && bash bloco.sh');
    eq($esperado, $rc, "deploy {$caso}: exit code");
    verdadeiro(stripos($out, NOME) === false, "deploy {$caso}: the output does not carry the name");
}

terminar();
