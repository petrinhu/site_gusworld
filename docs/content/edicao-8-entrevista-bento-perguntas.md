# Edição #8 · Seção 16 · A Entrevista: perguntas do Gus ao Bento "Requiem" Chevalier

> **Status: RASCUNHO v1, submeter ao líder (L-08).** Produzido em 2026-12-21. São 18 perguntas, e o arquivo
> tem só o lado do Gus: nenhuma resposta do Bento foi escrita aqui. Só pt-BR; o EN se faz depois que o líder
> aprovar este texto.
>
> **L-08:** toda fala e todo pensamento do Gus abaixo é rascunho e vai ao líder antes de qualquer uso. Nenhum
> agente aprova fala do Gus.
>
> **Lente (`PAUTA-EDICAO-8.md` §9 e `ROTEIRO-ENTREVISTAS.md`):** modernidade contra tradição, Asmódico contra
> C-Arcane. O Gus, que otimiza antes de errar, tenta entender quem prefere recusar antes de errar. Cada um
> defende a própria linguagem, e as perguntas deixam ao Bento espaço para ganhar metade das discussões. O tema
> da edição ("pronto não é pronto") entra pelas perguntas 13, 14 e 18, no vocabulário do ofício e nunca no da
> produção (L-25).
>
> **A regra do `//` tapado (líder, 2026-09-03):** quem responde recebe só o bloco pt-BR, sem os pensamentos e
> sem estas notas. Cada pensamento ocupa uma linha física inteira, seja `//` seja `/* */`, para que um único
> `grep -vE '^(//|/\*)'` apague todos; depois, sobre o bloco extraído, `grep -cE '^(//|/\*)'` e
> `grep -c '\*/'` têm de dar 0 (no arquivo inteiro o segundo não dá, porque estas notas citam a marca). Cada
> pergunta foi escrita para ficar de pé sem o pensamento.

---

## pt-BR

```
gus@glyfesse:~/entrevista$ eu queria começar pelo que a gente mais discute, mas sem ser pra discutir: o c-arcane otimiza antes de errar e o asmódico recusa antes de errar. otimizar eu entendo, é o que eu faço o dia intiero. recusar eu ainda não entendi direito. o que o asmódico sabe que faz ele preferir parar a rodar e consertar depois?
/* pergunta comprida de propósito, como sempre. só que com ele o truque roda ao contrário: quanto mais eu explico, mais comprida volta a resposta */

gus@glyfesse:~/entrevista$ outra coisa que eu nunca entendi: comentario é pra quem vem depois entender o código. por que os seus são em latim?
// ele vai responder em latim. eu sei que vai

gus@glyfesse:~/entrevista$ e tabulação no lugar de espaço: qual é o motivo técnico? e não vale responder "porque sempre foi assim"
// se ele responder isso, o ponto é meu

gus@glyfesse:~/entrevista$ hã?
/* eu entendi o começo e entendi o fim. o meio tinha tanta oração subordinada que estourou a minha pilha... pedir de novo é chato, fingir que entendi é pior */

gus@glyfesse:~/entrevista$ bento, por que você me chama de garoto? são só três anos de diferenca
/* eu chamo ele de bento. ele me chama de garoto. a conta não fecha, e eu já conferi duas vezes */

gus@glyfesse:~/entrevista$ você sempre para um tempão antes de responder. é pra pensar, ou é pra quem perguntou ficar esperando?
/* eu também paro antes de responder, um segundo. a dele é mais comprida. eu medi. não vou dizer quanto */

gus@glyfesse:~/entrevista$ e o sinal do compilador no peito: tem regra pra quando fazer, ou você decide na hroa?
// eu tentei achar o padrão. ainda não achei, e isso me incomoda

gus@glyfesse:~/entrevista$ o que te incomoda mais: código feio que funciona, ou código bonito que não funciona?
// é armadilha. qualquer resposta fala mal de um de nós dois

gus@glyfesse:~/entrevista$ quando a jaci fica do meu lado na dsicussão de linguagem, você faz de conta que não ouviu. você ouviu?
/* ela já me disse que ver ele emburrado é bônus. eu não vou contar isso pra ele. talvez eu conte */

gus@glyfesse:~/entrevista$ você já riu de alguma coisa que eu disse? de verdade, por fora?
// eu acho que não. eu ia lembrar

gus@glyfesse:~/entrevista$ você pensa em latim ou em português?
/* pergunta boba, eu sei. mas metade do que eu penso já sai em c-arcane, e eu nunca perguntei pra ninguém se com os outros é igual */

gus@glyfesse:~/entrevista$ tem alguma coisa nova, nova mesmmo, que você gosta sem precisar de um motivo antigo pra gostar?
/* se ele disser nenhuma, eu acredito. se ele demorar pra dizer nenhuma, eu não acredito */

gus@glyfesse:~/entrevista$ em c-arcane, compilou sem reclamar e a medida bateu, tá pronto. em asmódico, quando é que uma coisa tá pronta?
/* pra mim pronto é número: compilou, mediu, bateu. eu nunca perguntei pra ele o que é pronto quando a resposta não é número */

gus@glyfesse:~/entrevista$ e quando um conjuro asmódico para em silêncio, como você sabe se ele recusou ou se só emperrou?
/* em c-arcane, travar e recusar dão mensagens diferentes. no asmódico os dois chegam como o mesmo silêncio... eu não sei ler esse silêncio, e ele sabe */

gus@glyfesse:~/entrevista$ quando você fica me olhando muito tempo antes de responder, você tá lendo o que eu disse, ou tá me lendo?
// não tem engrenagem nenhuma nessa. eu tirei todas

gus@glyfesse:~/entrevista$ mudando de assnuto: o latão da sua armadura pesa quase o dobro do titânio e, pelo mesmo peso, aguenta bem menos. por que ele tá lá?
// densidade eu sei calcular. o resto dessa conversa, não

gus@glyfesse:~/entrevista$ ...deixa pra la. quanto tempo você leva pra vestir a armadura inteira?
// essa é só sobre armadura. juro que é só sobre armadura

gus@glyfesse:~/entrevista$ das perguntas de hoje, teve alguma que o asmódico teria recusado?
/* essa fica aberta. se ele recusar, pelo menos eu vou saber que foi recusa e não silêncio */
```

---

> **EN (22/12/2026): tradução de agente, vai ao líder.** Nenhuma linha do bloco abaixo está aprovada.

## EN

```
gus@glyfesse:~/entrevista$ i wanted to start with what we argue about the most, but not to argue: c-arcane optimizes before it makes a mistake and asmódico refuses before it makes a mistake. optimizing i udnerstand, it's what i do all day. refusing i still haven't really understood. what does asmódico know that makes it prefer stopping to running and fixing it later?
/* long question on purpose, as always. except with him the trick runs backwards: the more i explain, the longer the answer comes back */

gus@glyfesse:~/entrevista$ another thing ive never understood: comments are there so whoever comes after can understand the code. why are yours in latin?
// he's going to answer in latin. i know he is

gus@glyfesse:~/entrevista$ and tabs instead of spaces: what's the technical reason? and you can't answer "because it's always been that way"
// if he answers that, the point's mine

gus@glyfesse:~/entrevista$ huh?
/* i understood the beginning and i understood the end. the middle had so many subordinate clauses it overflowed my stack... asking again is annoying, pretending i understood is worse */

gus@glyfesse:~/entrevista$ bento, why do you call me lad? theres only a three year difference
/* i call him bento. he calls me lad. the math doesn't add up, and i've already checked twice */

gus@glyfesse:~/entrevista$ you always pause for ages before answering. is it to think, or is it to keep the person who asked waiting?
/* i pause before answering too, for one second. his is longer. i measured. i'm not saying by how much */

gus@glyfesse:~/entrevista$ and the sign of the compiler on your chest: is there a rule for when to make it, or do you decide in the momnet?
// i tried to find the pattern. i haven't found it yet, and that bothers me

gus@glyfesse:~/entrevista$ what bothers you more: ugly code that works, or beautiful code that doesn't work?
// it's a trap. any answer makes one of us look bad

gus@glyfesse:~/entrevista$ when jaci takes my side in the language argumnet, you pretend you didn't hear. did you hear?
/* she already told me seeing him sulk is a bonus. i'm not going to tell him that. maybe i will */

gus@glyfesse:~/entrevista$ have you ever laughed at something i said? for real, on the outside?
// i don't think so. i'd remember

gus@glyfesse:~/entrevista$ do you think in latin or in portuguese?
/* silly question, i know. but half of what i think already comes out in c-arcane, and i never asked anyone if it's the same for other people */

gus@glyfesse:~/entrevista$ is there anything new, acutally new, that you like without needing an old reason to like it?
// if he says none, i believe him. if he takes a while to say none, i don't

gus@glyfesse:~/entrevista$ in c-arcane, if it compiled without complaining and the measurement checked out, it's done. in asmódico, when is something done?
/* for me done is a number: compiled, measured, checked out. i never asked him what done is when the answer isn't a number */

gus@glyfesse:~/entrevista$ and when an asmódico spell stops in silence, how do you know if it refused or if it just jammed?
/* in c-arcane, crashing and refusing give different messages. in asmódico both arrive as the same silence... i don't know how to read that silence, and he does */

gus@glyfesse:~/entrevista$ when you keep looking at me for a long time before answering, are you reading what i said, or are you reading me?
// there aren't any gears in this one. i took them all out

gus@glyfesse:~/entrevista$ changing the subejct: the brass in your armor weighs almost twice as much as the titanium and, for the same weight, it can take a lot less. why is it there?
// density i know how to calculate. the rest of this conversation, i don't

gus@glyfesse:~/entrevista$ ...forget it. how long does it take you to put on the whole armor?
// this one's only about armor. i swear it's only about armor

gus@glyfesse:~/entrevista$ out of today's questions, was there one asmódico would have refused?
/* i'm leaving this one open. if he refuses, at least i'll know it was a refusal and not silence */
```

---

## Notas de produção (internas, não publicar)

### Fontes (leitura somente; nada foi escrito no repositório do jogo, L-00)

Lidas na árvore de trabalho da branch de trabalho do jogo em 21/12/2026, já com o alinhamento de canon que o
líder decidiu nesse dia.

- **Perfil de personalidade:** `docs/narrative/characters/bfp/bento-requiem.md`, voz (linhas 120-126) e
  diretrizes para quem escreve as falas (136-142). O perfil é ferramenta de escrita: nenhum número, fator,
  faceta ou rótulo dele aparece aqui ou na revista.
- **Ficha:** `docs/narrative/characters/bento-requiem.md`, Externo (15-23), Interno (27-34) e Não fazer (85-89).
- **Ficha profunda:** `docs/narrative/deep/characters/bento-requiem.md`, voz (31), o olhar (49), a armadura e
  o escudo (53) e a linguagem (63).
- **Guia de vozes:** `docs/narrative/vozes-party.md`, banter com o Gus (471-535) e o vocativo "garoto" (572).
  As perguntas 1, 2 e 3 ecoam a substância de B1 a B4 sem repetir nenhuma fala; B5 e B6 ficam de fora.
- **Cenas cômicas:** `docs/narrative/comic-reliefs/cena-02-tabulacoes-vs-espacos.md` e
  `cena-08-comentarios-em-latim.md` (perguntas 2, 3 e 9).
- **Gus:** `docs/narrative/characters/gus.md`:18 (a pausa), 106 (na entrevista a fala começa longa e encurta),
  127 (dentro do círculo de confiança do grupo ele é direto, sem a escada), 191 (sentimento só por metáfora
  técnica) e 205 (a origem da pausa, usada no pensamento da pergunta 6).
- **Revista publicada:** `src/content/edicao-5/pt/sec-16.php`:143 e 145 (a Jaci e o Bento emburrado), base da
  pergunta 9 e do pensamento dela.
- **Correções de canon do líder (21/12/2026):** conferidas no material privado da edição; nada foi copiado para
  cá.

**Fato novo para a revista:** a busca em `src/content` não acha nem o nome Asmódico nem o lema dele. Se esta
entrevista sair, é a primeira vez que os dois aparecem impressos.

### O que ficou de fora de propósito (GATE-SPOILER)

Conferir por ponteiro; o conteúdo não se enumera num arquivo versionado. Nenhuma pergunta toca:

- a ficha além do eixo de linguagem: Hero's Journey, as duas mini-quests e os conflitos com o resto do grupo
  (38-71), e as memórias formativas (93-115);
- a ficha profunda nos drives (33-45), na aparência além do que a ficha mostra (49-57), na rotina (69, 75), nas
  relações (77-97) e nas seções 6 a 8;
- `vozes-party.md`:25-38;
- as cenas cômicas fora da 1, da 2 e da 8.

### Perguntas com conferência extra no GATE-SPOILER

Nenhuma nomeia o arco, mas estas são as que mais se aproximam de território fechado, porque quem responde
conhece o canon inteiro:

- **1, 13 e 14:** o lema do Asmódico tem origem contada na ficha (memórias formativas). A resposta defende o
  lema sem contar de onde ele veio. Na 13, a palavra "pronto" pesa também noutro ponto da ficha (115).
- **2:** é a Cena 8; se a entrevista acontece antes dela, o Bento não cede.
- **7:** o gesto e o objeto têm história na ficha profunda (53, 55 e 75); a pergunta trata só de quando o gesto
  acontece.
- **9:** a Jaci só na discussão de linguagem, sem romance (`ROTEIRO-ENTREVISTAS.md`, regra 6) e sem a ficha
  profunda (89).
- **12:** a resposta tem de ser uma coisa pequena, nunca uma mudança de posição; o arco dele não se antecipa
  (ficha 31 e 111).
- **14 e 16:** a resposta fica no ofício e não sai dele (ficha 45; ficha profunda 37, 63 e 135).
- **15:** a leitura que ele faz do Gus não narra a evolução da relação (ficha profunda 43 e 79).
- **17:** vestir a armadura, não o que ele veste em cerimônia (ficha profunda 51).

### Mapa da escada (18 perguntas)

| Fase | Perguntas | Nota |
|---|:--:|---|
| **A (Fachada)** | 1-3 | O eixo, os comentários em latim e a tabulação, encurtando |
| **B (A quebra)** | 4 (`hã?`) | Depois da resposta mais cheia de oração subordinada, que é o que a voz dele promete |
| **C (Descida)** | 5-7 | O "garoto", a pausa e o sinal do compilador |
| **D (O meio)** | 8-12 | Feio contra bonito, a Jaci, o riso, o latim por dentro e a coisa nova |
| **E (Volta ao sério)** | 13-14 | Quando uma coisa está pronta, e o silêncio que não diz o que é |
| **F (Clímax)** | 15 | O olhar demorado, **sem nenhum erro de digitação** |
| **G (Fuga)** | 16-17 | O latão e o tempo de vestir a armadura; a fala volta a crescer |
| **H (Fecho)** | 18 | Aberta, e devolve ao Bento a recusa como resposta possível |

### Erros de digitação (só da mão)

`intiero` (1), `comentario` (2), `diferenca` (5), `hroa` (7), `dsicussão` (9), `mesmmo` (12), `assnuto` (16) e
`la` (17): 8 erros em cerca de 350 palavras de fala (estimativa, não contagem palavra a palavra). As perguntas
13, 14 e 15 não têm nenhum, nem os pensamentos, como na #7. Nenhuma fala nem pensamento termina em ponto final.

### Contagem e marca (R4)

18 perguntas e 18 pensamentos, um para um. Em `/* */`: 1, 4, 5, 6, 9, 11, 12, 13, 14 e 18 (10). Em `//`: 2, 3,
7, 8, 10, 15, 16 e 17 (8). A conta é sobre o texto sem a marca, como o conversor faz
(`scripts/conversor/voz.php`:58-65 e `scripts/conversor/travas.php`:72-76); o main confirma rodando o conversor.

### Refrões da série

Os pensamentos das perguntas 1, 4, 11, 16, 17 e 18 repetem o formato dos refrões da #4, da #5 e da #7 com
palavras novas. Só o "hã?" foi canonizado pelo líder; os outros nunca foram decididos. As versões literais estão
em `docs/content/edicao-7-entrevista-brunus-perguntas.md` (linhas 29, 41, 48, 86, 90 e 94), se o líder preferir
repetir.

### Fato e inferência

As leituras internas do Gus sobre o Bento (a pausa medida, o olhar que lê, o pensar em C-Arcane) são inferência
deste rascunho a partir da ficha profunda (49) e do perfil (122-126). Nenhuma vira canon antes de o líder aprovar.

### Pendências

- **GATE-CONTEUDO:** toda fala e todo pensamento do Gus (L-08), em especial o pensamento da pergunta 6, que conta
  por que o Gus pausa (`gus.md`:205).
- **GATE-SPOILER:** obrigatório, com conferência extra nas perguntas listadas acima.
- **Antes de despachar ao agente do Bento:** extrair só o bloco pt-BR (da cerca de abertura à de fechamento),
  tirar os pensamentos com `grep -vE '^(//|/\*)'` e confirmar 0 em `grep -cE '^(//|/\*)'` e em `grep -c '\*/'`
  sobre esse extrato. O agente do Bento não recebe o cabeçalho nem estas notas.
- **EN:** depois da aprovação do pt-BR.
