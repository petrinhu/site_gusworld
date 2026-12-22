<?php

declare(strict_types=1);

/**
 * tests/janela-30-quadros.test.php - teste de ESTRUTURA do brinquedo da #8
 * (janela de 30 quadros, D14 + PQ2 + PQ3; brief §4.12). A peça não tem JS,
 * então o teste lê o partial renderizado (pt e en) e o bloco de CSS escopado.
 *
 * Trava: interruptor real (checkbox + label for), legenda presente, zero <script,
 * zero travessão, 30 quadros, steps(30 no escopo, menos movimento com a tira
 * parada, interruptor que tira a animação e apaga os 29 últimos (regra dentro
 * do @media de menos movimento), janela com role region e aria-label localizado
 * sem tabindex, e todo seletor do bloco começando pelo escopo #8.
 *
 * Sobrescrita para a sabotagem numa cópia fora da árvore (variáveis de ambiente):
 *   ED8_JANELA_CSS=/caminho/edicao.css   ED8_JANELA_SRC=/caminho/raiz/src/content/edicao-8
 *
 *   php tests/janela-30-quadros.test.php   -> "ALL GREEN (N asserções)" e exit 0
 */

require __DIR__ . '/apoio/afirmar.php';

const J30_ESCOPO = '.ed8-janela30';
const J30_INICIO = '/* >>> ED8 JANELA 30 (inicio) >>> */';
const J30_FIM = '/* <<< ED8 JANELA 30 (fim) <<< */';

$rotuloJanela = [
    'pt' => 'Janela do brinquedo, 30 imagens',
    'en' => 'Toy window, 30 images',
];

$raiz = dirname(__DIR__);
$cssPath = getenv('ED8_JANELA_CSS') ?: $raiz . '/public_html/assets/css/edicao.css';
$srcDir = getenv('ED8_JANELA_SRC') ?: $raiz . '/src/content/edicao-8';

// ── CSS: só o bloco novo, fatiado entre os marcadores ──
verdadeiro(is_file($cssPath), 'o edicao.css existe: ' . $cssPath);
$cssTudo = is_file($cssPath) ? (string) file_get_contents($cssPath) : '';
$ini = strpos($cssTudo, J30_INICIO);
$fim = strpos($cssTudo, J30_FIM);
verdadeiro($ini !== false && $fim !== false && $fim > $ini, 'o bloco ED8 JANELA 30 tem os marcadores de inicio e fim, em ordem');
$bloco = ($ini !== false && $fim !== false && $fim > $ini)
    ? substr($cssTudo, $ini, $fim + strlen(J30_FIM) - $ini)
    : '';

$semComentario = preg_replace('~/\*.*?\*/~s', '', $bloco) ?? '';

verdadeiro(str_contains($semComentario, 'steps(30'), '(d) o bloco anima com steps(30 (fora de comentário)');
verdadeiro((bool) preg_match('/@media\s*\(\s*prefers-reduced-motion\s*:\s*reduce\s*\)/', $semComentario),
    '(e) o bloco tem @media (prefers-reduced-motion: reduce)');
verdadeiro((bool) preg_match('/' . preg_quote(J30_ESCOPO, '/') . '-chk:checked[^{]*\{[^}]*animation\s*:\s*none/', $semComentario),
    '(f) o estado ligado do interruptor tira a animação (animation: none) sob o escopo');

// menos movimento: o corpo do @media (com um nível de chaves aninhadas) precisa ter uma regra
// cujo seletor tenha :checked e nth-child(n+2) e cujo corpo tenha display:none
$corpoMedia = '';
if (preg_match('/@media\s*\(\s*prefers-reduced-motion\s*:\s*reduce\s*\)\s*\{((?:[^{}]|\{[^{}]*\})*)\}/', $semComentario, $mm)) {
    $corpoMedia = $mm[1];
}
$regraApagaDoisEmDiante = false;
if ($corpoMedia !== '' && preg_match_all('/([^{}]+)\{([^}]*)\}/', $corpoMedia, $regras, PREG_SET_ORDER)) {
    foreach ($regras as $regra) {
        if (str_contains($regra[1], ':checked')
            && preg_match('/nth-child\(\s*n\s*\+\s*2\s*\)/', $regra[1])
            && preg_match('/display\s*:\s*none/', $regra[2])) {
            $regraApagaDoisEmDiante = true;
        }
    }
}
verdadeiro($regraApagaDoisEmDiante,
    'menos movimento (dentro do @media): uma regra com :checked e nth-child(n+2) apaga os quadros 2 a 30 com display:none');
// controles ficam SOBRE O PAPEL: rótulo, legenda e foco usam tinta do papel (L-41: claro sobre papel mede 1,0 a 1,5:1)
verdadeiro((bool) preg_match('/\.ed8-janela30-rotulo\{[^}]*color:\s*var\(--tinta-preta\)/', $semComentario), 'o rótulo do interruptor usa --tinta-preta (sobre o papel)');
verdadeiro((bool) preg_match('/\.ed8-janela30-legenda\{[^}]*color:\s*var\(--tinta-preta\)/', $semComentario), 'a legenda usa --tinta-preta (sobre o papel)');
verdadeiro(substr_count($semComentario, 'outline:2px solid var(--tinta-ciano)') === 2, 'os dois contornos de foco usam --tinta-ciano (contraste sobre o papel)');
verdadeiro(!str_contains($semComentario, '#8affc0') && !str_contains($semComentario, 'var(--gw-ciano)'), 'nenhuma cor clara de janela sobre o papel (#8affc0, gw-ciano)');
verdadeiro(str_contains($semComentario, 'ed8-janela30-andar'),'o keyframes do bloco tem o nome com prefixo ed8-janela30');
eq(1, substr_count($cssTudo, '@keyframes ed8-janela30-andar'), 'o nome do keyframes é único no arquivo inteiro (sem colidir com as edições #5 a #7)');
eq(0, substr_count($bloco, "\u{2014}") + substr_count($bloco, "\u{2013}"), 'zero travessão no bloco de CSS');

// cada seletor do bloco começa pelo escopo; @media e @keyframes e os passos from/to/% não são seletores
$seletoresFora = [];
if (preg_match_all('/([^{}]+)\{/', $semComentario, $casos)) {
    foreach ($casos[1] as $prefixo) {
        $prefixo = trim($prefixo);
        if ($prefixo === '' || $prefixo[0] === '@') {
            continue;
        }
        if (preg_match('/^(from|to|[0-9.]+%)$/', $prefixo)) {
            continue;
        }
        foreach (explode(',', $prefixo) as $sel) {
            $sel = trim($sel);
            if ($sel === '' || !str_starts_with($sel, J30_ESCOPO)) {
                $seletoresFora[] = $sel;
            }
        }
    }
}
eq([], $seletoresFora, 'todo seletor do bloco começa por ' . J30_ESCOPO . ' (nenhuma regra vaza para outras edições)');
verdadeiro(!str_contains($semComentario, '!important'), 'o bloco não usa !important');

// ── Markup: pt e en, renderizado de verdade ──
foreach (['pt', 'en'] as $lang) {
    $arq = $srcDir . '/' . $lang . '/janela-30-quadros.php';
    verdadeiro(is_file($arq), "[{$lang}] o partial do brinquedo existe: {$arq}");
    if (!is_file($arq)) {
        continue;
    }
    ob_start();
    include $arq;
    $html = (string) ob_get_clean();

    verdadeiro(!str_contains(strtolower($html), '<script'), "[{$lang}] zero <script no partial do brinquedo");
    eq(0, substr_count($html, "\u{2014}") + substr_count($html, "\u{2013}"), "[{$lang}] zero travessão no partial");
    verdadeiro(!str_contains($html, 'BRINQUEDO-JANELA-30'), "[{$lang}] o marcador BRINQUEDO-JANELA-30 não está no partial");

    // (a) interruptor real: checkbox com id, e label for com o mesmo id
    $temInput = preg_match('/<input\b[^>]*>/i', $html, $in) === 1;
    verdadeiro($temInput, "[{$lang}] (a) há um <input>");
    $idInterruptor = '';
    if ($temInput) {
        verdadeiro((bool) preg_match('/\btype="checkbox"/', $in[0]), "[{$lang}] (a) o input é type=checkbox");
        if (preg_match('/\bid="([^"]+)"/', $in[0], $m)) {
            $idInterruptor = $m[1];
        }
    }
    verdadeiro($idInterruptor !== '', "[{$lang}] (a) o checkbox tem id");
    verdadeiro($idInterruptor !== '' && str_contains($html, 'for="' . $idInterruptor . '"'),
        "[{$lang}] (a) um <label for> aponta para o id do checkbox");
    // (b) legenda presente, não vazia, ligada ao interruptor
    $legenda = preg_match('/<figcaption\b[^>]*id="([^"]+)"[^>]*>(.*?)<\/figcaption>/s', $html, $fc) ? $fc : null;
    verdadeiro($legenda !== null, "[{$lang}] (b) há um <figcaption> com id");
    $textoLegenda = $legenda !== null ? trim(preg_replace('/\s+/', ' ', strip_tags($legenda[2])) ?? '') : '';
    verdadeiro($textoLegenda !== '', "[{$lang}] (b) a legenda não está vazia");
    verdadeiro($legenda !== null && str_contains($html, 'aria-describedby="' . $legenda[1] . '"'),
        "[{$lang}] a legenda está ligada ao interruptor por aria-describedby");
    verdadeiro(str_contains($html, 'autocomplete="off"'), "[{$lang}] o interruptor tem autocomplete=\"off\"");

    // 30 quadros, do 1 ao 30
    eq(30, substr_count($html, 'ed8-janela30-cel'), "[{$lang}] a tira tem 30 quadros");
    verdadeiro(str_contains($html, '--i:0') && str_contains($html, '--i:29'), "[{$lang}] os quadros vão de --i:0 a --i:29");
    // a janela é uma região nomeada (localizada); sem tabindex, porque CSS não liga foco por preferência de movimento
    $janela = preg_match('/<div\b[^>]*class="ed8-janela30-janela"[^>]*>/', $html, $jm) ? $jm[0] : '';
    verdadeiro($janela !== '', "[{$lang}] a janela existe no markup");
    verdadeiro((bool) preg_match('/\brole="region"/', $janela), "[{$lang}] a janela tem role=\"region\"");
    verdadeiro(str_contains($janela, 'aria-label="' . $rotuloJanela[$lang] . '"'), "[{$lang}] a janela tem o aria-label localizado \"{$rotuloJanela[$lang]}\"");
    verdadeiro(!str_contains($janela, 'tabindex'), "[{$lang}] a janela não tem tabindex (foco só pela rolagem nativa com menos movimento)");
    verdadeiro(!str_contains($html, 'aria-hidden="true"'), "[{$lang}] nada escondido de leitor de tela; os quadros são vazios e a legenda carrega o sentido");
}

terminar();
