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
> **Números:** só a data e o 30. O 30 é o do brinquedo (D14; PQ3) e é o mesmo par do "1 para 30" liberado em `PRIV/fontes/contagens.md:52`; a legenda não o liga à primeira imagem nem ao pôster (`contagens.md:55`).
> **Não diz:** a causa, as datas do defeito e o "1 para 30" (estão na Galeria, logo acima, `edicao-8-galeria-bugs.md:21-37`); nada que prometa conserto além de 11/10 (T13) nem o estado de hoje da janela (T1); a primeira imagem e o pôster (A5, `BRIEFS-EDICAO-8.md:172`); o Gus Dragon (o defeito não é achado dele, `edicao-8-galeria-bugs.md:96`); mecânica do jogo (T12). Sem linha de IA: o rodapé já declara o código (`BRIEFS-EDICAO-8.md:645-646`, item 10e).
> **Sugestões à montagem (não são copy):** ligar o interruptor à legenda por `aria-describedby`; `autocomplete="off"` no interruptor, para o navegador não devolvê-lo ligado quando o leitor recarrega a página, o que mostraria o quadrado parado a quem não ligou nada (INFERÊNCIA: comportamento conhecido do Firefox, não testado aqui); se a legenda sair em fonte pixel, 15px ou mais (`public_html/assets/css/edicao.css:574-579`). O texto não tem N maiúsculo nas duas línguas.
> **FATO x INFERÊNCIA:** FATO: a janela do GlintFx, no Linux, parava na primeira imagem até o conserto de 9 de outubro (`VER:45`, commit dd763772, 09/10 11:55; Galeria, linhas 17 e 37). Decisão do líder: o brinquedo, o interruptor e o que vê quem pede menos movimento (D14, PQ2, PQ3). INFERÊNCIA minha: que "Parou?" serve também a quem vê a tira parada por pedir menos movimento, e que "a redação" é a palavra que o leitor reconhece, por ser a do rodapé.

## pt-BR

Parou? É de propósito. A página não está quebrada: ninguém precisa avisar a redação. Ligue o interruptor e o quadrado verde fica parado na primeira imagem, como a janela do GlintFX ficava no Linux até o conserto de 9 de outubro. Desligue e as outras imagens voltam. Em aparelhos ajustados para reduzir movimento, as 30 imagens aparecem lado a lado.

---

## EN

Stopped? That is on purpose. The page is not broken: no one needs to tell the newsroom. Flip the switch and the green square stops on the first image, as the GlintFX window did on Linux until the fix on October 9. Flip it back and the other images return. On devices set to reduce motion, the 30 images appear side by side.

---
