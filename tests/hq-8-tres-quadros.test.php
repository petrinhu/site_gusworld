<?php

declare(strict_types=1);

/**
 * tests/hq-8-tres-quadros.test.php - teste de ESTRUTURA da HQ da seção 11 da #8
 * (versão A, roteiro docs/content/edicao-8-hq-roteiro.md, aprovada em 22/12/2026).
 * A HQ não tem JS: o teste lê o partial renderizado (pt e en) e confere o comportamento.
 *
 * Trava, por quadro e nas duas línguas: as linhas de tela exatas (sem o cursor), na ordem;
 * a legenda do próprio quadro, exata; o veredito e a linha "pronto"/"done" em .pr e nenhuma
 * outra linha; cada barra de progresso com role="img", rótulo localizado, doze casas, e o
 * .dim só na parte vazia; o número do quadro em .hq-n com aria-hidden; zero <img>,
 * <picture>, <svg> e <script> na HQ; zero travessão no HTML renderizado.
 *
 * ED8_HQ_SRC aponta para outra pasta com pt/sec-11.php e en/sec-11.php (só o teste de
 * mutação usa; sem a variável, lê src/content/edicao-8).
 *
 *   php tests/hq-8-tres-quadros.test.php   -> "ALL GREEN (N asserções)" e exit 0
 */

require __DIR__ . '/apoio/afirmar.php';

$raiz = dirname(__DIR__);
$srcDir = getenv('ED8_HQ_SRC') ?: $raiz . '/src/content/edicao-8';

$rotuloMetade = [
    'pt' => 'barra de progresso pela metade',
    'en' => 'progress bar halfway',
];
$rotuloCompleta = [
    'pt' => 'barra de progresso completa',
    'en' => 'progress bar complete',
];
$rotuloVazia = [
    'pt' => 'barra de progresso vazia',
    'en' => 'progress bar empty',
];

// Versão A do roteiro, linha a linha de tela (sem o cursor), por quadro.
$linhasEsperadas = [
    'pt' => [
        1 => ['resultado: tudo certo', 'instalando...', '[#####.....]'],
        2 => ['resultado: tudo certo', 'instalando...', '[##########]', 'pronto'],
        3 => ['resultado: tudo certo', 'instalando...', '[##########]', 'pronto', 'finalizando...', '[..........]'],
    ],
    'en' => [
        1 => ['result: all clear', 'installing...', '[#####.....]'],
        2 => ['result: all clear', 'installing...', '[##########]', 'done'],
        3 => ['result: all clear', 'installing...', '[##########]', 'done', 'finishing...', '[..........]'],
    ],
];
// Legenda de cada quadro, fora da tela.
$legendasEsperadas = [
    'pt' => [1 => 'instalando.', 2 => 'pronto.', 3 => 'pronto.'],
    'en' => [1 => 'installing.', 2 => 'done.', 3 => 'done.'],
];
// Linhas em .pr: o veredito e, nos quadros 2 e 3, o "pronto"/"done".
$prEsperados = [
    'pt' => [
        1 => ['resultado: tudo certo'],
        2 => ['resultado: tudo certo', 'pronto'],
        3 => ['resultado: tudo certo', 'pronto'],
    ],
    'en' => [
        1 => ['result: all clear'],
        2 => ['result: all clear', 'done'],
        3 => ['result: all clear', 'done'],
    ],
];
// Texto de cada barra, na ordem em que aparecem no quadro.
$barrasEsperadas = [
    1 => ['[#####.....]'],
    2 => ['[##########]'],
    3 => ['[##########]', '[..........]'],
];
// Texto de .dim de cada barra, na ordem: só a parte vazia pode estar apagada.
$dimEsperado = [
    1 => ['.....'],
    2 => [''],
    3 => ['', '..........'],
];
// Rótulo (aria-label) de cada barra, na ordem, por língua.
$rotulosEsperados = [
    'pt' => [
        1 => [$rotuloMetade['pt']],
        2 => [$rotuloCompleta['pt']],
        3 => [$rotuloCompleta['pt'], $rotuloVazia['pt']],
    ],
    'en' => [
        1 => [$rotuloMetade['en']],
        2 => [$rotuloCompleta['en']],
        3 => [$rotuloCompleta['en'], $rotuloVazia['en']],
    ],
];

/** Predicado XPath: o elemento tem a classe CSS $nome como token. */
function hq8Classe(string $nome): string
{
    return "contains(concat(' ', normalize-space(@class), ' '), ' {$nome} ')";
}

/** Lê o partial e devolve o XPath do HTML renderizado. */
function hq8Xpath(string $html): DOMXPath
{
    $doc = new DOMDocument();
    libxml_use_internal_errors(true);
    $doc->loadHTML('<?xml encoding="utf-8" ?><div>' . $html . '</div>', LIBXML_NOERROR | LIBXML_NOWARNING);
    libxml_clear_errors();
    return new DOMXPath($doc);
}

/** Texto normalizado de um nó (espaços colapsados, nas pontas aparados). */
function hq8Texto(DOMNode $no): string
{
    return trim((string) preg_replace('/\s+/', ' ', $no->textContent));
}

/** Texto de um nó deixando de fora os descendentes com .dim. */
function hq8TextoForaDim(DOMNode $no): string
{
    $fora = '';
    foreach ($no->childNodes as $filho) {
        if ($filho instanceof DOMElement && str_contains(' ' . $filho->getAttribute('class') . ' ', ' dim ')) {
            continue;
        }
        $fora .= $filho instanceof DOMElement ? hq8TextoForaDim($filho) : (string) $filho->textContent;
    }
    return $fora;
}

foreach (['pt', 'en'] as $lang) {
    $arq = $srcDir . '/' . $lang . '/sec-11.php';
    verdadeiro(is_file($arq), "[{$lang}] o partial da HQ existe: {$arq}");
    if (!is_file($arq)) {
        continue;
    }

    ob_start();
    include $arq;
    $html = (string) ob_get_clean();

    eq(0, substr_count($html, "\u{2014}") + substr_count($html, "\u{2013}"), "[{$lang}] zero travessão no HTML renderizado");

    // sem imagem, sem figura vetorial, sem script
    verdadeiro(!str_contains(strtolower($html), '<img'), "[{$lang}] zero <img na HQ");
    verdadeiro(!str_contains(strtolower($html), '<picture'), "[{$lang}] zero <picture na HQ");
    verdadeiro(!str_contains(strtolower($html), '<svg'), "[{$lang}] zero <svg na HQ");
    verdadeiro(!str_contains(strtolower($html), '<script'), "[{$lang}] zero <script na HQ");

    $xp = hq8Xpath($html);

    // três quadros, cada um numa coluna com a sua legenda
    eq(3, $xp->query('//*[' . hq8Classe('hq-q') . ']')->length, "[{$lang}] a HQ tem três quadros");
    $colunas = $xp->query('//*[' . hq8Classe('hq-q-col') . ']');
    eq(3, $colunas->length, "[{$lang}] a HQ tem três colunas de quadro");

    foreach ($colunas as $i => $coluna) {
        $n = $i + 1;

        // a legenda é filha direta da coluna, fora do quadro
        $legendas = $xp->query('./p[' . hq8Classe('hq-leg') . ']', $coluna);
        eq(1, $legendas->length, "[{$lang}] quadro {$n}: uma legenda");
        if ($legendas->length === 1) {
            eq($legendasEsperadas[$lang][$n], hq8Texto($legendas->item(0)), "[{$lang}] quadro {$n}: texto da legenda");
        }

        // número do quadro, escondido do leitor de tela
        $numeros = $xp->query('.//*[' . hq8Classe('hq-n') . ']', $coluna);
        eq(1, $numeros->length, "[{$lang}] quadro {$n}: um número de quadro");
        if ($numeros->length === 1) {
            eq('true', $numeros->item(0)->getAttribute('aria-hidden'), "[{$lang}] quadro {$n}: número com aria-hidden");
            eq((string) $n, hq8Texto($numeros->item(0)), "[{$lang}] quadro {$n}: texto do número");
        }

        $telas = $xp->query('.//*[' . hq8Classe('crt-tela') . ']', $coluna);
        eq(1, $telas->length, "[{$lang}] quadro {$n}: uma tela de terminal");
        if ($telas->length !== 1) {
            continue;
        }
        $tela = $telas->item(0);

        // linhas de tela: as <p> sem o cursor, na ordem; o cursor fecha a tela
        $paragrafos = $xp->query('./p', $tela);
        $ultimo = $paragrafos->item($paragrafos->length - 1);
        verdadeiro($ultimo !== null && $xp->query(".//*[" . hq8Classe('crt-cur') . "][@aria-hidden='true']", $ultimo)->length === 1,
            "[{$lang}] quadro {$n}: o cursor é a última linha, com aria-hidden");
        $linhas = [];
        foreach ($paragrafos as $p) {
            if ($xp->query('.//*[' . hq8Classe('crt-cur') . ']', $p)->length === 0) {
                $linhas[] = hq8Texto($p);
            }
        }
        eq($linhasEsperadas[$lang][$n], $linhas, "[{$lang}] quadro {$n}: linhas de tela, na ordem, sem o cursor");

        // .pr só no veredito e no "pronto"/"done"
        $prs = [];
        foreach ($xp->query('.//*[' . hq8Classe('pr') . ']', $tela) as $destaque) {
            $prs[] = hq8Texto($destaque);
        }
        eq($prEsperados[$lang][$n], $prs, "[{$lang}] quadro {$n}: linhas em .pr");

        // barras: role="img", rótulo, forma, texto exato, .dim só na parte vazia
        $barras = $xp->query(".//*[@role='img']", $tela);
        $rotulos = [];
        $textos = [];
        foreach ($barras as $j => $barra) {
            $rotulos[] = (string) $barra->getAttribute('aria-label');
            $texto = hq8Texto($barra);
            $textos[] = $texto;
            verdadeiro((bool) preg_match('/^\[#*\.*\]$/', $texto) && strlen($texto) === 12,
                "[{$lang}] quadro {$n}: a barra tem a forma [##########] com doze casas");

            $apagado = '';
            foreach ($xp->query('.//*[' . hq8Classe('dim') . ']', $barra) as $trecho) {
                $apagado .= (string) $trecho->textContent;
            }
            eq($dimEsperado[$n][$j] ?? null, $apagado, "[{$lang}] quadro {$n}: barra " . ($j + 1) . " tem .dim só na parte vazia");
            verdadeiro(!str_contains(hq8TextoForaDim($barra), '.'),
                "[{$lang}] quadro {$n}: barra " . ($j + 1) . " sem ponto fora do .dim");
        }
        eq($rotulosEsperados[$lang][$n], $rotulos, "[{$lang}] quadro {$n}: rótulos das barras de progresso");
        eq($barrasEsperadas[$n], $textos, "[{$lang}] quadro {$n}: texto exato das barras");
    }
}

terminar();
