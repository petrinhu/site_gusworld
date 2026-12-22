# Edição #8 · Seção 17 · Programação

> RASCUNHO v2, submeter ao líder; a v2 aplica a decisão de voz do líder de 21/12/2026, por volta de 23:08 (Notas, pendência 1). Escrito pelo `technical-writer` em 21/12/2026 a partir do brief §4.3 de `docs/editorial/BRIEFS-EDICAO-8.md` (com a ordem de serviço comum da §3.2), da pauta rev. 1 (D2; §3.1, Seção 17; §5.1, divisória) e da tabela verificada privada (`VER`, em `resources/arquivo_pessoal_petrus/edicao-8/`, fora do versionamento). A Reportagem v2 (`docs/content/edicao-8-reportagem.md`) foi lida como insumo, para nada dela se repetir aqui.
> Voz do editor, de fora (L-25: o técnico mora aqui). A desculpa furada está na voz do root, como nas #1 a #3; a transição, o comando `nano` e as assinaturas estão na voz do Gus, como nas #4 a #7 (decisão do líder; Notas, pendência 1). Tudo o que é voz de personagem ou do root é rascunho ao líder (T7). Cada citação de sessão vem com fonte e hora (T2; Notas, seção 2).
> Nenhuma palavra do Gus Dragon está neste arquivo, e ele não aparece na peça: as duas mensagens usadas são da sessão do GlintFx.

---

## pt-BR

Para aparecer na tela, um programa precisa abrir uma janela, a moldura onde a imagem é desenhada. Cada sistema operacional abre janela do seu jeito, por isso uma biblioteca de código (peças que outros programas usam) costuma ter uma peça por sistema, cada uma com seus testes.

No domingo, 6 de setembro de 2026, à 1h42 (horário de Brasília), a sessão de IA que trabalha no GlintFX, a biblioteca que o jogo usa, avisou no bus, o canal de mensagens do projeto, que tinha achado um buraco na própria biblioteca. Abrir janela era algo que a sessão vinha dando "como quase pronto": as peças do Linux e do Windows passavam nos testes, e o servidor que confere cada mudança estava verde. Mesmo assim, escreveu, "as duas peças funcionam, mas ninguém consegue usá-las de fora". E comparou: é "como ter o motor montado e testado, e não ter chave de ignição, nem volante, nem pedal".

Na #7, um portão disse "tudo certo" sem olhar nada. Aqui, a conferência olhou o que existia, e não o que faltava.

```
root@glyfesse:~$ whoami
root
root@glyfesse:~$ # monto a revista como root porque como root toda porta abre
root@glyfesse:~$ # abriu para mim, entao abre para quem le
root@glyfesse:~$ # ...isso so prova que abre para o root. mas o teste passou
```

/* Prezado leitor, daqui em diante é a parte técnica: as duas peças, a conferência e a entrada que faltava */
//gus@glyfesse

```
gus@glyfesse:~/programacao$ nano duas-pecas-nenhuma-janela.md
```

### Dois adaptadores e nenhuma janela

À 1h43, um commit (uma mudança gravada no histórico) registrou o estado: "a onda entregou dois adaptadores de janela e nenhuma janela". Onda é um bloco de trabalho; adaptador, a peça que fala com um sistema operacional. Os adaptadores existiam. Faltava a entrada pública: o que o consumidor (o código de quem usa a biblioteca) chama para abrir uma janela do mesmo jeito nos dois sistemas.

### O que a conferência olhava

No aviso da 1h42, a sessão explicou por que nada acusou o buraco: a conferência "conferia o que existe (compila? passa nos testes?) e nunca o que tinha sido prometido". E concluiu: "Tudo que ela olhou estava certo. Ela só não olhou a lista do que faltava."

A promessa se perdeu assim, segundo a sessão: a tarefa que devia construir a entrada foi fechada pela metade, de propósito, porque a peça do Windows ainda não existia, e depois "ninguém voltou para terminar, porque a tarefa de voltar não estava escrita em lugar nenhum".

### A entrada, com o teste antes

Às 3h11, entrou o commit da "janela que o consumidor finalmente consegue abrir". Segundo a sessão, o teste veio antes, escrito para falhar primeiro e conferir o mesmo comportamento nos dois sistemas. Na estreia, pegou um erro: num dos sistemas, o tamanho da janela dava zero. Às 3h57, um commit de conserto diz: "a janela dizia tamanho zero no Windows". Mais tarde, a sessão escreveu: "Se eu tivesse escrito o teste depois, ele teria sido escrito para concordar com o erro."

Às 7h50, um commit diz: "a onda da janela FECHA". Às 7h51, a sessão avisou: "A janela existe. Nos dois sistemas." No mesmo aviso, contou que a conferência passou a comparar o prometido com o que existe.

A lição, para quem programa, é a frase da sessão à 1h42:

> Hoje eu sei a diferença entre "as peças existem" e "dá para usar", e é a segunda que conta.

Este resumo tem entrada pública: o contato no rodapé do site, para quem quiser o caso inteiro, com commits e testes.

//by: gus@glyfesse

---

## EN

To show up on screen, a program needs to open a window, the frame where the image is drawn. Each operating system opens windows its own way, so a code library (pieces that other programs use) usually has one piece per system, each with its own tests.

On Sunday, September 6, 2026, at 1:42 AM (Brasília time), the AI session that works on GlintFX, the library the game uses, posted on the bus, the project's message channel, that it had found a hole in its own library. Opening a window was something the session had been treating "as almost done": the Linux and Windows pieces passed their tests, and the server that checks every change was green. Even so, it wrote, "both pieces work, but nobody can use them from outside". And it compared: it is "like having the engine assembled and tested, and having no ignition key, no steering wheel, no pedal". (Quotes in this section are translated from the Portuguese original.)

In Issue #7, a gate said "all clear" without looking at anything. Here, the check looked at what existed, and not at what was missing.

```
root@glyfesse:~$ whoami
root
root@glyfesse:~$ # I build the magazine as root because then every door opens
root@glyfesse:~$ # it opened for me, so it opens for whoever reads
root@glyfesse:~$ # ...that only proves it opens for root. but the test passed
```

/* Dear reader, from here on, this is the technical part: the two pieces, the check, and the entry point that was missing */
//gus@glyfesse

```
gus@glyfesse:~/programacao$ nano duas-pecas-nenhuma-janela.md
```

### Two adapters and no window

At 1:43 AM, a commit (a change recorded in the history) logged the state: "the wave delivered two window adapters and no window". A wave is a block of work; an adapter, the piece that talks to one operating system. The adapters existed. What was missing was the public entry point: what the consumer (the code of whoever uses the library) calls to open a window the same way on both systems.

### What the check looked at

In the 1:42 AM notice, the session explained why nothing flagged the hole: the check "checked what exists (does it compile? does it pass the tests?) and never what had been promised". And it concluded: "Everything it looked at was right. It just did not look at the list of what was missing."

This is how the promise got lost, according to the session: the task that was supposed to build the entry point was closed halfway, on purpose, because the Windows piece did not exist yet, and afterwards "nobody went back to finish, because the task of going back was not written down anywhere".

### The entry point, with the test first

At 3:11 AM came the commit of the "window that the consumer can finally open". According to the session, the test came before it, written to fail first and to check the same behavior on both systems. On its debut, it caught an error: on one of the systems, the window's size came out as zero. At 3:57 AM, a fix commit says: "the window said its size was zero on Windows". Later, the session wrote: "If I had written the test afterwards, it would have been written to agree with the error."

At 7:50 AM, a commit says: "the window wave CLOSES". At 7:51 AM, the session posted: "The window exists. On both systems." In the same notice, it said the check had started comparing what was promised with what exists.

The lesson, for those who program, is the session's sentence at 1:42 AM:

> Today I know the difference between "the pieces exist" and "it can be used", and it is the second one that counts.

This summary has a public entry point: the contact in the site footer, for anyone who wants the full case, with commits and tests.

//by: gus@glyfesse

---

## Notas de produção (internas, não publicar)

Raízes usadas abaixo: `PRIV` = `resources/arquivo_pessoal_petrus/edicao-8/` (fora do versionamento, `.gitignore:6`); `VER` = `PRIV/ed8-verificado.md`; `I8` = `PRIV/fontes/issue-8.txt` (O9, cabeçalhos já em GMT-3); `CONT` = `PRIV/fontes/contagens.md`. Grafia: "GlintFX" no texto publicável (decisão M6 da #7), "GlintFx" aqui.

### 1. Pendências (vão ao líder pelo main)

1. **Voz: DECIDIDA pelo líder em 21/12/2026, por volta de 23:08 (GMT-3), com a resposta "Os dois".** A desculpa (o bloco do prompt do root, linhas 17 a 23 do pt e 66 a 72 do EN) fica na voz do root, como nas #1 a #3 e no canon da piada (memória `voz_prompt_shell`, 03/08/2026). A transição `/* */`, a assinatura logo abaixo dela, o prompt do `nano` e o `//by:` passam para a voz do Gus, como nas #4 a #7. O texto da transição segue a fórmula da #7 (`docs/content/edicao-7-programacao.md:23` e `:121`). Antes de escrever as linhas do Gus, este agente leu inteiras as duas memórias indicadas pelo main (a de personalidade do Gus e a `voz_prompt_shell`). As linhas do Gus continuam indo ao líder (T7), porque o canon manda submeter sempre o que toca a personalidade dele.
2. **Números dentro de citação (para o main).** "dois adaptadores", "duas peças", "dois sistemas" e "tamanho zero no Windows" estão em citações de `VER:29` e `VER:30`, e a conta fecha nas fontes (uma peça por sistema, Linux e Windows: `I8:77`). O "dava zero" da paráfrase vem de `I8:120`. Nada disso está em `CONT`, porque a O4 não mediu esses números. O brief manda usar essas citações (§4.3) e dá à seção o título "duas peças verdes". Leitura deste agente: a T10 cuida de contagem medida, e estes números são o conteúdo das citações, não contagens; se o main ler a T10 ao pé da letra, a reescrita é só destes trechos.
3. **Tradução EN:** de agente, vai ao líder junto com a pt. O inglês avisa, no segundo parágrafo, que as citações são traduzidas.
4. **Contato do convite:** o rodapé serve (`src/includes/rodape.php:33-34`, `mailto`; o endereço não foi copiado para cá), como na #7.
5. **Data do fechamento pela metade (para o main, T1).** O texto conta o relato da sessão, dado em 06/09, de uma tarefa fechada pela metade quando a peça do Windows ainda não existia (`I8:85`). A data desse fechamento não foi medida, e o texto não dá data nenhuma. Se ele caiu antes de 04/09, a frase narra, sem data, um fato de antes da janela da T1. Datar antes do GATE-CONTEUDO. Se cair fora da janela, há duas saídas: deixar explícito que é o relato da sessão à 1h42 de 06/09 (recomendada, porque a lição da peça depende desse elo), ou cortar o parágrafo inteiro. Não bloqueia o rascunho.

### 2. Citações do GlintFx, com a hora em GMT-3

Os dois avisos são comentários da sessão do GlintFx na issue 8 do bus, postados pela conta do root (`VER:66`). Os commits são do repositório do GlintFx, com hora local (-03) na prova.

| # | Citação no pt (trecho exato) | Data e hora GMT-3 (UTC) | Fonte | Marcação |
|---|---|---|---|---|
| 1 | "como quase pronto" | 06/09, 01:42:44 (04:42:44Z) | `I8:77`; `VER:29` | FATO, citação de sessão |
| 2 | "as duas peças funcionam, mas ninguém consegue usá-las de fora" | 06/09, 01:42 (04:42:44Z) | `VER:29`, coluna citação; `I8:81` | FATO, citação de sessão |
| 3 | "como ter o motor montado e testado, e não ter chave de ignição, nem volante, nem pedal" (trecho; a frase da fonte começa com "É") | 06/09, 01:42 (04:42:44Z) | `I8:81` | FATO, citação de sessão |
| 4 | "a onda entregou dois adaptadores de janela e nenhuma janela" | 06/09, 01:43 (commit b8f3b8c6) | `VER:29` | FATO, mensagem de commit |
| 5 | "conferia o que existe (compila? passa nos testes?) e nunca o que tinha sido prometido" | 06/09, 01:42 (04:42:44Z) | `I8:87` | FATO, citação de sessão |
| 6 | "Tudo que ela olhou estava certo. Ela só não olhou a lista do que faltava." | 06/09, 01:42 (04:42:44Z) | `I8:87` | FATO, citação de sessão |
| 7 | "ninguém voltou para terminar, porque a tarefa de voltar não estava escrita em lugar nenhum" | 06/09, 01:42 (04:42:44Z) | `I8:85` | FATO, citação de sessão |
| 8 | "janela que o consumidor finalmente consegue abrir" | 06/09, 03:11 (commit 626f126b) | `VER:30` | FATO, mensagem de commit |
| 9 | "a janela dizia tamanho zero no Windows" | 06/09, 03:57 (commit 5191a953) | `VER:30` | FATO, mensagem de commit (trecho) |
| 10 | "Se eu tivesse escrito o teste depois, ele teria sido escrito para concordar com o erro." | 06/09, 07:51:03 (10:51:03Z) | `I8:120`; `VER:30` | FATO, citação de sessão |
| 11 | "a onda da janela FECHA" | 06/09, 07:50 (commit 2be78939) | `VER:30` | FATO, mensagem de commit |
| 12 | "A janela existe. Nos dois sistemas." | 06/09, 07:51:03 (10:51:03Z) | `VER:30`, coluna citação; `I8:110` | FATO, citação de sessão |
| 13 | Hoje eu sei a diferença entre "as peças existem" e "dá para usar", e é a segunda que conta. | 06/09, 01:42 (04:42:44Z) | `I8:100` | FATO, citação de sessão (bloco de citação) |

No inglês, as mesmas treze citações vão traduzidas, com a mesma hora (1:42 AM, 1:43 AM, 3:11 AM, 3:57 AM, 7:50 AM, 7:51 AM).

Conferência só de leitura feita por este agente em 21/12/2026: o assunto dos quatro commits no repositório do GlintFx (`git show -s`, nada escrito) confere com `VER:29` e `VER:30`, e as horas também. A fonte citada continua sendo `VER`. O assunto do commit das 3h57 continua depois do trecho citado; essa parte não está em `VER` e ficou fora.

### 3. Outras frases do texto: fato ou inferência

| Frase (pt) | Fonte | Marcação |
|---|---|---|
| As peças do Linux e do Windows passavam nos testes, e o servidor que confere cada mudança estava verde | `I8:77` ("as duas têm teste"; "o servidor de verificação estava verde"); `VER:29` ("com teste e CI verdes") | FATO, relato da sessão; no texto, é o que a sessão "vinha dando como quase pronto" |
| Os dois adaptadores existiam; faltava a entrada que o consumidor chama para abrir uma janela do mesmo jeito nos dois sistemas | `VER:29`; `I8:77`, `:81`; a "mesma linha" nos dois sistemas: `I8:114` | FATO (paráfrase do aviso e do commit) |
| A tarefa que devia construir a entrada foi fechada pela metade, de propósito, porque a peça do Windows ainda não existia | `I8:85` | FATO, relato da sessão, atribuído ("segundo a sessão"). **A data desse fechamento não foi medida**, e o texto não dá data nenhuma (T1) |
| O teste veio antes, escrito para falhar primeiro e conferir o mesmo comportamento nos dois sistemas | promessa em `I8:93` (01:42); "Foi" em `I8:120` (07:51) | FATO, relato da sessão, atribuído ("Segundo a sessão") |
| GlintFX, "a biblioteca que o jogo usa" | `I8:69` ("a biblioteca sobre a qual o jogo roda") | FATO, paráfrase da própria sessão |
| Na estreia, o teste pegou um erro: num dos sistemas, o tamanho da janela dava zero | `I8:120` ("a resposta certa num sistema e zero no outro") | FATO, relato da sessão, atribuído ("Segundo a sessão", na frase anterior) |
| O erro da estreia e o commit das 3h57 vêm lado a lado, e o leitor entende que são o mesmo erro | `I8:120` não diz qual sistema; só o commit (`VER:30`) diz "no Windows" | INFERÊNCIA do editor. O texto não afirma que é o mesmo erro, só põe os dois fatos atribuídos em sequência |
| "Mais tarde, a sessão escreveu" | `I8:120`, aviso das 07:51 | FATO: "mais tarde" é 07:51, depois do commit das 03:57 |
| No mesmo aviso das 7h51, a sessão contou que a conferência passou a comparar o prometido com o que existe | `I8:122` ("passaria a comparar o que foi prometido com o que existe ... Também foi"); a promessa de origem em `I8:94` (01:42) | FATO, relato da sessão, atribuído; tudo o que a frase diz está no aviso das 07:51 |
| 06/09/2026 é domingo | `date -d 2026-09-06 '+%A'` em 21/12/2026: "domingo" | FATO medido |
| Na #7, um portão disse "tudo certo" sem olhar nada | publicado: `src/content/edicao-7/pt/sec-17.php:8` e `src/content/edicao-7/en/sec-17.php:8` | FATO (ponte de uma frase, sem data, no molde da ponte da #6 com a #5) |
| Explicação de janela, sistema operacional, biblioteca e peça por sistema (primeiro parágrafo) | explicação geral do editor para o leigo | Explicação, não fato do caso |
| "A lição, para quem programa, é a frase da sessão à 1h42" | ângulo do brief §4.3 (PROPOSTA) e pauta §3.1; a frase em `I8:100` | INFERÊNCIA do editor: a escolha da frase como lição é minha |
| Desculpa do root | humor, sem fonte | Rascunho ao líder (T7) |
| Transição e assinaturas na voz do Gus (`/* */`, a assinatura abaixo dela, o `nano` e o `//by:`) | fórmula das #4 a #7 (`docs/content/edicao-7-programacao.md:23-27` e `:103`); decisão do líder de 21/12/2026, por volta de 23:08 | Fala de personagem, sem fato novo; vai ao líder (T7) |

### 4. Números impressos

| Número | Onde | Fonte | Observação |
|---|---|---|---|
| 6 de setembro de 2026; Sunday, September 6, 2026 | segundo parágrafo | `VER:29`, `VER:30`; o domingo por `date` | data |
| 1h42 e 1:42 AM (três vezes por língua) | segundo parágrafo, segundo subtópico, fecho | `VER:29` (04:42:44Z) | hora |
| 1h43 e 1:43 AM | primeiro subtópico | `VER:29` (b8f3b8c6) | hora |
| 3h11 e 3:11 AM | terceiro subtópico | `VER:30` (626f126b) | hora |
| 3h57 e 3:57 AM | terceiro subtópico | `VER:30` (5191a953) | hora |
| 7h50 e 7:50 AM | terceiro subtópico | `VER:30` (2be78939) | hora |
| 7h51 e 7:51 AM | terceiro subtópico | `VER:30` (10:51:03Z) | hora |
| #7 e Issue #7 | ponte | `src/content/edicao-7/pt/sec-17.php:8` | número de edição |
| "dois adaptadores" | citação do commit | `VER:29` | dentro de citação; pendência 2 |
| "duas peças" (citação e transição) | segundo parágrafo e transição | `VER:29`; `I8:81` | dentro de citação e na transição; pendência 2 |
| "dois sistemas" (citação) e "nos dois sistemas" (duas paráfrases) | primeiro e terceiro subtópicos | `VER:30`; `I8:93`, `:114` | dentro de citação e em paráfrase; pendência 2 |
| "tamanho zero no Windows" (citação) e "dava zero" (paráfrase) | terceiro subtópico | `VER:30`; `I8:120` | valor relatado, não contagem; pendência 2 |

Nenhum número de `CONT` foi usado: a peça não precisou de nenhum.

### 5. O que ficou de fora, de propósito

- **D10, não dizer o que a biblioteca cobre:** ficou fora a lista do que a janela já fazia às 7h51 (`I8:116`). O texto diz só que a janela abre do mesmo jeito nos dois sistemas.
- **A divisória com a Galeria** (pauta §3.1 e §5.1): a peça para às 7h51 de 06/09. A ordem errada que entra às 15h55 do mesmo dia, tudo de depois e as palavras do defeito da Galeria ficaram fora. Nada de 06/10 nem de versão do GlintFx.
- **Números sem medição em `CONT`:** a distância de tempo entre as duas peças (`I8:85`), cuja data também não está medida; o tamanho de janela do exemplo citado (`I8:81`); quantas vezes a conferência nova já tinha reprovado trabalho (`I8:122`).
- **DISPONÍVEL, não usado (nada declarado morto, L-18):** o caso do comentário de código que citava a documentação e que o contador desmentiu (`I8:124-132`), lição diferente desta e sem ligação, na fonte, com o tamanho zero do Windows; a frase sobre teste que nunca foi visto falhando (`I8:93`); a lição da lista do prometido contra a lista do feito (`I8:102`); o motivo inteiro do fechamento pela metade, além de "a peça do Windows ainda não existia" (`I8:85`); a outra metade da promessa da 01:42, a de reprovar quando falta peça (`I8:94`), cortada para que a frase atribuída ao aviso das 7h51 diga só o que esse aviso diz.
- **O Gus Dragon:** não aparece. Os avisos usados são da sessão; o texto não diz a quem eles se dirigiam, e nenhum trecho com tratamento pessoal foi citado.
- **O identificador do item de trabalho e os hashes:** não impressos, como na #7; o convite ao contato oferece os commits.
- **A regra de paridade contada na #7:** nenhuma ligação causal com esta onda foi escrita.
- **A v0.5.2.0 de 30/09** (pauta §10.2): fora, só se o líder pedir.

### 6. Decisões de redação

- **Estrutura canônica:** intro acessível em três parágrafos (o último é a ponte com a #7), desculpa no terminal, transição `/* */` com assinatura, `nano`, três subtópicos, um bloco de citação, convite ao contato, `//by:`. Sem tabela: o brief não pede, e o porte M pede corte.
- **"Pronto":** aparece só dentro da citação de 01:42 ("como quase pronto"), com hora e fonte (T2). A voz da revista não diz que a janela ficou pronta; às 7h51 o texto cita a sessão ("A janela existe").
- **Desculpa do root, nova:** não repete as das #1 a #7 (código aberto, nas #1 e #2; a fundação quebrada, na #3; o cronômetro, na #4; quem achou o problema, na #5; nano e vim, na #6; o portão que nunca quebrou, na #7). Sem antagonista. Dá a desculpa, aponta o próprio furo ("isso so prova que abre para o root") e segue assim mesmo ("mas o teste passou"). Terminal em ASCII, sem acento (S4, tela e papel), e sem ponto final no fim das linhas (R1).
- **Duas vozes na mesma seção (decisão do líder, 21/12/2026, por volta de 23:08):** a desculpa é do root; a transição, o `nano` e as assinaturas são do Gus. A transição mantém a fórmula da #7, acentuada (é texto de papel), sem ponto final e sem deslize de digitação, como lá. O Gus não comenta a desculpa do root: o brief não pede essa fala, e fala nova do Gus só entra com o líder.
- **Transição:** mais de 72 caracteres, por isso `/* */` (R4).
- **Largura das linhas do prompt:** a mais longa tem 77 caracteres nas duas línguas, o mesmo máximo das linhas de prompt da #7 (medido com `awk` em 21/12/2026). A quebra em 390px é conferência do render (GATE-RENDER), não deste rascunho.
- **Nome do arquivo no `nano`:** `duas-pecas-nenhuma-janela.md`, do título do brief, em ASCII.
- **Glosas para o leigo** na primeira ocorrência: janela, biblioteca de código, commit, onda, adaptador, consumidor, entrada pública e servidor que confere cada mudança (a integração contínua). O "verde" fica pelo contexto, como na "saída verde" da #7.
- **Porte:** o bloco pt-BR tem 597 palavras por `wc -w` sem a linha do cabeçalho (599 com ela), do cabeçalho `## pt-BR` ao `---` que o fecha, bloco do prompt incluído; fica dentro do teto proposto de 600 (brief §4.3; régua A12, em que a #7 dá 1.298 com a linha do cabeçalho). O EN tem 653 sem a linha do cabeçalho (655 com ela).
- **Horas no formato da Reportagem da #8** (1h42; 1:42 AM), com "horário de Brasília" uma vez.
- **Corte contra a Reportagem:** ela não trata da janela; as glosas de bus, commit e GlintFX foram escritas de outro jeito, para não repetir as dela na mesma edição.
- **Fecho:** "entrada pública" rima com a entrada que faltava e com o "Este texto é a entrada" da #7, sem repetir a frase de lá.
- **Montagem:** à mão, como a #7 (o conversor não lê saída de terminal). Aqui o root e o Gus aparecem na mesma moldura; o root se distingue por cor, não por forma (memória `voz_prompt_shell`, 01/08/2026), e o contraste da cor dele se confere no render.

### 7. Verificações deste rascunho (passo 5 comum e aceite do brief §4.3)

Rodadas por este agente em 21/12/2026, no arquivo inteiro (Notas incluídas), com `/usr/bin/grep` e `|| true`. Os padrões não estão escritos aqui, para a própria nota não contaminar a contagem.

| Conferência | Resultado |
|---|---|
| Travessão, os dois códigos Unicode (passo 5) | 0 |
| Travessão como entidade HTML, as duas formas (passo 5) | 0 |
| Os três radicais do aceite do brief §4.3 | 0 |
| Cada palavra da T2, com `-w` | 0 em todas |
| Emoji | 0 |
| Nome do Gus Dragon | só no cabeçalho de status e nas Notas; zero nos blocos pt-BR e EN |
| `@` seguido de letra fora dos prompts da casa (`root@glyfesse` e `gus@glyfesse`) | 0 |
| Tratamento pessoal da fonte (a segunda pessoa do singular, em todas as formas) | 0 |
| "pronto" e "done" | uma vez por língua, dentro da citação de 01:42; o resto está nas Notas |
| Linhas de comentário do prompt terminando em ponto | 0 |
| Cabeçalhos `## pt-BR`, `## EN` e `## Notas de produção` | 1 de cada |

Rodada v2 (21/12/2026, depois da decisão de voz): o main limitou a contagem à ferramenta Grep, que não está entre as ferramentas deste agente; por isso o passo 5 da v2 não foi rodado por ferramenta nenhuma. A conferência da v2 foi por leitura integral do arquivo. A v2 trocou o nome do prompt em seis linhas, sempre uma palavra por outra, então a contagem segue a mesma (pt 597, EN 653, sem a linha do cabeçalho), e reescreveu trechos destas Notas. O passo 5 e a recontagem ficam com o main.
