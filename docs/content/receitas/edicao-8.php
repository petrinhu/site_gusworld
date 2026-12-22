<?php

declare(strict_types=1);

/**
 * Receita da Edicao #8 (dado puro, sem comportamento). Fora daqui, de proposito (feitas a mao, como na #7):
 * Editorial (3, sem fonte ainda), Galeria (6, com o brinquedo janela-30-quadros.php), Errata + Cartas (9, papel pautado),
 * Classificados (10), HQ (11, ja existente), Proximos (12), Poster (13), Brinde (14), Cupom (15),
 * Programacao (17), Bus (18), Expediente (19) e Cemiterio (7): o dialeto nao converte enfase inline nem a entidade &#8224;.
 * Entrevista (16) fica fora desta receita: o conversor exige os dois idiomas por parte e o bloco EN ainda nao existe.
 * Entra aqui quando o bloco "## EN" existir (sec-16 en hoje e so o marcador ENTREVISTA-BENTO-PENDENTE).
 */

return [
    'secoes' => [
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
    ],
];
