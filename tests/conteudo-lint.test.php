<?php

declare(strict_types=1);

/**
 * tests/conteudo-lint.test.php - todo arquivo PHP de src/content/ tem que
 * fazer parse. ZERO dependência (asserções na unha, igual ao
 * conteudo-secao.test.php). Fica FORA de public_html/.
 *   php tests/conteudo-lint.test.php   → "ALL GREEN" e exit 0, ou exit 1 listando os arquivos que não parseiam.
 *
 * ★ Por que testar isto? Uma seção de conteúdo é lida por include: um
 * comentário de cabeçalho sem fechamento faz o PHP dar "Unterminated comment"
 * e a página da edição para na seção anterior, sem erro visível para o leitor
 * (#8 sumiu da seção 7 à 19 e a suíte ficou verde, porque nenhum teste lia o
 * conteúdo). O `php -l` pega o erro de sintaxe antes de a página existir.
 */

/**
 * Files that PHP did not confirm as valid, in a single call (one call per file took half of the
 * suite's time). Each file has to be named in the output: a PHP older than 8.3 reads only the first
 * one, and would leave the others unproven instead of passing them.
 *
 * @param list<string> $arquivos
 * @return array{list<string>, list<string>} files not confirmed and what PHP said about them
 */
function lint_reprovados(array $arquivos): array
{
    $saida = [];
    exec(escapeshellarg(PHP_BINARY) . ' -l ' . implode(' ', array_map(escapeshellarg(...), $arquivos)) . ' 2>&1', $saida);
    $validos = array_map(static fn(string $f): string => 'No syntax errors detected in ' . $f, $arquivos);
    return [
        array_values(array_filter($arquivos, static fn(string $f): bool => !in_array('No syntax errors detected in ' . $f, $saida, true))),
        array_values(array_filter(array_diff($saida, $validos), static fn(string $l): bool => trim($l) !== '')),
    ];
}

/** The lint has to name a broken file wherever it is in the list. */
function lint_enxerga_arquivo_quebrado(): bool
{
    $base = sys_get_temp_dir() . '/lint-' . bin2hex(random_bytes(4));
    mkdir($base, 0700);
    [$a, $quebrado, $z] = ["{$base}/a.php", "{$base}/m.php", "{$base}/z.php"];
    file_put_contents($a, "<?php\n");
    file_put_contents($quebrado, "<?php /* unclosed\n");
    file_put_contents($z, "<?php\n");
    $ok = true;
    foreach ([[$quebrado, $a, $z], [$a, $quebrado, $z], [$a, $z, $quebrado]] as $ordem) {
        $ok = $ok && lint_reprovados($ordem)[0] === [$quebrado];
    }
    array_map(unlink(...), [$a, $quebrado, $z]);
    rmdir($base);
    return $ok;
}

$raiz = dirname(__DIR__) . '/src/content';
$arquivos = [];
$iterador = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($raiz, FilesystemIterator::SKIP_DOTS));
foreach ($iterador as $info) {
    if ($info->isFile() && str_ends_with($info->getFilename(), '.php')) {
        $arquivos[] = $info->getPathname();
    }
}
sort($arquivos);

if ($arquivos === []) {
    fwrite(STDERR, "  FAIL: nenhum .php encontrado em src/content (varredura vazia)\n");
    exit(1);
}
if (!lint_enxerga_arquivo_quebrado()) {
    fwrite(STDERR, "  FAIL: the lint does not name a broken file among valid ones\n");
    exit(1);
}

$n = count($arquivos);
[$falhas, $mensagens] = lint_reprovados($arquivos);
if ($falhas !== []) {
    fwrite(STDERR, '  FAIL: não faz parse: ' . implode("\n  FAIL: não faz parse: ", $falhas) . "\n");
    fwrite(STDERR, '        ' . implode("\n        ", $mensagens) . "\n");
    fwrite(STDERR, "\n" . count($falhas) . " de {$n} arquivos de src/content NÃO fazem parse.\n");
    exit(1);
}
fwrite(STDOUT, "ALL GREEN ({$n} asserções)\n");
exit(0);
