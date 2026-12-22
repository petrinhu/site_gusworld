<?php

declare(strict_types=1);

/**
 * Receita da Edicao #8 (dado puro, sem comportamento). Fora daqui, de proposito (feitas a mao, como na #7):
 * Galeria (6, com o brinquedo janela-30-quadros.php), Errata + Cartas (9, papel pautado),
 * Classificados (10), HQ (11, ja existente), Proximos (12), Poster (13), Brinde (14), Cupom (15),
 * Programacao (17), Bus (18), Expediente (19) e Cemiterio (7): o dialeto nao converte enfase inline nem a entidade &#8224;.
 * Entrevista (16): entra nesta receita com os dois idiomas por parte (blocos "## pt-BR" e "## EN" das perguntas e das respostas do Bento).
 */

return [
    'secoes' => [
        3 => ['tipo' => 'prosa', 'partes' => [[
            'pt' => ['fonte' => 'edicao-8-editorial.md', 'inicio' => '## pt-BR'],
            'en' => ['fonte' => 'edicao-8-editorial.md', 'inicio' => '## EN'],
        ]]],
        4 => ['tipo' => 'prosa', 'partes' => [[
            'pt' => ['fonte' => 'edicao-8-reportagem.md', 'inicio' => '## pt-BR'],
            'en' => ['fonte' => 'edicao-8-reportagem.md', 'inicio' => '## EN'],
        ]]],
        5 => ['tipo' => 'prosa', 'partes' => [[
            'pt' => ['fonte' => 'edicao-8-copies-curtas.md', 'inicio' => '## pt-BR', 'ocorrencia' => 4],
            'en' => ['fonte' => 'edicao-8-copies-curtas.md', 'inicio' => '## EN', 'ocorrencia' => 4],
            'classe_lista' => 'placar',
        ]]],
        8 => ['tipo' => 'prosa', 'partes' => [[
            'pt' => ['fonte' => 'edicao-8-copies-curtas.md', 'inicio' => '## pt-BR', 'ocorrencia' => 5],
            'en' => ['fonte' => 'edicao-8-copies-curtas.md', 'inicio' => '## EN', 'ocorrencia' => 5],
        ]]],
        16 => ['tipo' => 'entrevista', 'partes' => [
            [
                'pt' => ['fonte' => 'edicao-8-entrevista-bento-perguntas.md', 'inicio' => '## pt-BR'],
                'en' => ['fonte' => 'edicao-8-entrevista-bento-perguntas.md', 'inicio' => '## EN'],
            ],
            [
                'pt' => ['fonte' => 'edicao-8-entrevista-bento-respostas.md', 'inicio' => '## pt-BR'],
                'en' => ['fonte' => 'edicao-8-entrevista-bento-respostas.md', 'inicio' => '## EN'],
            ],
        ]],
    ],
];
