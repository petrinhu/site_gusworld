<?php

declare(strict_types=1);

/**
 * tests/apoio/acervo.php - invented editions for the tests of the home. The real data changes with
 * each publication; these do not. The numbers and titles are invented; the images are files of editions
 * already published, because the shelf measures the file. Use:
 *   render_banca('pt', acervo_inventado());
 */

/** One invented edition, with every field that render_banca() reads. $troca overrides fields. */
function edicao_inventada(int $numero, string $data, array $troca = []): array
{
    return $troca + [
        'numero'         => $numero,
        'estado'         => 'publicada',
        'data'           => $data,
        'slug_pt'        => "inventada-{$numero}",
        'slug_en'        => "invented-{$numero}",
        'titulo_pt'      => "Inventada {$numero}",
        'titulo_en'      => "Invented {$numero}",
        'dek_pt'         => 'Uma edição de teste.',
        'dek_en'         => 'A test edition.',
        'frame'          => null,
        'frame_alt_pt'   => null,
        'frame_alt_en'   => null,
        'og_image'       => null,
        'capa_en'        => null,
        'na_linha_tempo' => false,
    ];
}

/** Three published editions, the newest is #903, and #904, a draft with everything a leak would show. */
function acervo_inventado(): array
{
    return [
        edicao_inventada(901, '2026-01-10', ['og_image' => '/assets/og-launch.jpg', 'capa_en' => '/assets/og-edicao-1-en.jpg']),
        edicao_inventada(902, '2026-02-10', ['og_image' => '/assets/og-edicao-2.jpg', 'capa_en' => '/assets/og-edicao-2-en.jpg']),
        edicao_inventada(903, '2026-03-10', [
            'og_image'       => '/assets/og-edicao-3.jpg',
            'capa_en'        => '/assets/og-edicao-3-en.jpg',
            'frame'          => '/assets/frames/edicao-3.png',
            'na_linha_tempo' => true,
        ]),
        edicao_inventada(904, '2026-04-10', [
            'estado'         => 'rascunho',
            'og_image'       => '/assets/og-edicao-4.jpg',
            'capa_en'        => '/assets/og-edicao-4-en.jpg',
            'frame'          => '/assets/frames/edicao-4.png',
            'na_linha_tempo' => true,
        ]),
    ];
}

/** The same editions, with #$numero lacking its card and its cover. */
function sem_card(array $edicoes, int $numero): array
{
    return array_map(static fn (array $e): array => $e['numero'] === $numero
        ? ['og_image' => null, 'capa_en' => null] + $e
        : $e, $edicoes);
}
