<?php

declare(strict_types=1);

/**
 * tests/hq-8-tres-quadros.test.php - teste de ESTRUTURA da HQ da seção 11 da #8
 * (versão A, roteiro docs/content/edicao-8-hq-roteiro.md, aprovada em 22/12/2026).
 * A HQ não tem JS: o teste lê o partial renderizado (pt e en) e confere o comportamento.
 *
 * Trava: três quadros; cada quadro abre com a linha de veredito da #7 ("resultado: tudo
 * certo" / "result: all clear"); cada barra de progresso é um elemento com role="img" e
 * rótulo localizado, com a parte cheia certa (pela metade, completa, vazia); a barra tem
 * doze casas; nenhum dígito nas linhas de tela; uma legenda por quadro; zero <img>,
 * <picture>, <svg> e <script>; zero travessão no código-fonte.
 *
 *   php tests/hq-8-tres-quadros.test.php   -> "ALL GREEN (N asserções)" e exit 0
 */

require __DIR__ . '/apoio/afirmar.php';

$raiz = dirname(__DIR__);
$srcDir = $raiz . '/src/content/edicao-8';

$veredito = [
    'pt' => 'resultado: tudo certo',
    'en' => 'result: all clear',
];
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

foreach (['pt', 'en'] as $lang) {
    $arq = $srcDir . '/' . $lang . '/sec-11.php';
    verdadeiro(is_file($arq), "[{$lang}] o partial da HQ existe: {$arq}");
    if (!is_file($arq)) {
        continue;
    }

    $fonte = (string) file_get_contents($arq);
    eq(0, substr_count($fonte, "\u{2014}") + substr_count($fonte, "\u{2013}"), "[{$lang}] zero travessão no código-fonte do partial");

    ob_start();
    include $arq;
    $html = (string) ob_get_clean();

    // sem imagem, sem figura vetorial, sem script
    verdadeiro(!str_contains(strtolower($html), '<img'), "[{$lang}] zero <img na HQ");
    verdadeiro(!str_contains(strtolower($html), '<picture'), "[{$lang}] zero <picture na HQ");
    verdadeiro(!str_contains(strtolower($html), '<svg'), "[{$lang}] zero <svg na HQ");
    verdadeiro(!str_contains(strtolower($html), '<script'), "[{$lang}] zero <script na HQ");

    $xp = hq8Xpath($html);

    // três quadros e três legendas, uma por quadro
    $quadros = $xp->query("//*[contains(concat(' ', normalize-space(@class), ' '), ' hq-q ')]");
    eq(3, $quadros->length, "[{$lang}] a HQ tem três quadros");
    $legendas = $xp->query("//*[contains(concat(' ', normalize-space(@class), ' '), ' hq-leg ')]");
    eq(3, $legendas->length, "[{$lang}] uma legenda por quadro");

    // cada tela de quadro
    $telas = $xp->query("//*[contains(concat(' ', normalize-space(@class), ' '), ' crt-tela ')]");
    eq(3, $telas->length, "[{$lang}] cada quadro tem uma tela de terminal");

    $rotulosEsperados = [
        1 => [$rotuloMetade[$lang]],
        2 => [$rotuloCompleta[$lang]],
        3 => [$rotuloCompleta[$lang], $rotuloVazia[$lang]],
    ];
    $cheiasEsperadas = [1 => 5, 2 => 10, 3 => 10];
    $vaziasEsperadas = [1 => 5, 2 => 0, 3 => 0];

    foreach ($telas as $i => $tela) {
        $n = $i + 1;
        $linhas = $xp->query('./p', $tela);

        // (1) abre com o veredito da #7 (a ponte)
        verdadeiro($linhas->length > 0 && hq8Texto($linhas->item(0)) === $veredito[$lang],
            "[{$lang}] quadro {$n} abre com a linha de veredito \"{$veredito[$lang]}\"");

        // (2) nenhum dígito nas linhas de tela
        verdadeiro(!preg_match('/\d/', hq8Texto($tela)), "[{$lang}] quadro {$n} sem dígito nas linhas de tela");

        // (3) barras: papel de role="img", rótulo localizado, doze casas, cheias e vazias certas
        $barras = $xp->query(".//*[@role='img']", $tela);
        $rotulos = [];
        foreach ($barras as $barra) {
            $rotulos[] = (string) $barra->getAttribute('aria-label');
            $texto = hq8Texto($barra);
            verdadeiro((bool) preg_match('/^\[#*\.*\]$/', $texto) && strlen($texto) === 12,
                "[{$lang}] quadro {$n}: a barra tem a forma [##########] com doze casas");
        }
        eq($rotulosEsperados[$n], $rotulos, "[{$lang}] quadro {$n}: rótulos das barras de progresso");
        if ($barras->length === 2 && $n === 3) {
            $cheias = hq8Texto($barras->item(0));
            $vazias = hq8Texto($barras->item(1));
            eq(10, substr_count($cheias, '#'), "[{$lang}] quadro 3: a primeira barra está completa");
            eq(0, substr_count($vazias, '#'), "[{$lang}] quadro 3: a segunda barra está vazia");
        } elseif ($barras->length === 1) {
            $unica = hq8Texto($barras->item(0));
            eq($cheiasEsperadas[$n], substr_count($unica, '#'), "[{$lang}] quadro {$n}: a barra tem o número certo de casas cheias");
            eq($vaziasEsperadas[$n], substr_count($unica, '.'), "[{$lang}] quadro {$n}: a barra tem o número certo de casas vazias");
        }
    }
}

terminar();
