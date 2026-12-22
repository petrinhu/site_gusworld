# Briefs de produção da Edição #8 (item de board: ED8-PAUTA), rev. 0

> Artefato de saída do **E2** do `PIPELINE-EDICAO.md` (§3), conforme `docs/editorial/PAUTA-EDICAO-8.md`, revisão 1
> (**GATE-PAUTA FECHADO em 21/12/2026, 21:17**, decisões D1 a D14, verbatim na §16 da pauta). PQ1 a PQ11 respondidas em 21/12/2026, entre 22:00 e 22:20 (§5 deste documento; pauta §16); a D5 foi alterada na PQ6. Escrito em 21/12/2026
> pelo planejador editorial (agente). **Nada aqui é copy final.** Todo trecho marcado PROPOSTA vai ao gate do líder; o
> documento propõe, o líder decide (L-03 do site).
>
> **Fonte única de verdade sobre o conteúdo:** a pauta. Este documento fatia a pauta por peça e aponta a fonte
> primária em caminho absoluto (L-18 global: quem escreve abre o arquivo, não lê o resumo de quem brifa). Onde este
> brief e a pauta divergirem, **a pauta vence, menos nos achados da §2**, que são leitura da fonte e estão marcados.
>
> **Quem lê isto:** agentes que podem rodar em modelo mais fraco. Toda ordem de serviço traz os itens da L-11 e da
> L-18 globais (passos numerados; comando com caminho absoluto; aceite verificável; saída esperada e parada; arquivos
> permitidos e proibidos; armadilhas medidas; leis; formato do relatório). **O main cola a §3.2 inteira junto de cada
> brief que despachar.** Um brief sem a §3.2 está incompleto.
>
> **Limite de método, dito de saída:** rodei só leitura (`cat`, `sed`, `grep`, `git log` de leitura, `ls`). Nada foi
> puxado nem gravado no bus; nenhum `php`, `node`, suíte ou Firefox rodou; nenhum repositório irmão foi tocado (L-00).
> As linhas citadas eu abri nesta sessão, salvo onde está dito o contrário. Os comandos das §6 e §8 não foram rodados
> por mim.
>
> **Higiene deste arquivo (L-01 e L-09 do site):** ele é versionado num repositório público. Por isso nenhuma palavra
> do Gus Dragon está aqui, nem o login dele, e nenhuma mecânica do jogo aparece além do nome. Onde um escritor precisa
> do texto dele ou do detalhe da mecânica, o brief aponta a linha da prova; o texto em si fica em `PRIV/fontes/`, fora
> do versionamento.

**Raízes (abreviações usadas abaixo):**

- `SITE/` = `/home/petrus/IDrive/Documentos/projetos_claudebrain/Projects/site_gusworld`
- `BUS/` = `/home/petrus/IDrive/Documentos/projetos_claudebrain/gusworld_ia_autocomm` (privado)
- `JOGO/` = `/home/petrus/IDrive/Documentos/projetos_claudebrain/Projects/GusWorld` (só leitura, L-00)
- `GLINTFX/` = `/home/petrus/IDrive/Documentos/projetos_claudebrain/Projects/GlintFx` (só leitura, L-00)
- `PRIV/` = `SITE/resources/arquivo_pessoal_petrus/edicao-8` (fora do versionamento: `SITE/.gitignore:6`)
- `VER` = `PRIV/ed8-verificado.md`, a tabela verificada (citada como `VER:<linha>`)
- `MEM/` = `/home/petrus/.claude/projects/-home-petrus-IDrive-Documentos-projetos-claudebrain-Projects-site-gusworld/memory`

---

## 0. O que já está decidido (resumo; o texto exato está na pauta §16)

| Tema | Decisão do líder | Onde pesa |
|---|---|---|
| Janela | 04/09 a 11/10/2026, **até 15:23** (D1); a versão do jogo que compila (17:23) abre a #9 | Todas (T1) |
| Tema | "Pronto não é pronto" | Todas |
| Reportagem de capa | O achado do Gus Dragon de 05/09 (D2) | §4.1 |
| Origem do "4 a 8 horas" | Só o que o registro mostra (D3) | §4.1, §4.7, §4.13 |
| Entrevista | Bento "Requiem" Chevalier; espera o perfil; o resto se produz e segurar ou não se decide no GATE-GO (D4) | §4.15 |
| Primeira imagem do GlintFx | No pôster central (seção 13), alterada pelo líder na PQ6; o "Gus lê o bus" só a cita em texto (D5) | §4.5, §4.13, §4.14, M5, M6 |
| Bateria pirata | Só no mundo do jogo, num classificado novo (D6) | §4.9 |
| Medidor de risco | Só se as duas conferências passarem (D7) | §4.4, O5 |
| Cemitério | Uma lápide, "4 a 8 horas"; epitáfio do líder (D8) | §4.7 |
| Pedido de 15/08 | Nota seca na seção 9 (D9) | §4.8 |
| Promessa da #6 e as 19 versões | Linha datada nos Próximos (D10) | §4.11 |
| Título | "Pronto Não É Pronto" (pt) e "Done Is Not Done" (en, PQ1), ainda a medir em 390px (D11) | §4.14, O6 |
| HQ | Nova, da revista; roteiro ao líder (D12) | §4.10 |
| Editorial | O roteiro propõe a conta; o líder escolhe no GATE-CONTEUDO (D13) | §4.6 |
| Brinquedo | A janela em CSS do quadrado verde de 30 quadros que trava no primeiro, com legenda que explica que o travamento é de propósito (D14) | §4.12 |

---

## 1. Travas transversais (valem em TODA peça onde a condição bater; usar o texto abaixo, não de cabeça)

### T1. Ordem do calendário

A #8 narra **de 04/09/2026 a 11/10/2026, às 15:23**. Nada posterior aparece narrado: a versão do jogo que compila
(11/10 17:23), o aviso dela (19:54), a reabertura de 13/10 da ordem de quadro do GlintFx, tudo de 12/10 em diante
(pauta §5.3). **E nada de 21/08 a 03/09 se reconta**, com duas exceções que a #7 não narrou: a resposta do líder de
28/08, só como contexto do 05/09, e a bateria pirata de 03/09, só no mundo do jogo (pauta §5.2). A refundação não
volta. **A #8 não pisca para a frente:** nenhum "e depois se viu que".

### T2. Contar a descoberta, não culpar

Todo "dado como pronto" vai com quem disse, quando e com que prova. Frase de sessão de IA entra **como citação, com
fonte e data**, nunca como voz da revista. Nenhum caso vira acusação: em todos, o painel mostrava com honestidade o que
media; faltava medir a coisa certa (pauta §1). Palavras proibidas na voz da revista: `culpa`, `culpado`, `mentiu`,
`enganou`, `falhou feio`, `vergonha`.

### T3. Crédito do Gus Dragon

Sempre nos dois papéis, seco: *"Gus Dragon, playtester, Revisor Adversarial de Design"* (en: *"Gus Dragon,
playtester, Adversarial Design Reviewer"*). Sem adjetivo de ternura, sem "para a idade", sem exclamação, sem explicar o
título, sem dizer quem o deu (L-24 do site e o adendo de 04/09; `MEM/reference_titulo_gus_dragon.md`). **Nome de
batismo nunca. Login dele nunca, em nada** (texto, `alt`, nome de arquivo, commit). Achado dele é matéria própria,
nunca linha dentro de peça alheia. Nunca "criança achou bug" (L-08 do site).

### T4. As palavras dele só saem na peça, depois do gate

Nenhum agente copia palavra do Gus Dragon para arquivo versionado antes do GATE-CONTEUDO e do GATE-SPOILER. O texto
dele chega ao escritor por arquivo em `PRIV/fontes/` (fora do versionamento), entregue pelo main na onda 0. No `.md`
de rascunho, que vai para `SITE/docs/content/` e é versionado, o lugar da citação fica com o marcador
`CITACAO-GUS-DRAGON-PENDENTE`, e o texto entra só depois que o líder aprovar a peça. **[PROPOSTA ao main]** É mais
rígido que a #7, que pôs o pedido no `.md` direto; a pauta da #8 pediu o rigor (pauta, cabeçalho e risco 2).

### T5. Formato de voz e memórias que o escritor lê antes de escrever

Leia, em `MEM/`, antes de qualquer fala ou pensamento: `voz_prompt_shell.md`; `canon_gus_ahsd_personalidade.md`
(**inteiro**); `canon_gus_le_o_bus_formula.md`; `project_ideias_do_gus.md`; `project_apartes_gus.md`;
`a_voz_do_site.md`; `feedback_technical_writer_areas_tecnicas.md`; `reference_titulo_gus_dragon.md`;
`linguagens_ficticias_jogo.md`; `project_roteiro_entrevistas.md`. Dialeto do conversor: `SITE/docs/content/DIALETO.md`.

- Prompt: `[personagem]@glyfesse:[seção]$ [fala]`; caminho da seção em ASCII sem acento, não se traduz (molde: os
  prompts publicados da #7, como `gus@glyfesse:~/galeria$`, `root@glyfesse:~/proximos$`).
- Pensamento: até 72 caracteres sem a marca, `// ...`; acima, `/* ... */` (`SITE/scripts/conversor/travas.php:6`).
- Fala e pensamento sem ponto final (R1 e R2 do conversor).
- Erro de digitação do Gus: eventual e só da mão, nunca de gramática; `povvo` é canônico.
- No site, a linguagem do Gus é sempre a fictícia (C-Arcane), nunca a real.

### T6. Zero travessão, zero emoji, zero rótulo clínico

Nunca U+2014 nem U+2013 (nem `&mdash;`, `&ndash;`), nos dois idiomas (L-32 global; R3 do conversor,
`travas.php:7`). Zero emoji (L-32 global). Zero rótulo clínico para o Gus ou qualquer personagem (L-08 do site). O
perfil de personalidade do Bento nunca aparece como número, fator, faceta ou rótulo.

### T7. Toda fala e pensamento de personagem é rascunho e vai ao líder

Toda fala e todo `//` do Gus, e toda fala do root, entram marcados **"submeter ao líder"** (L-08 do site). Nada é
aprovado por padrão.

### T8. L-25: o mundo é real para quem está nele

Nenhum personagem sabe que é feito de pixel. Regra de jogo, sorteio, porcentagem e código só nas seções técnicas: 4
(Reportagem), 6 (Galeria), 8 (Detonado) e 17 (Programação), na voz da revista. Editorial, Cartas (a fala do Gus),
Classificados, HQ e bus falam **de dentro**. Teste: ler a linha como se o personagem fosse gente e o mundo dele fosse
real; se ela fica absurda, é de produção e está na seção errada.

### T9. Fato separado de inferência (L-18 global)

Todo número e toda data citados vêm de `arquivo:linha` que o escritor abriu, ou de `VER:<linha>`. Onde este brief
marca **[INF]**, o escritor carrega os fatos e não a conclusão. **`VER` só cresce no fim:** toda linha nova vai
  numa seção nova no fim do arquivo, para nenhum `VER:<linha>` citado aqui ou na pauta mudar de lugar. **A tabela verificada parou em 10/10** (`VER:1`): fato
de 11/10 só entra depois da extensão da onda 0 (O3). **`PRIV/ed8-material.md` não é fonte:** traz contagens e a hora da
primeira imagem erradas (`VER:46`, `VER:68-69`).

### T10. Contagem que as fontes não fecham não se imprime

Número só vai à página se estiver em `PRIV/fontes/contagens.md` (O4) com o veredito **PODE IMPRIMIR**, o comando que o
mediu e a hora da medição. Os casos conhecidos que não fecham estão na pauta, risco 4, e em `VER:59` e `VER:72`. Na
dúvida, a frase sai sem o número.

### T11. Horários em GMT-3

A API do GitHub devolve UTC; converter antes de escrever (L-03 global). A issue 11 abre às 15:02Z, que são 12:02.

### T12. Spoiler: só o nome da mecânica no que é versionado

Em `.md` de rascunho, em nota de produção e em mensagem de commit, a mecânica do jogo aparece só pelo nome (L-09 do
site). O detalhe fica na prova citada. Nada de spoiler em mensagem de commit, que é imutável. GATE-SPOILER peça a
peça onde o brief disser.

### T13. Nada de "consertado de vez"

A reabertura de 13/10 da ordem de quadro está fora da janela. A etiqueta de conserto vale até 11/10, e nenhuma peça
promete mais que isso (pauta §1.2 e risco 6).

### T14. A origem do número (D3)

A revista diz só o que o registro mostra: o número chegou copiado na fundação do jogo, em 21/08, e o líder o derrubou
em 28/08 com a mesma razão que o Gus Dragon apontaria em 05/09. **Antes de 21/08, nada se afirma**, nem que foi, nem
que não foi escolha do líder. A conclusão da coluna "fato" de `VER:21` **não se publica**; valem os fatos de commit e
as ressalvas de `VER:55-60`.

---

## 2. Achados do E2 que a pauta rev. 0 não tinha (leitura da fonte, não resumo)

| # | Achado | Fonte | Consequência |
|---|---|---|---|
| A1 | A mensagem dos perfis (21/12 20:05) já está arquivada | `BUS/archive/20261221-2005-gusworld-perfis-big-five-combinado.md`; commit 391d261 (21/12 20:52) | O item "arquivar" da onda 0 está feito |
| A2 | A mensagem dos perfis não nomeia lote nenhum além do piloto do Cauã; o alcance é "o núcleo jogável mais os históricos", com quatro excluídos sem nome | mesmo arquivo, linhas 8 e 10 | "Bento no primeiro lote" é registro do main, não fonte; lacuna 10 segue aberta (O7) |
| A3 | A tabela verificada foi feita para 04/09 a 10/10 | `VER:1`, `VER:48` | A extensão até 11/10 15:23 é a O3 |
| A4 | O comentário de 11/10 13:24 da discussion #7 está dentro da janela pela D1 | `VER:67` (16:24Z) | Se for do Gus Dragon, é material dele (L-24): vai ao líder e não vira linha da Galeria (O3) |
| A5 | O quadradinho verde da cena da primeira imagem é justamente a peça que se move e prova os 30 quadros | `BUS/archive/20261011-0029-glintfx-primeira-imagem.md:22` | O brinquedo da D14 rima com a imagem sem repeti-la; o quadrado é do exemplo do GlintFx, não o quadrado do jogo, que é azul (`MEM/feedback_print_antes_de_entregar.md`) |
| A6 | A própria mensagem da imagem propõe uma legenda curta | mesmo arquivo, linha 28 | Ponto de partida da legenda da seção 18, ao GATE-COPY |
| A7 | O GlintFx é AGPL-3.0 | `GLINTFX/LICENSE:1-2` | A licença da imagem, saída de um programa feito com ele, foi respondida na PQ7 com só o crédito ao GlintFx, sem parecer de licença (`FRONTEIRA-REPO` segue aberta) |
| A8 | O CDN recomprime as imagens servidas e tira o manifesto C2PA | `PRIV/cdn-c2pa.md`, §1.1 e §3; `SITE/TODO.md`, item `CDN-TIRA-C2PA` | O `sha256` da imagem se confere entre a cópia do repositório e o PNG do bus, nunca contra a produção; a declaração de IA no texto é a defesa |
| A9 | A #7 gerou a seção 6 pelo conversor | `SITE/docs/content/receitas/edicao-7.php:33` | O brinquedo entrou na Galeria (PQ2, 21/12/2026): a seção 6 da #8 é feita à mão |
| A10 | Todas as linhas publicadas da #7 que a pauta §6 cita conferem | `SITE/src/content/edicao-7/pt/sec-03.php:16`, `sec-04.php:40`, `sec-05.php:7`, `sec-07.php:26`, `sec-08.php:4`, `sec-09.php:10-11`, `sec-10.php:19`, `sec-11.php:44`, `sec-12.php:9`, `sec-19.php:35`; `edicao-6/pt/sec-12.php:12` | As pontes da pauta §6 podem ser citadas como estão |
| A11 | O pedido de 15/08 já foi contado assim na #6 | `SITE/src/content/edicao-6/pt/sec-04.php:16` | A nota da D9 segue o modo de citar de lá, sem repetir a história |
| A12 | Tamanho real das peças da #7, em palavras do bloco `## pt-BR` | contagem por `wc -w` nos `.md` de `SITE/docs/content/edicao-7-*` | Reportagem 645; Galeria 869; Programação 1.296; Cartas 118; Cemitério 175; bus 535; Editorial 218. Os portes abaixo usam isso de régua |

---

## 3. Mapa de produção e a ordem de serviço comum

### 3.1 Quem faz o quê, em que ordem

| Seção | Peça | Quem escreve ou faz | Quem revisa (agente diferente) | Arquivo de saída |
|---|---|---|---|---|
| 4 | Reportagem de capa (o achado do Gus Dragon) | `narrative-writer` | `revisor-textual`; parecer do `compliance-legal` (spoiler e terceiros) | `SITE/docs/content/edicao-8-reportagem.md` |
| 6 | Galeria de Bugs (a janela que parava) | `technical-writer` | `revisor-textual` | `SITE/docs/content/edicao-8-galeria-bugs.md` |
| 17 | Programação (a janela que ninguém abria) | `technical-writer` (outra instância) | `revisor-textual` | `SITE/docs/content/edicao-8-programacao.md` |
| 9 | Cartas (o medidor do Gus Dragon), só se a D7 passar | `ux-writer` | `revisor-textual`; `compliance-legal` (spoiler) | `SITE/docs/content/edicao-8-cartas.md` |
| 9 | Errata: revisão da #7 publicada (PQ5: sim, respondida em 21/12/2026) | `revisor-textual` (só leitura, relatório) | o main reconfere cada achado na fonte | relatório em `/var/tmp/ed8-errata/RELATORIO.md` |
| 18 | O Gus lê o bus | `technical-writer` | `revisor-textual` | `SITE/docs/content/edicao-8-gus-le-o-bus.md` |
| 3 | Editorial | `narrative-writer` | `revisor-textual` | `SITE/docs/content/edicao-8-editorial.md` |
| 7 | Cemitério (uma lápide) | `technical-writer` | `revisor-textual` | `SITE/docs/content/edicao-8-cemiterio.md` |
| 10 | Classificado novo (a bateria, no mundo) | `ux-writer` | `revisor-textual`; `compliance-legal` (spoiler) | bloco nas copies curtas |
| 11 | HQ (roteiro) | `narrative-designer` | `revisor-textual`; o líder (L-08) | `SITE/docs/content/edicao-8-hq-roteiro.md` |
| 11 | HQ (arte em CSS) | `frontend-engineer` | `qa-engineer` | partial `SITE/src/content/edicao-8/{pt,en}/sec-11.php` e CSS escopado |
| 6 | Brinquedo (a janela de 30 quadros), na Galeria (PQ2) | `frontend-engineer` | `qa-engineer` | partial da seção 6 (Galeria), CSS escopado, teste de estrutura |
| 6 | Legenda e rótulos do brinquedo (PQ2) | `ux-writer` | `revisor-textual` | bloco nas copies curtas |
| 5, 8, 9 (Errata, nota da D9), 10, 12, 13, 14, 15, 19, dek | Copies curtas e Expediente | `ux-writer` | `revisor-textual`; `compliance-legal` (declaração de IA) | `SITE/docs/content/edicao-8-copies-curtas.md` |
| 1, 2 | Capa, índice, card social | `visual-design-director` (arte), `frontend-engineer` (montagem), `backend-engineer` (ficha, uptime) | `qa-engineer` | `SITE/public_html/assets/edicao-8/` |
| 16 | A Entrevista | **BLOQUEADA**: só o marcador (§4.15) | n/a | n/a |

**Ordem:** (1) onda 0 inteira (§6); (2) **Reportagem sozinha primeiro**, porque as divisórias cortam contra ela; (3)
com a Reportagem v1 como insumo (caminho do arquivo, nunca resumo), em paralelo, **no máximo 4 agentes vivos**:
Galeria, Programação, Cemitério e a revisão da #7 (PQ5: sim); o `revisor-textual` de cada peça só começa
depois que o escritor dela devolveu e foi parado, para o teto de 4 vivos valer contando os revisores; (4) Cartas (se a D7 passar), bus, classificado,
roteiro da HQ, legenda do brinquedo; (5) Editorial por último; (6) copies curtas; (7) arte, brinquedo e montagem (§8,
render serial, **um trabalho pesado por vez**).

### 3.2 A ordem de serviço comum (o main cola esta seção inteira em todo despacho)

**Item 4 da L-11 global, regra de parada:** cada passo diz a saída esperada. **Se a saída não vier, ou uma ação for
negada, PARE e relate o que viu, com o texto exato do erro. Não improvise, não contorne, não tente de outro jeito.**

**Item 5, arquivos e ações proibidos para TODO agente desta edição:**

- Escrever em qualquer coisa sob `JOGO/`, `GLINTFX/` ou `/home/petrus/IDrive/Documentos/projetos_claudebrain/Projects/gusworld_mapeditor/`
  (L-00 do site: leitura livre, escrita nunca).
- Escrever no bus (`BUS/`): só o main faz o ritual (L-16 do site).
- Escrever em `/home/petrus/.claude/` (configuração global da máquina).
- Tocar `SITE/src/content/edicao-1/` a `SITE/src/content/edicao-7/`, `SITE/public_html/assets/edicao-1/` a
  `.../edicao-7/` e as fontes `SITE/docs/content/edicao-1-*` a `edicao-7-*`.
- Tocar `SITE/data/edicoes.php` antes da onda de montagem (a ficha da #8 é fixture viva dos testes de rascunho,
  comentário em `data/edicoes.php`, bloco da #8).
- Fazer `git add`, `git commit`, `git push` ou rodar `scripts/deploy.sh`. **Quem commita é o main.** O deploy é do
  líder, com autorização naquela ocasião (L-11 do site).
- Copiar para o repositório qualquer palavra do Gus Dragon, o login dele, nome real, segredo, ou o conteúdo de
  `PRIV/` (T4; L-01 do site).
- Escrever fala ou pensamento de personagem fora do que o brief manda; escrever o epitáfio (é do líder).
- Escrever qualquer coisa da Seção 16 além do marcador (§4.15).
- Instalar, remover ou atualizar pacote (L-22 do site).
- Rodar a suíte completa (`scripts/testes.sh`) ou o Firefox em paralelo com outro trabalho pesado: avise o main e
  espere a vez (L-11 global).

**Item 6, armadilhas já medidas neste projeto (forma certa ao lado):**

| Armadilha | Forma certa |
|---|---|
| `cmd \| tail` devolve o status do `tail` | `cmd > /var/tmp/ed8-log.txt 2>&1; echo $?` e depois ler o log (L-45 global) |
| `grep -c` que dá zero sai com status 1 e quebra a cadeia `&&` | fechar com `\|\| true` e testar o **valor** |
| O `grep` interativo desta máquina é outro programa | usar `/usr/bin/grep` por caminho absoluto |
| `grep` de palavra curta em pt-br acha dentro de outra (`eu` em `seu`) | `-w` ou `\b` sempre (L-23 do site; L-41 global) |
| Firefox headless sem `--new-instance --profile` sai 0 e não grava nada; `--screenshot` com caminho relativo também | sempre `--new-instance --profile <pasta absoluta>` e `--screenshot <caminho absoluto>.png` (L-12 do site) |
| `git add` com um caminho errado aborta tudo e o commit seguinte passa vazio | só o main commita: `git diff --cached --stat` antes e `git show --stat` depois (L-23 do site) |
| Edição por script aborta no meio e não avisa | depois de editar, `grep` de confirmação do **texto novo** |
| Filtro com `\| grep ... \|\| true` esconde um commit que falhou | ler o código de saída e conferir o SHA com `git log -1` (`MEM/feedback_filtro_esconde_commit_falho.md`) |
| A fonte pixel transforma N maiúsculo em H abaixo de 15px, e o título da #8 tem "Não" | texto pixel com N maiúsculo só a partir de 15px (`MEM/reference_pixelfont_n_maiusculo.md`) |
| Print não mostra rolagem horizontal | medir `scrollWidth` contra `clientWidth` em 390 pontos |
| A quebra de linha em 390 é do leitor, não do texto: limite fixo de caractere não funciona | renderizar em 390 antes de afirmar qualquer coisa sobre quebra (`MEM/feedback_medir_onde_acontece.md`) |
| A API do GitHub devolve UTC | converter para GMT-3 antes de escrever data |
| O CDN da Hostinger recomprime imagem servida | conferir `sha256` entre o arquivo do repositório e a origem, nunca contra a produção (A8) |
| Partial gerado não se edita à mão | corrigir o `.md` e gerar de novo (`SITE/tests/conversor-deriva.test.php` reprova) |
| Filtro SVG sem dimensão explícita o Gecko descarta | manter `x`, `y`, `width` e `height` explícitos (L-12 do site) |

**Item 7, leis que se aplicam a toda tarefa desta edição** (ID e gatilho; o corpo inteiro está nos arquivos):

Do site, `SITE/GODS_LAWS.md`:
- **L-00:** tocar qualquer arquivo do jogo (e do GlintFx e do mapeditor): ler sempre, escrever nunca.
- **L-01:** versionar qualquer coisa: nome de batismo de menor, segredo e dado de terceiro nunca.
- **L-02:** versionar imagem derivada de captura de tela: abrir e olhar antes.
- **L-05:** trabalho de produto, código ou texto: quem implementa não revisa; o main reconfere.
- **L-06 e L-12:** entrega visual: print verificado por `qa-engineer` independente, no Firefox (Gecko).
- **L-08 e L-25:** fala ou pensamento do Gus ou de qualquer personagem: canon é lei, tudo ao líder, zero rótulo
  clínico; o mundo é real para quem está nele.
- **L-09:** o que vai a público: spoiler e uso de IA, declarar é a defesa.
- **L-10:** licença, cabeçalho ou asset servido: código Apache-2.0, texto e arte com todos os direitos reservados.
- **L-13:** peça interativa: lógica pura testada em TDD.
- **L-17:** seção, partial, CSS ou documento novo: monolito se julga pela razão de mudar.
- **L-23:** dizer que algo está feito, limpo ou verificado: a prova é a inspeção do objeto.
- **L-24:** qualquer coisa vinda do Gus Dragon: prioridade, sempre respondida; achado dele é matéria.

Globais, `/home/petrus/.claude/GODS_LAWS.md` (índice em `/home/petrus/.claude/CLAUDE.md`): **L-03** (converter
horário de API externa); **L-11** (trabalho pesado, um por vez); **L-12** (revisar trabalho de agente); **L-13**
(validar página renderizada); **L-18** (ordem de serviço; fato separado de inferência); **L-27** (sabotagem de
estreia); **L-32** (sem travessão nem emoji no texto ao leitor; escopo cirúrgico); **L-34** (arquivo, teste ou
documento novo); **L-35** (teste primeiro, visto falhando); **L-36** (portão só conta depois de provado vermelho);
**L-41** (contar palavra curta em pt-br, contraste); **L-45** (`| tail` e `grep -c` mentem sobre o status); **L-50**
(rodar binário ou suíte); **L-53** (apagar arquivo); **L-76** (trabalho narrativo em projeto literário ou de jogo).

**Item 8, formato do relatório (todo agente devolve exatamente isto):**

```
TAREFA: <id do brief ou da tarefa>
ESTADO: FEITO | PARADO (no passo N)
ARQUIVOS CRIADOS OU ALTERADOS: <caminho absoluto, um por linha>
PASSOS: <n: comando rodado -> saída obtida (resumo de uma linha) -> confere com o esperado? sim/não>
ACEITE: <cada critério do brief -> passou/falhou, com a evidência (linha do grep, contagem, caminho do print)>
FATO x INFERÊNCIA: <o que afirmo com arquivo:linha; o que é conclusão minha>
PERGUNTAS AO LÍDER: <nenhuma, ou a pergunta em uma frase com as opções>
FORA DO ESCOPO, NÃO TOQUEI: <o que vi e não mexi>
```

---

## 4. Os briefs

Cada brief traz: **seção**, **decisão que obedece**, **ângulo** (PROPOSTA ao GATE-LENTE), **fatos que pode usar**
(por prova), **não diz** (por ponteiro, nunca pelo conteúdo, L-09 do site), **porte**, **voz**, **quem escreve**,
**quem revisa**, **vai ao líder**, **trava de onda 0**, **aceite**. Os passos comuns de toda peça de texto são estes,
e cada brief só diz o que muda:

1. Ler a pauta inteira: `SITE/docs/editorial/PAUTA-EDICAO-8.md` (saída esperada: o título diz "rev. 1" e a §16 tem a
   D14).
2. Ler `SITE/docs/content/DIALETO.md`, as memórias da T5 e o molde publicado indicado no brief.
3. Abrir **cada** fonte listada, nas linhas indicadas, e as de `PRIV/fontes/` que o brief citar. Fonte que não abre:
   PARE e relate.
4. Escrever o arquivo de saída com o cabeçalho `# Edição #8 · Seção N · <nome>`, um bloco de status dizendo
   "RASCUNHO v1, submeter ao líder", depois `## pt-BR`, depois `## EN`, depois `## Notas de produção (internas, não
   publicar)` com a lista de fontes usadas (arquivo:linha ou `VER:<linha>`) e as marcações FATO e INFERÊNCIA. Nas
   Notas, mecânica só pelo nome (T12) e nenhuma palavra do Gus Dragon (T4).
5. Verificar (saída esperada **0** em todas):
   `/usr/bin/grep -cP '\x{2014}|\x{2013}' <arquivo> || true`, `/usr/bin/grep -ci 'mdash\|ndash' <arquivo> || true`, e
   cada palavra proibida do brief com `/usr/bin/grep -ciw '<palavra>' <arquivo> || true`.
6. Relatar no formato da §3.2.

### 4.1 Seção 4, Reportagem de capa: o número que ninguém decidiu

- **Decisão:** D2 (o achado do Gus Dragon é a capa), D1 (fecha em 11/10 15:23), D3 (só o registro).
- **Ângulo (PROPOSTA):** nesta reportagem, sobre o número de duração de campanha que estava escrito em vários
  documentos do jogo sem que ninguém o tivesse decidido, pela lente "pronto não é pronto", contada na ordem do
  calendário, do achado do Gus Dragon em 05/09 à regra reescrita em 11/10, cortando a janela do GlintFx e o medidor.
- **Fatos que pode usar (em ordem):**
  1. 05/09 12:02, o Gus Dragon abre a issue 11 do bus: `VER:16`. O título e o corpo dele só entram pela T4, de
     `PRIV/fontes/issue-11.txt` (O9).
  2. 12:03 a 12:04, a sessão do site responde que o número tinha caído em 28/08: `VER:17`, `VER:18`. A frase do líder
     de 28/08 vem de mensagem de commit escrita por agente (bb350ec) e só vai entre aspas com o OK dele no
     GATE-CONTEUDO (pauta §3.1, ressalvas). O 28/08 entra só como contexto (T1).
  3. 13:11, o GlintFx: a biblioteca não põe teto na duração: `VER:19`.
  4. 14:21, a sessão do jogo mede a origem antes de reescrever: `VER:20` e `VER:21`, **só os fatos de commit** (o
     81a8ef1 de 21/08 22:13 trazia a regra; ela veio na transcrição de um grupo de regras). A conclusão de `VER:21` não
     se publica (T14).
  5. 16:55, o número sai dos documentos de desenho: `VER:22` (as linhas no estado de 7df5998; a remoção em 42531a9).
  6. 11/10 15:23, a regra é reescrita e a sessão do jogo responde na issue 11: `VER:52` e a extensão de O3. **A issue
     11 segue aberta**: a peça diz "respondida", nunca "fechada" (pauta §3.1, item 6). Quem disse a frase de 15:23 é a
     lacuna 8 (O7); sem ela, a frase sai atribuída ao comentário, não a uma pessoa.
  7. **Âncora para a #7:** começa onde a Reportagem da #7 parou (`SITE/src/content/edicao-7/pt/sec-04.php:40`): uma das
     regras já escritas ninguém tinha decidido. Uma frase, sem recontar.
- **Não diz (ponteiros):** a conclusão de `VER:21` (T14); qualquer contagem de regras ou o percentual de `VER:20`, salvo
  o que O4 liberar (T10); a distância "há oito dias" (`VER:72`; pauta §3.1); a linha retroativa de
  `JOGO/docs/decisoes-do-lider.md` como fonte de 28/08 (`VER:18`); a janela do GlintFx (Programação e Galeria); o
  medidor (Cartas); as decisões e o canon de `VER:23` e `VER:26` (pauta §10.2); "fechada"; "consertado".
  **Palavras proibidas na voz da revista:** as da T2, mais `inventou`, `inventado`.
- **Porte:** **L**. Régua: a Reportagem da #7 tinha 645 palavras no bloco pt-BR (A12); teto proposto 900.
- **Voz:** revista (técnica permitida, L-25: é seção técnica); prompt do Gus, se houver, `gus@glyfesse:~/reportagem$`,
  ao líder (T7). Molde: `SITE/docs/content/edicao-7-reportagem.md` e `SITE/src/content/edicao-7/pt/sec-04.php`.
- **Quem escreve:** `narrative-writer`. **Quem revisa:** `revisor-textual`; depois, parecer do `compliance-legal`
  (spoiler e sessões citadas) antes do GATE-CONTEUDO.
- **Vai ao líder:** a peça inteira (GATE-LENTE, GATE-CONTEUDO, GATE-SPOILER); a frase de 28/08 entre aspas, à parte;
  o inglês.
- **Trava de onda 0:** O2, O3, O4, O7 (lacuna 8) e O9 prontos.
- **Aceite verificável:**
  1. `## pt-BR` e `## EN` existem (grep de cada cabeçalho dá 1).
  2. O crédito duplo aparece nas duas línguas: `/usr/bin/grep -c 'Revisor Adversarial de Design'` e
     `/usr/bin/grep -c 'Adversarial Design Reviewer'` dão ao menos 1 cada.
  3. O marcador `CITACAO-GUS-DRAGON-PENDENTE` está onde a peça cita o Gus Dragon, e nenhuma palavra dele está no
     arquivo (o `revisor-textual` compara com `PRIV/fontes/issue-11.txt` e relata zero trechos em comum de mais de
     quatro palavras).
  4. Nenhuma data posterior a 11/10 15:23 e nenhum fato de 21/08 a 03/09 além do 28/08 (grep por `/08`, `/10` e
     conferência manual de cada ocorrência).
  5. Todo número tem `VER:<linha>` ou a linha de `PRIV/fontes/contagens.md` nas Notas.
  6. Zero ocorrência de `fechada` e `closed` sobre a issue 11.
  7. Passo 5 comum.
- **Travas:** T1 a T4, T6, T7 (se houver fala), T9 a T12, T14.

### 4.2 Seção 6, Galeria de Bugs: a janela que mostrava um quadro e parava

- **Decisão:** D2 (a janela do GlintFx se divide entre Programação e Galeria); D14 (o brinquedo rima com este item;
  o lugar dele é a Galeria, logo depois deste item (PQ2, respondida).
- **Ângulo (PROPOSTA):** nesta galeria, sobre a janela que no Linux mostrava o primeiro quadro e parava, pelo núcleo
  do tema (o aviso de "pronto" enquanto ela ainda congelava), piada nerd primeiro, técnica depois, cortando a janela
  que ninguém abria (Programação).
- **Fatos que pode usar:**
  1. A ordem errada entra em 06/09 15:55 (d4796048) e já está na v0.3.0.0 (08/09); o commit do conserto mede o defeito
     de 13/09 a 09/10; o conserto é dd763772 (09/10 11:55), ancestral da v0.6.1.0 (10/10 17:34) e não da v0.6.0.0;
     o teste vai de 1 quadro desenhado para 30: `VER:45`. As duas datas de início se dizem juntas, ou só a que provar
     (pauta, risco 5).
  2. O núcleo do tema: em 06/10 06:34 o GlintFx avisou que o desenho na tela ficou pronto (v0.6.0.0), enquanto a
     janela no Linux ainda congelava: `VER:41` e `VER:45`.
  3. Item menor: no Windows a janela nascia invisível (conserto 5aea8671, 06/10 23:01; aviso de 08/10 02:53):
     `VER:44`. Só o primeiro item desse aviso está conferido; os outros dois não entram.
  4. Etiquetas: as do catálogo que o Gus Dragon criou na discussion #7, como na #7, com crédito (T3). Molde:
     `SITE/docs/content/edicao-7-galeria-bugs.md`.
- **Não diz (ponteiros):** "consertado de vez" e a reabertura de 13/10 (`VER:45`, fim; T13); o que a v0.6.1.0 cobre
  além da janela (lacuna 6); a janela que ninguém abria (Programação); o conteúdo do comentário de 11/10 13:24 da
  discussion #7 sem O3 (A4).
- **Porte:** **M**. Régua: Galeria da #7, 869 palavras (A12); teto proposto 700.
- **Voz:** revista (técnica permitida); fala do Gus, se houver, `gus@glyfesse:~/galeria$`, ao líder.
- **Quem escreve:** `technical-writer`. **Quem revisa:** `revisor-textual`.
- **Vai ao líder:** a peça (GATE-CONTEUDO); as falas do Gus (T7).
- **Trava de onda 0:** O3 (o comentário de 11/10 13:24; se for do Gus Dragon, o main leva ao líder antes de este
  brief sair) e O4 (o "1 para 30" e as datas).
- **Aceite:** crédito duplo nas duas línguas, se as etiquetas dele aparecerem; zero `de vez`, `definitivo`,
  `for good`; nenhuma data depois de 11/10; passo 5 comum. O brinquedo entra aqui (PQ2, respondida), e o `.md` marca o ponto
  com uma linha só, `BRINQUEDO-JANELA-30`, que o `frontend-engineer` troca pela peça na montagem.
- **Travas:** T1, T2, T3, T6, T7, T9, T10, T11, T13.

### 4.3 Seção 17, Programação: duas peças verdes e nenhuma janela

- **Decisão:** D2.
- **Ângulo (PROPOSTA):** nesta seção, sobre 06/09 das 01:42 às 07:51, pela lição "teste de peça verde não prova que
  alguém de fora consegue usar a peça", em resumo curto com convite ao contato, cortando o congelamento (Galeria).
- **Fatos que pode usar:** o aviso das 01:42 e o commit das 01:43: `VER:29`; a janela que quem usa a biblioteca
  consegue abrir (03:11), o tamanho zero no Windows (03:57), a onda fechada (07:50) e o aviso das 07:51: `VER:30`.
  Textos completos dos comentários em `PRIV/fontes/issue-8.txt` (O9).
- **Não diz (ponteiros):** a ordem errada que entra às 15:55 do mesmo dia (Galeria; pauta §3.1, divisória); "pronto"
  sem prova; a v0.5.2.0 de 30/09 (pauta §10.2, só se o líder pedir).
- **Porte:** **M**, no formato da casa: resumo curto e convite ao leitor pedir o detalhe por contato
  (`MEM/feedback_technical_writer_areas_tecnicas.md`). Régua: a Programação da #7 tinha 1.296 palavras (A12) e foi
  peça L; teto proposto 600.
- **Voz:** estrutura canônica (intro acessível, a desculpa furada do root, nova, sem antagonista; `//` de transição;
  parte técnica); se houver aparte do Gus, cada `//` com fonte real verificável (`MEM/project_apartes_gus.md`). Molde:
  `SITE/docs/content/edicao-7-programacao.md`.
- **Quem escreve:** `technical-writer` (instância diferente da Galeria). **Quem revisa:** `revisor-textual`.
- **Vai ao líder:** a peça; a desculpa do root e as falas do Gus (T7).
- **Trava de onda 0:** O9.
- **Aceite:** a palavra `congel` aparece 0 vezes (`/usr/bin/grep -ci 'congel\|froze\|freez' <arquivo> || true` dá 0);
  cada citação do GlintFx com a hora GMT-3 nas Notas; passo 5 comum.
- **Travas:** T1, T2, T6, T7, T9, T11.

### 4.4 Seção 9, Cartas: o medidor de risco do Gus Dragon (CONDICIONAL)

- **Decisão:** D7, "Só se confirmar". **Este brief só se despacha se a O5 confirmar as duas coisas:** o pedido
  original dele, palavra por palavra, e que ele já sabe da mudança feita minutos depois. Faltando uma, a peça vai
  inteira para a #9 e as Cartas da #8 viram vazio com graça (copy no §4.13).
- **Ângulo (PROPOSTA):** nesta seção, no formato "Gus no Bus", sobre a ideia dele aprovada pelo líder em 06/09: o
  pedido palavra por palavra no papel pautado, o crédito seco, e a fala do Gus personagem sobre o destino da ideia.
- **Fatos que pode usar:** a aprovação e a alteração: `VER:31` (só a data, a hora e "aprovada pelo líder"); o pedido
  em `PRIV/fontes/medidor-pedido.txt` (O5).
- **Não diz (ponteiros):** a mecânica de `VER:31` além do nome (T12; GATE-SPOILER obrigatório); "está no jogo" (o
  documento de desenho não existe mais na versão atual, `VER:31`, fim; lacuna 3): a peça diz "aprovada em 06/09";
  o login dele (T3).
- **Porte:** **M**, com arte nova em CSS (papel pautado e mancha, como na #7). Régua: Cartas da #7, 118 palavras.
- **Voz:** fala do Gus personagem, de dentro (T8): `gus@glyfesse:~/cartas$`; pensamento da mancha; tudo ao líder.
  Molde: `SITE/docs/content/edicao-7-cartas.md`; memória `MEM/project_ideias_do_gus.md`.
- **Quem escreve:** `ux-writer`. **Quem revisa:** `revisor-textual`; `compliance-legal` (spoiler).
- **Vai ao líder:** tudo: o pedido (que ele confere contra o original), a fala, o pensamento e o spoiler.
- **Aceite:** o pedido no papel é igual, letra a letra, ao de `PRIV/fontes/medidor-pedido.txt` **só depois do
  gate** (antes, o marcador da T4); crédito duplo nas duas línguas; passo 5 comum.
- **Travas:** T3, T4, T5, T6, T7, T8, T12.

### 4.5 Seção 18, O Gus lê o bus: a primeira imagem

- **Decisão:** D5, **alterada pelo líder na PQ6 (21/12/2026)**: a primeira imagem vai no pôster central (seção 13); esta seção só a cita em texto, sem a imagem.
- **Ângulo (PROPOSTA):** a única mensagem para o site na janela, a mensagem que cita a primeira imagem desenhada de ponta a ponta pelo
  GlintFx (11/10 00:29), no primeiro grau da fórmula, que paga o silêncio de 03/09 a 11/10.
- **Fatos que pode usar:** `BUS/archive/20261011-0029-glintfx-primeira-imagem.md` (o que é, o que cada parte mostra,
  linhas 11 a 22; a legenda proposta, linha 28, que segue a imagem para o pôster); `VER:46` (hora real 00:29, 640 por 480, md5). **N = 1**, a reconferir
  em O2.
- **Não diz (ponteiros):** o conserto de 09/10 e a causa do congelamento (Galeria; a mensagem fala dele nas linhas 24
  a 26, e isso fica fora); a imagem em qualquer seção que não seja o pôster (D5, alterada na PQ6); a contagem dos dias de silêncio, que o Editorial não faz (PQ8).
- **Fórmula:** o comentário vem **antes** de ler; primeiro grau, *"hmmm, algo aqui, finalmente..."* e variações do
  canon (`MEM/canon_gus_le_o_bus_formula.md`). O "finalmente" aqui paga cinco semanas sem mensagem.
- **Porte:** **S**. Régua: o bus da #7, com N = 15, tinha 535 palavras; com N = 1, teto proposto 200.
- **Voz:** `gus@glyfesse:~/bus$`, de dentro (T8): a imagem é "a primeira janela que desenhou tudo", nunca "o
  renderizador" nem "o commit". Molde: `SITE/docs/content/edicao-7-gus-le-o-bus.md`.
- **Quem escreve:** `technical-writer`. **Quem revisa:** `revisor-textual`.
- **Vai ao líder:** falas e pensamentos. A legenda da imagem vai com ela ao pôster (GATE-COPY).
- **Trava de onda 0:** O2 (N medido).
- **Aceite:** a listagem tem exatamente o N medido em O2; zero `@` seguido de nome de usuário
  (`/usr/bin/grep -nE '@[A-Za-z]' <arquivo> || true`, revisado linha a linha: só os prompts da casa); esta seção não tem imagem nem `<img>`; a imagem aparece uma vez, no pôster, com o marcador `PRIMEIRA-IMAGEM` (a montagem a troca, M5); passo 5 comum.
- **Travas:** T5, T6, T7, T8, T9.

### 4.6 Seção 3, Editorial (Carta do Gus)

- **Decisão:** D13, "O roteiro propõe": o rascunho traz **duas ou três contas candidatas**, cada uma num bloco
  alternativo, e o líder escolhe no GATE-CONTEUDO.
- **Ângulo (PROPOSTA):** a carta paga o último pensamento publicado da #7
  (`SITE/src/content/edicao-7/pt/sec-03.php:16`) e apresenta a edição sem usar o tema como slogan; o Bento num parágrafo removível, que só fica se a entrevista entrar (PQ9, respondida: removível).
- **Regras para as contas candidatas:** nenhuma gasta o fecho de outra seção (pauta §5.1); se uma delas usar o silêncio
  do bus, aponta o silêncio sem contar os dias (PQ8, respondida: sem contar; o "finalmente" é da seção 18); se uma usar a duração do jogo, crédito
  explícito do Gus Dragon e cuidado com a L-25; se uma usar os quadros, de dentro, sem "frame" nem "quadro de
  animação". As notas do Editorial da #7 dizem que o gancho é genérico de propósito
  (`SITE/docs/content/edicao-7-editorial.md`, Notas).
- **Não diz:** palavra de produção (T8); frase de outra peça; qualquer coisa do perfil do Bento (T6). O parágrafo do Bento é removível (PQ9): se a entrevista não entrar no GATE-GO, sai sem deixar ponta.
- **Porte:** **S**. Régua: Editorial da #7, 218 palavras; teto proposto 250 por conta candidata.
- **Voz:** `gus@glyfesse:~/editorial$`; tudo ao líder. **Escreve por último**, com a edição inteira como insumo.
- **Quem escreve:** `narrative-writer`. **Quem revisa:** `revisor-textual`.
- **Vai ao líder:** as contas candidatas e a carta inteira.
- **Aceite:** zero `pixel`, `sprite`, `código`, `commit`, `repositório`, `frame` (grep `-w`); duas ou três contas
  marcadas `CONTA-A`, `CONTA-B` (e `CONTA-C`); passo 5 comum.
- **Travas:** T5, T6, T7, T8.

### 4.7 Seção 7, Cemitério: a lápide do "4 a 8 horas"

- **Decisão:** D8 (uma lápide; epitáfio do líder) e D3 (a pedra não afirma a origem).
- **Ângulo (PROPOSTA):** uma pedra, curta, que rima com a da ordem que nunca foi dada
  (`SITE/src/content/edicao-7/pt/sec-07.php:26`), sem repeti-la.
- **Entra:** a pedra com o nome do número, as datas da PQ4 (sem data de nascimento; morte em 05/09) e o epitáfio **em branco**, com o marcador
  `EPITAFIO-DO-LIDER`; uma linha de ponte para a pedra da #7.
- **Fatos:** a saída dos documentos, 05/09 16:55 (42531a9): `VER:22`; a reescrita da regra, 11/10 15:21 (07d3667):
  `VER:52`; a primeira aparição no registro, 21/08 22:13 (81a8ef1): `VER:21`, só o fato de commit.
- **Não diz:** quem pôs o número lá (T14); "nascido em 15/05" ou qualquer data anterior a 21/08 (`VER:58`); data de nascimento (PQ4: a pedra diz "no registro desde 21/08").
- **Porte:** **S**. Régua: Cemitério da #7, 175 palavras para duas pedras; teto proposto 100.
- **Voz:** revista, voz meta do editor; se houver fala do Gus, `gus@glyfesse:~/cemiterio$`, ao líder.
- **Quem escreve:** `technical-writer`. **Quem revisa:** `revisor-textual`.
- **Vai ao líder:** o epitáfio (ele escreve); a peça.
- **Aceite:** `EPITAFIO-DO-LIDER` aparece uma vez por língua e nenhum epitáfio foi escrito; passo 5 comum.
- **Travas:** T1, T6, T9, T14.

### 4.8 Seção 9, Errata: a revisão de verdade da #7 e a nota seca da D9

**(a) A revisão (PQ5 respondida: sim, revisar a #7), `revisor-textual`, só leitura:**

1. Ler `SITE/src/content/edicao-7/pt/*.php` e `SITE/src/content/edicao-7/en/*.php`, seção a seção, contra as fontes
   citadas nas Notas de produção de cada `SITE/docs/content/edicao-7-*.md` e contra `SITE/docs/editorial/PAUTA-EDICAO-7.md`.
2. Para cada possível erro: `arquivo:linha` publicado, o texto publicado, a fonte que o contradiz (`arquivo:linha`),
   severidade (CRÍTICO, MÉDIO, MENOR). Nada de estilo: só fato, data, número, nome, tradução que muda o sentido.
3. Gravar em `/var/tmp/ed8-errata/RELATORIO.md`, incrementalmente. **Não corrigir nada.**
4. Já conhecidos e fora desta revisão: o item `TODO-LINHAS-CITADAS` do `SITE/TODO.md` (citações internas da pauta e
   dos briefs da #7, não do texto publicado).

O main reconfere cada achado na fonte antes de qualquer copy (L-05 do site). Achado confirmado vira Errata no molde
da #5 (`SITE/docs/content/edicao-5-errata.md`); nenhum, vazio com graça.

**(b) A nota seca da D9, `ux-writer`, no arquivo das copies curtas:** o pedido de 15/08 à Anthropic foi fechado em
14/09, às 19:15, por um robô de inatividade, sem nenhum comentário humano. Fatos: `VER:35`, `VER:36`, `VER:37`. Modo
de citar: o da #6 (A11). **Não diz:** "ninguém leu" (um humano pôs um rótulo em 17/08, `VER:37`); o login desse
humano; adjetivo; ironia. **Não se chama de erro** (pauta §3.1).

- **Porte:** nota da D9, uma ou duas frases por língua.
- **Vai ao líder:** a lista de achados confirmados (se houver) e a nota.
- **Aceite da nota:** a data e a hora iguais a `VER:35`, convertidas; zero `ninguém leu`, `nobody read`; passo 5 comum.

### 4.9 Seção 10, Classificados: a bateria, só no mundo

- **Decisão:** D6, "Só no mundo do jogo": um anúncio novo, sem número nem regra, com GATE-SPOILER.
- **Ângulo (PROPOSTA):** um anúncio in-world que rime com o tema (o que parece cheio e não está), ao lado do anúncio
  de baterias que se repete da #5 à #7 (`SITE/src/content/edicao-7/pt/sec-10.php:19`), sem explicar a mecânica.
- **Fonte:** issue 8, comentário 5532222940 (03/09 18:13), em `PRIV/fontes/issue-8-0309.txt` (O7). Está **fora da
  tabela verificada**; a O7 confere e registra.
- **Não diz:** nada da mecânica descrita em `PRIV/fontes/issue-8-0309.txt` além do que um vendedor do mundo diria
  (T8, T12).
- **Trava de onda 0:** O7, lacuna 4. **Se a frase entre aspas do comentário de 03/09 for do Gus Dragon, PARE:** o
  main leva ao líder antes (crédito, L-24), e o anúncio não se escreve sem a resposta.
- **Porte:** **S**, um anúncio, uma ou duas linhas por língua.
- **Voz:** fala in-world, no formato atual `gus@glyfesse:~/classificados$` ou de outro anunciante do mundo, ao líder.
  O literal reusado da #1 mantém o formato antigo e não se mexe.
- **Quem escreve:** `ux-writer`. **Quem revisa:** `revisor-textual`; `compliance-legal` (spoiler).
- **Vai ao líder:** o anúncio (GATE-SPOILER e GATE-COPY).
- **Aceite:** zero dígito no anúncio (`/usr/bin/grep -c '[0-9]'` no bloco dá 0); passo 5 comum.
- **Travas:** T5, T6, T7, T8, T12.

### 4.10 Seção 11, HQ nova: o que vem depois do "tudo certo"

- **Decisão:** D12, "HQ nova da revista"; roteiro ao líder.
- **Ângulo (PROPOSTA):** três quadros na tela de fósforo verde, continuação da HQ da #7, que terminava em "resultado:
  tudo certo" (`SITE/src/content/edicao-7/pt/sec-11.php:44`): agora a tela diz "pronto", e o quadro seguinte mostra o
  que o "pronto" não mediu. Sem personagem em cena, como a da #7.
- **Roteiro, `narrative-designer`:** estrutura de três quadros (o que a tela mostra, o texto de terminal, o silêncio
  entre eles). É estrutura, não prosa polida (L-76 global). Texto de tela em ASCII, sem acento (regra tela e papel,
  `PIPELINE-EDICAO.md` §4, S4). **Se o roteiro precisar de fala de personagem, PARE e pergunte.** Molde:
  `SITE/docs/content/edicao-7-hq-roteiro.md`. Saída: `SITE/docs/content/edicao-8-hq-roteiro.md`.
- **Divisória:** a HQ não reconta a janela que congelava nem usa "1 de 30" (é da Galeria e do brinquedo); não usa nome
  de arquivo, commit ou sessão reais.
- **Arte, `frontend-engineer`, onda 4 (M2):** só CSS sobre o componente CRT, com o escopo de classe que a #7 criou
  para o terminal em 390 (`crt-v7`, já usada em `SITE/src/content/edicao-7/pt/sec-11.php`); a classe da #8 se decide
  no M1. Nenhuma imagem, nenhum sprite.
- **Quem revisa:** roteiro, `revisor-textual` e o líder; arte, `qa-engineer`.
- **Vai ao líder:** o roteiro (GATE-CONTEUDO), o render (GATE-RENDER).
- **Aceite:** três quadros; zero `<img`; render em 390 sem rolagem horizontal (`scrollWidth` igual a `clientWidth`,
  medido pelo `qa-engineer`); o Expediente declara a HQ (§4.13).
- **Travas:** T6, T8, L-09 (declaração).

### 4.11 Seção 12, Próximos Lançamentos: a linha datada da D10

- **Decisão:** D10, "Linha datada".
- **Entra, `ux-writer`, nas copies curtas:** a linha do root sem prazo, que continua a da #7
  (`SITE/src/content/edicao-7/pt/sec-12.php:9`), e **uma linha datada**: a #6 publicou, valendo em 20/08, que não
  haveria versão nova da biblioteca até ela cobrir janela, entrada, contexto gráfico e texto
  (`SITE/src/content/edicao-6/pt/sec-12.php:12`); depois do recomeço contado na #7, a biblioteca publicou 19 versões
  de 05/09 a 10/10, a primeira por decisão do líder (`VER:28`; a contagem passa por O4).
- **Não diz:** que foi erro (não é Errata); o que a v0.6.1.0 cobre (lacuna 6), salvo se O7 fechar; a refundação além
  de citá-la.
- **Porte:** **S**. **Voz:** `root@glyfesse:~/proximos$`, ao líder.
- **Aceite:** o número 19 e as duas datas iguais a `VER:28` e a `contagens.md`; zero `erro`, `errata`, `mistake`
  (grep `-w`); passo 5 comum.

### 4.12 Brinquedo, na Galeria: a janela de 30 quadros que trava no primeiro (D14, PQ2)

- **Decisão:** D14, texto livre do líder: a opção 1, com explicação na legenda para o leitor não escrever ao suporte
  dizendo que está quebrado.
- **Comportamento (PROPOSTA ao GATE-LENTE):** uma janela desenhada em CSS; dentro, um quadrado verde anda em 30 passos
  (`steps(30)`) e recomeça; um interruptor, que é um `<input type="checkbox">` real com `<label>`, liga o "modo
  setembro": a animação para e o quadrado fica no quadro 1, como a janela do GlintFx ficava no Linux até o conserto
  de 09/10 (`VER:45`). Desligar o interruptor devolve os 30 quadros. **Sem JavaScript** (a opção que o líder escolheu): o
  estado mora no `:checked` e em seletor de irmão ou `:has()`, como o CRT desligável da casa
  (`MEM/guards_crt_cafe_motion.md`).
- **O quadrado:** é a mesma peça que se move na cena da primeira imagem (A5), em verde de fósforo; **não** é o
  quadrado do jogo (azul) e não é o Gus.
- **A legenda (obrigatória, `ux-writer`, ao GATE-COPY):** voz da revista, curta, nas duas línguas. Tem de dizer, sem
  jargão: que o quadrado parado é de propósito; que é assim que a janela do GlintFx ficava no Linux até o conserto de
  09/10; que não é defeito da página e não precisa ser avisado. Para quem pede menos movimento (PQ3, respondida), a legenda diz que os 30 quadros aparecem lado a lado, parados.
- **Menos movimento:** com `prefers-reduced-motion: reduce`, nada se anima; o que aparece é, pela PQ3 (respondida): os 30 quadros lado a lado, parados, como uma tira, e o interruptor apaga os 29 últimos.
- **Ordem de serviço, `frontend-engineer`, onda 4 (M3), TDD (L-13 do site; L-35 global):**
  1. Ler o bloco do CRT desligável no `SITE/public_html/assets/css/edicao.css` (achar por `/usr/bin/grep -n 'has(' ...`)
     e o molde de partial à mão `SITE/src/content/edicao-7/pt/sec-17.php`.
  2. **Não há lógica em JavaScript** a extrair, porque a peça não tem JS. O teste é **de estrutura**, criado
     **primeiro**: `SITE/tests/janela-30-quadros.test.php` (molde de asserção: `SITE/tests/apoio/afirmar.php`), que lê o
     partial da seção 6 (Galeria, PQ2), pt e en, e o bloco de CSS escopado, e exige: (a) um `input type="checkbox"` com `id` e um
     `<label for>` com o mesmo `id`; (b) o elemento da legenda presente e não vazio; (c) zero `<script` no bloco do
     brinquedo; (d) no CSS, `steps(30` sob o escopo do brinquedo; (e) um bloco `prefers-reduced-motion` sob o mesmo
     escopo; (f) a regra do estado ligado tira a animação (`animation: none` ou equivalente) sob o escopo.
  3. Rodar `php /home/petrus/IDrive/Documentos/projetos_claudebrain/Projects/site_gusworld/tests/janela-30-quadros.test.php > /var/tmp/ed8-janela-red.txt 2>&1; echo $?`.
     **Saída esperada: diferente de 0.** Se der 0, PARE: o teste não testa nada.
  4. Escrever o partial e o CSS (bloco novo no fim de `edicao.css`, comentado com a seção e "edição #8"; **nenhuma regra
     existente se altera**).
  5. Rodar o comando do passo 3. **Saída esperada: 0** e a linha `ALL GREEN`.
  6. Sabotagem de estreia (L-27 e L-36 globais), numa cópia fora da árvore: tirar o `steps(30` da cópia do CSS e ver o
     teste reprovar.
  7. Subir o `PISO_ARQUIVOS` de `SITE/scripts/testes.sh` para o número real de arquivos de teste, contado com `ls`
     (molde: `BRIEFS-EDICAO-7.md` §4.10, passo 7).
  8. Avisar o main e esperar a vez para a suíte completa (trabalho pesado).
- **Proibido:** JavaScript de qualquer tipo; three.js (`MEM/project_d_webgl_so_na_tela.md`); dependência de terceiro;
  imagem; armazenar dado do leitor.
- **Quem revisa:** `qa-engineer`: print em 390 e 1280, pt e en, com e sem `prefers-reduced-motion`; o interruptor
  operado pelo teclado (Tab e espaço) e o foco visível.
- **Vai ao líder:** a legenda e os rótulos (GATE-COPY) e o render (GATE-RENDER).
- **Aceite:** os códigos de saída dos passos 3 e 5 no relatório; a sabotagem reprovou; zero `<script` no partial do
  brinquedo; o print sem animação mostra a legenda; o marcador `BRINQUEDO-JANELA-30` some da seção depois da montagem.
- **Travas:** L-13 do site, L-35 e L-36 globais, T6.

### 4.13 Copies curtas e Expediente

**`ux-writer`**, um arquivo só, `SITE/docs/content/edicao-8-copies-curtas.md`, uma peça por bloco `## pt-BR` / `## EN`
(molde e tabela de ocorrências: `SITE/docs/content/edicao-7-copies-curtas.md`). Peças, na ordem das ocorrências:

1. **Nota (seção 5):** continua *"Código do jogo: nenhum, até 3 de setembro"* (`SITE/src/content/edicao-7/pt/sec-05.php:7`).
   **Trava:** O3 (lacuna 5). Sem ela, a linha não se escreve.
2. **Detonado (seção 8), vazio com graça:** continua *"Volta quando houver por onde começar."*
   (`SITE/src/content/edicao-7/pt/sec-08.php:4`). Re-gate sempre. Trava: O3, porque código de jogo antes de 15:23 muda
   o "não existia código".
3. **Errata (seção 9):** a Errata da §4.8 (a), ou o vazio com graça; e a nota seca da D9, §4.8 (b).
4. **Cartas, vazio com graça**, só se a D7 não passar.
5. **Classificados (seção 10):** o anúncio novo da §4.9 e o reuso do literal de sempre.
6. **Próximos (seção 12):** §4.11.
7. **Pôster (seção 13):** a primeira imagem do GlintFx, com a legenda aprovada e o crédito ao GlintFx (PQ6, que altera a D5; PQ7, só o crédito).
8. **Brinde e Cupom (seções 14 e 15):** reuso, como na #7.
9. **Legenda e rótulos do brinquedo:** §4.12.
10. **Expediente, linhas novas:** (a) a primeira imagem, desenhada por código do programa de exemplo de uma biblioteca
    escrita com agentes de IA, e a linha de crédito ao GlintFx (PQ7: só o crédito, sem parecer de licença; L-09 e L-10 do site); (b) a HQ: roteiro e arte de
    agente de IA, aprovados pelo editor; (c) as traduções para o inglês, de agente de IA, aprovadas pelo editor; (d) o
    crédito do Gus Dragon nos dois papéis (T3), como pede a linha da seção 19 no mapa da pauta §3; (e) o brinquedo não ganha linha
    própria, porque o rodapé de toda página já declara que o código é feito com Claude (precedente da Q2 da #7). (f) A capa é arte gerada no Grok (PQ10), com a linha "Prompt: Claude · Imagem gerada: Grok Imagine", como o pôster da #7.
11. **Nota do editor (voz do root):** responde à da #7 (`SITE/src/content/edicao-7/pt/sec-19.php:35`). O texto é do
    líder (pauta §6, item 3): o bloco traz o marcador `NOTA-DO-EDITOR-PENDENTE` e até três opções marcadas PROPOSTA,
    para ele escolher ou ditar. Pela D3, nenhuma opção afirma a origem do número.
12. **Dek:** fecha com a frase de janela no molde da #7, por exemplo "Esta edição vai de 4 de setembro a 11 de
    outubro." (pauta §7), PROPOSTA.

**Todas vão ao GATE-COPY; os vazios re-gate sempre.** **Aceite:** um bloco pt e um en por peça; os marcadores de
pendência listados nas Notas; passo 5 comum.

### 4.14 Capa, índice, card social e o título

**`visual-design-director`** (arte) e **`frontend-engineer`** (montagem), onda 4 (M4). Manchete **"Pronto Não É
Pronto"** (D11), en "Done Is Not Done" (PQ1, respondida), **as duas medidas em 390 na O6 antes da arte**. Capa: arte gerada no Grok (PQ10, respondida), a partir de um prompt completo que o `visual-design-director` escreve e o líder gera; crédito "Prompt: Claude · Imagem gerada: Grok Imagine", como no pôster da #7. Pela D5, a
primeira imagem não entra na capa nem no card. Card social pt e en, 1200 por 630, com a linha `voz` no marcador
`CARD-VOZ-PENDENTE` (voz do Gus, ao GATE-CAPA, opções do `ux-writer`). Índice com `↩ a banca` primeiro e os três links
fixos no fim.

**Aceite:** print em 390 e 1280 pelo `qa-engineer` no Gecko; manchete conforme a medida da O6; onde o título sair em
fonte pixel, 15px ou mais (o "N" de "Não"); nenhum nome de pessoa nem caminho de máquina na arte.

### 4.15 Seção 16, A Entrevista: BLOQUEADA

**Estado:** bloqueada pela decisão do líder *"Espera o perfil"*. Nenhuma pergunta e nenhuma resposta se escrevem
nesta revisão, e nenhum agente é despachado para ela. O que existe é só o lugar:

- Na receita da montagem (M1), a seção 16 fica com o marcador `ENTREVISTA-PENDENTE`, sem texto.
- Quando a sessão do jogo avisar pelo bus que o perfil do Bento fechou, o planejador escreve o brief de verdade (método
  da pauta §9: dois agentes de persona; o entrevistado nunca vê os `//`; GATE-SPOILER), e o prefixo do entrevistado já está
  definido (PQ11, respondida: `bento@`).
- No GATE-GO, pela D4, o líder decide se a edição espera ou sai sem a Entrevista.

### 4.16 O que este documento NÃO cobre

A ficha em `data/edicoes.php`, o uptime, as auditorias e o release seguem a pauta §13, ondas 4 e 5, e o
`PIPELINE-EDICAO.md` §1.5. A #9 nasce em rascunho no mesmo commit que publicar a #8.

---

## 5. Perguntas de produção ao líder (PQ)

Vão pelo AskUserQuestion, até quatro por rodada, a recomendada primeiro, com o termo técnico explicado na hora (L-03 e
L-07 do site). O texto que fica de fora daqui por spoiler ou por ser do Gus Dragon vai dentro da pergunta.

| # | Pergunta | Opções (recomendada primeiro) | Quando | Resposta do líder (21/12/2026) |
|---|---|---|---|---|
| **PQ1** | **Qual é o título em inglês?** | **(a) "Done Is Not Done"** (mesma forma do português, quatro palavras). (b) "Done Isn't Done". (c) "Ready Is Not Ready". Todas medidas em 390 na O6 antes da escolha | antes da O6 terminar | "Done Is Not Done" (Recomendada) |
| **PQ2** | **Onde mora o brinquedo?** | **(a) Na Galeria, logo depois do item da janela que parava** (é o mesmo defeito; a seção 6 passa a ser feita à mão nesta edição, A9). (b) Na Programação, como o da #7 (mas o caso de lá é outro defeito). (c) Peça própria entre a Galeria e o Cemitério | antes do brief da Galeria | Na Galeria (Recomendada) |
| **PQ3** | **O que vê quem pediu ao aparelho menos movimento?** Para essa pessoa nada se anima, então ela veria o quadrado sempre parado, que é justo o "está quebrado" que a D14 quer evitar | **(a) Os 30 quadros lado a lado, parados, como uma tira, e o interruptor apaga os 29 últimos.** (b) Só o quadro 1, com a legenda explicando por que está parado | antes do M3 | Os 30 quadros lado a lado (Recomendada) |
| **PQ4** | **Que datas vão na lápide do "4 a 8 horas"?** A D3 proíbe afirmar a origem | **(a) Nascimento sem data ("no registro desde 21/08"); morte em 05/09, quando saiu dos documentos.** (b) Morte em 28/08, quando o senhor o derrubou. (c) Morte em 11/10, quando a regra foi reescrita | GATE-LENTE do Cemitério | Sem nascimento, morte 05/09 (Recomendada) |
| **PQ5** | **A Errata da #8 faz uma revisão de verdade da #7 publicada, pt e en, contra as fontes?** Paga o pensamento da #7 ("nenhum erro achado também sai quando ninguém olhou direito"); custo só de leitura | **(a) Sim, revisão só de leitura, achados conferidos pelo main.** (b) Não; Errata vazia com graça | antes da onda 2 | Sim, revisar a #7 (Recomendada) |
| **PQ6** | **O pôster da #8:** pela D5 a primeira imagem não vai ali | **(a) Uma imagem que o senhor entregar, declarada no Expediente como na #7.** (b) Vazio do pool | antes do M6 | "no gus lê o bus é apenas uma referência textual. A imagem vai no poster central" (texto livre, verbatim; altera a D5) |
| **PQ7** | **Licença e crédito da primeira imagem:** ela é saída de um programa feito com o GlintFx, que é AGPL-3.0, e a fronteira de licença entre os repositórios segue aberta (`FRONTEIRA-REPO`) | **(a) Parecer do `compliance-legal` antes da montagem, e a linha pronta vem ao senhor.** (b) Só o crédito como saída do GlintFx, sem linha de licença | antes do M5 | Só o crédito |
| **PQ8** | **Se uma das contas do Editorial for o silêncio do bus**, ela conta os dias? | **(a) Não: aponta o silêncio sem contar, e o "finalmente" fica com a seção 18.** (b) Conta os dias, e a seção 18 muda de fecho | GATE-CONTEUDO do Editorial | Sem contar; Bento removível (Recomendada) |
| **PQ9** | **O Editorial fala do Bento?** A entrevista pode não chegar a tempo (D4) | **(a) Um parágrafo removível sobre ele, que só fica se a entrevista entrar.** (b) Não fala dele | antes do brief do Editorial | Sem contar; Bento removível (Recomendada) (resposta conjunta com a PQ8) |
| **PQ10** | **A capa:** pela D5 a primeira imagem não é capa, e a janela parada saiu da lista por repetir o brinquedo | **(a) Arte tipográfica em CSS do número que caiu, que é a reportagem de capa.** (b) Arte que o senhor entregar | GATE-CAPA | "me de um prompt completo que gero no grok" (texto livre, verbatim) |
| **PQ11** | **Prefixo do Bento na entrevista** (não bloqueia; só quando houver perguntas) | **(a) `bento@glyfesse:~/entrevista$`** (precedente `jaci@`, primeiro nome). (b) `requiem@glyfesse:~/entrevista$` (precedente `volt@`, apelido) | GATE-CONTEUDO das perguntas | bento@ |
| **PQ12** | **Só se a O5 achar que o Gus Dragon não foi avisado da mudança no medidor:** quem avisa? A revista não pode ser o primeiro aviso (L-15 do site) | **(a) O main pede pelo bus à sessão do jogo, que fez a mudança, e a peça vai para a #9.** (b) O site comenta na issue dele. (c) O senhor conta a ele | depois da O5 | Não perguntada. Só se aplica se a O5 achar que o Gus Dragon não foi avisado; nesse caso, é perguntada depois da O5 |

---

## 6. Onda 0: as tarefas antes de qualquer peça (em ordem)

**Toda tarefa de agente recebe a §3.2 colada.** As tarefas do main gravam o que medirem em `PRIV/fontes/` (fora do
versionamento), com o comando e a hora, para virar fonte dos escritores.

### Ordem e paralelismo (máximo de 4 agentes vivos; 1 trabalho pesado por vez)

| Bloco | Tarefas | Quem | Pode correr junto com | Pesado? |
|---|---|---|---|---|
| A | O1 (tabela, feita), O2 (bus, primeiro o Gus Dragon) | main | nada antes da O2 | não |
| B | O3 (extensão até 15:23), O4 (contagens), O5 (D7), O7 (lacunas), O8 (ledger), O9 (fontes do GitHub) | main | a O6 | não |
| B | O6 (título em 390) | `qa-engineer` | o bloco B do main | **sim**: o único pesado da onda |
| C | O10 (primeiro despacho: a Reportagem) | main | n/a | não |

**Dependências:** a O2 vem antes de tudo, porque o que for do Gus Dragon se responde primeiro (L-24 do site). A O6
mede o inglês escolhido na PQ1 ("Done Is Not Done"), e só esse par. A O10 depende de O2, O3, O4, O7 (lacuna 8) e O9. O brief das Cartas depende da
O5; o da Galeria, só da O3 (a PQ2 está respondida); o do classificado, da O7 (lacuna 4); as copies 1 e 2, da O3 (lacuna 5).

### O1. A tabela verificada no lugar durável (FEITA)

A cópia está em `PRIV/` (`ed8-verificado.md`, `ed8-material.md`, `cdn-c2pa.md`). Conferir só:
`git -C /home/petrus/IDrive/Documentos/projetos_claudebrain/Projects/site_gusworld check-ignore -v resources/arquivo_pessoal_petrus/edicao-8/ed8-verificado.md`
→ esperado: `.gitignore:6:resources/arquivo_pessoal_petrus/` e o caminho. Outra saída: PARE, a pasta estaria
versionável.

### O2. Ritual do bus, o Gus Dragon primeiro, e a recontagem (main)

1. `git -C /home/petrus/IDrive/Documentos/projetos_claudebrain/gusworld_ia_autocomm pull` → esperado: termina sem
   erro. Se falhar, PARE.
2. Ler `inbox/site/`, as issues e as discussions novas (L-16 e L-24 do site); o que for do Gus Dragon se responde
   antes de qualquer outra coisa, com o ack do `PROTOCOL.md`.
3. Recontar as mensagens para `site` de 04/09 00:00 a 11/10 15:23, nas pastas `archive/` e `inbox/*/archive/`, pelo
   método da #7 (padrão `^(para:.*site|Data: .*Destinos:.*site)`), filtrando pelo carimbo do nome do arquivo:
   ```
   B=/home/petrus/IDrive/Documentos/projetos_claudebrain/gusworld_ia_autocomm; P=/home/petrus/IDrive/Documentos/projetos_claudebrain/Projects/site_gusworld/resources/arquivo_pessoal_petrus/edicao-8/fontes; mkdir -p "$P"; for f in $B/archive/*.md $B/inbox/*/archive/*.md; do b=$(basename "$f"); k=$(printf '%s' "$b" | sed -nE 's/^([0-9]{8})-([0-9]{4}).*/\1\2/p; s/^([0-9]{4})-([0-9]{2})-([0-9]{2})-.*/\1\2\30000/p'); [ -n "$k" ] && [ "$k" -ge 202609040000 ] && [ "$k" -le 202610111523 ] && /usr/bin/grep -qE '^(para:.*site|Data: .*Destinos:.*site)' "$f" && echo "${f#$B/}"; done | sort -u > "$P/bus-n.txt"; /usr/bin/wc -l < "$P/bus-n.txt"
   ```
   (sem `cd`, por caminho absoluto: um gancho da máquina nega escrita no mesmo comando que faz `cd`. Ensaiado por mim no
   clone local sem pull, com saída só na tela: deu 1.) → esperado: **1**, a linha
   `archive/20261011-0029-glintfx-primeira-imagem.md`. Outro número: o N da §4.5 muda para o medido, e o main registra.
   Piso: zero é varredura quebrada (L-36 global); conferir que o laço viu arquivos (`ls $B/archive/*.md | /usr/bin/wc -l`
   maior que 0).

### O3. Estender a tabela verificada até 11/10 15:23 (main, só leitura)

Gravar as linhas novas no fim de `VER`, numa seção "Extensão de 21/12: 11/10 00:00 a 15:23", no mesmo formato.

1. Comentários das issues 8 e 11 do bus de `2026-10-11T03:00:00Z` a `2026-10-11T18:23:59Z`: autor, hora GMT-3, uma
   linha do conteúdo (sem palavra do Gus Dragon na tabela; o texto dele vai para `PRIV/fontes/`).
2. Discussions do bus no mesmo intervalo, **com o comentário de 11/10 13:24 (16:24Z) da discussion #7** (A4): autor e
   o que diz. **Se for do Gus Dragon:** ack pelo pipe (L-24), e o main leva ao líder antes do brief da Galeria.
3. **Lacuna 5:** o primeiro commit com código de jogo no `JOGO/` de 04/09 a 11/10 15:23:
   `git -C /home/petrus/IDrive/Documentos/projetos_claudebrain/Projects/GusWorld log --since='2026-09-04 00:00 -0300' --until='2026-10-11 15:23 -0300' --reverse --stat --format='%h %ad %s' --date=iso > /var/tmp/ed8-jogo-log.txt 2>&1; echo $?`
   → esperado: `0`. Ler o log e achar o primeiro commit que toca código-fonte (não `docs/`). Registrar hash, hora e o
   critério usado. **[INF]** A versão que compila às 17:23 torna provável que haja código antes de 15:23.
4. GlintFx de 11/10 00:00 a 15:23: tags e commits (`git -C GLINTFX log` e `git -C GLINTFX tag --contains`, só leitura).
5. Refazer a conferência "o Gus Dragon não comentou no recorte" (`VER:66`) para o intervalo novo.

### O4. Reconciliar as contagens antes de qualquer número ir à página (main)

Para cada caso, medir por comando, gravar em `PRIV/fontes/contagens.md` o comando, a saída, a hora (`date '+%d/%m/%Y
%H:%M:%S'`) e o veredito **PODE IMPRIMIR** ou **NÃO IMPRIME** (T10). Casos (pauta, risco 4; `VER:59`, `VER:72`):

1. O total de regras do grupo no 81a8ef1 (`git -C JOGO show 81a8ef1:GODS_LAWS.md`, contar os cabeçalhos das regras
   depois de ver o formato; **não** chutar o padrão do `grep`).
2. As três contagens que as sessões escreveram e não batem entre si (as de `VER:20`, `VER:59` e a do comentário de
   06/09 da pauta, risco 4), e o percentual que depende delas.
3. "Três arquivos" contra as linhas em dois documentos (`VER:22`).
4. As 19 versões de 05/09 a 10/10 (`VER:28`), medidas de novo: `git -C GLINTFX for-each-ref --format='%(refname:short) %(creatordate:iso)' refs/tags`
   e filtro pelo intervalo; a tag que não é de versão fica fora (`VER:28`).
5. A distância entre 28/08 21:56 e 05/09 12:02 (`VER:72`): sete dias e catorze horas; "oito dias" não se imprime.
6. As contagens de commit (`VER:68-69`): só se alguma peça pedir; recomendação, não imprimir.

### O5. As duas conferências da D7 (main)

1. **O pedido original do Gus Dragon:** procurar no bus e no GitHub o texto dele sobre o medidor, antes de 06/09 09:38:
   issues e discussions abertas por ele e comentários dele de 01/09 a 06/09; arquivos `.txt` dele nas pastas `inbox/`;
   `git -C BUS log -p --since=2026-09-01 --until=2026-09-07`. Achou: gravar em `PRIV/fontes/medidor-pedido.txt`, com a
   fonte e a hora. Não achou: registrar onde procurou.
2. **Se ele foi avisado da mudança de 06/09 09:47:** procurar, depois desse horário, comentário ou mensagem a ele que
   fale da mudança (issue 8 e as dele; mensagens do bus para `site` e `gusworld`). Registrar em
   `PRIV/fontes/medidor-aviso.md`.
3. **As duas acharam:** o brief §4.4 se despacha. **Uma falhou:** a peça vai inteira para a #9, as Cartas viram vazio
   com graça, e, se a que falhou for a 2, a PQ12 vai ao líder. **O main não avisa o Gus Dragon por conta própria**, e
   nenhum plano usa a revista como primeiro aviso (L-15 do site).

### O6. O título medido em 390 (`qa-engineer`, pesado, sozinho)

1. Ler `SITE/scripts/preview-router.php` (o router que mostra uma edição em rascunho sem gravar em `data/edicoes.php`;
   ele carrega os arquivos por caminho relativo à própria pasta, `__DIR__`, então a cópia do passo 2 troca esses
   caminhos pelo caminho absoluto de `SITE/`, ou não carrega nada)
   e `SITE/src/lib/render-edicao.php`.
2. Criar, **fora do repositório**, `/var/tmp/qa-ed8/titulo/router.php`: cópia do router que, na cópia em memória da #8,
   põe `estado` publicada **e** `titulo_pt` e `titulo_en` com o candidato lido de uma variável de ambiente. Nunca gravar
   em `data/edicoes.php`. Se a banca (a página inicial) não renderizar pela mesma injeção, medir só a página da edição
   e relatar.
3. Para cada candidato (pt "Pronto Não É Pronto"; en "Done Is Not Done", escolhido na PQ1), larguras 390 e 1280: capturar com o Firefox
   headless (`--new-instance --profile /var/tmp/qa-ed8/perfil`, `--screenshot` absoluto), um por vez.
4. Medir rolagem horizontal e o número de linhas do título pela técnica da M9 da #7 (`BRIEFS-EDICAO-7.md` §8, M9,
   passo 3): `curl` da página, script injetado fora do repo que escreve `scrollWidth`, `clientWidth` e a altura do
   título dividida pela altura de linha, captura por `file://`. Esperado: `scrollWidth` igual a `clientWidth`.
5. Onde o título sair em fonte pixel, conferir o tamanho: 15px ou mais (o "N" de "Não").
6. Abrir e olhar cada print (L-02 e L-23 do site). Matar o servidor pelo PID.

**Pode tocar:** só `/var/tmp/qa-ed8/`. **Proibido:** o repositório. **Aceite:** tabela candidato × largura × linhas ×
`scrollWidth`/`clientWidth`, com o caminho de cada print; o main reconfere e leva ao líder (L-06 do site).

### O7. As lacunas vivas (main)

- **Lacuna 4:** ler o comentário 5532222940 da issue 8 (03/09 18:13) inteiro, gravar em
  `PRIV/fontes/issue-8-0309.txt`, e registrar quem escreveu a frase entre aspas. Acrescentar a linha a `VER` **no fim**, numa seção nova
  "Conferida na onda 0, fora da janela" (T9: `VER` só cresce no fim).
- **Lacuna 6:** o que a v0.6.1.0 cobre, pelo `CHANGELOG.md` do GlintFx na tag (só leitura). Só pesa se a linha da D10
  disser o que a biblioteca cobre; a recomendação é não dizer.
- **Lacuna 8:** quem disse a frase citada no comentário de 11/10 18:23:52Z da issue 11: ler o comentário inteiro.
- **Lacuna 10:** o Bento no alcance e no lote: a mensagem de 20:05 não diz (A2). Pedir pelo bus à sessão do jogo,
  sem classificar a prioridade do pedido (L-16 do site), ou esperar o aviso do piloto.

### O8. A linha velha do ledger (main, memória)

Em `MEM/HISTORICO_GUS_ECOSSISTEMA.md`, a última linha (21/12) diz que a #8 espera a entrevista do Cauã; o líder fixou o
Bento (pauta, risco 11). Corrigir antes de qualquer agente ler o ledger como fonte.

### O9. As fontes que só existem no GitHub, para os escritores (main)

Gravar em `PRIV/fontes/`, a partir da API (UTC convertida para GMT-3 em cada cabeçalho):

- `issue-11.txt`: a abertura e os comentários até 11/10 18:23:59Z.
- `issue-8.txt`: os comentários 5556962677, 5558727124, 5559266256, 6013456869, 6053343238 e 6102124887.
- `86852.txt`: os campos de `VER:35-37` (estado, motivo, datas, eventos), **sem o login de quem pôs o rótulo**.

Os escritores leem daqui, nunca pela API. **Nenhum desses arquivos entra no repositório** (T4).

### O10. Primeiro despacho (main)

Depois de O2, O3, O4, O7 (lacuna 8) e O9: despachar a Reportagem (§4.1) sozinha, com a §3.2 colada e os caminhos de
`PRIV/fontes/`.

---

## 7. Respostas do líder às perguntas de produção

(Respondidas em 21/12/2026, entre 22:00 e 22:20. O rótulo da opção escolhida, verbatim, está na coluna "Resposta do líder" da §5 e na pauta §16.)

---

## 8. Onda 4: ordens de serviço M0 a M9 (ESBOÇO)

**Esboço, não ordem pronta:** escrevi esta seção antes de qualquer texto aprovado e sem rodar nada. Antes de despachar
cada M, o main confere caminhos e linhas contra a árvore real e completa os passos com o molde da #7
(`BRIEFS-EDICAO-7.md` §8), que é a referência de cada um. **Toda ordem se despacha com a §3.2 colada. Nenhuma reescreve
texto aprovado.** O main commita ao fim de cada M, citando `ED8-PAUTA`, depois de `git diff --cached --stat`.

### 8.1 Ordem e paralelismo (máximo de 4 agentes vivos; 1 trabalho pesado por vez)

| Etapa | Tarefa | Quem | Corre junto com | Pesado? |
|---|---|---|---|---|
| 1 | **M0** controle: a referência de render da #5, da #6 e da #7 se reproduz? | `qa-engineer` | M1 | **sim** |
| 1 | **M1** receita, conversor e seções à mão | `frontend-engineer` | M0 | não |
| 2 | **Cadeia do `edicao.css`, EM SÉRIE: M2 (HQ), depois M3 (brinquedo)**, e o papel das Cartas se a D7 passar | um agente por vez | M4, M5 | não |
| 2 | **M4** capa e cards | `visual-design-director` | a cadeia, M5 | **sim**, só nos renders |
| 2 | **M5** a primeira imagem no pôster (seção 13) | `frontend-engineer` (outra instância) | a cadeia, M4 | não |
| 3 | **M6** pôster com a primeira imagem (PQ6) e as linhas do Expediente | `frontend-engineer` | nada pesado | não |
| 4 | **M7** comparação de hash da #5, da #6 e da #7 | `qa-engineer` | nada | **sim** |
| 5 | **M8a** ficha, ainda em rascunho | `backend-engineer` | nada | **sim**, na suíte |
| 6 | **M9** QA da edição inteira | `qa-engineer` | nada | **sim** |
| 7 | GATE-RENDER, GATE-CAPA, auditorias (L-09), GATE-GO (onde a D4 se decide) | líder; auditores | | |
| 8 | **M8b** publicação, só depois do GATE-GO | `backend-engineer`; o main commita | nada | **sim**, na suíte |

### 8.2 O que cada M faz, em uma linha, e o que a #8 muda em relação à #7

- **M0:** ainda não existe print de referência da #7 (a referência da #7 cobria só a #5 e a #6), então o M0 começa
  capturando-a, pelo método da M0 da #7, duas vezes, e só segue com os pares iguais. Depois: três edições já publicadas
  (#5, #6 e #7), pt e en, 390 e 1280: 12 pares
  de hash iguais antes de qualquer CSS novo.
- **M1:** receita `SITE/docs/content/receitas/edicao-8.php`; a seção 6 é feita à mão, fora do conversor (PQ2, A9); a seção 16 fica
  com `ENTREVISTA-PENDENTE`; o escopo de classe do terminal da #8 se decide aqui (a #7 usou `crt-v7`).
- **M2:** a HQ em CSS, no molde da M2 da #7, sem imagem.
- **M3:** o brinquedo, §4.12, com o teste de estrutura primeiro.
- **M4:** capa em arte gerada no Grok (PQ10: o líder gera a partir do prompt do `visual-design-director`) e cards; a manchete pela medida da O6; nada da primeira imagem.
- **M5:** copiar o PNG do bus para `SITE/public_html/assets/edicao-8/`, conferir o `sha256` da cópia contra o do arquivo
  do bus (nunca contra a produção, A8), conferir 640 por 480, **abrir e olhar** (L-02 do site), trocar o marcador
  `PRIMEIRA-IMAGEM`, que fica no pôster (seção 13, não na 18), com `alt` e a legenda aprovada, e o crédito ao GlintFx (PQ7: só o crédito).
- **M6:** pôster com a primeira imagem (PQ6); as linhas do Expediente (§4.13, peça 10); a linha do rodapé muda, porque a capa é arte gerada nova (PQ10).
- **M7:** os 12 hashes da M0 iguais depois da cadeia do CSS; sabotagem de estreia numa cópia fora da árvore.
- **M8a/M8b:** ficha com `data` `'2026-09-04'` (pauta §2), título, dek, frame, `og_image`; na publicação, a #9 nasce em
  rascunho no mesmo molde e as fixtures dos testes de rascunho migram de #8 para #9; varredura dos marcadores
  (`CARD-VOZ-PENDENTE`, `BRINQUEDO-JANELA-30`, `PRIMEIRA-IMAGEM`, `EPITAFIO-DO-LIDER`, `NOTA-DO-EDITOR-PENDENTE`,
  `CITACAO-GUS-DRAGON-PENDENTE`, e `ENTREVISTA-PENDENTE` se a entrevista entrar) com resultado 0; uptime com as duas
  pastas (`UPTIME-DIRS`); deploy do líder; o post linka `/pt/?ed=8` e **o líder posta**; aviso ao Gus Dragon (L-15).
- **M9:** QA da edição inteira, no molde da M9 da #7, mais: o brinquedo com e sem menos movimento e pelo teclado; a
  primeira imagem uma vez só na edição; nenhuma palavra do Gus Dragon fora das peças aprovadas.

---

## Nota final sobre o que este documento NÃO decide

As PQ1 a PQ11 da §5 foram respondidas em 21/12/2026, e a PQ12 segue condicional à O5. O epitáfio, o dek, a nota do editor, as falas e os pensamentos de personagem, a
legenda do brinquedo, os textos da HQ, a tradução e tudo do Gus Dragon vão aos gates dele. Nenhum agente aprova nada
disso.
