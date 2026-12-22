# Glyfesse #8: Copies curtas (este arquivo reúne as copies curtas da edição, uma peça por bloco)

## Seção 10, Classificado novo

> **Status: RASCUNHO v1, submeter ao líder (GATE-SPOILER e GATE-COPY).** Escrito pelo `ux-writer` em 21/12/2026, pela ordem de `docs/editorial/BRIEFS-EDICAO-8.md` §4.9 e pela D6 da pauta ("Só no mundo do jogo"). Nada aqui está aprovado; a tradução para o inglês é de agente e também vai ao líder.
> **Lacuna 4 verificada pelo main (21/12/2026 23:45):** a autoria da regra citada no comentário de 03/09 é da conta do líder, não do Gus Dragon (`VER`, última linha de 21/12 23:45).
> **Voz e rima:** anunciante anônimo do mundo, como os anônimos da #1 (sem prompt, sem nome), falando de dentro (T8, L-25). Conversa com o anúncio reusado do Gus, que compra baterias de cartas porque as boas somem rápido: este vende baterias que dizem vir cheias. A rima com o tema é o "cheias" dito e repassado, que ninguém no anúncio garante.
> **Não diz (D6, T12, L-24):** o que o GATE-SPOILER fixar; a lista fica fora do versionamento (L-09).
> **Montagem:** número do anúncio e classe `anon` à mão, como na #1, depois do último anúncio reusado, que não se mexe (brief §4.9). O ID de anúncio da linha de contato (`cbfdaeeb`) é inventado, como os da #1, e só tem letras de a a f, para seguir o molde sem dígito (o aceite pede zero dígito no anúncio); a escolha vai ao líder.
> **FATO x INFERÊNCIA:** o anúncio não usa nenhum fato de fora da ficção. A autoria da regra é FATO, verificado pelo main.

## pt-BR

**anônimo**

VENDO: baterias de cartas, mais baratas que as da loja. Vêm cheias. Pelo menos foi o que me disseram quando comprei.
Interessados: classificados@glyfesse.gu · Assunto: anúncio ID cbfdaeeb. A equipe Glyfesse repassa.

---

## EN

**anonymous**

FOR SALE: card batteries, cheaper than the shop's. They come full. At least, that's what I was told when I bought them.
Interested: classifieds@glyfesse.gu · Subject: ad ID cbfdaeeb. The Glyfesse team forwards it.

---

## Brinquedo, legenda

> **Status: RASCUNHO v1, submeter ao líder (GATE-COPY).** Escrito pelo `ux-writer` em 21/12/2026, pela ordem de `docs/editorial/BRIEFS-EDICAO-8.md` §4.12 (linhas 593 a 596) e pela D14 da pauta (verbatim em `docs/editorial/PAUTA-EDICAO-8.md:556-559`), com a PQ2 e a PQ3 (`PAUTA-EDICAO-8.md:563-564`). Nada aqui está aprovado; a tradução para o inglês é de agente e também vai ao líder. Só a legenda: os rótulos do interruptor (`BRIEFS-EDICAO-8.md:201` e `:620`) não estavam nesta ordem e seguem sem texto.
> **O que cada frase faz (D14; brief §4.12, linhas 593 a 595):** "Parou? É de propósito" diz que o quadrado parado é de propósito; "A página não está quebrada: ninguém precisa avisar a redação" diz, com a palavra do líder na D14, que não é defeito da página e que ninguém precisa avisar; a frase do interruptor diz que é assim que a janela do GlintFx ficava no Linux até o conserto de 9 de outubro; "Desligue..." diz como voltar; a última frase atende quem pediu menos movimento ao aparelho (PQ3).
> **Uma legenda só, verdadeira nos dois modos:** com movimento, o quadrado para na primeira imagem e as outras voltam quando se desliga; com menos movimento, a tira fica só com a primeira e as outras voltam (PQ3). A última frase é condicional e vale para todos, então a legenda pode ficar sempre visível, num elemento só (aceite (b) do brief, `BRIEFS-EDICAO-8.md:603`). A legenda segue o comportamento do brief §4.12 (`:585-596`), que ainda é PROPOSTA ao GATE-LENTE e não foi renderizado: se a montagem mudar o comportamento, a legenda muda junto.
> **Voz e glossário:** voz da revista, de fora; sem prompt, sem fala nem pensamento de personagem. Texto de papel, com acento (`docs/editorial/PIPELINE-EDICAO.md:197`). Imperativo, como as legendas dos brinquedos da banca (`src/i18n/pt.php:122`, `:170`, `:192`, `:233`). A palavra é "imagem" (en "image"), decidida, como na Galeria (`docs/content/edicao-8-galeria-bugs.md:17` e `:57`). "Interruptor" (en "switch") é o nome do controle, e o rótulo que vier tem de casar com ele. "A redação" (en "the newsroom") é o nome do contato no rodapé, "Fale com a redação" (`src/i18n/pt.php:265`; `src/i18n/en.php:258`), por onde o leitor escreveria. "Quadrado verde", e não "quadradinho", que é o nome do herói da banca (`src/i18n/pt.php:84`).
> **Números:** só a data e o 30. O 30 é o do brinquedo (D14; PQ3) é o número de passos do brinquedo.
> **Não diz (D14, T12):** o que o GATE-SPOILER fixar; a lista fica fora do versionamento (L-09). Sem linha de IA: o rodapé já declara o código (`BRIEFS-EDICAO-8.md:645-646`, item 10e).
> **Sugestões à montagem (não são copy):** ligar o interruptor à legenda por `aria-describedby`; `autocomplete="off"` no interruptor, para o navegador não devolvê-lo ligado quando o leitor recarrega a página, o que mostraria o quadrado parado a quem não ligou nada (INFERÊNCIA: comportamento conhecido do Firefox, não testado aqui); se a legenda sair em fonte pixel, 15px ou mais (`public_html/assets/css/edicao.css:574-579`). O texto não tem N maiúsculo nas duas línguas.
> **FATO x INFERÊNCIA:** FATO: a janela do GlintFx, no Linux, parava na primeira imagem até o conserto de 9 de outubro (`VER:45`, commit dd763772, 09/10 11:55; Galeria, linhas 17 e 37). Decisão do líder: o brinquedo, o interruptor e o que vê quem pede menos movimento (D14, PQ2, PQ3). INFERÊNCIA minha: que "Parou?" serve também a quem vê a tira parada por pedir menos movimento, e que "a redação" é a palavra que o leitor reconhece, por ser a do rodapé.

## pt-BR

Parou? É de propósito. A página não está quebrada: ninguém precisa avisar a redação. Ligue o interruptor e o quadrado verde fica parado na primeira imagem, como a janela do GlintFX ficava no Linux até o conserto de 9 de outubro entrar no código. Desligue e as outras imagens voltam. Em aparelhos ajustados para reduzir movimento, as 30 imagens aparecem lado a lado, paradas, e com o interruptor ligado fica só a primeira.

---

## EN

Stopped? It is on purpose. The page is not broken: no one needs to tell the newsroom. Flip the switch and the green square stops on the first image, as the GlintFX window did on Linux until the fix went into the code on October 9. Flip it back and the other images come back. On devices set to reduce motion, the 30 images appear side by side, still, and with the switch on only the first one stays.

---

## Brinquedo, rótulo do interruptor

> **Status: RASCUNHO v1, submeter ao líder (GATE-COPY).** Escrito pelo `ux-writer` em 22/12/2026, pela ordem de `docs/editorial/BRIEFS-EDICAO-8.md` §4.12 (`:620`, "a legenda e os rótulos") e pela mensagem do main de 22/12/2026, 00:10. Ocorrência 3 de `## pt-BR` e de `## EN` neste arquivo. Nada aqui está aprovado; a tradução para o inglês é de agente e também vai ao líder.
> **Siglas destes blocos:** `BUS/` é o clone do bus (`gusworld_ia_autocomm`, só leitura); `PRIV/` é `resources/arquivo_pessoal_petrus/edicao-8/`, fora do versionamento; `VER` é `PRIV/ed8-verificado.md`.
> **Onde entra:** o texto troca o marcador `ROTULO-INTERRUPTOR-PENDENTE` do `<label for="ed8-j30-interruptor">`, em `src/content/edicao-8/pt/janela-30-quadros.php:6` e `src/content/edicao-8/en/janela-30-quadros.php:6`. Este agente não editou esses arquivos.
> **Por que este texto:** "Interruptor" é a palavra da legenda ("Ligue o interruptor"; en "Flip the switch"), e "mostrar só a primeira imagem" é o que a legenda diz que acontece com ele ligado ("com o interruptor ligado fica só a primeira"; en "with the switch on only the first one stays"). Vale nos dois modos: com movimento, ligado, a janela fica na primeira imagem; com menos movimento, ligado, a tira fica só com a primeira. Um rótulo com "parar" não valeria no modo de menos movimento, em que nada anda.
> **Variante curta, se o líder preferir:** "Interruptor: só a primeira imagem" (en "Switch: first image only"), que também vale nos dois modos.
> **Medidas:** pt 41 caracteres, en 33. O rótulo sai em `ui-monospace` a 15px, na coluna ao lado do interruptor (`public_html/assets/css/edicao.css:3138-3141`); em 390px o pt deve quebrar em duas linhas, que cabem no `min-height` de 44px (INFERÊNCIA pela conta de largura, sem render: o `qa-engineer` mede). Não é fonte pixel, e não há N maiúsculo nas duas línguas.
> **Sugestões à montagem (não são copy; para o `qa-engineer` e o `accessibility-specialist`):** (1) `role="switch"` no checkbox faria o leitor de tela anunciar ligado e desligado, como a legenda diz, em vez de marcado e desmarcado (INFERÊNCIA, não testado aqui). Nesse caso o leitor já anuncia o papel do controle, e o rótulo pode perder o prefixo "Interruptor:" (fica "Mostrar só a primeira imagem"; en "Show only the first image"), para a palavra não soar duas vezes; o `qa-engineer` confere que palavra o leitor usa para o papel em português. (2) A janela (`janela-30-quadros.php:7`) tem `tabindex="0"` e nenhum nome, então o leitor de tela chega a um elemento focável sem nada a dizer. Se ela continuar focável, um nome possível é "Janela com o quadrado verde" (en "Window with the green square"), com `role="region"`; se a montagem adotar, o texto vai ao GATE-COPY.
> **Não diz:** o que o GATE-SPOILER fixar; a lista fica fora do versionamento (L-09).
> **FATO x INFERÊNCIA:** FATO: o marcador, o `<label for>`, o `aria-describedby` e o CSS, lidos nos arquivos citados. INFERÊNCIA: a quebra em 390px e o anúncio do `role="switch"`.

## pt-BR

Interruptor: mostrar só a primeira imagem

---

## EN

Switch: show only the first image

---

## Seção 5, A Nota

> **Status: RASCUNHO v1, submeter ao líder (GATE-COPY).** Escrito pelo `ux-writer` em 22/12/2026, pela ordem do brief §4.13, peça 1. Ocorrência 4. Molde: `src/content/edicao-7/pt/sec-05.php:7-9` (receita `classe_lista: placar`, como na #7). Fala e `//` do Gus: submeter (T7).
> **A linha do código (trava O3, lacuna 5, fechada em `VER:99`):** nenhum arquivo C++ do jogo no recorte, até 11/10 às 15:23. O critério é o de `VER:99`, escrito: no recorte o repositório do jogo recebeu textos e uma ferramenta Python de inventário de arte (05/09 17:30), que não são código de jogo. A linha não leva data, como o Detonado ("No tempo que ela cobre"): "até 11 de outubro", sem hora, pode ser lido como o dia inteiro, e `VER:53` mostra por que isso não vale; com a hora do corte, a linha chamaria atenção para o que veio logo depois (T1). Vai como pergunta ao líder, com as três formas: sem data (recomendada), com a hora, só a data.
> **"Prazo: nenhum":** continua valendo na janela: a regra da casa ("Sem prazo, por regra da casa", `BUS/archive/20260903-0531-gusworld-onda-da-bateria-e-do-porte.md:135`) e, em 12/09, "sem prioridade e sem prazo" (`BUS/inbox/glintfx/archive/20260912-1648-gusworld-entrada.md:24`).
> **O `//`:** novo; não repete o "eu disse que a nota subia" da #7. Em branco não é zero: dar zero já seria julgar, e não há o que jogar. Sem palavra de produção (L-25). 68 caracteres em pt e 70 em en, classe `//` (R4).
> **Não diz:** o que o GATE-SPOILER fixar; a lista fica fora do versionamento (L-09).
> **FATO x INFERÊNCIA:** FATO: o recorte sem C++ e a hora da versão que compila (`VER:99`, `VER:53`). Decisão de redação: tratar a ferramenta Python como não sendo código de jogo, pelo critério de `VER:99`.

## pt-BR

`gus@glyfesse:~/nota$ a nota`

Como dar nota a um jogo que continua sem código? Assim:

- Código do jogo: nenhum, no tempo desta edição
- Prazo: nenhum
- Nota: em branco, de novo

`// em branco não é zero. zero já seria nota, e nota pede algo pra jogar`

---

## EN

`gus@glyfesse:~/nota$ the grade`

How do you grade a game that still has no code? Like this:

- Game code: none, in the time this issue covers
- Deadline: none
- Grade: left blank, again

`// blank isn't zero. zero is a grade, and a grade needs something to play`

---

## Seção 8, Detonado (vazio com graça)

> **Status: RASCUNHO v1, submeter ao líder (GATE-COPY; vazio, re-gate sempre).** Escrito pelo `ux-writer` em 22/12/2026, pela ordem do brief §4.13, peça 2. Ocorrência 5. Molde: `src/content/edicao-7/pt/sec-08.php:4`; o fecho continua igual ("Volta quando houver por onde começar.").
> **Trava O3:** a mesma da Nota (`VER:99`). Aqui a frase não usa data: "No tempo que ela cobre" vale sem depender da hora do corte.
> **O `//`:** novo. Passa no teste da L-25: lido como fala de um menino num mundo real, é alguém que se recusa a escrever o guia de um caminho que ninguém percorreu. Sem palavra de produção. Um erro de digitação de propósito em cada língua ("nao", "im"), no ritmo do canon; o `revisor-textual` não corrige. 60 caracteres em pt e 60 em en, classe `//`.
> **Não diz:** o que o GATE-SPOILER fixar; a lista fica fora do versionamento (L-09).
> **FATO x INFERÊNCIA:** FATO: `VER:99`. O resto é preenchimento meu, na voz do Gus.

## pt-BR

`gus@glyfesse:~/detonado$ detonado`

Esta edição também não tem detonado. No tempo que ela cobre, ainda não existia código de jogo, e não há passo a passo sem primeiro passo. Volta quando houver por onde começar.

`// guia de um caminho que ninguém andou ainda? nao vou escrever`

---

## EN

`gus@glyfesse:~/detonado$ walkthrough`

This issue has no walkthrough either. In the time it covers there was still no game code, and there is no step-by-step without a first step. It comes back when there is somewhere to start.

`// a guide to a path nobody has walked yet? im not writing that`

---

## Seção 9, Errata e Cartas

> **Status: RASCUNHO v1, submeter ao líder (GATE-COPY).** Escrito pelo `ux-writer` em 22/12/2026, pela ordem do brief §4.13, peças 3 e 4, com a §4.8 (a) e (b). Ocorrência 6. Molde: `src/content/edicao-5/pt/sec-09.php` e `docs/content/edicao-6-copies-curtas.md:89-119` (dois prompts no mesmo bloco; em EN o segundo caminho vira `~/cards$`).
> **Errata, M1:** decisão do líder, "Corrigir e pôr na Errata (Recomendada)", numa linha seca (`docs/editorial/PAUTA-EDICAO-8.md:583`). O texto da #7: `src/content/edicao-7/pt/sec-07.php:20` e `src/content/edicao-7/en/sec-07.php:20`. A fonte: `BUS/archive/20260903-0530-glintfx-novidades-paridade-e-documentacao.md:48` ("por o Windows por ultimo"). A frase da #7 é discurso indireto, por isso a Errata não a chama de citação. "Junto com esta edição" só vale se o conserto da #7 subir no mesmo deploy da #8, como na #5; se subir antes, a frase vira "já saiu da #7".
> **Variante mais longa, em que a revista assume a palavra, se o líder preferir:** "Na #7, no Cemitério das Ideias Mortas, escrevemos "pôr o suporte ao Windows por último". A fonte, o registro da sessão do GlintFX, fala em pôr o Windows por último. A palavra "suporte" (na versão em inglês, "support") foi acréscimo nosso e sai da #7 junto com esta edição."
> **Nota da D9:** abre com "Uma atualização, que não é correção", para não se ler como item da Errata (§4.8 b; pauta §3.1). Cita no modo da #6 (`src/content/edicao-6/pt/sec-04.php:16`): repositório, número, data. Data e hora iguais a `VER:35` (2026-09-14T22:15:19Z, 19h15 em Brasília). "Sem nenhum comentário humano" é `VER:37`; o "até ali" prende a frase à data narrada (T1). "Issue" vem explicada como "pedido público", como a Reportagem faz com a issue 11.
> **Cartas, vazio com graça:** entram porque a D7 não passou (`PAUTA-EDICAO-8.md:576`; brief §4.13, peça 4). "Nenhuma desta vez" é verdadeiro sem depender de conferir quem escreveu, e o "desta vez" olha para trás, para a carta publicada na #7. O `//` também olha para trás; nada aponta para a próxima edição (T1). A única carta da #7 foi o pedido do Gus Dragon (`src/content/edicao-7/pt/sec-09.php:20-40`), sem citação dele aqui; se o líder preferir que as Cartas da #8 não se refiram a ela, uma alternativa: pt `// tudo bem... a caixa continua aberta` (35 caracteres), en `// it's fine... the box stays open` (31).
> **Os `//`:** Errata, 66 caracteres em pt e 68 em en; Cartas, 29 e 40; todos `//`. Sem erro de digitação neste bloco, de propósito.
> **Não diz:** o que o GATE-SPOILER fixar; a lista fica fora do versionamento (L-09).
> **FATO x INFERÊNCIA:** FATO: a palavra a mais (`/var/tmp/ed8-errata/RELATORIO.md`, M1, reconferida na fonte); o fechamento da issue (`VER:35-37`). INFERÊNCIA minha: que o "desta vez" das Cartas não se lê como promessa.

## pt-BR

`gus@glyfesse:~/errata$ errata`

Na #7, o Cemitério das Ideias Mortas escreveu "pôr o suporte ao Windows por último", e a fonte fala só em pôr o Windows por último: a palavra "suporte" (na versão em inglês, "support") sai da #7 junto com esta edição.

`// era uma palavra só... mas não estava na fonte, então estava errado`

Uma atualização, que não é correção: a #6 citou a issue 86852, um pedido público de 15 de agosto de 2026 no repositório do Claude Code no GitHub. Em 14 de setembro, às 19h15 (horário de Brasília), um robô a fechou por inatividade, sem nenhum comentário humano na issue até ali.

`gus@glyfesse:~/cartas$ cartas`

Cartas: nenhuma desta vez.

`// tudo bem... eu releio a da #7`

---

## EN

`gus@glyfesse:~/errata$ errata`

In #7, the Graveyard of Dead Ideas wrote "putting Windows support last", and the source only speaks of putting Windows last: the word "support" (in the Portuguese version, "suporte") comes out of #7 along with this issue.

`// it was just one word... but it wasn't in the source, so it was wrong`

An update, not a correction: #6 cited issue 86852, a public request from August 15, 2026 in the Claude Code repository on GitHub. On September 14, at 7:15 PM (Brasília time), a bot closed it for inactivity, with no human comment on the issue up to then.

`gus@glyfesse:~/cards$ letters`

Letters: none this time.

`// it's fine... i'll reread the one from #7`

---

## Seção 10, Classificados (reuso da #1)

> **Status: RASCUNHO v1, submeter ao líder; reuso literal, sem copy nova.** Ocorrência 7. O anúncio novo é a ocorrência 1 deste arquivo ("Seção 10, Classificado novo") e entra depois do último anúncio reusado (brief §4.9). O partial de sempre é `src/content/edicao-7/pt/sec-10.php` e `en/sec-10.php`, idêntico à #1, com o prompt antigo `nome@glyfesse>` que o conversor recusa (`docs/content/DIALETO.md:47-51`); por isso o texto não é colado aqui. O marcador serve à varredura antes do GATE-GO e não pode aparecer em partial publicado.
> **Não diz:** o que o GATE-SPOILER fixar; a lista fica fora do versionamento (L-09).

## pt-BR

REUSO-EDICAO-1-CLASSIFICADOS

---

## EN

REUSO-EDICAO-1-CLASSIFICADOS

---

## Seção 12, Próximos Lançamentos

> **Status: RASCUNHO v1, submeter ao líder (GATE-COPY).** Escrito pelo `ux-writer` em 22/12/2026, pela ordem do brief §4.11 e §4.13, peça 6 (D10, "Linha datada"). Ocorrência 8. Fala do root: submeter; ele reescreve como quiser.
> **Ordem:** a linha de sempre (`src/content/edicao-7/pt/sec-12.php:7`), a linha sem prazo que continua a da #7 (`:9`) e a linha datada. A linha datada põe dois fatos lado a lado e não os julga: o que a #6 publicou (`src/content/edicao-6/pt/sec-12.php:12`; en `src/content/edicao-6/en/sec-12.php:11`) e as 19 versões de 05/09 a 10/10, a primeira por decisão do líder (`VER:28`; `PRIV/fontes/contagens.md:32-33`, PODE IMPRIMIR).
> **Número:** "19" em algarismo, pelo aceite do brief (§4.11, "o número 19"); se o líder preferir por extenso, "dezenove", como no veredito de `contagens.md`.
> **Aceite do brief §4.11:** nenhuma das três palavras proibidas no texto do bloco (conferido com Grep).
> **Não diz:** o que o GATE-SPOILER fixar; a lista fica fora do versionamento (L-09).
> **FATO x INFERÊNCIA:** FATO: `VER:28` e a contagem de `contagens.md`. "Que ia até 20 de agosto" segue a janela da #6 (`src/content/edicao-6/pt/sec-12.php:4`).

## pt-BR

`root@glyfesse:~/proximos$ próximos lançamentos`

A intenção é semanal. Mais ou menos... 'devezenquandal' fica mais fácil de afirmar.

Ainda nenhum prazo.

Na #6, que ia até 20 de agosto, eu escrevi que o GlintFX não teria versão nova até cobrir janela, entrada, contexto gráfico e texto. Depois do recomeço contado na #7, de 5 de setembro a 10 de outubro, ele publicou 19 versões. A primeira foi por decisão minha.

---

## EN

`root@glyfesse:~/proximos$ what's next`

The intention is weekly. More or less... 'every-so-oftenly' is easier to promise.

Still no deadline.

In #6, which ran to August 20, I wrote that GlintFX would have no new version until it covered window, input, graphics context and text. After the restart told in #7, from September 5 to October 10, it published 19 versions. The first was my decision.

---

## Seção 13, Pôster central

> **Status: RASCUNHO v1, submeter ao líder (GATE-COPY e GATE-RENDER).** Escrito pelo `ux-writer` em 22/12/2026, pela ordem do brief §4.13, peça 7 (PQ6, que altera a D5; PQ7, só o crédito). Ocorrência 9. Molde de estrutura: `src/content/edicao-7/pt/sec-13.php:34-59` (kicker, título, tarja, ficha, `alt`, crédito, dobra), montado à mão. A M5 põe a imagem no lugar do marcador `PRIMEIRA-IMAGEM` (`BRIEFS-EDICAO-8.md:886-888`).
> **Título e tarja:** "Depois do conserto / o que a janela mostrou" rima com o pôster da #7 ("Depois de apagar / e o que ficou") e diz só o que a mensagem da sessão do GlintFX garante: a cena foi desenhada depois do conserto (`BUS/archive/20261011-0029-glintfx-primeira-imagem.md:26`) e o teste leu o que a janela mostrou (`:15`), no limite da pauta (`PAUTA-EDICAO-8.md:498-499`; T13). Não usa "a primeira imagem" no título: nesta edição a Galeria, a legenda e o rótulo do brinquedo chamam de "primeira imagem" o quadro em que a janela parava, e o pôster mostra a cena depois do conserto. A legenda que a sessão propôs (`:28`) fala em "primeira janela", mas a janela já existia em 06/09 (`VER:30`).
> **Variante de título, se o líder preferir casar com a seção 18:** "A primeira imagem / de um programa feito com o GlintFX" (en "The first image / from a program made with GlintFX"), que repete o assunto que o Gus lê no bus (`docs/content/edicao-8-gus-le-o-bus.md:22`) e o aviso "guarda a imagem para o pôster central" (`:49`). O custo é a palavra "primeira imagem" com dois sentidos na mesma edição.
> **Ficha:** só o crédito ao GlintFX, sem linha de licença (PQ7) e sem "Imagem gerada", porque a imagem não saiu de um gerador de imagem: um programa a desenhou. Sem a medida em pixels, que não está em `contagens.md` (T10); se o main registrar a medida, ela volta ao lugar em negrito da ficha, como na #5 e na #7.
> **`alt`:** só as formas, conferidas no PNG do bus, aberto em 22/12/2026. "Quadrado verde", e não "quadradinho" (glossário da legenda).
> **Montagem (não é copy):** a imagem é deitada, mais larga que alta, e a `.chapa.retrato` da #7 recebeu uma imagem quadrada; o `frontend-engineer` decide o modificador (INFERÊNCIA, não medido). O crédito usa "centrefold", como da #3 à #7.
> **Não diz:** o que o GATE-SPOILER fixar; a lista fica fora do versionamento (L-09).
> **FATO x INFERÊNCIA:** FATO: a mensagem do bus (`:15`, `:26`) e o PNG. INFERÊNCIA minha: que um título com "primeira imagem" confundiria quem acabou de ver o brinquedo.

## pt-BR

encarte destacável
Depois do conserto
o que a janela mostrou
Crédito: GlintFX · desenhada por um programa de exemplo · outubro de 2026
Fundo cinza. No alto, à esquerda, um retângulo vermelho; um retângulo azul cobre o canto inferior direito dele. Um retângulo branco meio transparente cobre o canto inferior direito do azul, e ali o azul aparece mais claro. Embaixo, à esquerda, um quadrado verde pequeno.
Glyfesse nº 8 · pôster central
destaque pela dobra

---

## EN

pull-out insert
After the fix
what the window showed
Credit: GlintFX · drawn by an example program · October 2026
Gray background. At the top left, a red rectangle; a blue rectangle covers its lower right corner. A half-transparent white rectangle covers the lower right corner of the blue one, and there the blue shows through, lighter. At the bottom left, a small green square.
Glyfesse no. 8 · centrefold
tear along the fold

---

## Seção 14, Brinde (reuso da #1)

> **Status: RASCUNHO v1, submeter ao líder; reuso literal, sem copy nova, como na #7.** Ocorrência 10. O partial de sempre é `src/content/edicao-7/pt/sec-14.php` e `en/sec-14.php`, idêntico à #1, #3, #4 e #5. Para a M1: o partial da #7 usa a classe de terminal da #7 (`crt-v7`, `src/content/edicao-7/pt/sec-14.php:43`), e o escopo da #8 se decide na M1 (`BRIEFS-EDICAO-8.md:882`). O marcador serve à varredura antes do GATE-GO.
> **Não diz:** o que o GATE-SPOILER fixar; a lista fica fora do versionamento (L-09).

## pt-BR

REUSO-EDICAO-1-BRINDE

---

## EN

REUSO-EDICAO-1-BRINDE

---

## Seção 15, Cupom (recorrente, sem bloco)

> **Status: RASCUNHO v1, submeter ao líder. Sem bloco e sem ocorrência, de propósito, como na #7.** O Cupom é o mesmo mini-app de sempre: o partial só inclui `src/includes/cupom.php`, e a copy vem do i18n (`src/i18n/pt.php:205-225` e o par em `src/i18n/en.php`). Não há texto novo, e um bloco aqui só mudaria a contagem de ocorrências da receita. Fica registrado para a peça 8 do brief §4.13 não parecer esquecida.

## Seção 19, Expediente: linhas

> **Status: RASCUNHO v1, submeter ao líder (GATE-COPY).** Escrito pelo `ux-writer` em 22/12/2026, pela ordem do brief §4.13, peça 10, itens (a) a (f), e pelo pedido do main (capa gerada pelo líder no Grok, HQ, declaração de IA, crédito do Gus Dragon). Ocorrência 11. Montado à mão, no molde de `src/content/edicao-7/pt/sec-19.php:11-29`: cada parágrafo vira um `<p class="colo-creditos">`, e o último, `colo-direitos`. O "Escrito por / Editado por" e o cabeçalho que sai dos dados continuam como na #7 e não estão aqui.
> **Ordem proposta:** capa, pôster, HQ, crédito do Gus Dragon, entrevista (marcador), texto, traduções, direitos.
> **Capa (f):** a linha do brief, "Prompt: Claude · Imagem gerada: Grok Imagine" (PQ10; `PAUTA-EDICAO-8.md:285` e `:579`). Não fala em C2PA: o original traz o manifesto (`:579`), mas o CDN tira o manifesto das imagens que serve (`TODO.md:202`, `CDN-TIRA-C2PA`), e quem conferir a cópia servida não o acharia. A linha declara a ferramenta e o prompt, sem defesa por pessoa nem por intenção (memória de disclosure).
> **Pôster (a):** desenhado por um programa de exemplo de uma biblioteca escrita com agentes de IA (L-09; `PAUTA-EDICAO-8.md:292`), capturado por um teste automático (`BUS/archive/20261011-0029-glintfx-primeira-imagem.md:15`), com só o crédito ao GlintFX (PQ7). O rodapé de toda página diz "exceto obras de terceiros creditadas no Expediente" (`src/i18n/pt.php:264`); esta é a linha que credita.
> **HQ (b):** a linha da #7, igual (`src/content/edicao-7/pt/sec-19.php:20`); a HQ da #8 também é só CSS, sem personagem (`docs/content/edicao-8-hq-roteiro.md`). "Não houve artista nesta edição" continua verdadeiro com a capa gerada e o pôster desenhado por programa.
> **Gus Dragon (d):** a forma da T3, com vírgulas, nas duas línguas. Os dois créditos são o que a edição usa dele: a issue 11, de onde a reportagem de capa parte (`docs/content/edicao-8-reportagem.md:22`), e o catálogo de bugs cujas casas a Galeria usa (`docs/content/edicao-8-galeria-bugs.md:39`). Nenhuma palavra dele.
> **Entrevista:** a seção 16 espera o perfil do Bento (ordem do líder de 21/12/2026 22:11), e a linha da entrevista se escreve com ela. O marcador `ENTREVISTA-BENTO-PENDENTE` não está na lista de varredura da M8b (`BRIEFS-EDICAO-8.md:893-894`, que traz `ENTREVISTA-PENDENTE`): o main acrescenta.
> **Texto, traduções e direitos (c):** as linhas da #7 (`sec-19.php:24`, `:26` e `:28`). "Todos os direitos reservados" fica como está: a fronteira de licença segue aberta (`FRONTEIRA-REPO`), e o rodapé já excetua as obras creditadas.
> **Brinquedo (e):** sem linha própria, porque o rodapé declara o código.
> **Rodapé (para o main e o `compliance-legal`; este agente não edita o i18n):** a capa é arte gerada nova, então a linha do rodapé cresce (M6; `BRIEFS-EDICAO-8.md:889`). Proposta, só no trecho do Grok: pt "Grok Imagine (logo, tratado; pôster da #7 e capa da #8, gerados)"; en "Grok Imagine (logo, refined; #7 poster and #8 cover, generated)". Sem os números, "pôster e capa, gerados" seria lido como se o pôster da #8 também fosse do Grok, e não é. Se o compliance quiser declarar no rodapé também o pôster da #8, um trecho possível: pt "o pôster da #8 desenhado por programa de exemplo de uma biblioteca escrita com agentes de IA"; en "the #8 poster drawn by an example program of a library written with AI agents".
> **Não diz:** o que o GATE-SPOILER fixar; a lista fica fora do versionamento (L-09).
> **FATO x INFERÊNCIA:** FATO: as fontes citadas em cada item. INFERÊNCIA minha: que "pôster e capa", sem os números, confundiria o leitor.

## pt-BR

A capa desta edição é arte gerada por IA. Prompt: Claude · Imagem gerada: Grok Imagine.

A imagem do pôster central foi desenhada por um programa de exemplo do GlintFX, uma biblioteca escrita com agentes de IA, e capturada por um teste automático. Crédito da imagem: GlintFX.

A HQ desta edição foi criada pela revista: roteiro e arte de agentes de IA, aprovados pelo editor. Não houve artista nesta edição.

A issue 11, de onde parte a reportagem de capa, e o catálogo de bugs usado na Galeria são de Gus Dragon, playtester, Revisor Adversarial de Design.

ENTREVISTA-BENTO-PENDENTE

Texto: rascunhado com agentes de IA e revisado pelo editor.

As traduções para o inglês são de agente de IA, aprovadas pelo editor.

Todos os direitos reservados.

---

## EN

This issue's cover is AI-generated art. Prompt: Claude · Image generated: Grok Imagine.

The centerfold poster image was drawn by an example program from GlintFX, a library written with AI agents, and captured by an automated test. Image credit: GlintFX.

The comic in this issue was made by the magazine itself: script and art by AI agents, approved by the editor. There was no artist in this issue.

Issue 11, where the cover story starts, and the bug catalog used in the Bug Gallery are by Gus Dragon, playtester, Adversarial Design Reviewer.

ENTREVISTA-BENTO-PENDENTE

Text: drafted with AI agents and reviewed by the editor.

The English translations are by an AI agent, approved by the editor.

All rights reserved.

---

## Seção 19, Expediente: nota do editor

> **Status: RASCUNHO v1, submeter ao líder; o texto é dele (pauta §6, item 3; brief §4.13, peça 11).** Ocorrência 12. O bloco traz só o prompt do root e o marcador `NOTA-DO-EDITOR-PENDENTE`. Responde à nota da #7 (`src/content/edicao-7/pt/sec-19.php:35`). Abaixo, três opções marcadas PROPOSTA, para o líder escolher, reescrever ou ditar outra. Pela D3, nenhuma afirma a origem do número.
> **PROPOSTA A (recomendada; a Errata):** pt "Na edição passada eu escrevi que a decisão e a frase estavam aqui, com as datas. Estavam. Na mesma edição havia uma palavra que a fonte não tinha. Esta edição tira a palavra e diz onde ela estava." en "Last issue I wrote that the decision and the sentence were here, with their dates. They were. The same issue had a word the source did not have. This issue takes the word out and says where it was."
> **PROPOSTA B (o número):** pt "Em 28 de agosto eu derrubei um número. Em 5 de setembro ele ainda estava escrito nos documentos do jogo. Esta edição conta como ele saiu de lá, e sobre ele só afirma o que o registro mostra." en "On August 28 I struck down a number. On September 5 it was still written in the game's documents. This issue tells how it came out of them, and about it claims only what the record shows."
> **PROPOSTA C (o título):** pt "Na edição passada, as decisões eram minhas e estavam aqui, com as datas. Nesta, uma regra parecia pronta e não estava. A edição para em 11 de outubro sem dizer se agora está, e eu também não digo." en "Last issue, the decisions were mine and were here, with their dates. In this one, a rule looked done and was not. The issue stops on October 11 without saying whether it is now, and I do not say either."
> **Por que A:** responde à frase da #7 ("As duas estão aqui, com as datas") com o que esta edição faz de fato, a Errata, sem tocar no número. B usa o contexto de 28/08 que a T1 permite, só como contexto do 05/09. C fecha com o título e não afirma nada que a Reportagem não diga (`docs/content/edicao-8-reportagem.md:52`).
> **Não diz:** o que o GATE-SPOILER fixar; a lista fica fora do versionamento (L-09).

## pt-BR

`root@glyfesse:~/expediente$ nota do editor`

NOTA-DO-EDITOR-PENDENTE

---

## EN

`root@glyfesse:~/expediente$ editor's note`

NOTA-DO-EDITOR-PENDENTE

---

## Dek da capa

> **Status: RASCUNHO v1, submeter ao líder (GATE-COPY), PROPOSTA.** Escrito pelo `ux-writer` em 22/12/2026, pela ordem do brief §4.13, peça 12, e da pauta §7. Ocorrência 13. Vai em `data/edicoes.php` pela M8a (este agente não edita esse arquivo). Fecha com a frase de janela no molde da #7 ("Esta edição vai até 3 de setembro."), com o começo, como no exemplo do brief.
> **D3 e T14:** "parecia decidido" é a formulação da Reportagem ("parecia decidida", `docs/content/edicao-8-reportagem.md:16`). "Uma janela que parecia pronta": a janela do GlintFX, dada como quase pronta em 06/09 e parada no Linux até o conserto de 09/10 (`VER:29`, `VER:45`). As duas metades rimam com o título, "Pronto Não É Pronto".
> **Tamanho:** pt 113 caracteres, en 107, contados à mão; o dek da #7 tem 114 em pt (`data/edicoes.php`).
> **Não diz:** o que o GATE-SPOILER fixar; a lista fica fora do versionamento (L-09).

## pt-BR

Um número que parecia decidido e uma janela que parecia pronta. Esta edição vai de 4 de setembro a 11 de outubro.

---

## EN

A number that looked decided and a window that looked done. This issue runs from September 4 to October 11.

---
