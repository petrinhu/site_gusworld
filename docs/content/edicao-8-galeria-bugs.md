# Edição #8 · Seção 6 · Galeria de Bugs

> RASCUNHO v2, submeter ao líder. A v2 aplica as duas respostas do líder de 21/12/2026 sobre esta peça, relatadas pelo main (Notas, item 1). Escrito pelo `technical-writer` em 21/12/2026 a partir do brief §4.2 de `docs/editorial/BRIEFS-EDICAO-8.md` (com a ordem de serviço comum da §3.2 e as travas da §1), da pauta rev. 1 (D1, D2, D14; PQ2 e PQ3) e da tabela verificada privada (`VER`, em `resources/arquivo_pessoal_petrus/edicao-8/`, fora do versionamento). Porte M, teto de 700 palavras no bloco pt-BR. Molde: `docs/content/edicao-7-galeria-bugs.md`.
> Voz do editor, de fora (L-25: o técnico mora aqui). A única fala de personagem é a linha de prompt de nome de seção, como na #7, e vai ao líder (T7).
> Nenhuma palavra do Gus Dragon está neste arquivo, e a peça não cita nenhuma; por isso o marcador de citação da T4 não aparece (Notas, item 1).
> O brinquedo da D14 entra no ponto marcado com o marcador do brinquedo (brief §4.2), uma linha por língua, que o `frontend-engineer` troca pela peça na montagem (M3). A legenda do brinquedo é do `ux-writer` e não está aqui.
> Antes do GATE-CONTEUDO: `revisor-textual`. A tradução EN vai ao líder junto com a pt.

---

## pt-BR

`gus@glyfesse:~/galeria$ galeria de bugs`

### A janela que virou foto

O programa rodava. A tela, não. No Linux, a janela do GlintFX, a biblioteca que desenha as imagens do jogo, mostrava a primeira imagem e ficava nela, parada como foto. Quem joga conhece a cena: é a de um jogo travado. Só que o programa não tinha travado: continuava mandando imagem atrás de imagem para uma tela que não saía da primeira.

### O pedido que saía tarde

Para pôr a imagem seguinte na tela, a biblioteca precisa de um sinal do Linux de que já pode mandar a próxima. O pedido desse sinal tem de ir junto com a imagem. O GlintFX fazia o pedido depois de entregar a imagem: tarde demais. O sinal não chegava, e a imagem seguinte não saía.

O registro de mudanças da versão 0.6.1.0, de 10 de outubro (a lista do que muda em cada versão da biblioteca), conta o que acontecia por dentro: cada pedido para mostrar uma imagem nova voltava com a resposta `skipped_hidden`, que em inglês quer dizer "pulada, escondida", e a imagem não chegava à tela. A janela estava ali, à vista, com a primeira imagem.

### As datas do defeito

A ordem errada já estava no código do GlintFX num commit (cada mudança gravada no histórico do código) de 6 de setembro de 2026, às 15h55 (horário de Brasília), e na versão 0.3.0.0, de 8 de setembro. O commit do conserto registra o defeito de 13 de setembro a 9 de outubro. As datas dizem coisas diferentes: a de 6 de setembro mostra a ordem errada já no código; a de 13 de setembro abre o intervalo que o conserto registra. O que houve entre uma e outra, esta galeria não afirma.

As horas anteriores daquele mesmo 6 de setembro são assunto da Seção de Programação.

### O aviso de pronto

Em 6 de outubro, às 6h34, a sessão do GlintFX, a IA que trabalha na biblioteca, avisou no bus, o canal de mensagens entre as sessões de IA do projeto: "O desenho na tela ficou pronto: versão v0.6.0.0". O aviso falava de desenhar retângulos e quadrados coloridos, em camadas. No Linux, a janela ainda parava na primeira imagem.

### O conserto

Em 9 de outubro, às 11h55, o conserto entrou no código: o pedido do sinal passou a sair antes da entrega da imagem. O conserto está na versão 0.6.1.0, de 10 de outubro, e não na 0.6.0.0, a do aviso de pronto. Às 18h do mesmo dia 10, a sessão do GlintFX escreveu no bus: "Achamos e consertamos um defeito grande". No teste automático da biblioteca, a contagem de imagens desenhadas foi de 1, antes do conserto, para 30, depois.

Esta galeria usa as casas do catálogo de bugs de Gus Dragon, playtester, Revisor Adversarial de Design. O catálogo foi apresentado na Edição #7. Em 11 de outubro, último dia que esta edição cobre, a janela do Linux está em Bug Consertado, a casa do que já aconteceu e foi resolvido.

BRINQUEDO-JANELA-30

### No Windows, nem isso

No Linux, a janela parava na primeira imagem. No Windows, nem isso. Em 8 de outubro, às 2h53, a sessão do GlintFX avisou no bus: "No Windows, a janela agora aparece. Antes ela nem surgia na tela." O conserto tinha entrado no código em 6 de outubro, às 23h01: a janela nasce invisível e passa a ser mostrada logo antes da primeira imagem. Em 11 de outubro, também Bug Consertado.

Esta galeria registra os defeitos e a casa de cada um em 11 de outubro.

---

## EN

`gus@glyfesse:~/galeria$ bug gallery`

### The window that became a photo

The program was running. The screen was not. On Linux, the window of GlintFX, the library that draws the game's images, showed the first image and stayed on it, still as a photo. Anyone who plays knows the scene: a game that has hung. Except the program had not hung: it kept sending image after image to a screen that would not leave the first one.

### The request that went out late

To put the next image on the screen, the library needs a signal from Linux that it may send the next one. The request for that signal has to travel with the image. GlintFX made the request after handing the image over: too late. The signal never came, and the next image never went out.

The changelog of version 0.6.1.0, dated October 10 (the list of what changes in each version of the library), tells what was happening inside: each request to show a new image came back with the answer `skipped_hidden`, "skipped, hidden", and the image never reached the screen. The window was right there, in plain view, with the first image.

### The dates of the defect

The wrong order was already in GlintFX's code in a commit (each change recorded in the code's history) from September 6, 2026, at 3:55 PM (Brasília time), and in version 0.3.0.0, from September 8. The commit that fixed the defect records it from September 13 to October 9. The dates say different things: the one of September 6 shows the wrong order already in the code; the one of September 13 opens the span the fix records. What happened between them, this gallery does not claim.

The earlier hours of that same September 6 belong to the Programming Section.

### The notice that said done

On October 6, at 6:34 AM, the GlintFX session, the AI that works on the library, posted on the bus, the message channel between the project's AI sessions: "Drawing on the screen is done: version v0.6.0.0" (the sessions' quotes are translated from the Portuguese originals). The notice was about drawing colored rectangles and squares, in layers. On Linux, the window still stopped at the first image.

### The fix

On October 9, at 11:55 AM, the fix went into the code: the request for the signal started going out before the image was handed over. The fix is in version 0.6.1.0, from October 10, and not in 0.6.0.0, the version the done notice announced. At 6:00 PM that same day, the GlintFX session wrote on the bus: "We found and fixed a big defect". In the library's automated test, the count of drawn images went from 1 before the fix to 30 after it.

This gallery uses the categories of the bug catalog by Gus Dragon, playtester, Adversarial Design Reviewer. The catalog was introduced in Issue #7. On October 11, the last day this issue covers, the Linux window is under Bug Consertado (fixed), the category for what already happened and was resolved.

BRINQUEDO-JANELA-30

### On Windows, not even that

On Linux, the window stopped at the first image. On Windows, not even that. On October 8, at 2:53 AM, the GlintFX session posted on the bus: "On Windows, the window now appears. Before, it did not even show up on the screen." The fix had gone into the code on October 6, at 11:01 PM: the window is born invisible and, from then on, is shown just before the first image. On October 11, also Bug Consertado.

This gallery records the defects and the category of each one on October 11.

---

## Notas de produção (internas, não publicar)

### 1. Pendências para o líder e para o main

- **Prompt de abertura (T7):** só o nome da seção, como na #7 (`gus@glyfesse:~/galeria$ galeria de bugs`; en `gus@glyfesse:~/galeria$ bug gallery`), precedente que o líder aprovou em 03/11/2026. Nenhuma outra fala nem pensamento do Gus: uma fala de personagem sobre a janela de uma biblioteca não passa no teste da L-25, e o brief §4.2 só permite fala "se houver". Vai ao líder.
- **Gus Dragon (T3, T4):** a peça não cita palavra dele, então não há o marcador de citação da T4. As casas do catálogo (Bug Consertado, Bug Funcional, Bug Possível) já estão publicadas na #7 (`src/content/edicao-7/pt/sec-06.php:14`) e entram aqui só como nome de categoria, com o crédito duplo, uma vez por língua. Quem classifica é a revista: nada desta janela foi lançado no catálogo (`VER:67`, `VER:95`), e o texto não diz que foi. A data de criação do catálogo e o título dele ficam fora (T1; a #7 já contou). O crédito não vira matéria nem linha de achado: o defeito não é achado dele, e o texto não diz que é. **Decisão do líder (21/12/2026, pergunta 2 da seção 6), rótulo escolhido, verbatim: "Usar as casas dele (Recomendada)".** O texto fica como estava, nas duas línguas, com a frase "Esta galeria usa as casas" (en "This gallery uses the categories"), que deixa claro que quem classifica é a revista.
- **O "1 para 30" (T10), APLICADO na v2:** **decisão do líder (21/12/2026, pergunta 1 da seção 6), rótulo escolhido, verbatim: "Entra (Recomendada)".** Na v1 o texto saía sem o número ("todas as imagens, e não só a primeira"), porque `PRIV/fontes/contagens.md` não registrava a contagem. Depois da resposta, o main conferiu o número na linha 10 da mensagem do commit dd763772 e o registrou como PODE IMPRIMIR no adendo de `PRIV/fontes/contagens.md` (linhas 51 e 52; o `stat` dá a gravação às 22:59:28 de 21/12/2026). A frase entrou no lugar da última frase do parágrafo de "O conserto", nas duas línguas:
  - pt: "No teste automático da biblioteca, a contagem de imagens desenhadas foi de 1, antes do conserto, para 30, depois."
  - en: "In the library's automated test, the count of drawn images went from 1 before the fix to 30 after it."
  - Fontes: `contagens.md`, adendo, linhas 51 e 52 (PODE IMPRIMIR, com o comando e a linha da mensagem); `VER:45`, coluna "citação curta". Não abri o repositório do GlintFx: os fatos desta peça vêm só de `PRIV/`.
  - Horário: o relato do main dava as respostas por volta de 23:58 e o adendo por volta de 23:55, mas o relógio da máquina marcava 23:00 quando li o adendo, e o arquivo foi gravado às 22:59:28. Estas notas não usam as horas do relato.
- **O brinquedo (D14, PQ2):** o marcador do brinquedo (brief §4.2) está numa linha só em cada bloco, e só ali no arquivo, logo depois do item da janela do Linux (depois da etiqueta) e antes do item do Windows. A peça não descreve o brinquedo: a legenda é do `ux-writer` (brief §4.12), e o brinquedo é decisão do líder (D14). Desde a v2, o texto imprime o "1 para 30" do teste (item acima), o mesmo par de números do brinquedo (brief §4.12: o quadrado anda 30 quadros e, travado, fica no quadro 1). O texto não fala do brinquedo; se os dois se ligam, quem liga é a legenda.
- **Ponte com a Programação (PROPOSTA):** a linha "As horas anteriores daquele mesmo 6 de setembro são assunto da Seção de Programação." aponta sem contar (divisória da pauta §3.1: a Programação para às 07:51 de 06/09; a ordem das 15:55 é da Galeria). Se a Programação não entrar, a linha sai inteira e não deixa ponta. Nome da seção conferido em `src/i18n/pt.php:365` e `src/i18n/en.php:350`.
- **A etiqueta (T13 e T1):** "Bug Consertado" vai sempre com a data de 11/10, o último dia da janela (D1). Nenhuma palavra de estado futuro: nem as que o aceite do brief §4.2 proíbe, nem as que prometem um depois.
- **Para o `revisor-textual`:** três pontos que pedem olho, marcados INFERÊNCIA na tabela abaixo: a frase "A janela estava ali, à vista, com a primeira imagem." (linha 6); a comparação "No Windows, nem isso." (linha 22); e a forma "tem de ir junto com a imagem" (linha 4).

### 2. Fontes e marcação FATO x INFERÊNCIA

Horas em GMT-3. `issue-8.txt` e o changelog estão em `PRIV/fontes/`.

| # | Fato no texto | Fonte | Marca |
|---|---|---|---|
| 1 | No Linux, a janela mostrava a primeira imagem e parava, com o programa rodando | `VER:45`; `issue-8.txt:203` (comentário 6102124887, 10/10 18:00) | FATO |
| 2 | O programa continuava mandando imagens, que não chegavam à tela | `glintfx-changelog-v0.6.1.0.md:17` ("every later present came back as `skipped_hidden` without reaching the screen") | FATO da fonte |
| 3 | A causa: o pedido do sinal saía depois da entrega da imagem, e o sinal não chegava | `VER:45` ("Causa 'pedido feito tarde demais': correta"); `issue-8.txt:205`; changelog `:17` | FATO |
| 4 | O pedido tem de ir junto com a imagem | changelog `:17` ("The request now travels with the frame it belongs to"); `issue-8.txt:205` ("Agora o pedido vai junto com a imagem") | FATO da fonte, em paráfrase; INFERÊNCIA leve de redação ao dizer "tem de" (é a forma do conserto) |
| 5 | `skipped_hidden`, sem chegar à tela, segundo o registro de mudanças da 0.6.1.0, de 10/10 | changelog `:11` (data) e `:17` | FATO da fonte, atribuído no texto. "pulada, escondida" é tradução literal do identificador, minha |
| 6 | "A janela estava ali, à vista, com a primeira imagem." | `issue-8.txt:203` ("a janela mostrava a primeira imagem e depois parava") | INFERÊNCIA leve: a janela que mostra a imagem está à vista. É o remate da piada |
| 7 | A ordem errada já estava no código num commit de 06/09 15:55 (d4796048) e na v0.3.0.0, de 08/09 | `VER:45`; data da tag: `tags-0509-1010.txt:2` (08/09 00:35:29) | FATO. "já estava", e não "entrou": `VER:45` diz "já existe em" |
| 8 | O commit do conserto registra o defeito de 13/09 a 09/10 | `VER:45` | FATO |
| 9 | O que houve entre as duas datas, a galeria não afirma | pauta §11, risco 5 ("a peça diz as duas ou só a que provar") | Decisão de redação |
| 10 | 06/10 06:34: "O desenho na tela ficou pronto: versão v0.6.0.0" | `VER:41` (comentário 6013456869, 09:34:16Z); `issue-8.txt:168` | FATO (citação de sessão, com fonte e hora) |
| 11 | O aviso falava de desenhar retângulos e quadrados coloridos, em camadas | `issue-8.txt:172` | FATO da fonte, em paráfrase |
| 12 | Em 06/10, no Linux, a janela ainda parava na primeira imagem | `VER:41` e `VER:45` (defeito registrado até 09/10; conserto ancestral da v0.6.1.0 e não da v0.6.0.0) | FATO |
| 13 | 09/10 11:55, o conserto (dd763772): o pedido passa a sair antes da entrega da imagem | `VER:45` ("o pedido de quadro sai antes do commit do eglSwapBuffers") | FATO |
| 14 | O conserto está na v0.6.1.0, de 10/10, e não na v0.6.0.0 | `VER:45` (bcc72f1) | FATO |
| 15 | 10/10 18h: "Achamos e consertamos um defeito grande" | `VER:45` (6102124887, 21:00:26Z); `issue-8.txt:201` | FATO (citação de sessão, com fonte e hora) |
| 16 | No teste automático, a contagem de imagens desenhadas foi de 1, antes do conserto, para 30, depois | `VER:45` (dd763772, `loop_parity_test`); `contagens.md`, adendo, linhas 51 e 52 (PODE IMPRIMIR); `issue-8.txt:205` confirma o 30 | FATO, com o número (item 1, decisão do líder) |
| 17 | As casas do catálogo, com o crédito duplo; Bug Consertado é a casa do que já aconteceu e foi resolvido | `src/content/edicao-7/pt/sec-06.php:14`; crédito: brief, T3 | FATO (publicado na #7) |
| 18 | A janela do Linux em Bug Consertado em 11/10 | aplicação da revista, atribuída à galeria ("Esta galeria usa as casas"); `VER:67`, `VER:95` | Decisão de redação |
| 19 | 11/10 é o último dia que a edição cobre | pauta §2 (D1) | FATO (decisão do líder) |
| 20 | 08/10 02:53: "No Windows, a janela agora aparece. Antes ela nem surgia na tela." | `VER:44` (6053343238, 05:53:08Z; só o primeiro item do aviso conferido); `issue-8.txt:187` | FATO (citação de sessão, com fonte e hora). O "antes" é dito pela sessão, entre aspas |
| 21 | O conserto do Windows entrou em 06/10 23:01 (5aea8671): a janela nasce invisível e passa a ser mostrada logo antes da primeira imagem | `VER:44` (commit; `src/platform/win32/window_adapter.hpp` na v0.6.1.0: criada sem `WS_VISIBLE` e mostrada antes da primeira apresentação) | FATO (o estado depois do conserto) |
| 22 | "No Linux, a janela parava na primeira imagem. No Windows, nem isso." | comparação das linhas 1 e 20 | INFERÊNCIA de redação: a piada põe os dois defeitos lado a lado; nenhuma fonte diz desde quando a janela do Windows não aparecia, e o texto não diz |
| 23 | O fecho | molde da #7 (`src/content/edicao-7/pt/sec-06.php:48`) | Decisão de redação |

### 3. Números impressos (T10)

Uma contagem foi impressa: o "1 para 30" do teste (item 1), que o adendo de `contagens.md` registra como PODE IMPRIMIR. Os outros números da página são datas, horas, versões e o número da edição:

| Número | O que é | Fonte |
|---|---|---|
| 2026 | ano | `VER:45` |
| 6 de setembro, 15h55 (3:55 PM) | data e hora do commit d4796048 | `VER:45` |
| 0.3.0.0; 8 de setembro | versão e data da tag | `VER:45`; `tags-0509-1010.txt:2` |
| 13 de setembro; 9 de outubro | o intervalo que o conserto registra | `VER:45` |
| 6 de outubro, 6h34 (6:34 AM) | hora do aviso da v0.6.0.0 (não a da tag, 06:33, nem a do merge, 06:08) | `VER:41`; `tags-0509-1010.txt:19` |
| v0.6.0.0 e 0.6.0.0 | identificador de versão, dentro e fora da citação | `VER:41` |
| 9 de outubro, 11h55 (11:55 AM) | hora do commit dd763772 | `VER:45` |
| 0.6.1.0; 10 de outubro | versão e data (o texto não usa 17h34, a hora do commit bcc72f1, nem 18:00:08, a da tag) | `VER:45`; `contagens.md` §4; `tags-0509-1010.txt:20` |
| 18h (6:00 PM), dia 10 | hora do aviso do conserto | `VER:45` (21:00:26Z) |
| 1 e 30 (1 and 30) | imagens desenhadas no teste automático, antes e depois do conserto | `contagens.md`, adendo, linhas 51 e 52 (PODE IMPRIMIR); `VER:45`; decisão do líder (item 1) |
| 11 de outubro | último dia da janela (D1) | pauta §2 |
| #7 (Issue #7) | número da edição | `src/content/edicao-7/` |
| 8 de outubro, 2h53 (2:53 AM) | hora do aviso do Windows | `VER:44` |
| 6 de outubro, 23h01 (11:01 PM) | hora do commit 5aea8671 | `VER:44` |

Não impressos, de propósito: o "30 imagens" do aviso de 10/10 (`issue-8.txt:205`) como citação, porque o 30 da página vem da mensagem do commit (item 1); o "desde a versão 0.4" (`issue-8.txt:203`) e o "Since 0.4.0.0" do changelog (`:17`), uma terceira data de início que `VER:45` corrige (a ordem já está na v0.3.0.0); o tempo de espera do changelog; o "três coisas" do aviso de 08/10 (`issue-8.txt:185`).

### 4. O que ficou de fora, e por quê

- **Jargão sem ganho para o leigo:** Wayland, o tempo de espera, `eglSwapBuffers`, `WS_VISIBLE`. O texto diz "o Linux", "a entrega da imagem" e "nasce invisível". Quem quiser o detalhe acha no changelog.
- **A reabertura posterior à janela** (`VER:45`, fim; pauta §5.3): fora da janela (T1, T13). Nada pisca para a frente.
- **Os itens 2 e 3 do aviso de 08/10:** não conferidos (`VER:44`).
- **O que a v0.6.1.0 cobre além do conserto** (lacuna 6, `VER:109`): o brief §4.2 manda não dizer.
- **Como e quando o defeito foi notado:** nenhuma fonte diz, e o texto não diz, nem afirma que passou sem ser visto.
- **A manhã de 06/09, de 01:42 a 07:51:** é da Programação (só a linha de ponte).
- **A primeira imagem (11/10 00:29):** é da seção 18 e do pôster (D5, PQ6).
- **O comentário de 11/10 13:24 da discussion 7** (`VER:95`): não é sobre este defeito e não traz palavra do Gus Dragon.
- **A quem os avisos do bus se dirigiam:** as citações são trechos sem destinatário nem parentesco, e o texto atribui cada uma à sessão do GlintFx, com data e hora.
- **A linha de IA do fim da Reportagem** ("Texto escrito com Claude..."): a Galeria da #7 não tinha. A peça diz em duas linhas que as citações são de "a sessão do GlintFX, a IA que trabalha na biblioteca", e o Expediente declara o resto.
- **O convite ao contato:** a Galeria da #7 não tinha; fica com a Programação (brief §4.3).
- **Hashes de commit e ids de comentário:** só nestas notas.
- **Grafia:** "GlintFX" com X maiúsculo no texto publicável, "GlintFx" nestas notas (decisão M6 da #7). Horas no formato da #7 (15h55; 3:55 PM).

### 5. Travas e aceite (conferidos no arquivo; ver o relatório)

- T1: nenhuma data depois de 11/10 e nenhuma de 21/08 a 03/09.
- T2: nenhuma das palavras proibidas da T2 (brief §1). Cada "pronto" e cada conserto vai com quem disse, quando e com que prova.
- T3: crédito duplo, uma vez por língua; sem nome de batismo e sem login.
- T6: sem travessão, sem meia-risca, sem emoji, sem rótulo clínico.
- T7: o prompt vai ao líder.
- T9 e T10: tabelas 2 e 3 acima.
- T11: horas convertidas de UTC onde a fonte é a API (linhas 10, 15 e 20 da tabela 2).
- T13: nenhuma das palavras que o aceite do brief §4.2 proíbe; a etiqueta tem data.
