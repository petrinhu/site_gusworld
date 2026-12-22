# Edição #8 · Seção 11 · HQ: o que vem depois do tudo certo

> RASCUNHO v1, submeter ao líder. Roteiro de três quadros para a decisão D12, "HQ nova da revista (Recomendada)", com o roteiro ao líder (`docs/editorial/PAUTA-EDICAO-8.md:452` e `:554`); brief §4.10 de `docs/editorial/BRIEFS-EDICAO-8.md` (linhas 546 a 565), com a ordem de serviço comum da §3.2.
> Estrutura de tela, não arte: a arte é só CSS sobre o componente de terminal que já existe (`public_html/assets/css/edicao.css:1717-1811` e o bloco da HQ da #7, `:2935-2947`). Nenhuma imagem, nenhum desenho, nenhum sprite, nenhum personagem em cena, nenhum prompt.
> Texto de tela em ASCII, sem acento (regra tela e papel, `docs/editorial/PIPELINE-EDICAO.md:197`). Nos quadros, `_` marca o cursor piscante (`.crt-cur`) e não é texto. Os colchetes com `#` e `.` são a barra de progresso, e são texto.
> Os blocos `## pt-BR` e `## EN` trazem a versão A, a recomendada. As versões B e C estão inteiras nas Notas (item 6), nas duas línguas, para o líder escolher.
> Este arquivo não é insumo do conversor: a HQ é partial à mão, como as da #1, da #2, da #3 e da #7.
> Escrito pelo `narrative-designer` em 21/12/2026 (arquitetura, L-76 global). Conferência pelo `revisor-textual`; a escolha e a aprovação são do líder, no GATE-CONTEUDO.

## pt-BR

### Quadro 1

```
resultado: tudo certo
instalando...
[#####.....]
_
```

*instalando.*

### Quadro 2

```
resultado: tudo certo
instalando...
[##########]
pronto
_
```

*pronto.*

### Quadro 3

```
resultado: tudo certo
instalando...
[##########]
pronto
finalizando...
[..........]
_
```

*pronto.*

---

## EN

### Panel 1

```
result: all clear
installing...
[#####.....]
_
```

*installing.*

### Panel 2

```
result: all clear
installing...
[##########]
done
_
```

*done.*

### Panel 3

```
result: all clear
installing...
[##########]
done
finishing...
[..........]
_
```

*done.*

---

## Notas de produção (internas, não publicar)

Este bloco é interno e nunca é lido pelo conversor. Nada aqui vai ao ar.

### 1. Decisões de produção (decisão minha; o líder pode trocar)

- **A ponte com a #7 é a primeira linha.** Todo quadro abre com `resultado: tudo certo` (en `result: all clear`), a última linha de texto da HQ da #7 (`src/content/edicao-7/pt/sec-11.php:44`; `src/content/edicao-7/en/sec-11.php:44`). As linhas de cima rolaram para fora da tela, como num terminal de verdade. É a ponte 8 da pauta (`docs/editorial/PAUTA-EDICAO-8.md:267`): a HQ nova continua dali. Quem não leu a #7 vê uma conferência que deu certo e uma instalação que começa, e a piada não depende da #7.
- **Sem usuário e sem prompt**, como na #7 (decisão 2 do líder na #7, `docs/content/edicao-7-hq-roteiro.md:143`): a máquina trabalha sozinha, ninguém digita. Nenhuma fala de personagem. O brief manda parar e perguntar se o roteiro precisasse de uma (`docs/editorial/BRIEFS-EDICAO-8.md:554`), e ele não precisa.
- **A barra de progresso é o desenho.** Só ASCII: `#` para a parte feita e `.` para a que falta, entre colchetes, dez casas. Sem número e sem porcentagem na tela: a T8 põe porcentagem nas seções técnicas (`BRIEFS-EDICAO-8.md:121`); uma forma "tantos de tantos" lembraria a contagem da Galeria e do brinquedo (divisória, `BRIEFS-EDICAO-8.md:556`); e a tela da #7 não tinha dígito. A barra se entende sem nada disso.
- **Dez casas, e não oito.** Com oito, a barra pela metade do quadro 1 teria quatro casas cheias de oito, e o par ecoaria o número da Reportagem de capa. Com dez, a metade são cinco, sem eco.
- **Cores no código da #7.** Os dois vereditos, `resultado: tudo certo` e `pronto`, em `.pr`, o verde mais claro (`edicao.css:1746`), como o veredito da #7 (`docs/content/edicao-7-hq-roteiro.md:88`). A parte vazia de cada barra em `.dim`, o teor apagado (`edicao.css:1748`), que na #7 era a pista (`docs/content/edicao-7-hq-roteiro.md:87`). O resto no verde normal. **Nenhuma linha em `.er`** (`edicao.css:1747`): nada soa alarme, como na #7 (`docs/content/edicao-7-hq-roteiro.md:86`). O que brilha é o que a tela afirma; o que está apagado é o que ainda não foi feito.
- **Legendas de uma palavra**, fora do quadro (`.hq-leg`, `edicao.css:2944-2947`), no molde da #7: cada uma diz o estado da tela, e a do quadro 3 repete a do quadro 2 de propósito, atrasada em relação à tela, como o "lendo." da #7 (decisão 3 do líder na #7, `docs/content/edicao-7-hq-roteiro.md:144`). Nenhuma legenda narra nem diz o resultado.
- **Sem legenda do conjunto**, como na #7 (decisão 4 do líder na #7, `docs/content/edicao-7-hq-roteiro.md:145`).
- **Sem fala do Gus antes da tira.** As #5 e #6 abriam a seção com uma fala dele (`src/content/edicao-5/pt/sec-11.php:95-96`; `src/content/edicao-6/pt/sec-11.php:21-22`) porque a tira era de outro artista; a #7, HQ da revista, não abria, e esta segue a #7 (pergunta 4 do item 8).
- **Declaração de IA** não vai aqui: o Expediente declara a HQ, roteiro e arte de agente de IA aprovados pelo editor (brief §4.13, peça 10 (b), `BRIEFS-EDICAO-8.md:643-644`). L-09 do site.

### 2. Como a graça funciona, quadro a quadro (e o silêncio entre eles)

- **Quadro 1, a instalação pela metade.** A conferência da #7 deu "tudo certo", então a máquina segue em frente e instala. A barra está pela metade. Legenda: "instalando."
- **Entre o 1 e o 2, o silêncio é a espera.** No espaço entre os quadros (a sarjeta, no jargão de HQ) só a barra anda. Ela se redesenha na mesma linha, como num terminal real: o quadro 2 tem a mesma barra, agora cheia, e uma linha nova.
- **Quadro 2, o pronto.** Barra cheia e `pronto` em verde claro. É o final falso, e ele precisa convencer: o leitor acredita. Legenda: "pronto."
- **Entre o 2 e o 3, o silêncio é do leitor.** É o instante em que o "pronto" vale. A piada mora nessa pausa.
- **Quadro 3, o que o pronto não mediu.** O `pronto` continua na tela, aceso. Embaixo, uma etapa nova, `finalizando...`, com uma barra vazia. Nenhuma linha comenta. A legenda repete "pronto.", atrasada em relação à tela.
- **Economia, no molde da #3 e da #7** (`src/content/edicao-3/pt/sec-11.php:15-18`; `docs/content/edicao-7-hq-roteiro.md:99`). O quadro 3 é o quadro 2 mais duas linhas. Não há quarto quadro nem desfecho: a tira acaba no cursor, depois da barra vazia.
- **O passo em relação à #7.** Na #7, a pista vinha antes do veredito (`lista: nao encontrada`, depois `resultado: tudo certo`). Aqui o veredito vem primeiro, e o que ele não mediu vem no quadro seguinte, que é o ângulo do brief (`BRIEFS-EDICAO-8.md:549-551`).
- **A lente da edição, sem acusação (T2).** Cada barra diz a verdade. A primeira mediu a instalação até o fim, e o `pronto` diz isso com honestidade; o que ela não media era o resto (`PAUTA-EDICAO-8.md:49-51`). A HQ não diz isso: a barra vazia mostra.

### 3. O que o CSS mostra, quadro a quadro (para o `frontend-engineer`, M2)

**O que já existe e não muda:** `.hq` > `.hq-strip` (uma coluna abaixo de 600px, três a partir de 600px, `edicao.css:1791-1798`) > `.hq-q-col` (o quadro e a legenda embaixo, `edicao.css:2940-2941`) > `.hq-q` (a moldura preta, `edicao.css:1799-1803`), com `.hq-n` (o número do quadro, `aria-hidden`, `edicao.css:1807-1811`) > `.crt-tela` (o tubo verde, `edicao.css:1730-1748`), mais a classe de escopo do terminal em 390 (`.crt-v7`, `edicao.css:3074-3084`, "so a #7 em diante"; a da #8 se decide no M1, `BRIEFS-EDICAO-8.md:558-560`). Cada linha de tela é um `<p>`. O cursor é `<span class="crt-cur" aria-hidden="true">`, numa linha própria. A legenda é `<p class="hq-leg">`, fora do quadro. Molde: `src/content/edicao-7/pt/sec-11.php:8-52`.

Versão A, linha a linha:

| Quadro | Linha de tela, pt / en | Classe | O que o leitor de tela ouve |
|---|---|---|---|
| 1 | `resultado: tudo certo` / `result: all clear` | `.pr` | o texto |
| 1 | `instalando...` / `installing...` | nenhuma (verde normal) | o texto |
| 1 | `[#####.....]` | `[`, `#####` e `]` no verde normal; `.....` em `.dim` | "barra de progresso pela metade" / "progress bar halfway" |
| 1 | `_` | `.crt-cur` | nada (`aria-hidden`) |
| 1 | legenda `instalando.` / `installing.` | `.hq-leg` | o texto |
| 2 | `resultado: tudo certo` / `result: all clear` | `.pr` | o texto |
| 2 | `instalando...` / `installing...` | nenhuma | o texto |
| 2 | `[##########]` | verde normal | "barra de progresso completa" / "progress bar complete" |
| 2 | `pronto` / `done` | `.pr` | o texto |
| 2 | `_` | `.crt-cur` | nada |
| 2 | legenda `pronto.` / `done.` | `.hq-leg` | o texto |
| 3 | `resultado: tudo certo` / `result: all clear` | `.pr` | o texto |
| 3 | `instalando...` / `installing...` | nenhuma | o texto |
| 3 | `[##########]` | verde normal | "barra de progresso completa" / "progress bar complete" |
| 3 | `pronto` / `done` | `.pr` | o texto |
| 3 | `finalizando...` / `finishing...` | nenhuma | o texto |
| 3 | `[..........]` | `[` e `]` no verde normal; `..........` em `.dim` | "barra de progresso vazia" / "progress bar empty" |
| 3 | `_` | `.crt-cur` | nada |
| 3 | legenda `pronto.` / `done.` | `.hq-leg` | o texto |

Requisitos:

- **Zero `<img`, zero sprite, zero SVG de figura, zero JS** (aceite do brief, `BRIEFS-EDICAO-8.md:563-564`; arte só CSS, `BRIEFS-EDICAO-8.md:558-560`).
- **Nenhuma animação nova.** Só o cursor pisca, pela regra que já existe; com menos movimento ele para aceso (`edicao.css:2062-2070`, linha 2068). Nada a acrescentar para `prefers-reduced-motion`. Impressa, a tira funciona parada (molde da #3, `src/content/edicao-3/pt/sec-11.php:20-21`). O movimento desta edição é do brinquedo da Galeria.
- **Nada de que a piada depende fica `aria-hidden`.** Na #2, o desenho ASCII dentro do terminal era enfeite, num `<pre class="hq-art">` com `aria-hidden` (`src/content/edicao-2/pt/sec-11.php:18-20`; `edicao.css:1846-1852`). Aqui a barra carrega a piada: ela é um `<p>` como as outras linhas, e o leitor de tela ouve o estado dela, não os caracteres. Sugestão, no padrão da casa: `role="img"` com `aria-label` no `<p>` da barra, como nas cenas da #3 (`src/content/edicao-3/pt/sec-11.php:30-31`). Os rótulos estão na tabela, PROPOSTA; são texto público e vão ao GATE-COPY e à conferência de spoiler, como todo `alt` (memória `project_spoiler_policy`).
- **A barra não quebra de linha:** não tem espaço dentro. O `qa-engineer` confere que ela também não é cortada pela borda do quadro (o `.crt-tela` tem `overflow:hidden`, `edicao.css:1731`).
- **O mesmo leiaute da #7, com a largura de 1280.** A linha de 22 caracteres da #7 não cabia a 1280 até a regra que dá à tira a largura da folha a partir de 600px (`edicao.css:3100-3111`); a de 21 desta HQ fica no mesmo limite (INFERÊNCIA), então a #8 precisa da mesma regra. Essa regra e a da legenda acertam hoje só a #7, pelo nome `.hq-q-col` (`edicao.css:2937` e `:3105-3106`; conferido por busca: só `src/content/edicao-7/pt/sec-11.php` e `src/content/edicao-7/en/sec-11.php` usam `.hq-q-col` e `.hq-leg`). Se a #8 usar os mesmos nomes, as regras passam a valer para ela, que é o que se quer, e os comentários do CSS que dizem "só a #7" envelhecem; se usar nomes novos, é bloco novo. Decisão do `frontend-engineer` no M1 e no M2, à luz da L-17 do site.
- **Nenhuma regra existente muda** (molde da M2 da #7).

### 4. Largura e 390 px

| Linha | pt | en |
|---|---|---|
| a mais longa | `resultado: tudo certo`, 21 | `result: all clear`, 17 |
| barras | 12 | 12 |
| etapa nova (versão A) | `finalizando...`, 14 | `finishing...`, 12 |
| etapa nova (versão C) | `recalculando...`, 15 | `recalculating...`, 16 |

Contagem à mão, letra a letra, espaços e pontos incluídos; o `revisor-textual` reconta. A maior linha da #7 tinha 22 (`docs/content/edicao-7-hq-roteiro.md:103`).

- **390:** os três quadros empilham numa coluna (`edicao.css:1791-1798`). NÃO VERIFICADO: não há render nesta sessão. O `qa-engineer` mede `scrollWidth` contra `clientWidth` em 390 (aceite, `BRIEFS-EDICAO-8.md:563-564`).
- **1280:** depende da regra da largura da folha (item 3). NÃO VERIFICADO.
- **Faixa a conferir, entre 600 e cerca de 700px.** INFERÊNCIA pelo CSS, sem render e sem medida: ali a tira já tem três colunas, mas a folha ainda é estreita (fórmula de `edicao.css:3109`, `padding` de `edicao.css:1732`, letra de `edicao.css:1735`), e a tela de cada quadro pode ficar mais estreita que a linha de 21 caracteres. Não medi. Peço ao `qa-engineer` prints em 600 e 768, além de 390 e 1280. Se quebrar, a escolha é de CSS ou de aceitar a quebra, e vai ao líder no GATE-RENDER.

### 5. Riscos

- **R1, T2 (a ponte com a #7).** A primeira linha liga a instalação ao "tudo certo" da conferência da #7. Lido de fora, pode parecer que a HQ diz que aquele "tudo certo" causou o resto. As barras não acusam nada e nenhuma linha comenta, mas a leitura existe. Se o líder cortar a ponte, a HQ começa em `instalando...` e fica de pé (pergunta 2 do item 8).
- **R2, repetição com outras peças da #8.** A Programação v2 faz uma ponte com o "tudo certo" da #7 (`docs/content/edicao-8-programacao.md:15`) e fala da lista do que faltava (`docs/content/edicao-8-programacao.md:38`); a Galeria v2 conta o aviso de pronto (`docs/content/edicao-8-galeria-bugs.md:31-33`) e a contagem do teste (`docs/content/edicao-8-galeria-bugs.md:37`); a Reportagem v2 trata do número e das horas (`docs/content/edicao-8-reportagem.md:14-18`). A HQ não usa frase nenhuma dessas peças; não fala de lista, janela, imagem, número, hora nem quadro; não tem alguém de fora que acha o problema; e não fecha com a pergunta sobre se ficou pronto, que é da Reportagem (`docs/content/edicao-8-reportagem.md:52`) e do fecho da edição (`PAUTA-EDICAO-8.md:498-499`). O `pronto` da tela é a palavra do tema, não citação. As duas pontes com o "tudo certo" da #7, a da Programação e a desta HQ, convivem: a da HQ é a ponte 8 da pauta, obrigatória.
- **R3, GATE-SPOILER (a barra cheia e a vazia).** A seção 10, logo antes da HQ, ganha o classificado novo da bateria, que rima com o que parece cheio e não está (D6; `BRIEFS-EDICAO-8.md:529-531`). Uma barra cheia e, depois dela, uma vazia, uma seção adiante, pode ser lida como eco daquele anúncio. A barra da HQ é de progresso, com rótulo de instalação, e o roteiro não fala de bateria, de carga nem de energia; mas só o líder sabe se o eco toca a mecânica (L-09 do site; T12). Se tocar, a versão B tira as barras (item 6).
- **R4, data (T1).** Nenhuma data, hora ou número na tela nem nas legendas. Nada aponta para depois de 11/10 15:23: a etapa nova começa dentro da mesma cena.
- **R5, nome e arquivo.** Nenhum nome real, apelido, arquivo, commit, sessão ou repositório (divisória, `BRIEFS-EDICAO-8.md:556-557`).
- **R6, personagem e mundo (T8, L-25).** Nenhum personagem e nenhuma imagem. A tela é de um computador do mundo, e `instalando`, `pronto`, `finalizando` e `recalculando` são palavras de quem usa computador, não de quem faz o jogo. O canon de personalidade do Gus e o do sprite dele foram lidos e não se aplicam: o Gus não aparece.
- **R7, conversor.** Premissa, não medida: o conversor não lê este arquivo, e a HQ é partial à mão, como a da #7.

### 6. As versões B e C, inteiras (alternativas ao líder)

**Versão B: as mesmas palavras, sem as barras.** O que muda: nenhuma barra; a piada fica só no `pronto` seguido de `finalizando...`. A favor: nenhum eco visual com a bateria (R3); o ritmo da #7, uma linha nova por quadro; nenhum rótulo de acessibilidade a escrever. Contra: sem a barra vazia, `finalizando...` pode ser lido como "quase lá", e a virada perde força; a tira vira só palavras, como a da #7.

Versão B, pt-BR:

Quadro 1

```
resultado: tudo certo
instalando...
_
```

*instalando.*

Quadro 2

```
resultado: tudo certo
instalando...
pronto
_
```

*pronto.*

Quadro 3

```
resultado: tudo certo
instalando...
pronto
finalizando...
_
```

*pronto.*

Versão B, EN:

Panel 1

```
result: all clear
installing...
_
```

*installing.*

Panel 2

```
result: all clear
installing...
done
_
```

*done.*

Panel 3

```
result: all clear
installing...
done
finishing...
_
```

*done.*

CSS da versão B: o da versão A sem as linhas de barra.

**Versão C: o pronto que se recalcula.** Quadros 1 e 2 iguais aos da versão A. No quadro 3, em vez de uma etapa nova, a máquina refaz a conta, e a barra nova sai pela metade. A favor: é a lente da edição em forma de piada, a medida certa no lugar da medida que faltava; e a barra do quadro 3 repete a do quadro 1 (economia). Contra: tem as barras (R3, como a versão A); a volta para a metade pode ser lida como trabalho perdido; e uma conta refeita que mostra o trabalho maior do que parecia pode ser lida como eco da Reportagem de capa. Se o líder ler assim, a versão C usa o achado do Gus Dragon fora da matéria dele, o que a T3 proíbe (`BRIEFS-EDICAO-8.md:84-85`), e cai.

Versão C, quadro 3, pt-BR:

```
resultado: tudo certo
instalando...
[##########]
pronto
recalculando...
[#####.....]
_
```

*pronto.*

Versão C, panel 3, EN:

```
result: all clear
installing...
[##########]
done
recalculating...
[#####.....]
_
```

*done.*

CSS da versão C: o da versão A, com a última barra igual à do quadro 1 (`#####` no verde normal, `.....` em `.dim`) e o rótulo "barra de progresso pela metade" / "progress bar halfway".

### 7. Ideias consideradas e deixadas de fora

- A lista da #7, agora achada, e vazia ou com um item fora dela: repete a piada da #7 em vez de dar o passo seguinte, e é a tese da Programação da #8 (`docs/content/edicao-8-programacao.md:38`).
- "Atualização disponível" logo depois do pronto: diz que o pronto não dura, não que mediu pouco, e aponta para depois da janela (T1 e T13).
- A tela que para depois do pronto, ou algo que anda e trava: é a Galeria e o brinquedo (divisória).
- Uma conferência feita à mão, por alguém de fora, que acha o que faltou: evocaria o achado do Gus Dragon, que é matéria própria (T3).
- Tomada, energia, carga: encosta na bateria do classificado (R3).
- Instalar e o programa não abrir: é a Programação e o item do Windows da Galeria.

### 8. Pontos de decisão para o líder (a recomendada primeiro; vão pelo main)

1. **Qual versão?** (a) **A, a barra que enche e a etapa seguinte que começa vazia (Recomendada):** a piada mais clara para quem não programa, e cada barra diz a verdade; mas ela põe uma barra cheia e depois uma vazia logo depois do anúncio da bateria, e, se isso lembrar a mecânica, fica a B (R3). (b) C, o pronto que se recalcula: a lente da edição mais afiada, com risco de eco da Reportagem (item 6) e o mesmo risco das barras da A (R3). (c) B, sem barras: só palavras, sem eco com a bateria, mais fraca.
2. **A primeira linha retoma a #7?** (a) **Sim, `resultado: tudo certo` no alto de cada quadro (Recomendada):** é a ponte 8 da pauta. (b) Não: a HQ começa em `instalando...`, e o R1 some.
3. **Quais legendas?** (a) **"instalando.", "pronto.", "pronto." (Recomendada):** o estado da tela, com a do quadro 3 atrasada, como o "lendo." da #7. (b) "quase.", "pronto.", "pronto." (en "almost.", "done.", "done."): a primeira já antecipa o fim.
4. **Personagem?** (a) **Nenhum, como na #7 (Recomendada).** (b) Uma fala do Gus antes da tira, como nas #5 e #6; ela seria escrita à parte, por ordem nova, e iria ao líder (T7, L-08 do site).

Não pergunto de novo o que a #7 já decidiu e esta HQ repete (L-19 do site): sem usuário e sem prompt; legenda do quadro 3 repetida; sem legenda do conjunto (`docs/content/edicao-7-hq-roteiro.md:143-145`). A tradução EN vai ao líder junto com a pt.

### 9. Fatos e inferências (L-18)

| Afirmação | Fonte | Marcação |
|---|---|---|
| D12 é "HQ nova da revista (Recomendada)", com o roteiro ao líder | `docs/editorial/PAUTA-EDICAO-8.md:452`, `:554` | FATO |
| A ponte 8: a HQ nova continua da tela da #7 que termina em "resultado: tudo certo" | `PAUTA-EDICAO-8.md:267` | FATO |
| A HQ da #7 termina em `resultado: tudo certo` (en `result: all clear`), em `.pr` | `src/content/edicao-7/pt/sec-11.php:44`; `src/content/edicao-7/en/sec-11.php:44` | FATO (lido) |
| O ângulo do brief: três quadros em fósforo verde, a tela diz "pronto", o quadro seguinte mostra o que o pronto não mediu, sem personagem | `docs/editorial/BRIEFS-EDICAO-8.md:549-551` | FATO (PROPOSTA do brief, ao GATE-LENTE) |
| Texto de tela em ASCII, sem acento; parar e perguntar se precisar de fala | `BRIEFS-EDICAO-8.md:552-554`; `docs/editorial/PIPELINE-EDICAO.md:197` | FATO |
| A divisória da HQ | `BRIEFS-EDICAO-8.md:556-557` | FATO |
| Arte só CSS sobre o componente CRT, sem imagem nem sprite; a classe da #8 se decide no M1 | `BRIEFS-EDICAO-8.md:558-560` | FATO |
| Aceite: três quadros, zero `<img`, 390 sem rolagem horizontal, o Expediente declara a HQ | `BRIEFS-EDICAO-8.md:563-564` | FATO |
| Porcentagem só nas seções técnicas | `BRIEFS-EDICAO-8.md:121` | FATO. Aplicar a regra à barra de progresso é leitura minha, conservadora (INFERÊNCIA) |
| A lente: o painel mostrava com honestidade o que media; faltava medir a coisa certa | `PAUTA-EDICAO-8.md:49-51` | FATO |
| As classes do tubo verde e do cursor | `public_html/assets/css/edicao.css:1730-1757` | FATO (lido) |
| O cursor para aceso com menos movimento | `edicao.css:2062-2070` | FATO (lido) |
| Uma coluna abaixo de 600px; três a partir de 600px | `edicao.css:1791-1798` | FATO (lido) |
| A legenda fora do quadro e a tira na largura da folha valem hoje só para a #7, pelo nome `.hq-q-col` | `edicao.css:2935-2947`, `:3100-3111`; busca em `src/`: só os dois `sec-11.php` da #7 usam `.hq-q-col` e `.hq-leg` | FATO (lido e buscado) |
| A linha de 21 caracteres fica no mesmo limite da de 22 da #7 a 1280 | conta sobre o comentário de `edicao.css:3101-3103` | INFERÊNCIA |
| O escopo `.crt-v7` do terminal em 390 | `edicao.css:3074-3084`; `src/content/edicao-7/pt/sec-11.php:15` | FATO (lido) |
| Na #2, o desenho ASCII era enfeite e ficou `aria-hidden` | `src/content/edicao-2/pt/sec-11.php:18-20`; `edicao.css:1846-1852` | FATO (lido) |
| `role="img"` com `aria-label` é padrão da casa | `src/content/edicao-3/pt/sec-11.php:30-31` | FATO (lido) |
| A #3: economia, repetição de propósito, zero animação | `src/content/edicao-3/pt/sec-11.php:15-21` | FATO (lido) |
| As #5 e #6 abriam com fala do Gus; a #7 não | `src/content/edicao-5/pt/sec-11.php:95-96`; `src/content/edicao-6/pt/sec-11.php:21-22`; `src/content/edicao-7/pt/sec-11.php:8-52` | FATO (lido) |
| As decisões do líder na HQ da #7 | `docs/content/edicao-7-hq-roteiro.md:142-145` | FATO |
| O classificado novo rima com o que parece cheio e não está | `BRIEFS-EDICAO-8.md:529-531` | FATO |
| A barra cheia seguida de uma vazia pode ecoar o classificado da bateria | leitura minha | INFERÊNCIA, ao GATE-SPOILER |
| A versão C pode ser lida como eco da Reportagem | leitura minha | INFERÊNCIA |
| Quem não programa reconhece a barra que enche, o pronto e a etapa que começa vazia | experiência comum de instalador; não testado com leitor | INFERÊNCIA, a validar no GATE-LENTE |
| A ponte com a #7 pode ser lida como causa (R1) | leitura minha | INFERÊNCIA |
| A linha de 21 caracteres pode quebrar entre 600 e cerca de 700px | leitura do CSS, sem render e sem medida | NÃO VERIFICADO, para o `qa-engineer` |
| As larguras em 390 e em 1280 | sem render nesta sessão | NÃO VERIFICADO, para o `qa-engineer` |
| O conversor não lê este arquivo | precedente da #7; não rodado | NÃO VERIFICADO |

### 10. Fontes usadas (arquivo:linha)

- `docs/editorial/BRIEFS-EDICAO-8.md`: §1, T1 (63-69), T2 (71-76), T3 (78-85), T6 (108-112), T7 (114-117), T8 (119-124), T12 (144-148); §3.1 (198-199); §3.2 (213-294); §4, passos comuns (303-317); §4.9 (527-544, só para o R3); §4.10 (546-565); §4.13, peça 10 (642-646).
- `docs/editorial/PAUTA-EDICAO-8.md`: §1 (47-52); §3, linha 114; §4 (216-221); §5.1 (227-237); §6, item 8 (267); §12.1 (452); §14 (497-499); §16 (554).
- Molde publicado: `src/content/edicao-7/pt/sec-11.php:1-52`; `src/content/edicao-7/en/sec-11.php` (16, 20, 28-29, 33, 41-44, 48); `src/content/edicao-3/pt/sec-11.php:1-83`; `src/content/edicao-2/pt/sec-11.php:1-50`; `src/content/edicao-1/pt/sec-11.php:1-52`; `src/content/edicao-5/pt/sec-11.php:95-96`; `src/content/edicao-6/pt/sec-11.php:21-22`.
- Roteiro da #7: `docs/content/edicao-7-hq-roteiro.md:1-159`.
- CSS, só leitura: `public_html/assets/css/edicao.css:1717-1811`, `:1843-1852`, `:2062-2070`, `:2935-2947`, `:3074-3084`, `:3100-3111`.
- As peças da #8 contra as quais esta corta: `docs/content/edicao-8-reportagem.md` (v2, inteira; linhas 14-18 e 52); `docs/content/edicao-8-programacao.md:15, 38`; `docs/content/edicao-8-galeria-bugs.md:31-33, 37`.
- `src/content/edicao-7/pt/sec-10.php:19` (o anúncio de baterias que se repete).
- `docs/content/DIALETO.md:14-15, 58-66`; `docs/editorial/PIPELINE-EDICAO.md:195-197`.
- Memórias lidas: `canon_gus_ahsd_personalidade.md` (inteira), `feedback_sprite_gus_canon.md`, `voz_prompt_shell.md`, `lider_nao_e_artista_digital.md`, `project_spoiler_policy.md`.
- Leis: `GODS_LAWS.md` do site (L-08, L-09, L-17, L-19, L-25) e o global (L-32, L-76).

As conferências do passo 5 do brief (§4, passo 5) estão no relatório deste agente ao main.
