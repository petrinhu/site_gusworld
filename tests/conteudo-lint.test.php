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

$raiz = dirname(__DIR__) . '/src/content';
$binario = PHP_BINARY;

$falhas = [];
$n = 0;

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

foreach ($arquivos as $arquivo) {
    $n++;
    $saida = [];
    $rc = 0;
    exec(escapeshellarg($binario) . ' -l ' . escapeshellarg($arquivo) . ' 2>&1', $saida, $rc);
    if ($rc !== 0) {
        $falhas[] = $arquivo;
        fwrite(STDERR, "  FAIL: não faz parse: {$arquivo}\n");
        fwrite(STDERR, '        ' . implode("\n        ", $saida) . "\n");
    }
}

if ($falhas !== []) {
    $total = count($falhas);
    fwrite(STDERR, "\n{$total} de {$n} arquivos de src/content NÃO fazem parse.\n");
    exit(1);
}
fwrite(STDOUT, "ALL GREEN ({$n} asserções)\n");
exit(0);
