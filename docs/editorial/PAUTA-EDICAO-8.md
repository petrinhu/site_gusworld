# Pauta da Edição #8 (rev. 1, 21/12/2026): GATE-PAUTA FECHADO em 21/12/2026, 21:17 (D1 a D14)

> **Artefato da E1** (`docs/editorial/PIPELINE-EDICAO.md`). Nada aqui está decidido além do que a §16 registra.
> **Revisão 1 (21/12/2026):** registra as D1 a D14, respondidas pelo líder por AskUserQuestion entre 20:53 e 21:17
> (§12.1 e §16), e reduz cada condicional ao ramo escolhido. As perguntas de produção PQ1 a PQ11 foram respondidas em 21/12/2026, entre 22:00 e 22:20 (§16); a D5 foi alterada pelo líder na PQ6. Os briefs de produção, o E2, estão em
> `docs/editorial/BRIEFS-EDICAO-8.md`; as perguntas de produção que as decisões abriram moram lá (§5 de lá).
> Nenhuma fala nem pensamento de personagem foi escrito aqui (L-08 e L-25): onde a pauta toca uma peça na voz do Gus,
> ela descreve o recorte, nunca o texto.
>
> **Marcas de autoria:** **[LÍDER]** decisão do líder, com o verbatim na §16; **[MAIN]** decisão do main;
> **[PROPOSTA]** proposta deste rascunho, à espera do líder; **[FONTE]** fato com prova (commit, comentário, arquivo);
> **[INF]** inferência, a conferir na E2; **[FONTE fora da tabela verificada]** fato lido na prova por este rascunho, mas
> que não passou pela tabela verificada da #8 (a conferência dele é da onda 0).
>
> **Fontes lidas:** a tabela verificada da #8, hoje em `resources/arquivo_pessoal_petrus/edicao-8/ed8-verificado.md`
> (pasta fora do versionamento, pelo `.gitignore`; sempre na versão CORRIGIDA de cada linha; ela foi feita para 04/09 a
> 10/10, e a extensão até 11/10 15:23 é tarefa da onda 0); as linhas datadas na janela do ledger
> `HISTORICO_GUS_ECOSSISTEMA.md`; `PAUTA-EDICAO-7.md`, `BRIEFS-EDICAO-7.md` e `ROTEIRO-ENTREVISTAS.md`; o publicado da
> #5 à #7 (`src/content/edicao-5..7/pt/`), para nada já publicado se repetir; o clone local do bus (sem pull; na rev. 1,
> último commit 391d261, 21/12 20:52) e os comentários da issue 8 do bus.
>
> **Limites do método:** o bus não foi puxado, então a recontagem de mensagens é do clone local e se refaz na onda 0;
> nenhum repositório do jogo, do GlintFx ou do mapeditor foi escrito (L-00); os itens do `TODO.md` vão por ID, porque
> as linhas andam. **Spoiler (L-09):** este arquivo vai para o repositório público do site, então as mecânicas do jogo
> aparecem só pelo nome, como a #7 fez com a onda da bateria; o detalhe fica na prova citada, no bus, que é privado, e
> vai ao líder dentro da pergunta. Pelo mesmo motivo, **nenhuma palavra do Gus Dragon é transcrita aqui**: o texto
> dele só sai na peça, depois do GATE.

---

## 0. Recomendação em um parágrafo

A #8 cobre de sexta, 04/09, a domingo, 11/10/2026, às 15:23 (D1) [LÍDER], sob o tema **"Pronto não é pronto"**
[LÍDER]: o que o painel mostra contra o que existe. A reportagem de capa é o **achado do Gus Dragon de 05/09** (um
número de duração de campanha que parecia decidido, estava escrito em vários documentos do jogo e ninguém tinha
decidido), pela D2 [LÍDER], como pediam a D6 da #7 e a L-24, e sobre a origem do número a revista afirma só o que o
registro mostra (D3) [LÍDER]. A **janela do GlintFx** se divide entre a Programação (a peça dada como quase pronta, com
a conferência automática verde, que ninguém conseguia usar de fora, 06/09) e a Galeria (a janela que no Linux mostrava
o primeiro quadro e parava, até o conserto de 09/10). A edição fecha no **"Gus lê o bus"** com a única mensagem da
janela, a primeira imagem desenhada de ponta a ponta pelo GlintFx (11/10 00:29), que aparece no pôster central, e não na seção 18: o "Gus lê o bus" só a cita em texto (D5, alterada pelo líder na PQ6, 21/12/2026) [LÍDER]. A
**bateria pirata** do tema (03/09, cerca de seis horas antes da janela) entra só no mundo do jogo (D6) [LÍDER]. A
**Entrevista com o Bento** fica bloqueada à espera do perfil [LÍDER]; o resto se produz enquanto isso, e segurar ou
não a edição se decide no GATE-GO (D4) [LÍDER]. **O GATE-PAUTA fechou em 21/12/2026, às 21:17 (D1 a D14).**

---

## 1. A lente

**Tema [LÍDER]: "Pronto não é pronto".** Recorte [PROPOSTA]: a edição só conta casos em que algo foi dado como pronto,
decidido ou conferido sem estar, e conta como cada um foi descoberto. Nenhum caso vira acusação: em todos, o painel
mostrava com honestidade o que media; faltava medir a coisa certa. É o passo seguinte da #7, cuja Reportagem parou "no
ponto em que a regra já estava escrita" (§6).

### 1.1 Onde mora cada parte

| Parte | Seção | Datas (GMT-3) | Prova |
|---|---|---|---|
| O número que parecia decidido | 4, Reportagem | 05/09, 12:02 a 16:55; fecho em 11/10 15:23 (D1) | issue 11 do bus; commits 81a8ef1, bb350ec, 7df5998, 42531a9, 07d3667 |
| A janela quase pronta que ninguém abria | 17, Programação | 06/09, 01:42 a 07:51 | issue 8, comentários 5556962677 e 5558727124; commits b8f3b8c6, 626f126b, 5191a953, 2be78939 |
| A janela que mostrava um quadro e parava | 6, Galeria | 06/09 15:55 a 10/10 17:34 | commits d4796048, dd763772, 5aea8671; tag v0.6.1.0 (bcc72f1); issue 8, comentários 6013456869, 6053343238, 6102124887 |
| A bateria pirata do tema | 10, Classificados (D6) | 03/09 18:13, antes da janela | issue 8, comentário 5532222940 [FONTE fora da tabela verificada] |
| O pedido fechado sem resposta | 9, atualização (D9) | 14/09 19:15 | issue 86852 do Claude Code, pela API; comentário 5671550628 |
| A primeira imagem desenhada de ponta a ponta | 18, Gus lê o bus (D5) | 11/10 00:29 | `archive/20261011-0029-glintfx-primeira-imagem.md` e `.png`; commit fb73218 do bus |

### 1.2 Travas de redação

- **Nada de "consertado de vez":** a reabertura de 13/10 da ordem de quadro do GlintFx está fora da janela (§5.3).
- **Contar a descoberta, não culpar:** todo "dado como pronto" vai com quem disse, quando e com que prova.
- **Gus Dragon:** crédito seco nos dois papéis, "Gus Dragon, playtester, Revisor Adversarial de Design"; nunca "criança
  achou bug", nunca "para a idade", nunca explicar o título nem dizer quem o deu. O achado dele é matéria, não nota de
  rodapé (L-24 e o adendo de 04/09: *"Achados do gus sempre são especiais."*). Nunca o login dele, em nada.
- **L-25:** regra de jogo, sorteio, porcentagem e código só nas seções técnicas (4, 6, 8 e 17); nas outras, os
  personagens falam do mundo deles.
- **L-08:** tudo o que for voz do Gus vai ao líder; nenhum rótulo clínico; o perfil de personalidade do Bento nunca
  aparece como número, fator ou rótulo.
- **Contagens que as fontes não fecham não se imprimem** (risco 4).
- **Horários em GMT-3:** a API do GitHub dá UTC (a issue 11 abre às 15:02Z, que são 12:02).
- **Memórias de voz:** a lista do que cada escritor lê antes de escrever está na trava de voz de
  `BRIEFS-EDICAO-8.md` (T5 de lá), para morar num lugar só.

---

## 2. Marco e data-âncora

- **Janela [LÍDER]:** sexta, 04/09/2026, a domingo, 11/10/2026, esticada de 10/10 para 11/10 por causa da primeira
  imagem (11/10 00:29). **O ponto de corte dentro do dia 11/10 é 15:23 (D1) [LÍDER]:** entra a resposta da sessão do
  jogo à issue do Gus Dragon; a versão do jogo que compila (17:23) abre a #9.
- **Antes da janela, por causa do tema:** a bateria pirata (03/09 18:13, comentário 5532222940 da issue 8,
  [FONTE fora da tabela verificada]), que a #7 guardou por spoiler
  (`PAUTA-EDICAO-7.md` §10.2). Como a #7 não a narrou, contá-la agora não quebra a ordem ascendente dos fatos, que é o
  teste do canon das datas (a âncora é a ordem, não a cerca). Entra só com a D6.
- **Campo `data` da ficha da #8** (`data/edicoes.php`): `'2026-09-04'`, o dia de abertura, critério da D11 da #5
  [PROPOSTA]. Título, dek, frame e data só se preenchem na publicação; no mesmo commit nasce a #9 em rascunho, e a
  suíte roda antes do push (os testes `linha-tempo-vazia` e `og-banca-ed` dependem do rascunho).
- **Dois relógios:** a narrativa vai de 04/09 a 11/10; o operacional (a #5 no ar em 05/09, a #6 aberta em 07/10, os
  perfis de personalidade em dezembro) não se narra, como na #7 (§5.3 de lá).

---

## 3. O mapa das 19 seções

| # | Seção | Estado | Recorte (uma frase) | Fonte primária |
|---|---|---|---|---|
| 1 | Capa | MONTAGEM (E3) | Arte gerada no Grok a partir de prompt completo da equipe, do recorte da Reportagem (PQ10); a primeira imagem não entra na capa (D5) | §8 |
| 2 | Índice | MONTAGEM (E3) | Âncoras das seções e os três links fixos de sempre (PIPELINE, E3) | publicado da #7 |
| 3 | Editorial (Carta do Gus) | CHEIA (S) | Paga o gancho genérico da #7 com a conta que o roteiro propõe e o líder escolhe (D13), apresenta a edição sem usar o tema como slogan e, se houver entrevista, o Bento num parágrafo removível (PQ9) | `edicao-7/pt/sec-03.php:16`; notas do Editorial em `BRIEFS-EDICAO-7.md` |
| 4 | Reportagem de capa | CHEIA (L) | O número de duração de campanha que estava escrito em vários documentos e ninguém tinha decidido, da issue do Gus Dragon à regra reescrita (D1 a D3) | issue 11; 81a8ef1, bb350ec, 7df5998, 42531a9, 07d3667 |
| 5 | A Nota do jogo inacabado | CHEIA (curta, data-driven) | O placar no fim da janela; sem código de jogo até lá, a nota segue em branco | `edicao-7/pt/sec-05.php:7`; lacuna 5 |
| 6 | Galeria de Bugs | CHEIA (M) | A janela que no Linux parava no primeiro quadro (06/09 a 09/10) e a do Windows que não aparecia, com o brinquedo de 30 quadros (PQ2); piada nerd primeiro, técnica depois; etiquetas do catálogo do Gus Dragon, com crédito | dd763772, d4796048, 5aea8671, v0.6.1.0; issue 8, 6013456869, 6053343238, 6102124887; discussion #7 |
| 7 | Cemitério das Ideias Mortas | CHEIA (S) pela D8 | A pedra do "4 a 8 horas" (†05/09, nascimento incerto); epitáfio do líder | 42531a9; D8 |
| 8 | Detonado | VAZIO COM GRAÇA | Ainda não há por onde começar até 11/10 15:23 (a versão que compila é da #9 pela D1); copy co-decidida, regate; depende da lacuna 5 | `edicao-7/pt/sec-08.php:4` |
| 9 | Errata + Cartas | Errata: depende da revisão; Cartas: CONDICIONAL (M) pela D7 | Errata: uma revisão de verdade da #7 publicada [LÍDER, PQ5], mais a nota seca da D9; Cartas: o medidor de risco do Gus Dragon no formato "Gus no Bus", só se as duas conferências da D7 passarem | `edicao-7/pt/sec-09.php:10-11`; issue 8, 5559266256; b8eb85c; issue 86852 |
| 10 | Classificados in-world | CHEIA (S) pela D6 | Um anúncio novo que rime com a bateria do tema, só no mundo do jogo, sem número nem regra; GATE-SPOILER | `edicao-7/pt/sec-10.php:19`; issue 8, 5532222940 [FONTE fora da tabela verificada] |
| 11 | HQ | CHEIA (S) pela D12 | HQ nova da revista, continuação da tela da #7 que dizia "tudo certo"; roteiro ao líder | `edicao-7/pt/sec-11.php:44` |
| 12 | Próximos Lançamentos | CHEIA (S) | A linha do root sem prazo e a linha datada da D10 | `edicao-7/pt/sec-12.php:9`; `edicao-6/pt/sec-12.php:12` |
| 13 | Pôster central | §8 | A primeira imagem do GlintFx, com crédito ao GlintFx (PQ6 altera a D5; PQ7: só o crédito) | §8 |
| 14 | Brinde | REUSO | Fonte e papel de parede, como na #7 | publicado da #7 |
| 15 | Cupom recortável | REUSO | O mini-app, como na #7 | publicado da #7 |
| 16 | A Entrevista | BLOQUEADA [LÍDER] | Bento "Requiem" Chevalier, à espera do perfil; nenhuma pergunta escrita | §9; D4 |
| 17 | Seção de Programação | CHEIA (M) | Duas peças de janela que funcionavam sozinhas e nenhuma janela que se abrisse de fora, com tudo verde (06/09, 01:42 a 07:51); resumo curto e convite ao contato | issue 8, 5556962677 e 5558727124; b8f3b8c6, 626f126b, 5191a953, 2be78939 |
| 18 | O Gus lê o bus | CHEIA (S) | N = 1, a primeira imagem (11/10 00:29), citada em texto e não mostrada aqui (PQ6, que altera a D5); primeiro grau da fórmula, que paga cinco semanas de silêncio | `archive/20261011-0029-glintfx-primeira-imagem.md`; canon da fórmula |
| 19 | Expediente | CHEIA (data-driven) | Uptime no publish, declarações de IA, créditos (Gus Dragon nos dois papéis; a imagem do GlintFx) e a nota do editor, que responde à da #7 | `edicao-7/pt/sec-19.php:35` |

### 3.1 Detalhe das seções que não são óbvias

**Seção 4, Reportagem (L).** A ordem dos fatos, em GMT-3 [FONTE]:

1. Sábado, 05/09, 12:02: o Gus Dragon abre a issue 11 do bus, dizendo que o jogo vai durar muito mais que o número
   escrito no canon (API, `created_at` 15:02:57Z). Título e corpo dele só entram na peça, depois do GATE-SPOILER.
2. 12:04: a sessão do site responde que o número tinha caído em 28/08, derrubado pelo líder com a mesma razão
   (comentário de 15:04:01Z; commit bb350ec, 28/08 21:56). O 28/08 entra só como contexto do 05/09: é da janela da
   #7, que não o contou.
3. 13:11: o GlintFx responde que a biblioteca não põe teto nenhum na duração do jogo (comentário de 16:11:00Z).
4. 14:21: a sessão do jogo mede a origem antes de reescrever ("Medi a proveniencia antes de reescrever"): a regra C-15
   (uma das regras sobre o que o jogo não é) veio copiada no commit de fundação 81a8ef1 (21/08 22:13), com as outras,
   e nenhuma das que seguiam valendo tinha verbatim do líder (comentário de 17:21:16Z; bb350ec).
5. 16:55: o número sai dos documentos de desenho em que vivia (`gdd.md`, em duas linhas, e `lore-bible.md`, no estado
   do commit 7df5998), pelo commit 42531a9. A decisão final sobre a C-15 é de 11/10 (item 6; `GODS_LAWS.md:231` do jogo).
6. Domingo, 11/10, 15:23, o fim da janela (D1): a C-15 é reescrita (07d3667, 15:21) e a sessão do jogo responde na
   issue 11 (comentário de 18:23:52Z). O comentário cita uma frase sobre a duração; quem a disse se confere (lacuna 8),
   e até lá a frase não se transcreve aqui, porque pode ser do Gus Dragon (L-01 e cabeçalho desta pauta). **A issue 11 segue aberta** (lista de issues abertas do bus em 21/12, [FONTE fora da tabela verificada]): a peça diz
   "respondida", nunca "fechada".

Ressalvas que a peça herda: sobre a origem do número, a revista diz só o que o registro mostra (D3): chegou copiado
na fundação, em 21/08, e o líder o derrubou em 28/08 com a mesma razão do Gus Dragon; antes de 21/08, nada se afirma,
nem que foi, nem que não foi escolha dele. A frase do líder de 28/08 vem de mensagem de
commit escrita por agente (bb350ec) e só vai entre aspas com o OK dele no GATE-CONTEUDO; a sessão do jogo escreveu
"há oito dias", mas a distância real é de 7 dias e 14 horas, e isso não se imprime; a linha "corte C-15 reescrito,
28/08" de `docs/decisoes-do-lider.md` do jogo entrou em 12/09 com data retroativa (6115e27) e não é fonte de 28/08;
nenhuma contagem de regras nem o "37%" se imprimem (risco 4).

**Seção 6, Galeria (M).** Item principal: a janela que, no Linux, mostrava o primeiro quadro e parava. A ordem errada
(o pedido do quadro seguinte saía tarde demais) entrou no código em 06/09 15:55 (d4796048) e já estava na v0.3.0.0
(08/09); o commit do conserto mede o defeito de 13/09 a 09/10; o conserto é dd763772 (09/10 11:55), ancestral da
v0.6.1.0 (10/10 17:34) e não da v0.6.0.0; o teste foi de 1 quadro desenhado para 30 (`loop_parity_test`). **O núcleo
do tema:** em 06/10 06:34 o GlintFx avisou "O desenho na tela ficou pronto" (v0.6.0.0) enquanto a janela, no Linux,
ainda congelava. Item menor: no Windows a janela nascia invisível e não aparecia (conserto 5aea8671, 06/10 23:01;
aviso de 08/10, "No Windows, a janela agora aparece."). Etiquetas: as do catálogo que o Gus Dragon criou na
discussion #7, como na #7, com crédito; a etiqueta de conserto vale até 11/10 e a peça não promete mais que isso.
Antes de fechar, ler o comentário de 11/10 13:24 da discussion #7 (lacuna 7): com o corte da D1 às 15:23, ele está
**dentro** da janela, e, se for do Gus Dragon, é material dele, que vai ao líder e vira matéria (L-24), nunca linha
da Galeria.

**Seção 17, Programação (M).** Recorte: 06/09, das 01:42 às 07:51. A onda tinha entregado "dois adaptadores de janela
e nenhuma janela" (b8f3b8c6, 01:43), com testes e CI verdes; nas palavras do GlintFx, "as duas peças funcionam, mas
ninguém consegue usá-las de fora" (comentário 5556962677). A janela que quem usa a biblioteca consegue abrir sai às
03:11 (626f126b), o tamanho zero no Windows se resolve às 03:57 (5191a953), e a onda fecha às 07:50 (2be78939): "A
janela existe. Nos dois sistemas." (comentário 5558727124, 07:51). A lição para o leitor expert: teste de peça verde
não prova que alguém de fora consegue usar a peça. Formato: resumo curto do technical-writer e o convite ao contato;
a "desculpa furada" do root, nova, sem antagonista; se houver aparte do Gus, cada `//` com fonte real verificável.
**Divisória:** a Programação para às 07:51 de 06/09; a ordem errada que entra às 15:55 do mesmo dia é da Galeria.

**Seção 9, Errata e Cartas.** *Errata:* a #7 publicou que não achou erro e pensou que "nenhum erro achado também sai
quando ninguém olhou direito" (`sec-09.php:10-11`). A #8 paga olhando de verdade [LÍDER, PQ5, 21/12/2026]: uma revisão do texto publicado da #7, pt e en, contra as fontes, pelo revisor-textual, só leitura. Se
achar erro, é a Errata no molde da #5; se não achar, vazio com graça, copy co-decidida. A nota seca da D9 (o pedido de
15/08 fechado por robô em 14/09) mora aqui, e a linha datada da D10 mora nos Próximos; nenhuma das duas se chama de
erro.
*Cartas:* o medidor de risco, ideia do Gus Dragon aprovada pelo líder em 06/09 (comentário 5559266256, 09:38; commit
b8eb85c, 09:47). Mecânica não anunciada: o detalhe fica na prova (L-09). Pela D7 [LÍDER], a peça só entra se as
travas (1) e (2) abaixo se confirmarem na onda 0; faltando uma, vai inteira para a #9. As três travas:
(1) o comentário de 06/09 traz a proposta **reescrita** pela sessão do jogo, não o texto dele, e o formato "Gus no
Bus" exige o pedido palavra por palavra, cujo paradeiro é a lacuna 1; (2) o commit de minutos depois **mudou** a ideia
dele (reduziu o que ela dava), e nada mostra que ele foi avisado (L-15 do site: a revista não pode ser o primeiro
aviso); (3) o documento de desenho do medidor não existe mais na versão atual do jogo, então o estado da ideia é
desconhecido, e a peça só pode dizer "aprovada em 06/09", nunca "está no jogo". GATE-SPOILER obrigatório.

**Seção 18, O Gus lê o bus.** Recontagem pelo método da #7 (O1 de `BRIEFS-EDICAO-7.md`, o
`grep -lE '^(para:.*site|Data: .*Destinos:.*site)'`), estendida às pastas `inbox/*/archive`, no clone local: na janela
há **uma** mensagem para `site`, a de 11/10 00:29 (as outras três que o padrão acha em setembro são de 01 e 03/09, da
#7). Grau 1 da fórmula, que aqui paga o silêncio de 03/09 a 11/10 [INF, reconferir na onda 0, depois do pull]. Issues
e discussions não entram na conta (precedente da #7), e o comentário vem antes de ler (canon de 03/09). O que a
mensagem diz se resume pela prova: o líder pediu a imagem; ela saiu do programa de exemplo feito com o GlintFx e foi
capturada por teste automático num contêiner isolado, não é tela de ninguém; a legenda proposta está na própria
mensagem. A imagem não aparece nesta seção (PQ6): vai no pôster central.

**Seção 5, Nota.** A #7 parou em "Código do jogo: nenhum, até 3 de setembro". Em 03/09 a sessão do jogo ainda dizia
que não existia código de jogo (comentário 5532222940, [FONTE fora da tabela verificada]); a versão que compila é de 11/10 17:23 (a #9, pela D1). Como
ela compila às 17:23, é provável que haja commits de código de jogo antes das 15:23 do mesmo dia [INF]. Se entrou
código de jogo entre 04/09 e 11/10 15:23, a nota muda, e o vazio do Detonado também se relê; sem a conferência da
lacuna 5, nenhum dos dois se escreve.

---

## 4. Prioridade das peças novas

| Ordem | Peça | Tamanho | Por quê |
|---|---|---|---|
| 1 | Reportagem (Gus Dragon) | L | A D6 da #7 e a L-24; o caso mais limpo do tema |
| 2 | Galeria (a janela que parava) | M | O caso mais forte do tema: "pronto" avisado enquanto congelava |
| 3 | Programação (a janela que ninguém abria) | M | O caso da conferência verde; eixo expert, ensina o GlintFx |
| 4 | Cartas (o medidor do Gus Dragon) | M | Ideia dele; condicional (D7) |
| 5 | Gus lê o bus | S | A primeira imagem, o fecho da janela |
| 6 | Editorial | S | Paga a ponte da #7 |
| 7 | Cemitério | S | Uma pedra, epitáfio do líder |
| 8 | Errata (revisão da #7) | S | Paga o pensamento da #7; custo só de leitura |
| 9 | Classificados, HQ, Próximos, brinquedo | S cada | Rimas do tema; nenhum se corta sem voltar ao líder |

**Se a produção pesar [PROPOSTA]:** o brinquedo (D14), a HQ nova (D12) e o classificado novo (D6) são decisões do
líder, então nenhum se corta sem voltar a ele; a ordem que este rascunho levaria é a mesma da rev. 0: brinquedo,
depois HQ, depois classificado. **As peças do Gus Dragon não encolhem:** se a das Cartas não passar nas travas, ela
vai inteira para a #9.

---

## 5. Divisórias

### 5.1 Dentro da edição

| Peça | Responde | Pode | Proibido |
|---|---|---|---|
| Reportagem | Como um número que ninguém decidiu ficou escrito em vários documentos, e como caiu | As três sessões e o Gus Dragon; o 28/08 como contexto | A janela do GlintFx; dizer quem inventou o número (D3); contagem de regras |
| Programação | Por que testes verdes não provaram uma janela usável | Código e commits, em resumo | O congelamento (é da Galeria); "pronto" sem prova |
| Galeria | A janela que parava e a que não aparecia | O aviso de 06/10 contra o estado real | "Consertado de vez"; a reabertura de 13/10 |
| Cartas | A ideia do medidor e o destino dela | O pedido palavra por palavra, se achado | Detalhe da mecânica sem GATE-SPOILER; "está no jogo" |
| Gus lê o bus | A mensagem que cita a primeira imagem | Citar a imagem em texto, em grau 1 (ela está no pôster, PQ6) | Explicar o conserto de 09/10 (é da Galeria); mostrar a imagem (é do pôster) |
| Editorial | O tema e a ponte da #7 | Apresentar a edição e o Bento | Frase de outra peça; técnica (L-25) |
| Classificados | A rima da bateria, no mundo | Um anúncio sem número | Regra ou número da mecânica (L-25 e L-09) |

### 5.2 A fronteira com a #7 (para trás)

Nada de 21/08 a 03/09 se reconta. Duas exceções, ambas fatos que a #7 não narrou: a resposta do líder de 28/08, só
como contexto do 05/09 (a sessão do site a citou naquele dia), e a bateria pirata de 03/09, só com a D6. A refundação,
consumida na #7 (`MATERIA-REFUNDACAO-DOS-REPOS`), não volta; a D10 só a cita.

### 5.3 A fronteira com a #9 (para a frente)

Fica para a #9 ou depois [LÍDER, D1]: o que vier depois de 11/10 15:23 (a versão do jogo que compila, de 11/10
17:23, e o aviso dela às 19:54); a reabertura de 13/10 da ordem de quadro (e119be83, aaa51036); tudo de 12/10 em
diante. A #8 não pisca para a frente: nenhum "e depois se viu que".

---

## 6. As pontes obrigatórias com a #7 (conferidas no publicado, não de memória)

1. **Último pensamento do Editorial:** *"tem uma conta que eu ainda não mostrei, fica pra próxima"*
   (`edicao-7/pt/sec-03.php:16`). As notas do Editorial da #7 registram que o gancho é **genérico de propósito** e não
   aponta peça da #8. O Editorial da #8 paga com uma conta que o roteiro propõe e o líder escolhe no GATE-CONTEUDO (D13).
2. **Fim da Reportagem:** *"Esta reportagem não diz se o recomeço deu certo. Ela para no ponto em que a regra já
   estava escrita."* (`sec-04.php:40`). A Reportagem da #8 começa ali: uma das regras escritas ninguém tinha decidido.
3. **Fim da nota do editor:** *"A decisão de apagar foi minha. A frase que a explica também. As duas estão aqui, com as
   datas."* (`sec-19.php:35`). A nota da #8 responde; o texto é do líder, e pela D3 ela não afirma a origem do número.
4. **Nota:** *"Código do jogo: nenhum, até 3 de setembro"* (`sec-05.php:7`). A da #8 continua a série.
5. **Detonado:** *"Volta quando houver por onde começar."* (`sec-08.php:4`). Segue vazio, se a lacuna 5 não mudar o quadro, e o vazio é regateado.
6. **Errata:** *"Seis edições no ar, e nenhum erro achado desta vez."* e o pensamento *"nenhum erro achado também sai
   quando ninguém olhou direito"* (`sec-09.php:10-11`). Paga com a revisão de verdade (§3.1).
7. **Cemitério:** *"Aqui jaz uma ordem que nunca foi dada."* (`sec-07.php:26`). A pedra do número rima com ela (D8).
8. **HQ:** a tela que termina em *"resultado: tudo certo"* (`sec-11.php:44`). A HQ nova da D12 continua dela.
9. **Próximos:** *"Desta vez, nenhum prazo. Nem semanal, nem devezenquandal."* (`sec-12.php:9`).
10. **Classificados:** o anúncio de compra de baterias que se repete da #5 à #7 (`sec-10.php:19`), que rima com a D6.

---

## 7. Título e dek

O título é **"Pronto Não É Pronto"** (D11) [LÍDER], ainda a medir renderizado em 390px, a largura de um celular, antes
de virar final (onda 0); o título em inglês é "Done Is Not Done" (PQ1, respondida em 21/12/2026). Cuidado medido: o "N" maiúsculo vira
"H" na fonte pixel abaixo de 15px (memória `reference_pixelfont_n_maiusculo`), então onde o título sair nessa fonte a
medida confere também isso. O dek fecha com a frase de janela no molde da #7 (*"Esta edição vai até 3 de
setembro."*), por exemplo "Esta edição vai de 4 de setembro a 11 de outubro." [PROPOSTA].

---

## 8. Capa, pôster e brinquedo

**Capa** (o frame da banca e do cartão do post): pela D5 [LÍDER], a primeira imagem não é capa. Arte da capa (PQ10, respondida em 21/12/2026): o líder gera a imagem no Grok a partir de um prompt completo que a equipe escreve, com o crédito "Prompt: Claude · Imagem gerada: Grok Imagine", como no pôster da #7 [LÍDER]. A janela em CSS parada no quadro 1 de 30, que a rev. 0 listava, sai da lista, porque repetiria o brinquedo
da D14 na capa. O prompt completo ainda não foi escrito: a equipe o entrega ao líder.

**Pôster:** a primeira imagem do GlintFx, com a legenda aprovada e o crédito ao GlintFx (PQ6, que altera a D5; PQ7, só o crédito) [LÍDER].

**A primeira imagem, no pôster (PQ6, que altera a D5):** abrir e olhar antes de versionar (L-02 do site: é captura de tela, ainda
que de um contêiner); copiar com `sha256` conferido (o md5 do arquivo do bus é ced46a048a6961b4d0a41c4550fa6094,
640x480); declarar no Expediente que foi desenhada por código de uma biblioteca escrita com agentes de IA (L-09); a
fronteira de licença entre os repositórios segue aberta (`FRONTEIRA-REPO`); pela PQ7 (respondida), a imagem entra só com o
crédito ao GlintFx, sem parecer de licença (L-10).

**Brinquedo (D14) [LÍDER]:** a janela em CSS puro em que um quadrado verde anda 30 quadros e, com um interruptor,
trava no primeiro, com uma **legenda que explica que o travamento é de propósito**, para o leitor não escrever ao
suporte dizendo que está quebrado (texto livre do líder na §16). Sem JavaScript. O quadrado verde é a mesma peça que
se move na cena da primeira imagem e prova os 30 quadros (mensagem de 11/10 00:29 do bus) [FONTE]; não é o quadrado do
jogo. Ele mora na Galeria, logo depois da janela que parava (PQ2), e quem pede menos movimento ao aparelho vê os 30 quadros lado a lado, parados (PQ3) [LÍDER].

---

## 9. Seção 16: a entrevista com o Bento (bloqueada)

- **Estado [LÍDER]:** o Bento "Requiem" Chevalier (14, tanque, Ordem Recursiva, Asmódico) é o entrevistado, e a
  entrevista espera o perfil de personalidade que a sessão do jogo está fazendo ("Espera o perfil"). Nenhuma pergunta
  foi escrita.
- **O que o bus diz** (21/12 20:05, já arquivada em `archive/20261221-2005-gusworld-perfis-big-five-combinado.md`,
  commit 391d261, 20:52): o primeiro perfil é o do Cauã, como piloto; os outros vêm depois, em lotes, sem data; o site
  é avisado quando o do Cauã fechar. Logo, o do Bento vem depois do piloto e sem data. O alcance é o núcleo jogável
  mais os históricos, com os quatro excluídos de fora, sem nomeá-los. A mesma mensagem diz que o perfil é ferramenta
  de escrita de personagem fictício, não avaliação clínica.
- **O Bento no primeiro lote [MAIN]:** o main registra que a sessão do jogo faz o Cauã como piloto e o Bento no
  primeiro lote. A mensagem de 20:05 não nomeia lote nenhum; a confirmação fica na onda 0 (lacuna 10).
- **Quem pergunta:** o Gus, padrão da série na #4 e na #5 [INF]. O gancho do roteiro é "modernidade × tradição,
  Asmódico × C-Arcane", e cada um defende a própria linguagem.
- **Prefixo do entrevistado** (PQ11, respondida em 21/12/2026: "bento@"): `bento@glyfesse:~/entrevista$`, a opção (a) da PQ11, com o precedente `jaci@` (primeiro nome).
- **Método (ROTEIRO):** dois agentes de persona, turno a turno; o entrevistado nunca vê os `//` (o arquivo sem
  pensamentos sai de `grep -v '^//'`, e `grep -c '^//'` nele tem de dar 0); cada linha fica de pé sem o seu `//`; sem
  romance nem fan-service; GATE-SPOILER obrigatório (revelar personagem não é revelar arco).
- **O perfil na revista:** nunca aparece como número, fator, faceta ou rótulo (L-08); serve só a quem escreve.
- **Pessoa real por trás do personagem:** nunca nomeada (texto, alt, nome de arquivo, commit).
- **Conferir na onda 0:** que o Bento está no alcance dos perfis, não entre os quatro excluídos que a mensagem cita sem
  nomear (lacuna 10).

| Tarefa | Quem | Depende de |
|---|---|---|
| Avisar quando o perfil do Bento fechar | sessão do jogo, pelo bus | o piloto do Cauã e os lotes |
| Perguntas do Gus | agente de persona do Gus; rascunho ao líder | o perfil e a D4 |
| Respostas do Bento | agente de persona do Bento, sem os `//` | perguntas aprovadas |
| GATE-SPOILER, GATE-CONTEUDO e tradução EN | líder; agente de tradução | respostas |

---

## 10. O que a janela oferece

### 10.1 ENTRA

| Data (GMT-3) | Prova | Item | Vai para |
|---|---|---|---|
| 03/09 18:13 | issue 8, 5532222940 [FONTE fora da tabela verificada] | A bateria pirata do tema (antes da janela) | 10 (D6) |
| 05/09 06:58 | tag v0.2.0.0 (cd8afd7) | A primeira das 19 versões do GlintFx na janela, "por decisao do lider" | 12 (D10) |
| 05/09 12:02 a 16:55 | issue 11; 81a8ef1, bb350ec, 7df5998, 42531a9 | O achado do Gus Dragon | 4 |
| 06/09 01:42 a 07:51 | issue 8, 5556962677 e 5558727124; b8f3b8c6 a 2be78939 | A janela que ninguém abria de fora | 17 |
| 06/09 09:38 e 09:47 | issue 8, 5559266256; b8eb85c | O medidor de risco do Gus Dragon, aprovado e alterado | 9 (D7) |
| 06/09 15:55 a 10/10 17:34 | d4796048, dd763772, v0.6.1.0; issue 8, 6102124887 | A janela que parava no primeiro quadro | 6 |
| 06/10 06:34 | issue 8, 6013456869; e01282a | "O desenho na tela ficou pronto" | 6 |
| 06/10 23:01 e 08/10 02:53 | 5aea8671; issue 8, 6053343238 | A janela do Windows que não aparecia | 6 |
| 14/09 19:15 | issue 86852, pela API; 5671550628 | O pedido de 15/08 fechado por robô de inatividade | 9 (D9) |
| 11/10 00:29 | `archive/20261011-0029-...`; fb73218 | A primeira imagem | 18 (texto); a imagem vai ao pôster (PQ6) |
| 11/10 15:23 | issue 11, comentário de 18:23:52Z; 07d3667 | A regra reescrita | 4 (D1) |

### 10.2 DISPONÍVEL e não usado (guardar; nada declarado morto, L-18)

| Data | Item | Por que fica de fora |
|---|---|---|
| 05/09 02:02 | O líder fecha oito decisões de jogo (issue 8, 5549517943) | Spoiler de mecânica e fora do tema; o detalhe não se repete aqui |
| 05/09 | Três fechamentos de canon do jogo (c2a8ade, 9f49b13, c2bc865) | Superfície de spoiler alta |
| 12/09 | A locomoção na diagonal, "move-se em oito, desenha-se em quatro", e a colisão que é do framework (`inbox/glintfx/archive/20260912-1648-...`; 32e5daa, e6c81a5) | Pode rimar com o aviso de junho do Gus Dragon sobre a diagonal; só entra se a ligação for provada, com crédito; sem prova, nada se insinua |
| 12/09 | Decisões de enigmas e de progressão (6115e27, 3a37c07) | Spoiler |
| 19/09 | As discussions #12 e #13, sem comentário | Privacidade de menor; não é achado dele. Recomendo nunca usar |
| 30/09 | GlintFx v0.5.2.0, "Fechei uma etapa" (c5e8a70; issue 8, 5904717111) | Fora do tema; uma linha da Programação, se o líder quiser |
| 01/10 | O UI Kit entra no canon do jogo (5b359d8) | É a estética do jogo, nunca a da revista |
| 04/09 a 07/10 | O operacional do site (a #5 no ar, o logo na capa da #5, a #6 aberta, a pesquisa de stack) | Eixo operacional (§2) |
| 04/09 | A decisão do líder sobre o spoiler que já existe nos repositórios (`REMED-SPOILER-REPO`) | Nunca se narra: apontaria onde está o spoiler |

### 10.3 Posterior (não entra)

O que vier depois do corte da D1; a reabertura de 13/10; a sessão do livro (20/11) e qualquer coisa do livro, que fora
da frase pública não vai ao site; os perfis de personalidade (dezembro), que são produção da #8, não fato da janela.

### 10.4 Itens do `TODO.md` que esta edição toca (pergunta, não declaração: L-18)

- `ED8-PAUTA`: esta pauta.
- `D-GO-LIVE`: o deploy é manual, do líder, com autorização na ocasião.
- `UPTIME-DIRS`: o uptime no publish precisa das duas pastas.
- `FRONTEIRA-REPO`: a licença da primeira imagem. Pela PQ7 (respondida), a imagem sai só com o crédito ao GlintFx, sem parecer de licença; a fronteira segue aberta para o resto.
- `REMED-SPOILER-REPO`: só para não narrar (10.2).
- `TODO-LINHAS-CITADAS`: esta pauta cita por ID.
- Sugestão ao main: uma reserva para a versão do jogo que compila abrir a #9 (o ID é do main).

---

## 11. Riscos de produção

1. **Spoiler:** bateria, medidor, decisões de jogo, canon e enigmas passam pelo GATE-SPOILER peça a peça; nos arquivos
   versionados, só o nome da mecânica; nada de spoiler em mensagem de commit (L-09).
2. **Gus Dragon:** crédito seco nos dois papéis; o aviso da L-15 antes de a revista tocar a mudança no medidor; nunca
   o login dele nem o nome de batismo (L-01); nenhuma palavra dele em arquivo versionado antes do GATE.
3. **A origem do número:** a única prova de que não foi escolha do líder é mensagem de commit escrita por agente
   (bb350ec), e o `lore-bible.md` no estado de 22/08 (7df5998) diz que aquela revisão foi feita em sessão com o líder
   em 15/05 e já trazia o número. A D3 decidiu: a revista diz só o que o registro mostra. A linha 21 da tabela
   verificada conclui "não foi decisão do líder", e essa conclusão **não** se publica; valem os fatos de commit e as
   ressalvas da mesma tabela.
4. **Contagens que não fecham:** 16 regras no total; "treze" sem verbatim numa frase da sessão do jogo (16 menos três
   revogadas); "catorze regras" no comentário de 06/09; e a bb350ec diz "seis dos dezesseis já falharam" mas lista
   quatro mais três. O "37%" (6 de 16) herda a dúvida. E o GlintFx fala em "três arquivos", mas a prova mostra três
   linhas em dois documentos de desenho, além da própria regra. Nenhuma contagem se imprime sem reconciliar na E2.
5. **Datas:** UTC na API e GMT-3 nos textos; o "há oito dias"; a linha retroativa de `decisoes-do-lider.md`; o
   congelamento tem duas datas de início (a ordem entra em 06/09; o commit do conserto mede de 13/09), e a peça diz as
   duas ou só a que provar.
6. **Conserto até quando:** a reabertura de 13/10 está fora da janela; a #8 não afirma conserto definitivo.
7. **Terceiro (issue 86852):** tom seco e só fatos da API. Um humano pôs o rótulo "bug" em 17/08 (o login dele não se
   registra), então "ninguém leu" é falso; o certo é "nenhum comentário humano".
8. **A primeira imagem:** inspeção, `sha256`, crédito e declaração de IA (§8); sem parecer de licença (PQ7: só o crédito).
9. **Perfil de personalidade:** nunca vira dado publicado (L-08).
10. **Seção 16 sem data:** a edição pode esperar sem fim. A D4 decidiu: o resto se produz agora, e segurar ou não se
    decide no GATE-GO, sem prazo inventado.
11. **Linha velha do ledger:** a última linha do `HISTORICO_GUS_ECOSSISTEMA.md` (21/12) diz que a #8 espera a
    entrevista do Cauã; o líder fixou o Bento (o Cauã saiu na #4). Corrigir antes de qualquer agente ler o ledger como
    fonte.
12. **Monolito (L-17):** esta pauta é mapa e decisão; os briefs vão para `BRIEFS-EDICAO-8.md`, e cada decisão se
    registra uma vez só.
13. **390px:** título, manchetes e terminal (o conserto de quebra de linha vale da #7 em diante).
14. **Publicação:** `data` '2026-09-04'; a #9 em rascunho no mesmo commit; suíte antes do push; deploy só com
    autorização do líder (§1.5 do PIPELINE).
15. **Livro:** nada além da frase pública; não há material dele na janela.
16. **A tabela verificada parou em 10/10:** o título dela, as marcas "fora da janela", as contagens (19 versões, 118 e
    1.650 commits) e a conferência "o Gus Dragon não comentou no recorte" valem para 04/09 a 10/10. De 11/10 00:00 a
    15:23, tudo se confere de novo na onda 0 antes de virar fato de peça. O inventário `ed8-material.md`, na mesma
    pasta, não é fonte: traz contagens erradas e a hora errada da primeira imagem.
17. **CDN:** o CDN da Hostinger recomprime as imagens servidas (`CDN-TIRA-C2PA`; medida em
    `resources/arquivo_pessoal_petrus/edicao-8/cdn-c2pa.md`). O `sha256` da primeira imagem se confere entre a cópia do
    repositório e o PNG do bus, nunca contra o que a produção serve.

---

## 12. Decisões

### 12.1 Já tomadas

- [LÍDER] 21/12/2026: abrir a #8; janela de 04/09 a 11/10; tema "Pronto não é pronto"; entrevistado Bento; "Espera o
  perfil" (§16).
- [LÍDER] herdada da #7: a D6, *"Abre a #8 (Recomendado)"*, para o achado de 05/09 (`PAUTA-EDICAO-7.md` §12 e §16).
- [LÍDER] **GATE-PAUTA, rodadas 1 a 4** (21/12/2026, entre 20:53 e 21:17, por AskUserQuestion; o rótulo da opção
  escolhida, verbatim, está na §16):

| # | Pergunta | Escolha do líder | Onde pesa |
|---|---|---|---|
| **D1** | Até que hora do dia 11/10 a #8 vai? | **Até 15:23 (Recomendada)**: entra a resposta da sessão do jogo à issue do Gus Dragon; a versão que compila (17:23) abre a #9 | §2, §3.1 (Reportagem, item 6), §5.3, Nota e Detonado |
| **D2** | Qual é a reportagem de capa? | **Achado do Gus (Recomendada)**: a janela do GlintFx se divide entre a Programação e a Galeria | §3, §4 |
| **D3** | O que a revista afirma sobre a origem do "4 a 8 horas"? | **Só o registro (Recomendada)**: chegou copiado na fundação, em 21/08, e o líder o derrubou em 28/08 pela mesma razão do Gus Dragon; antes disso, nada se afirma | Reportagem, Cemitério, nota do editor |
| **D4** | A #8 espera a entrevista do Bento? | **Produzir o resto (Recomendada)**: segurar ou não se decide no GATE-GO, sem prazo inventado | §9, §13, GATE-GO |
| **D5** | Onde aparece a primeira imagem, uma vez só? | **No "Gus lê o bus" (Recomendada)**, alterada pelo líder na PQ6 (21/12/2026): a imagem vai no pôster central (seção 13) e a seção 18 a cita só em texto | Seção 13 (pôster) e seção 18 (texto); capa fica sem ela (§8) |
| **D6** | A bateria pirata entra? | **Só no mundo do jogo (Recomendada)**: um classificado novo, sem número nem regra, com GATE-SPOILER | Seção 10 |
| **D7** | O medidor de risco do Gus Dragon entra nas Cartas? | **Só se confirmar (Recomendada)**: o pedido original dele, palavra por palavra, e a confirmação de que ele já sabe da mudança; faltando um, vai inteira para a #9 | Seção 9; onda 0 |
| **D8** | Que lápide entra no Cemitério? | **"4 a 8 horas" (Recomendada)**; epitáfio do líder [MAIN] | Seção 7 |
| **D9** | Onde entra o pedido de 15/08 fechado por robô? | **Nota seca na seção 9 (Recomendada)** | Seção 9 |
| **D10** | Como a #8 trata a promessa da #6 e as 19 versões? | **Linha datada (Recomendada)**, nos Próximos Lançamentos | Seção 12 |
| **D11** | Qual é o título? | **"Pronto Não É Pronto" (Recomendada)**; ainda se mede em 390px antes de virar final [MAIN] | §7, capa, card social |
| **D12** | De onde vem a HQ? | **HQ nova da revista (Recomendada)**; o roteiro vai ao líder [MAIN] | Seção 11 |
| **D13** | Qual conta o Editorial paga? | **O roteiro propõe (Recomendada)**: o líder escolhe no GATE-CONTEUDO | Seção 3 |
| **D14** | Qual é o brinquedo? | Texto livre: **opcao 1 com explicacao na legenda para o leitor não mandar mensagem ao suporte dizendo que está quebrado** | §8; PQ2 e PQ3 (§16) |

**Leitura da D14 [MAIN]:** "opcao 1" é a opção (a) da rev. 0: a janela em CSS puro em que um quadrado verde anda 30
quadros e, com um interruptor, trava no primeiro, sem JavaScript, respeitando quem pede menos movimento. O acréscimo
dele é a legenda: ela explica que o travamento é de propósito, para o leitor não tomar a peça por defeito e escrever
ao suporte.

### 12.2 Abertas

Nenhuma pergunta de pauta segue aberta. As perguntas de produção que as decisões abriram (título em inglês, lugar do
brinquedo, capa, pôster, datas da lápide, licença da primeira imagem e as outras) estão em `BRIEFS-EDICAO-8.md` §5 e foram
respondidas pelo líder em 21/12/2026, entre 22:00 e 22:20 (PQ1 a PQ11, verbatim na §16 desta pauta). A PQ12 segue condicional
à O5 e não foi perguntada.

---

## 13. Ondas (no máximo 4 agentes vivos; 1 trabalho pesado por vez)

- **Onda 0 (main, com os agentes que `BRIEFS-EDICAO-8.md` §6 indica):** a cópia durável da tabela verificada está
  feita (`resources/arquivo_pessoal_petrus/edicao-8/`, fora do versionamento); a mensagem dos perfis já foi arquivada
  (391d261); a rodada do GATE-PAUTA fechou (D1 a D14). Falta: pull do bus, leitura primeiro do que é do Gus Dragon e
  recontagem (esperado: 1); estender a tabela verificada até 11/10 15:23; reconciliar as contagens que não fecham; as
  duas conferências da D7; o título medido em 390px; as lacunas vivas; corrigir a linha velha do ledger. A lista com
  passos, ordem e paralelismo está nos briefs (§6 de lá).
- **Onda 1 (planejador):** `BRIEFS-EDICAO-8.md`, rev. 0 escrita em 21/12/2026; cada brief só se despacha depois da
  tarefa de onda 0 que o trava.
- **Onda 2 (textos):** Reportagem (narrative-writer); Programação e a parte técnica da Galeria (technical-writer);
  revisão da #7 para a Errata (revisor-textual, só leitura; aprovada na PQ5); Cemitério, a nota da D9 e a linha
  da D10.
- **Onda 3 (voz do Gus, sempre ao líder):** Editorial, bus, classificado, roteiro da HQ, legenda do brinquedo e Cartas
  (só se a D7 passar); tradução EN de tudo.
- **Onda 4 (arte e montagem):** capa, OG, pôster, brinquedo, receita do conversor, montagem, QA no Firefox (Gecko) em
  390 e 1280.
- **Onda 5 (release, §1.5 do PIPELINE):** GATE-GO, onde a D4 se decide; ficha; a #9 em rascunho no mesmo commit;
  suíte; uptime; deploy do líder; post que o líder posta; aviso ao Gus Dragon (L-15); registro de lançamentos; ledger.
- **Trilho próprio, a Seção 16:** perfil, perguntas, respostas e gates (§9); entra na onda 3 ou na 4 quando chegar.

**Porte estrutural:** o da #7 (19 seções; de 8 a 10 peças novas; uma de tamanho L).

---

## 14. A edição fecha como unidade?

Sim, se cada caso contar uma descoberta: o número (o Gus Dragon), a peça verde que ninguém usava (06/09), a janela que
parava (até 09/10) e a bateria do tema (no mundo). O fecho é o "Gus lê o bus", que cita a primeira imagem, trinta quadros de trinta, no dia em
que a janela fecha (a imagem vai ao pôster, PQ6); a revista não diz se isso é pronto. Se no GATE-GO o líder publicar sem a Entrevista (D4), a edição
fecha sem ela e continua inteira; se as conferências da D7 falharem, as Cartas viram vazio com graça, a peça vai
inteira para a #9, e o Gus Dragon segue no centro pela Reportagem.

---

## 15. Lacunas declaradas

1. O texto original do Gus Dragon para o medidor (o comentário de 06/09 traz a versão reescrita). Ele não comentou nas
   issues 8 e 11 de 04/09 a 10/10, além de abrir a 11; de 11/10 até 15:23, confere-se na onda 0. Trava da D7.
2. Se ele foi avisado da mudança de 06/09 09:47 (L-15). Trava da D7.
3. O estado atual do medidor: o documento de desenho não está na versão atual do jogo.
4. Quem escreveu a frase sobre a bateria pirata que vai entre aspas no comentário de 03/09: se for dele, crédito
   (L-24). Trava o brief do classificado.
5. Se entrou código de jogo entre 04/09 e 11/10 15:23 (Nota e Detonado); a versão que compila às 17:23 torna provável
   que sim [INF].
6. O que a v0.6.1.0 cobria: o ledger de 20/11 fala em janela, laço de quadro, OpenGL 3.3, retângulos e matemática, sem
   entrada nem texto. Só pesa se a linha da D10 disser o que a biblioteca cobre.
7. O comentário de 11/10 13:24 da discussion #7, o catálogo do Gus Dragon: quem escreveu e o quê. Está dentro da
   janela pela D1.
8. Quem disse a frase sobre a duração citada no comentário de 11/10 18:23:52Z da issue 11.
9. A origem do grupo de regras copiado na fundação e a sessão de 15/05 citada no `lore-bible.md`. Pela D3, não
   bloqueia: a revista não afirma a origem.
10. Se o Bento está no alcance dos perfis e em que lote: a mensagem de 20:05 põe no alcance o núcleo jogável mais os
    históricos; o Bento é da party, então é provável que esteja [INF]; o lote não está escrito em lugar nenhum lido.
11. As "7 conferências" da versão que compila: fora da janela pela D1, não se conferem para a #8.
12. A recontagem do bus é do clone local, sem pull.

---

## 16. Decisões do líder já tomadas (verbatim)

Registro: `TODO.md`, item `ED8-PAUTA` (commit cfb1e93, 21/12/2026; atualizado na rev. 1).

- **Abrir a edição:** *"vamos para a próxima edição"*.
- **Janela:** 04/09 a 11/10/2026, escolhida pelo líder no AskUserQuestion e esticada de 10/10 para 11/10 por causa da
  primeira imagem do GlintFx (11/10 00:29).
- **Tema:** "Pronto não é pronto", escolhido pelo líder no AskUserQuestion.
- **Entrevistado:** Bento "Requiem" Chevalier, escolhido pelo líder (o Cauã, oferecido por engano, saiu na #4).
- **Seção 16:** *"Espera o perfil"*. O trabalho do jogo, como o main o registra: o Cauã como piloto e o Bento no
  primeiro lote [MAIN] (a mensagem do bus de 20:05 não nomeia lote; §9).
- **Herdada da #7:** a D6, *"Abre a #8 (Recomendado)"* (`PAUTA-EDICAO-7.md` §16).
- **GATE-PAUTA, rodadas 1 a 4** (21/12/2026, entre 20:53 e 21:17, por AskUserQuestion; rótulo da opção escolhida,
  verbatim, como o main o registrou):
  - **D1:** **Até 15:23 (Recomendada)**
  - **D2:** **Achado do Gus (Recomendada)**
  - **D3:** **Só o registro (Recomendada)**
  - **D4:** **Produzir o resto (Recomendada)**
  - **D5:** **No "Gus lê o bus" (Recomendada)**; **alterada pelo líder na PQ6, 21/12/2026**: a primeira imagem vai no pôster central (seção 13), e o "Gus lê o bus" (seção 18) a cita só em texto, sem a imagem
  - **D6:** **Só no mundo do jogo (Recomendada)**
  - **D7:** **Só se confirmar (Recomendada)**
  - **D8:** **"4 a 8 horas" (Recomendada)**. Nota do main [MAIN]: o epitáfio é do líder; nenhum agente o escreve.
  - **D9:** **Nota seca na seção 9 (Recomendada)**
  - **D10:** **Linha datada (Recomendada)**
  - **D11:** **"Pronto Não É Pronto" (Recomendada)**. Nota do main [MAIN]: ainda se mede em 390px antes de virar final.
  - **D12:** **HQ nova da revista (Recomendada)**. Nota do main [MAIN]: o roteiro vai ao líder.
  - **D13:** **O roteiro propõe (Recomendada)**
  - **D14:** texto livre do líder, verbatim: **opcao 1 com explicacao na legenda para o leitor não mandar mensagem ao
    suporte dizendo que está quebrado**. Leitura do main [MAIN], que adoto: a opção 1 é a janela em CSS puro em que um
    quadrado verde anda 30 quadros e, com um interruptor, trava no primeiro; a legenda explica que o travamento é de
    propósito.
- **L-07:** as palavras das perguntas e das opções são redação do main; o líder escolheu as opções.
- **Perguntas de produção (BRIEFS §5), respondidas pelo líder por AskUserQuestion em 21/12/2026, entre 22:00 e 22:20 (verbatim, o rótulo da opção escolhida):**
  - **PQ1** (título em inglês): "Done Is Not Done" (Recomendada)
  - **PQ2** (onde mora o brinquedo): Na Galeria (Recomendada)
  - **PQ3** (o que vê quem pediu menos movimento): Os 30 quadros lado a lado (Recomendada)
  - **PQ4** (datas da lápide do "4 a 8 horas"): Sem nascimento, morte 05/09 (Recomendada)
  - **PQ5** (revisão da #7 na Errata): Sim, revisar a #7 (Recomendada)
  - **PQ6** (pôster; texto livre, verbatim): "no gus lê o bus é apenas uma referência textual. A imagem vai no poster central". Efeito: **altera a D5**; ver a nota na D5 acima.
  - **PQ7** (licença e crédito da primeira imagem): Só o crédito
  - **PQ8** (o silêncio do bus conta os dias?): Sem contar; Bento removível (Recomendada)
  - **PQ9** (o Editorial fala do Bento?): Sem contar; Bento removível (Recomendada), resposta conjunta com a PQ8
  - **PQ10** (capa; texto livre, verbatim): "me de um prompt completo que gero no grok"
  - **PQ11** (prefixo do Bento): bento@
  - **PQ12**: não perguntada. Só se aplica se a O5 achar que o Gus Dragon não foi avisado da mudança no medidor; nesse caso, é perguntada depois da O5.

**Atualização do main, 21/12/2026 ~22:15:**
- **Onda 0, O5 (D7):** as duas conferências FALHARAM. O pedido original do Gus Dragon não foi achado, e não há aviso a ele sobre as mudanças posteriores à aprovação. Pela D7, o medidor de risco vai inteiro para a #9.
- **PQ12**, resposta do líder, verbatim: "A sessão do jogo (Recomendada)". O pedido foi feito à sessão GusWorld por mensagem direta.
- **Lacuna 10:** a sessão GusWorld confirmou por mensagem direta que o Bento entra no primeiro lote, junto com o piloto do Cauã.
- **Capa (PQ10):** a arte foi entregue pelo líder, gerada no Grok com o prompt principal. O original fica em `resources/arquivo_pessoal_petrus/` (gitignored), tem 1408x1408 e traz a assinatura C2PA nos metadados.

**Ordem do líder, 21/12/2026 22:11, verbatim:** *"personalidade de bento sendo produzida, nao publique sem a entrevista baseada nela"*. Efeito: a D4 fica resolvida para o GATE-GO. **A #8 NÃO publica sem a Entrevista do Bento feita a partir do perfil Big Five dele.** A seção 16 vazia com graça e a entrevista alternativa estão descartadas. O resto da edição segue em produção.

- **Errata, M1 (PQ5), decisão do líder em 21/12/2026 ~22:40:** *"Corrigir e pôr na Errata (Recomendada)"*. Na #7, sec-07 (pt e en), sai a palavra "suporte" da citação, porque a fonte diz "por o Windows por ultimo". A Errata da #8 registra isso numa linha seca. O alerta do número 1.361 foi conferido pelo main e não é erro, porque o `main` do legado tem 1361 commits.

## 17. Fila do líder (aberta em 21/12/2026 23:16, quando o líder foi dormir)

Cada item vem com a recomendação do main. Nada aqui bloqueia o resto da produção.

| # | Item | Arquivo | Recomendação |
|---|---|---|---|
| F1 | Aprovar a redação das 4 linhas do Gus na Programação (pt e en), que seguem a fórmula das #4 a #7, e o texto da desculpa do root | `docs/content/edicao-8-programacao.md`, pt nas linhas 18 a 29 e 54, en nas linhas 67 a 78 e 103 | Aprovar como está |
| F2 | Tradução EN da Programação, feita por agente | mesmo arquivo | Aprovar depois da revisão |
| F3 | Perguntas do Gus ao Bento, v1: 18 perguntas. São 6 escolhas: (1) refrões novos x as frases da #7; (2) a pausa da P6, com motivo; (3) o tema nas P13, P14 e P18; (4) a citação da Jaci (#5) na P9; (5) o "hã?" na P4; (6) o Bento dentro do círculo do Gus | `docs/content/edicao-8-entrevista-bento-perguntas.md` | (1) manter os novos; (2) manter; (3) manter; (4) manter; (5) na P4; (6) sim. As respostas do Bento só são escritas depois dessa aprovação |
| F4 | Epitáfio da pedra do "4 a 8 horas", que é do líder. As 3 propostas: (1) "Aqui jaz um número. / Saiu dos documentos. Segue no registro."; (2) "Aqui jazem 4 a 8 horas. / O tempo delas acabou."; (3) "Aqui jaz um número. / De onde veio, esta pedra não diz." | `docs/content/edicao-8-cemiterio.md` (marcador EPITAFIO-DO-LIDER-PENDENTE) | A proposta 1, ou o senhor dita outro |
| F5 | Cemitério, decisões pequenas: (a) a ponte "Como a pedra do 'Windows por último', na #7, esta não tem data de nascimento."; (b) a linha "O que houve antes de 21 de agosto, esta pedra não afirma."; (c) o prompt igual ao da #7 | mesmo arquivo | (a) manter; (b) manter; (c) manter |
| F6 | Ratificar a precisão "saiu de seis documentos" no Cemitério e na Reportagem, no lugar de "saiu dos documentos" (a forma da PQ4). Um relatório de processo do jogo ainda cita o número, então "dos documentos" afirmaria mais do que o registro mostra | `edicao-8-cemiterio.md`, `edicao-8-reportagem.md` | Ratificar |
| F7 | Linha das datas da pedra: manter "No registro desde 21/ago/2026" (PQ4) ou trocar por "Registrado em 21/ago/2026", que não sugere nada sobre o que veio antes | `edicao-8-cemiterio.md` | Manter a forma da PQ4, que é decisão do senhor. A troca só se ele preferir |
| F8 | "O Gus lê o bus": aprovar as falas e os pensamentos novos do Gus (pt nas linhas 13, 14, 46 e 47; en nas linhas 55, 56, 88 e 89). Três escolhas: (1) o aviso "Fecha a caixa e guarda a imagem para o pôster central."; (2) a frase dos 30 sem o fim "e não só o primeiro"; (3) o último pensamento | `docs/content/edicao-8-gus-le-o-bus.md` | (1) manter; (2) manter sem o fim, porque o congelamento é assunto da Galeria; (3) manter o do texto |
| F9 | Classificado novo (seção 10): anúncio anônimo de baterias de cartas "mais baratas que as da loja. Vêm cheias. Pelo menos foi o que me disseram quando comprei." Três escolhas: (1) o texto, ou a versão da etiqueta, ou a versão sem falar da carga; (2) o ID só com letras, `cbfdaeeb`; (3) não dizer "pirata". A lacuna 4 foi conferida: a regra é da conta do líder, não do Gus Dragon | `docs/content/edicao-8-copies-curtas.md` | (1) como está; (2) ID só com letras; (3) não dizer "pirata" |
| F10 | O commit 835fb9f, já enviado ao repositório público, tinha numa nota interna do classificado a lista do que o anúncio não pode dizer. O 6623234 tirou a lista, mas ela segue no histórico. A lista só nomeia o sistema, que a T12 permite, e não conta nenhuma regra | `docs/content/edicao-8-copies-curtas.md` | Não reescrever o histórico. Se o senhor preferir reescrever, isso é com o senhor (L-28) |
| F11 | Roteiro da HQ (seção 11), antes da arte. Três quadros sem personagem, com a tela de um instalador: "instalando...", a barra enche, "pronto", e começa outra etapa com a barra vazia. Quatro escolhas: (1) a versão A (com barras), a C ("recalculando...", a barra volta à metade) ou a B (sem barras); (2) cada quadro abre com "resultado: tudo certo", a última linha da HQ da #7; (3) as legendas "instalando.", "pronto.", "pronto."; (4) nenhum personagem | `docs/content/edicao-8-hq-roteiro.md` | (1) A, mas, se a barra cheia seguida da vazia lembrar a bateria do classificado, a B; (2) sim; (3) como estão; (4) nenhum |
| F12 | Legenda do brinquedo da Galeria (D14). O texto recomendado começa com "Parou? É de propósito. A página não está quebrada: ninguém precisa avisar a redação." e diz que o quadrado para na primeira imagem, como a janela do GlintFX ficava no Linux até o conserto de 9 de outubro. Diz "a redação" e não "o suporte" porque o link do rodapé se chama "Fale com a redação". Escolhas: uma legenda só, começar pelo quadrado andando, ou duas legendas, uma para cada modo | `docs/content/edicao-8-copies-curtas.md`, bloco "Brinquedo, legenda" | Uma legenda só |

## Decisão do CTO sobre o método do M0 (para ratificação do líder)

**Registro de 22/12/2026, 00:18 (GMT-3), pelo Caetano (CTO), com o líder dormindo, pela ordem dele de levar dúvida técnica ao C-level do domínio.** Nada aqui está ratificado; o líder pode trocar qualquer ponto.

**O problema, em linguagem simples.** O M0 tira duas vezes a "foto" da página inteira de cada edição já publicada (#5, #6 e #7, em português e inglês, na largura do celular, 390, e na do computador, 1280: 12 combinações) e confere se as duas fotos são idênticas pela impressão digital do arquivo (o hash). Se a mesma página, sem mudança nenhuma, sai com fotos diferentes, a comparação do M7 (antes e depois do CSS novo da #8) não prova nada. Até aqui as fotos não se repetiam.

**O que eu medi (2 rodadas das 12, uma de cada vez, Firefox isolado, sem tocar no Firefox nem na placa de vídeo do líder).** Perfil com JavaScript desligado e com a preferência de "menos movimento" ligada. Resultado: **5 de 12 pares iguais** (#6 pt 390, #6 en 390, #7 pt 390, #7 en 390, #7 en 1280). Os 7 diferentes, com o número de pixels diferentes e onde começa a diferença:

| Combinação | Pixels diferentes | Onde |
|---|---|---|
| #5 pt 390 | 507.918 | a partir de y=2336 |
| #5 en 390 | 39 | perto de y=24166 |
| #5 pt 1280 | menos de 1 | faixa de 4x69 em x=851, y=19011 |
| #5 en 1280 | 1.931.180 | a partir de y=455 |
| #6 pt 1280 | 1.635.010 | a partir de y=390 |
| #6 en 1280 | 2.636 | espalhado |
| #7 pt 1280 | 2.543.360 | a partir de y=361 |

**O que eu vi nos recortes das fotos (fato) e o que concluo deles (inferência, marcada [INF]).**

1. **A mesma frase quebra a linha em lugares diferentes.** Fato: as letras são idênticas nas duas fotos, mas a linha termina em outro ponto. Visto no subtítulo da capa da #7 pt 1280 e da #5 en 1280 (regra `.dek`, `max-width:52ch`, `edicao.css:159`) e no recuo das linhas dos pensamentos `//` da #5 pt 390 (`padding-left:3ch; text-indent:-3ch`, `edicao.css:326`). As duas regras medem em "ch", a largura de um algarismo da fonte. Fato também: pelo código do próprio Firefox 162, o `--screenshot` espera o evento de carga da página e fotografa logo em seguida, sem esperar a página assentar. **[INF]** A causa provável: o Firefox calcula o "ch" com a fonte reserva do sistema enquanto a fonte da revista ainda está chegando, e às vezes a foto sai antes do recálculo. **[INF]** Se for isso, não é defeito do site, porque o leitor de verdade vê o recálculo uma fração de segundo depois; é defeito só da foto.
2. **Uma barra fina perto das caixas de código.** Fato: na #5 en 390 a diferença é um traço vertical na borda direita de uma caixa de código e um traço horizontal embaixo da caixa seguinte. **[INF]** A evidência aponta para a barra de rolagem que essas caixas ganham (`pre` com `overflow-x:auto`, `edicao.css:547`), que surge e vai apagando sozinha, e a foto pega a barra em momentos diferentes.

**Cobertura, combinação por combinação:** a quebra de linha foi vista na #7 pt 1280, na #5 en 1280 e na #5 pt 390; a barra fina, na #5 en 390 e na #5 pt 1280. A #6 pt 1280 só tem a posição da diferença, que começa onde fica o subtítulo, sem recorte aberto. **A causa da #6 en 1280 (2.636 pixels, espalhados) é desconhecida**: não foi olhada, e as fotos da segunda rodada já foram apagadas.

**A faixa misteriosa da #5 (4x69 em x=851, y=19011):** fato, ela fica no papel claro, ao lado de uma caixa de código, e a diferença máxima é de 1 nível de cor em 255. Isso descarta o cursor piscando (`.crt-cur`), que fica na tela escura do terminal. **[INF]** A evidência aponta para a mesma barra de rolagem do item 2. Não proponho investigação nova antes do M0: se a quarta linha do perfil abaixo não a estabilizar, o M0 mostra.

**O que JavaScript desligado e menos movimento resolveram:** a digitação do terminal e os ramos de código que mudam com o movimento reduzido saem da foto. Não resolveram as diferenças acima, que não dependem de JavaScript. As duas rodadas usaram o mesmo perfil, que ficou com 49 MB de memória guardada (cache) depois da primeira foto: uma variável que não controlei.

**Decisão: o método do M0 e do M7.** O mesmo comando de sempre (Firefox isolado, `--screenshot`, altura 32000, um por vez na fila `pesado`), com o perfil cujo `user.js` tem estas 4 linhas, e só elas:

```
user_pref("javascript.enabled", false);
user_pref("ui.prefersReducedMotion", 1);
user_pref("browser.display.use_document_fonts", 0);
user_pref("layout.testing.overlay-scrollbars.always-visible", true);
```

E **um perfil novo para cada foto**, copiado de uma pasta modelo que só tem esse `user.js`, para nenhuma foto herdar a memória guardada da anterior.

A terceira linha faz o Firefox usar só fontes do sistema, que já estão na máquina, para a medida "ch" não mudar no meio do caminho. A quarta deixa a barra de rolagem sempre visível. Os dois nomes existem no Firefox 162 instalado, conferidos no binário. **[INF]** O efeito de cada uma é inferência minha pelo nome; ainda não foi medido aqui, porque as 2 rodadas permitidas já tinham sido usadas no diagnóstico. **O método está decidido, mas não validado: o M0 é o primeiro teste dele.**

**O que se perde (o custo da escolha).** A foto do hash não mostra as fontes reais da revista, nem os estados que só existem com JavaScript (o brinquedo com botões, a digitação). Continua pegando o que o M7 precisa pegar: qualquer mudança de CSS que mexa em tamanho, espaço, cor, quebra de linha ou posição nas edições publicadas. As fontes reais e os estados com JavaScript ficam com o M9, que olha a página inteira com JavaScript ligado e com a fonte de verdade, recorte por recorte.

**Critério de aceite.**
- **M0:** 3 rodadas seguidas das 12 combinações com esse perfil, as três com hash igual em todas as 12 (36 fotos, 12 hashes). Duas rodadas não bastam: na primeira tentativa, sem `user.js`, a #6 e a #7 ficaram estáveis em 4 rodadas, e mesmo assim a página muda sozinha, como as rodadas seguintes mostraram com outro perfil. Algumas rodadas iguais num método não garantem nada; o aceite fica em 3 rodadas seguidas, todas com o mesmo método. A referência é a primeira rodada.
- **M7:** 1 rodada com o mesmo perfil e o mesmo comando, depois do CSS da #8; os 12 hashes iguais aos da referência do M0. Hash diferente: recortar a região e olhar antes de reprovar (a exceção do cupom, cujo voto muda a página, continua valendo, como na #7).
- **Se o M0 falhar com esse perfil:** não tentar outra preferência por conta própria. O plano B é tirar a foto pelo controle remoto que já vem dentro do Firefox (Marionette), esperando a página assentar e repetindo a foto até duas seguidas saírem iguais. O servidor desse controle já vem no Firefox, mas não existe na máquina nenhum programa que fale com ele (conferi: não há `geckodriver`, `selenium` nem `marionette_driver`). Então seria preciso escrever um programa pequeno ou instalar um, e instalar passa pelo líder (L-22 do site). É uma ferramenta nova e passa por despacho próprio.

**As 5 fotos guardadas** em `/var/tmp/qa-ed8m0/out/ref/` são do perfil sem as duas linhas novas. Servem de prova deste diagnóstico, **não** de referência para o M7. O M0 refaz a referência com o perfil final.

### Adendo do CTO: o critério da #5 (registro de 22/12/2026, 00:38, GMT-3, para ratificação do líder)

**O que o M0 mostrou com o perfil de 4 linhas (relato do main):** 3 rodadas, 8 de 12 combinações iguais nas três, todas as da #6 e da #7. As 4 da #5 oscilam, sempre na borda das caixas de código.

**O que eu medi numa rodada extra só da #5** (4 fotos, mesmo perfil, um perfil novo por foto), comparando com a referência da rodada 1 do M0:
- en 390: igual. pt 1280: diferença máxima de 1 nível em 255. pt 390: 39 em 255. en 1280: **102 em 255**.
- Todas as regiões diferentes são faixas de **4 pixels de espessura**: verticais, na borda direita de uma caixa de código, ou horizontais, na borda de baixo. Por exemplo, na en 1280: 4x92 em x=802, y=20859; 655x4 em y=21767; 559x4 em y=9874.
- Abri o recorte da faixa vertical da en 1280 e olhei: é a barra de rolagem da caixa de código (a do "CAVEAT"), mais clara numa foto e mais apagada na outra. **Fato visto, não inferência:** a barra ainda está apagando na hora da foto. A quarta linha do perfil não segurou esse apagamento.

**Por que não uma tolerância de cor fixa:** o QA mediu no máximo 20 em 255; a minha rodada deu 102 em 255 na mesma página. Um número fixo de tolerância não se sustentou nem entre duas medições, e qualquer número largo o bastante para a barra também esconderia mudança real de cor na página inteira.

**Decisão: o critério do M7 para a #5.**
- **#6 e #7 (8 combinações):** hash igual ao da referência, sem exceção.
- **#5 (4 combinações):** hash igual passa. Se o hash diferir, a combinação só passa se as três condições valerem juntas:
  1. o mapa das diferenças (`magick <ref> <nova> -compose difference -composite -colorspace gray -threshold 0 -define connected-components:verbose=true -define connected-components:area-threshold=0 -connected-components 8 null:`) só tem, além do fundo, regiões com **4 pixels ou menos de espessura** (largura ou altura da caixa da região até 4);
  2. cada região fica **encostada na borda direita ou na borda de baixo de uma caixa de código**, conferido abrindo e olhando o recorte de cada uma;
  3. nenhuma outra diferença na página.
  Qualquer região mais grossa, fora da borda de uma caixa de código, ou um texto que se mexeu, reprova.
- **O que esse critério não pega (custo declarado):** uma mudança de CSS que mexa só numa faixa de 4 pixels na borda das caixas de código da #5, como a cor ou a largura da barra de rolagem. Qualquer mudança que mexa no tamanho, no lugar ou no texto da caixa aparece fora da faixa e reprova.
- **Não é uma ferramenta nova:** é um comando do ImageMagick, que já está na máquina, mais o olho, como a exceção do cupom.

**O conserto de verdade fica para o M0 da #9** (lá a referência é refeita de qualquer jeito): trocar a quarta linha do perfil por `user_pref("widget.gtk.overlay-scrollbars.enabled", false);`, que usa a barra de rolagem clássica, sem o apagamento. O nome existe no Firefox 162, conferido no binário. **[INF]** Não está medido: ele muda o desenho das caixas que rolam e por isso exigiria refazer e validar as 12 referências agora, antes do M7, sem orçamento de rodada para isso. Se o M0 da #9 der 12 de 12 em 3 rodadas com ele, a exceção da #5 deixa de existir.

**A causa da diferença na #6 en 1280 da primeira tentativa** segue sem confirmação, mas a #6 en 1280 saiu igual nas 3 rodadas do M0, então ela não bloqueia nada.

### Decisões do líder, 22/12/2026 08:54 (AskUserQuestion)
- F3: "Aprovar as 6 (Recomendada)". As 18 perguntas ao Bento seguem para o agente de persona com as seis escolhas recomendadas.
- F4: "Saiu, segue no registro (Recomendada)". O epitáfio em pt é "Aqui jaz um número. / Saiu dos documentos. Segue no registro." A tradução para o inglês, "Here lies a number. / It left the documents. It stays on the record.", é de agente e vai ao líder junto com a F2.
- F1, F6, F7: "Aprovar as três (Recomendada)".
- F10: "Não reescrever (Recomendada)".

### Decisões do líder, 22/12/2026 (segundo bloco, AskUserQuestion)
- F11: "A, com barras (Recomendada)".
- F8: "Aprovar como está (Recomendada)".
- F9 e F12: "Aprovar os dois (Recomendada)".
- F2 e F5: "Aprovar (Recomendada)". Com isso, a tradução para o inglês da Programação e o epitáfio em inglês ficam aprovados.
- A fila §17 está vazia; só resta a F3 em execução (a entrevista do Bento).

### Decisões do líder, 22/12/2026 (terceiro bloco, textos curtos)
- Nota do editor: "A, a da Errata (Recomendada)".
- Pensamentos do Gus na Nota, no Detonado, nas Cartas e na Errata: "Aprovar os quatro (Recomendada)".
- Linha da capa no Expediente: "Linha seca (Recomendada)".
- Os sete pontos menores (código "nenhum, no tempo desta edição"; rótulo "Interruptor: mostrar só a primeira imagem"; título do pôster "Depois do conserto / o que a janela mostrou"; crédito com vírgulas; "19"; Errata seca; dek): "Aprovar os sete (Recomendada)".

### Decisões do líder, 22/12/2026 ~09:35 (quarto bloco)
- Reportagem, citação da regra reescrita: "Manter como está (Recomendada)".
- Linha da entrevista no Expediente: "Assim (Recomendada)". A tradução para o inglês é de agente.
- Consentimento do responsável para o crédito do Gus Dragon: "Registrar (Recomendada)". O registro fica no arquivo privado da edição.
- Leitura do C2PA da capa: "Pode ler (Recomendada)". O exiftool mostrou, no manifesto do original, a ação c2pa.created, o agente "Grok Imagine" e o tipo de origem trainedAlgorithmicMedia. Isso confere com a linha da capa no Expediente.

### Decisões do líder, 22/12/2026 ~09:50 (entrevista do Bento)
- Respostas 1 a 6, 7 a 12 e 13 a 18: "Aprovar as 6 (Recomendada)", nos três blocos.
- Fatos novos do Bento: "Revista + propor ao jogo (Recomendada)". Os fatos saem na revista, vão à sessão do jogo como sugestão de canon e o tamanho fica como está.
- Conferência do main: a resposta 18 lê o "deixa pra lá" da pergunta 17 como uma recusa do próprio Gus. Isso casa com o pensamento escondido do Gus na 17, que o agente não viu. A resposta fica.

### Decisões do líder, 22/12/2026 ~10:10 (rodapé, C-15 e spoiler da entrevista)
- Rodapé de IA: "Aprovar (Recomendada)". A proposta está em PRIV/rodape-proposta.md e entra no ar junto com a #8.
- C-15 na Reportagem: "Manter o C-15 (Recomendada)".
- O nome Asmódico na entrevista: "Liberar o nome (Recomendada)".
- Os cortes nas respostas 12, 14, 16 e 17: o líder marcou os quatro.
- O pensamento do Gus na pergunta 6: "Trocar (Recomendada)", pelo texto "/* eu também paro antes de responder, um segundo. a dele é mais comprida. eu medi. não vou dizer quanto */".
- M1: o terminal usa crt-v7 (decisão do agente, conferida pelo main).

### Decisões do líder, 22/12/2026 ~10:40 (capa, card e tradução da entrevista)
- Capa: "Original com assinatura (Recomendada)". O frame público é o JPG original, idêntico byte a byte, com sha256 cca19f60... e o manifesto C2PA válido.
- Voz do card: "Ainda não chama de pronto (Recomendada)". Em pt: "// por Gus, que ainda não chama nada disso de pronto". Em en: "// by Gus, who still doesn't call any of this done".
- "garoto" no inglês: "lad (Recomendada)".
- As outras sete escolhas da tradução da entrevista: "Aprovar as sete (Recomendada)". Com isso, a entrevista em inglês está aprovada.

## Decisão do CTO sobre o M7 (para ratificação do líder)

**Registro de 22/12/2026, 10:38 (GMT-3), pelo Caetano (CTO), pela delegação técnica ao C-level (L-15 global).** Nada aqui está ratificado; o líder pode trocar qualquer ponto.

**O problema, em linguagem simples.** O M7 tinha de provar que o CSS novo da #8 não mudou nada nas edições já publicadas (#5, #6 e #7), comparando a "foto" de cada página com a referência do M0 pela impressão digital do arquivo (o hash). Desde o M0 mudaram, de propósito, duas coisas que aparecem nessas páginas e não são CSS: a frase do rodapé sobre o uso de IA (`rodape_licenca`, em `src/i18n/pt.php` e `en.php`), aprovada pelo líder e presente em toda página, e uma palavra a menos na Errata da #7 (`src/content/edicao-7/{pt,en}/sec-07.php`). Com isso, a foto inteira de toda página muda, e a comparação com a referência do M0 reprovaria as 12 por motivo certo. Mudou também a ficha da #8 em `data/edicoes.php`, que segue em rascunho.

**As opções que pesei.**
1. **Recortar o rodapé e a região da Errata e comparar o resto.** Não serve para a #7: se a palavra a menos tirar uma linha do parágrafo, tudo abaixo sobe, e a diferença vai da Errata até o fim da página. O recorte teria de esconder metade da #7, justamente onde o CSS novo poderia ter mexido.
2. **Comparar os estilos calculados pelo navegador, elemento por elemento.** Pega mudança de regra, mas exige uma ferramenta nova (Firefox com JavaScript de controle, ou o Marionette, que a máquina não tem como dirigir) e não vê o que a foto vê. Custo maior que a mudança que verifica.
3. **Tirar as fotos duas vezes agora, com tudo no estado de hoje, trocando só o `edicao.css`.** De um lado, o `edicao.css` do commit `20249bb`, o último antes de qualquer trabalho da #8 (o mesmo estado do M0); do outro, o de hoje. O rodapé novo, a Errata nova e a ficha da #8 ficam iguais dos dois lados, então a única diferença entre as fotos é o CSS. É exatamente a pergunta do M7.

**Decisão: a opção 3, com a referência do M0 como conferência secundária.**

- **Como.** Numa pasta de rascunho nova (`/var/tmp/qa-ed8m7/`), duas cópias de `public_html`, `src` e `data` do estado de hoje (cópia de arquivo, não exportação do git, porque o arquivo dos votos do cupom fica fora do git e a seção do cupom desenha a partir dele). Na cópia "antes", só o `edicao.css` é trocado pelo do `20249bb`. Cada cópia num servidor PHP local, em porta própria. As fotos usam o mesmo comando, o mesmo perfil de 4 linhas e um perfil novo por foto, como no M0, uma por vez na fila `pesado`: 12 combinações de cada lado, 24 fotos.
- **Prova de que a troca aconteceu (no lugar de sabotagem).** Antes das fotos, baixar de cada servidor a página e o `edicao.css` que ela pede e conferir o sha256: o "antes" tem de ser o do `20249bb`, o "depois" o de hoje, e os dois diferentes. Se forem iguais, toda foto igual seria vazia. Não faço sabotagem: o piso de testes (L-27 global) a reserva para segurança, privacidade e deploy irreversível, e isto não é nenhum dos três.
- **Critério de aceite (antes contra depois, as 12 combinações).** #6 e #7: hash igual, sem exceção. #5: hash igual, ou o critério do adendo da #5 acima (só faixas de até 4 pixels de espessura, encostadas na borda direita ou de baixo de uma caixa de código, conferidas abrindo o recorte, e nenhuma outra diferença). Qualquer outra diferença reprova.
- **Conferência secundária (antes contra a referência do M0, sem foto nova).** Nas 12, a primeira diferença tem de começar no rodapé; na #7, pode começar no parágrafo da Errata da segunda pedra (seção 7). Diferença que comece em outro lugar não muda o veredito do CSS, mas é relatada: ou o ambiente mudou desde o M0, ou outra mudança (por exemplo, a ficha da #8) chegou a uma página publicada.
- **O que esse método não pega (custo declarado).** Uma regra nova que só dispare com o rodapé novo ou com a Errata nova e não com os antigos; como os dois lados já têm o texto novo, essa regra aparece igual nos dois e passa. Na prática, o CSS da #8 tem só seletores com prefixo `.ed8-janela30` e `.chapa.deitada`, além de comentários; a conferência secundária mostraria uma mudança de rodapé fora do esperado. Também segue valendo o custo do adendo da #5 (a faixa de 4 pixels da barra de rolagem).
- **Não é ferramenta nova:** o mesmo comando do M0, cópia de pasta, `curl`, `sha256sum` e o ImageMagick que já estão na máquina.

### Decisões do líder, 22/12/2026 ~10:40 (palavras do Gus Dragon)
- Palavras do Gus Dragon na Reportagem: "Aprovar os dois (Recomendada)". O título e o corpo da issue 11 entram letra a letra, sem correção, e o EN entra pela proposta A. Com isso, o marcador da T4 saiu.

### Resultado do M7 (22/12/2026, 10:49, GMT-3, rodado pelo Caetano)

**Veredito: PASSA.** O CSS da #8 não mudou nada que a foto alcança na #5, na #6 e na #7.

- **A troca aconteceu (fato, conferido no servidor).** Nas 6 páginas, o servidor "antes" entregou o `edicao.css` com sha256 `5f511eb6ed60...`, o mesmo do `20249bb` (objeto git `4d7563f`), e o "depois" entregou `24e7052c1815...`, o de hoje (objeto git `efac8fb`, sem mudança até o `65afea2`). As duas cópias só diferem nesse arquivo (`diff -rq`). Nenhuma das 6 páginas usa as classes novas (`ed8-janela30`, `deitada`): 0 ocorrências no HTML entregue.
- **Antes contra depois (24 fotos, uma por vez na fila `pesado`, perfil novo por foto).** #6 e #7: as 8 combinações com hash igual. #5: as 4 com hash diferente, todas dentro do critério do adendo da #5. Cada uma tem 3 regiões, todas com 4 pixels de espessura: em 1280, uma faixa vertical de 4x92 (en) ou 4x73 (pt) em x=802 e duas horizontais de 4 de altura, em y=9768 a 9874 e em y=21608 a 21767; em 390, uma faixa vertical de 4x92 ou 4x73 em x=365 e duas horizontais de 4 de altura, em y=26092 a 27154. Abri e olhei os 12 recortes: todas são a barra de rolagem de uma caixa de código, na borda direita ou de baixo, mais clara numa foto e mais apagada na outra. As coordenadas da en 1280 são as mesmas do adendo. Não há outra diferença.
- **Antes contra a referência do M0.** As diferenças caem só onde deviam cair. Na #5 e na #6, além das barras de rolagem da #5, a única diferença é o rodapé (em 1280 nas duas, e em 390 só na #6, a única das três que cabe inteira na foto em 390): o texto novo sobre IA, com o rodapé mais alto e nada abaixo dele. Na #7, a primeira diferença é o parágrafo da segunda pedra da Errata, sem a palavra retirada, com o mesmo número de linhas e nada mexido abaixo dele até o rodapé, que em 1280 é a outra diferença. Na #5 390, só as barras de rolagem. Abri e olhei os recortes do rodapé e da Errata. Nenhuma página publicada mostra nada da #8.
- **Limite que a foto não cobre (fato novo, já existia no M0).** Em 390, a #5 e a #7 são mais compridas que os 32000 pixels da foto: a foto termina no meio da página, e o rodapé dessas duas nem aparece. A prova: o rodapé mudou em toda página e nenhuma diferença de rodapé aparece nelas, e a foto "antes" da #5 en 390 tem o mesmo hash, byte a byte, da rodada 2 do M0 (`a7535204...`), feita com o rodapé antigo. O fim delas em 390 fica coberto só pela leitura do CSS: o que a #8 acrescentou ao `edicao.css` só tem seletores começados por `.ed8-janela30` e `.conteudo .enc .chapa.deitada`, uma animação de nome novo e duas mudanças só em comentário. Como nenhuma página publicada usa essas classes, essas regras não pegam nelas. Proposta para o M0 da #9: tirar a página em duas fotos, com a segunda começando onde a primeira termina.
- **Onde estão as provas:** `/var/tmp/qa-ed8m7/` (fotos em `out/antes` e `out/depois`, componentes em `cc/`, recortes em `crops/`, registro em `capturar.log`). Nada apagado, nada commitado, nada publicado.

### Decisões do líder, 22/12/2026 ~11:00 (M7)
- Método e resultado do M7: "Ratificar (Recomendada)". A conferência se repete depois do conserto do pôster e da HQ (bloco ED8 QA-RENDER).

### Resultado do M7, segunda rodada (22/12/2026, 11:09, GMT-3, rodado pelo Caetano)

**Veredito: PASSA.** Com o CSS do HEAD 6f16caf, que já inclui o bloco ED8 QA-RENDER, os 8 pares da #6 e da #7 saíram com hash igual, e o par #5 en 1280 também. Nos outros três pares da #5, as únicas diferenças são faixas de 4 px nas barras de rolagem das caixas de código, dentro do adendo da #5. O limite declarado continua o mesmo, e as fotos ficam em /var/tmp/qa-ed8m7b/.

### Decisões do líder, 22/12/2026 ~11:40 (Editorial)
- Versão: "A, como está (Recomendada)". Crédito: "Crédito completo (Recomendada)". Nome: "Só o Bento (Recomendada)". Inglês: "Aprovar (Recomendada)".

### Ordem do líder, 22/12/2026 11:31 (GATE-GO)
- Verbatim: "autorizo push/merge/tag/deploy". A ordem de serviço segue a §1.5 do PIPELINE-EDICAO: render final, prova final, virada da ficha com o uptime, deploy e, depois do deploy, o post do X, que vai ao líder para aprovar e que só ele posta.

### Decisões do líder, 22/12/2026 ~12:00 (lançamento)
- Post do X: "A, sem o nome (Recomendada)". Link EN: "/pt/?ed=8 (Recomendada)". Quem posta é o líder.
- Login do Gus Dragon no LANCAMENTO-EDICAO-5.md: "Tirar e reescrever o histórico (Recomendada)".

### Decisão do líder, 22/12/2026 12:48 (card)
- O card da #8 que está no ar: "Aprovar (Recomendada)". Falta só o post, que o líder faz.

### Ordem do líder, 22/12/2026 ~12:55 (framework)
- Verbatim: "glintfx é framework, nao biblioteca", "corrija, push e deploy", "em todas". A troca vale para todas as edições publicadas. As citações literais de outras sessões ficam como foram ditas.
