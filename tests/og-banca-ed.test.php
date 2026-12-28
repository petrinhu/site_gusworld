<?php

declare(strict_types=1);

/**
 * tests/og-banca-ed.test.php - o CARD SOCIAL DA BANCA por `?ed=N`
 * (og_card_banca() + a fiação real no template da home). ZERO dependência
 * (asserções na unha, igual aos outros .test.php). Fica FORA de public_html/.
 *   php tests/og-banca-ed.test.php   → "ALL GREEN" e exit 0, ou exit 1 no 1o erro.
 *
 * ★ Por que testar isto? Porque o erro aqui é INVISÍVEL e IRREVERSÍVEL: o X
 * guarda um card por ENDEREÇO e reescreve o preview dos posts já publicados.
 * Se a resolução do `?ed=` quebrar, nada na tela muda - só o histórico inteiro
 * do canal passa a mostrar o card errado, num post que não dá pra editar. E o
 * parâmetro vem da URL: é superfície de entrada não confiável, então o teste
 * cobre também o lixo (letra, traversal, tag, array) e prova que nada disso
 * chega ao HTML.
 *
 * Duas camadas:
 *   1. o núcleo PURO og_card_banca() - a regra de resolução, isolada;
 *   2. a fiação REAL - renderiza a banca inteira (o mesmo caminho do front
 *      controller) e lê a <meta property="og:image"> que saiu, mais o
 *      canonical e o corpo da página.
 */

require_once __DIR__ . '/../src/lib/render-banca.php';
require_once __DIR__ . '/apoio/acervo.php';

$falhas = 0;
$n = 0;

function eq($esperado, $obtido, string $msg): void
{
    global $falhas, $n;
    $n++;
    if ($esperado === $obtido) {
        return;
    }
    $falhas++;
    fwrite(STDERR, "  FAIL: {$msg}\n");
    fwrite(STDERR, "        esperado: " . json_encode($esperado) . "\n");
    fwrite(STDERR, "        obtido:   " . json_encode($obtido) . "\n");
}

// ═══ 1. O NÚCLEO PURO ════════════════════════════════════════════════════════
// Capas de teste no formato que render_banca() monta: só PUBLICADAS, mais nova
// primeiro. A #9 tem card próprio, a #8 não (mesmo desenho do dado real).
$capas = [
    ['numero' => 9, 'og_image' => '/assets/og-edicao-9.jpg'],
    ['numero' => 8, 'og_image' => null],
];

eq('/assets/og-edicao-9.jpg', og_card_banca($capas, null), 'sem parâmetro → o card da mais nova (a vitrine viva)');
eq('/assets/og-edicao-9.jpg', og_card_banca($capas, '9'), '?ed=9 → o card da própria #9');
eq(null, og_card_banca($capas, '8'), '?ed=8 (publicada, sem card próprio) → default fixo, NÃO o card da mais nova');
eq(null, og_card_banca($capas, '99'), '?ed=99 (não existe) → default fixo');
eq(null, og_card_banca($capas, 'abc'), '?ed=abc → default (não é dígito)');
eq(null, og_card_banca($capas, '../etc/passwd'), '?ed=../etc/passwd → default (traversal não casa com nada)');
eq(null, og_card_banca($capas, '<script>'), '?ed=<script> → default (tag não casa com nada)');
eq(null, og_card_banca($capas, ''), '?ed= (vazio) → default');
eq(null, og_card_banca($capas, ['9']), '?ed[]=9 (array) → default (só string de dígitos casa)');
eq(null, og_card_banca($capas, '-9'), '?ed=-9 → default (sinal não é dígito)');
eq(null, og_card_banca($capas, '9.0'), '?ed=9.0 → default (ponto não é dígito)');
eq(null, og_card_banca($capas, ' 9'), '?ed= 9 (espaço) → default (não normaliza, não adivinha)');

// o caminho do card sai SEMPRE do dado, nunca da URL: um `og_image` envenenado
// no lado da URL não teria como entrar - a única coisa que a URL faz é casar nº.
eq(null, og_card_banca([], '9'), 'banca vazia + ?ed=9 → default (nada a casar)');
eq(null, og_card_banca([], null), 'banca vazia sem parâmetro → default (nunca erro)');

// a mais nova sem card próprio: o link nu cai no default do head.php
eq(null, og_card_banca([['numero' => 8, 'og_image' => null]], null), 'mais nova sem card próprio → default do head.php');

// ═══ 2. A FIAÇÃO REAL (a banca renderizada de ponta a ponta) ═════════════════
/**
 * Renderiza a home num idioma com o `?ed=` dado (null = sem parâmetro).
 * O 3º parâmetro é o seam de teste do render_banca() (null = o dado real): quem
 * depende de qual é a mais nova ou de um rascunho usa o acervo inventado.
 */
function render_com_ed(?string $ed, string $idioma = 'pt', ?array $edicoes = null): string
{
    if ($ed === null) {
        unset($_GET['ed']);
    } else {
        $_GET['ed'] = $ed;
    }
    ob_start();
    render_banca($idioma, $edicoes);
    $html = (string) ob_get_clean();
    unset($_GET['ed']);

    return $html;
}

/** O valor da <meta property="og:image"> que saiu no HTML. */
function og_do_html(string $html): string
{
    return preg_match('~<meta property="og:image" content="([^"]*)"~', $html, $m) === 1 ? $m[1] : '(ausente)';
}

/** O href do <link rel="canonical">. */
function canonical_do_html(string $html): string
{
    return preg_match('~<link rel="canonical" href="([^"]*)"~', $html, $m) === 1 ? $m[1] : '(ausente)';
}

/** O <body> inteiro: é ele que tem que ser IDÊNTICO com e sem o parâmetro. */
function corpo_do_html(string $html): string
{
    $i = strpos($html, '<body');

    return $i === false ? '' : substr($html, $i);
}

$base    = SITE_BASE_URL;
$sem     = render_com_ed(null);
$com_2   = render_com_ed('2');
$com_1   = render_com_ed('1');
$com_3   = render_com_ed('3');
$com_99  = render_com_ed('99');
$com_abc = render_com_ed('abc');
$com_tra = render_com_ed('../etc/passwd');
$com_tag = render_com_ed('<script>alert(1)</script>');

// Os permalinks (?ed=1, 2, 3) e o lixo de URL usam o dado real: os posts já
// publicados apontam para eles, e uma edição nova não os muda. O que depende de
// qual é a mais nova, de um rascunho ou de uma edição sem card usa o acervo
// inventado: três publicadas, a #903 na frente, e o rascunho #904.
$acervo = acervo_inventado();
$inv_pt = render_com_ed(null, 'pt', $acervo);
eq($base . '/assets/og-edicao-3.jpg', og_do_html($inv_pt), 'sem parâmetro → o card da mais nova (#903): a porta da frente mostra o que acabou de sair');
eq($base . '/assets/og-edicao-2.jpg', og_do_html($com_2), '?ed=2 → o card da #2');
// ⚠️ MENSAGEM CORRIGIDA (era "?ed=1 (sem card próprio) → o default"): a #1
// DECLARA `og_image` desde 2026-07-25. O arquivo bate com o default, então o
// valor sozinho NÃO distingue "resolveu no card dela" de "caiu no default" — a
// asserção estava verde afirmando uma coisa e medindo outra. Quem separa os dois
// é og_card_banca() no núcleo puro (resolver devolve string, default devolve
// null): a asserção logo abaixo desta faz essa prova.
eq($base . '/assets/og-launch.jpg', og_do_html($com_1), '?ed=1 → o card próprio da #1 (mesmo arquivo do default, resolução diferente)');
eq($base . '/assets/og-edicao-3.jpg', og_do_html($com_3), '?ed=3 → o card próprio da #3 (permalink congelado no card DELA)');
// ── RESOLVEU × CAIU NO DEFAULT: a prova que o valor sozinho não dá ──────────
// O `?ed=1` acima devolve o mesmo arquivo nos dois cenários, então ele NÃO é
// capaz de acusar uma regressão que fizesse a #1 parar de resolver. O núcleo
// puro é: `null` = caiu no default do head.php, string = resolveu no dado. Aqui
// a diferença fica visível — e a pré-condição trava a premissa (se um dia a #1
// deixar de declarar card, é este par que avisa, não uma meta tag ambígua).
$edicoes_reais = require __DIR__ . '/../data/edicoes.php';
$por_numero    = [];
foreach ($edicoes_reais as $e) {
    $por_numero[(int) $e['numero']] = $e;
}
$capas_reais = [];
foreach (edicoes_publicadas($edicoes_reais) as $e) {
    $capas_reais[] = ['numero' => (int) $e['numero'], 'og_image' => $e['og_image'] ?? null];
}
// DERIVADO de edicoes_publicadas() (não cravado): a contagem de folhas na
// estante é a mesma nos blocos abaixo (o `?ed=`/card injetado não some nem
// duplica edição), então um número só, tirado da fonte, evita 3 lugares
// diferentes envelhecendo em silêncio a cada publish.
$total_publicadas = count($capas_reais);

eq('/assets/og-launch.jpg', (string) ($por_numero[1]['og_image'] ?? ''), 'pré-condição: a #1 DECLARA card próprio, e ele é o mesmo arquivo do default');
eq('/assets/og-launch.jpg', og_card_banca($capas_reais, '1'), '?ed=1 RESOLVE no card da #1 (não-null): não é o default agindo por coincidência');
eq($capas_reais[0]['og_image'], og_card_banca($capas_reais, null), 'link nu → resolve no card da mais nova do dado real');
eq($base . ($capas_reais[0]['og_image'] ?? '/assets/og-launch.jpg'), og_do_html($sem), 'e é esse o card que a home de verdade serve');

eq($base . '/assets/og-launch.jpg', og_do_html($com_99), '?ed=99 (não existe) → default');
eq($base . '/assets/og-launch.jpg', og_do_html($com_abc), '?ed=abc → default');
eq($base . '/assets/og-launch.jpg', og_do_html($com_tra), '?ed=../etc/passwd → default');
eq($base . '/assets/og-launch.jpg', og_do_html($com_tag), '?ed=<script> → default');

// twitter:image anda junto do og:image (é o mesmo $og_image no head.php)
eq(
    true,
    str_contains($com_2, '<meta name="twitter:image" content="' . $base . '/assets/og-edicao-2.jpg">'),
    '?ed=2 → o twitter:image acompanha o og:image'
);

// ── NADA de reflexão: o valor cru não aparece em lugar nenhum do HTML ────────
eq(false, str_contains($com_tra, 'passwd'), '?ed=../etc/passwd não é ecoado no HTML');
// nota: o "..." das reticências da copy é legítimo; o que não pode sobrar é o
// segmento de subida de diretório.
eq(false, str_contains($com_tra, '../'), 'nenhum segmento "../" sobra no HTML');
eq(false, str_contains($com_tag, 'alert(1)'), '?ed=<script>alert(1)</script> não é ecoado no HTML');
eq(false, str_contains($com_tag, '&lt;script'), 'nem a versão escapada da tag aparece (não há reflexão nenhuma)');
eq(false, str_contains($com_abc, 'ed=abc'), 'o parâmetro cru não vaza em nenhum href/meta');

// ── CANONICAL: sempre a URL LIMPA da banca (não fragmenta o SEO) ─────────────
foreach ([
    'sem parâmetro' => $sem,
    '?ed=2'         => $com_2,
    '?ed=99'        => $com_99,
    '?ed=abc'       => $com_abc,
] as $caso => $html) {
    eq($base . '/pt/', canonical_do_html($html), "canonical limpo com {$caso}");
    eq(false, str_contains(canonical_do_html($html), '?ed'), "o canonical não carrega o ?ed ({$caso})");
}

// og:url segue o canonical (o head.php usa o mesmo valor)
eq(
    true,
    str_contains($com_2, '<meta property="og:url" content="' . $base . '/pt/">'),
    'og:url também é a URL limpa da banca'
);

// ── A PÁGINA É A MESMA: o parâmetro só toca as meta tags ────────────────────
eq(corpo_do_html($sem), corpo_do_html($com_2), '?ed=2 renderiza o corpo IDÊNTICO ao da banca sem parâmetro');
eq(corpo_do_html($sem), corpo_do_html($com_99), '?ed=99 renderiza o corpo IDÊNTICO');
eq(corpo_do_html($sem), corpo_do_html($com_tag), '?ed=<script> renderiza o corpo IDÊNTICO');

// e a estante lista as MESMAS edições (o `?ed=` só toca meta tag)
$conta = static fn (string $html): int => substr_count($html, 'class="ed folha"');
eq($total_publicadas, $conta($sem), "a banca de hoje mostra as {$total_publicadas} capas publicadas");
eq($conta($sem), $conta($com_2), '?ed=2 não muda a quantidade de capas');
eq($conta($sem), $conta($com_3), '?ed=3 não muda a quantidade de capas');

// ── O GUARD ANTI-RASCUNHO: um rascunho não vaza card nem folha ──────────────
// O rascunho inventado (#904) tem card e data mais nova que todas: a ÚNICA coisa
// que o segura fora do HTML é o estado 'rascunho'.
$rasc_904 = render_com_ed('904', 'pt', $acervo);

eq($base . '/assets/og-launch.jpg', og_do_html($rasc_904), '?ed=904 (RASCUNHO com card) → default: o drip não vaza pelo permalink');
eq(false, str_contains($rasc_904, 'og-edicao-4'), 'o card do rascunho não aparece em NENHUM lugar do HTML (?ed=904)');
eq(false, str_contains($inv_pt, 'og-edicao-4'), 'nem no link nu: o rascunho nunca é a "mais nova" da vitrine');
eq(3, $conta($rasc_904), '?ed=904 (rascunho) não faz a #904 aparecer na estante (segue em 3 folhas)');
eq(3, $conta($inv_pt), 'o rascunho não entra na estante nem sem parâmetro');

// ── O GUARD DO DEFAULT: os dois fallbacks de uma edição sem card ────────────
// Lixo de URL exercita o ramo "não casou com ninguém". Aqui é o OUTRO ramo, e a
// regressão típica dele é a que o `?ed=` existe para impedir: cair no card da
// MAIS NOVA e reescrever o preview de um post já publicado.

// (a) a MAIS NOVA sem card próprio → o link nu cai no default do head.php.
//     Se caísse na "próxima que tenha card", sairia o og-edicao-2.jpg.
$fix_mais_nova = sem_card($acervo, 903);
eq($base . '/assets/og-launch.jpg', og_do_html(render_com_ed(null, 'pt', $fix_mais_nova)), 'mais nova SEM card → link nu cai no default (não busca a próxima que tenha)');
eq($base . '/assets/og-launch.jpg', og_do_html(render_com_ed(null, 'en', $fix_mais_nova)), 'en: idem — o default é o mesmo arquivo nos dois idiomas');

// (b) `?ed=N` de uma PUBLICADA sem card próprio → default fixo, NUNCA o card da
//     mais nova (og-edicao-3.jpg).
$fix_902 = sem_card($acervo, 902);
$sem_902 = render_com_ed('902', 'pt', $fix_902);
eq($base . '/assets/og-launch.jpg', og_do_html($sem_902), '?ed=902 (publicada, SEM card) → default fixo, e não o card da mais nova');
eq(3, $conta($sem_902), 'a edição sem card continua na estante (o card ausente não some com a folha)');

// ── o gêmeo EN: o card é único, o parâmetro funciona igual ──────────────────
$en_sem = render_com_ed(null, 'en', $acervo);
$en_2   = render_com_ed('2', 'en');
$en_1   = render_com_ed('1', 'en');
eq($base . '/assets/og-edicao-3.jpg', og_do_html($en_sem), 'en: sem parâmetro → o card da mais nova, em PORTUGUÊS (o social não tem idioma)');
eq(og_do_html($inv_pt), og_do_html($en_sem), 'en: o card do link nu é o MESMO do pt (o card não tem idioma)');
eq(false, str_contains(og_do_html($en_sem), '-en.jpg'), 'en: a variante inglesa da capa (og-edicao-3-en) NÃO vaza para a meta tag');
eq($base . '/assets/og-edicao-2.jpg', og_do_html($en_2), 'en: ?ed=2 → o mesmo card (o card é único, não tem idioma)');
// ⚠️ MENSAGEM CORRIGIDA (era "en: ?ed=1 → default"): mesma coincidência de
// arquivo do caso pt lá em cima — a #1 resolve, não cai no default.
eq($base . '/assets/og-launch.jpg', og_do_html($en_1), 'en: ?ed=1 → o card próprio da #1 (mesmo arquivo do default, resolução diferente)');
eq($base . '/en/', canonical_do_html($en_2), 'en: canonical limpo da home inglesa');

// ── o card existe mesmo no disco (link quebrado no X é preview em branco) ────
$card = __DIR__ . '/../public_html/assets/og-edicao-2.jpg';
eq(true, is_file($card), 'o card servido pelo ?ed=2 existe em public_html/assets/');
$padrao = __DIR__ . '/../public_html/assets/og-launch.jpg';
eq(true, is_file($padrao), 'o card default do fallback existe em public_html/assets/');

if ($falhas > 0) {
    fwrite(STDERR, "\n{$falhas} de {$n} asserções FALHARAM\n");
    exit(1);
}
echo "ALL GREEN ({$n} asserções)\n";
