# Edição #8 · Seção 7 · Cemitério das Ideias Mortas

> RASCUNHO v1, submeter ao líder. Escrito pelo `technical-writer` em 21/12/2026, por volta de 23:15, a partir do brief §4.7 de `docs/editorial/BRIEFS-EDICAO-8.md` (linhas 486 a 501, com a ordem de serviço comum da §3.2), da pauta rev. 1 (D3, D8 e a PQ4, na §16) e da tabela verificada privada (`VER`, em `resources/arquivo_pessoal_petrus/edicao-8/`, fora do versionamento). Cortado contra a Reportagem v2 (`docs/content/edicao-8-reportagem.md`).
> Voz: revista, a voz meta do editor, impessoal, como na #7. A única fala de personagem é a linha de prompt do molde da #7, que vai ao líder (T7).
> Uma lápide (D8): o "4 a 8 horas". Sem data de nascimento, no registro desde 21/08, morte em 05/09 (PQ4). A pedra não afirma a origem do número (D3, T14).
> O epitáfio é do líder (D8). O lugar dele fica com o marcador do epitáfio, sozinho na linha, uma vez por língua. Nenhum epitáfio foi escrito aqui; as propostas foram ao main no relatório da tarefa, fora deste arquivo.
> Molde: `src/content/edicao-7/pt/sec-07.php` e `docs/content/edicao-7-cemiterio.md` (a pedra com `&#8224;`, a ponte de uma linha, a assinatura do fim).

---

## pt-BR

`gus@glyfesse:~/cemiterio$ cemitério das ideias mortas`

Como a pedra do "Windows por último", na #7, esta não tem data de nascimento.

### 4 a 8 horas
**No registro desde 21/ago/2026 · &#8224;05/set/2026**
*Aqui jaz um número.*  
*Saiu dos documentos. Segue no registro.*

O que houve antes de 21 de agosto, esta pedra não afirma. A data da morte é 5 de setembro, o dia em que o número saiu de seis documentos do jogo. A reportagem de capa conta como foi.

Esta seção só cuida da pedra.

---

## EN

`gus@glyfesse:~/cemiterio$ graveyard of dead ideas`

Like Issue #7's stone for "Windows last", this one has no date of birth.

### 4 to 8 hours
**On record since Aug 21 2026 · &#8224;Sep 05 2026**
*Here lies a number.*  
*It left the documents. It stays on the record.*

What happened before August 21, this stone does not state. The date of death is September 5, the day the number left six of the game's documents. The cover story tells how it happened.

This section only looks after the stone.

---

## Notas de produção (internas, não publicar)

### 1. Status e o que está em aberto

- **Epitáfio (D8): do líder.** O marcador do epitáfio ocupa a linha do epitáfio, logo abaixo da linha das datas, onde a #7 tinha a citação (`docs/content/edicao-7-cemiterio.md:28` e `:53`). Aparece uma vez no pt-BR e uma no EN, e em nenhum outro lugar deste arquivo. Nenhum epitáfio foi escrito; as propostas foram ao main no relatório, fora do arquivo. Quando o líder escrever, o texto entra na forma da #7 (citação, uma linha por frase) e o marcador sai.
- Precisão do main (21/12/2026 23:30): 'seis documentos', porque um relatório de processo do jogo ainda cita o número; a formulação da PQ4 fica para o líder ratificar.
- **Linha de prompt (T7, submeter ao líder).** A mesma da #7, nas duas línguas (`src/content/edicao-7/pt/sec-07.php:6`; `src/content/edicao-7/en/sec-07.php:6`). Nenhum pensamento novo.
- **Linha das datas, para a montagem (sugestão, não decisão).** No `.md` ela vai numa linha só, com `·`, como a pedra 2 da #7. O `.lapide-datas` empilha os `<span>` (`public_html/assets/css/edicao.css:423-427`); dois `<span>`, um com "No registro desde 21/ago/2026" e outro com `&#8224;05/set/2026`, leem como as pedras da #3 à #6 e não dependem de caber numa linha em 390px. A montagem decide, com print do `qa-engineer`.
- **EN:** vai ao líder junto com o pt.

### 2. Fontes e marcação FATO / INFERÊNCIA

| # | No texto | Fonte | Marcação |
|---|---|---|---|
| 1 | A pedra do "Windows por último", na #7, não tem data de nascimento | `src/content/edicao-7/pt/sec-07.php:24-26` (a linha das datas, `:25`, traz a frase de idade e a morte, `&#8224;03/set/2026`); `src/content/edicao-7/en/sec-07.php:24-26` | FATO (publicado) |
| 2 | O nome da pedra, "4 a 8 horas" | `VER:21` (a regra, na linha 514 do arquivo de leis do jogo no commit de fundação); `PRIV/fontes/gods-laws-81a8ef1.md:514` | FATO (o conteúdo da regra, não uma contagem) |
| 3 | "No registro desde 21/ago/2026" | `VER:21`, só o fato de commit (81a8ef1, 21/08 22:13 -03); `PRIV/fontes/contagens.md:8` (2026-08-21 22:13:24 -0300); a forma é a da PQ4 (`docs/editorial/BRIEFS-EDICAO-8.md:695`; pauta §16) | FATO de commit. A conclusão de `VER:21` não entrou (T14) |
| 4 | "O que houve antes de 21 de agosto, esta pedra não afirma" | D3 e T14 (`docs/editorial/BRIEFS-EDICAO-8.md:155-160`); o motivo está nas ressalvas `VER:55-60`, em especial `VER:58` | Não é fato: é o limite da D3, dito pela pedra. Mesma forma da linha da D3 da Reportagem (`docs/content/edicao-8-reportagem.md:40` e `:88`), de propósito |
| 5 | †05/set/2026; "o dia em que o número saiu dos documentos do jogo" | `VER:22` (42531a9, 05/09 16:55 -03); `PRIV/fontes/jogo-log-0409-1110.txt:123` (42531a9, 2026-09-05 16:55:52 -0300, "apaga do corpus o numero de duracao de campanha revogado"); a data da morte é a da PQ4 | FATO para os três trechos conferidos em `VER:22`. "Dos documentos do jogo", no geral, segue a mensagem do commit e a Reportagem (`docs/content/edicao-8-reportagem.md:42`). A hora não vai à pedra |
| 6 | "A reportagem de capa conta como foi" | `docs/content/edicao-8-reportagem.md` | Ponteiro |
| 7 | "Esta seção só cuida da pedra" | assinatura da série: `src/content/edicao-6/pt/sec-07.php:28` e `src/content/edicao-7/pt/sec-07.php:32` (en: os mesmos números de linha) | Forma da casa |

Inferência carregada como fato: nenhuma.

### 3. Números impressos

| Número | Onde | Fonte |
|---|---|---|
| #7 | a ponte | `src/content/edicao-7/pt/sec-07.php:24-26` |
| 4 a 8 / 4 to 8 | o nome da pedra (o conteúdo da regra, não uma contagem) | `VER:21`; `VER:22` |
| 21/ago/2026; 21 de agosto; Aug 21 2026; August 21 | a linha das datas e o corpo | `VER:21`; `PRIV/fontes/contagens.md:8` |
| 05/set/2026; 5 de setembro; Sep 05 2026; September 5 | a linha das datas e o corpo | `VER:22`; `PRIV/fontes/jogo-log-0409-1110.txt:123` |

Nenhuma contagem se imprime; a T10 não se aplica.

### 4. Decisões de redação e o que ficou de fora

- **A ponte rima pela forma.** A pedra da #7 com que esta rima (`src/content/edicao-7/pt/sec-07.php:26`) também não tem data de nascimento, e é isso que a ponte diz. A pedra da #7 é chamada pelo nome, não pelo epitáfio (o brief: "sem repeti-la"). Não pus "nunca foi dada" ao lado de "parecia decidido": juntas, as duas frases dariam a entender que ninguém escolheu o número, que é a origem que a D3 não afirma (decisão do líder registrada em `docs/content/edicao-8-reportagem.md:124`).
- **D3 e T14.** Nada sobre quem pôs o número na regra nem de onde ele veio. Nenhuma palavra de nascimento além de "não tem data de nascimento", e nada de "primeira aparição" no texto publicável: o histórico anterior a 21/08 não foi conferido (`VER:58`), então "primeira" afirmaria algo sobre antes de 21/08. O 21/08 entra só como o fato de commit da D3, na pedra e na frase do limite.
- **Fora, de propósito (T1 e o brief §4.7):** a queda da regra antes de 05/09 (`VER:17`, `VER:18`), que não está entre os fatos do brief e cuja data a PQ4 recusou como morte; a reescrita da regra (`VER:52`, 07d3667), disponível no brief e não usada, porque uma terceira data competiria com a da morte (a PQ4 também recusou essa); a hora da saída dos documentos; qualquer contagem de linhas ou de documentos (`PRIV/fontes/contagens.md` §3); identificador de regra e hash de commit, que o texto publicável da revista não expõe.
- **O Gus Dragon não aparece aqui.** O achado dele é a Reportagem (L-24, T3): uma linha dele dentro desta peça seria crédito em peça alheia. A pedra também não liga a saída dos documentos à issue dele, como a Reportagem (Notas de lá, seção 5: a remoção vai só como sequência).
- **Voz.** Revista, voz meta do editor, impessoal, sem "eu", como na #7. "Documentos do jogo" é registro de produção na voz da revista, como "repositórios" na #7; nenhum personagem fala disso (T8, L-25).
- **Datas.** Na pedra, o formato das anteriores: `21/ago/2026` e `05/set/2026` (o zero à esquerda, como `03/set/2026` na #7); EN `Aug 21 2026` e `Sep 05 2026`. No corpo, por extenso, sem ordinal no EN. A cruz é a entidade `&#8224;`, nunca travessão; o separador é o ponto médio da pedra 2 da #7.
- **Aspas no nome da pedra da #7** ("Windows por último", "Windows last"): escolha minha, para o leitor ler como nome. A #7 não citou pedra pelo nome em prosa.
- **Porte.** Contado pelo método da régua A12 do brief (as linhas entre `## pt-BR` e `## EN`, menos as linhas de cabeçalho `## `, por `wc -w`; o mesmo método dá 175 para a #7): ver a seção 5. Teto proposto: 100.

### 5. Verificações (passo 5 comum e aceite do brief §4.7)

Rodadas em 21/12/2026, por volta de 23:20, sobre este arquivo; os comandos e as saídas estão no relatório ao main.

- Travessão e meia-risca, como caractere e como entidade HTML: 0 no arquivo inteiro.
- As palavras proibidas da T2 e do brief §4.1, mais as de estado e de conserto dos aceites da Reportagem e da Galeria, por busca de palavra inteira e sem caixa: 0 cada. A lista vai no relatório, para esta seção não acender a própria busca.
- O marcador do epitáfio: 2 no arquivo, 1 no bloco pt-BR e 1 no EN (busca ancorada na linha inteira). Ele contém o nome curto que o aceite do brief §4.7 e a varredura do M8 procuram, e a busca pelo nome curto também dá 2.
- `## pt-BR` e `## EN`: 1 cada. Emoji: 0. Arroba seguida de letra: só as duas linhas de prompt da casa.
- Nos blocos publicáveis: nenhum identificador de regra, nenhum hash, nenhuma menção ao Gus Dragon, nenhuma palavra de origem ou de decisão; as únicas datas são 21/08 e 05/09.
- Trechos de quatro palavras em comum com o texto do Gus Dragon (título e corpo da abertura da issue 11, `PRIV/fontes/issue-11.txt`, linhas 1 e 4), sem acento e sem caixa: 0.
- Porte, pelo método da régua A12: pt-BR 77 palavras; EN 75 (o mesmo método dá 175 para a #7). Só o texto ao leitor, sem a linha `---` e sem o marcador: pt-BR 75; EN 73.

### 6. Perguntas em aberto (não decidi nada)

1. O epitáfio (D8), do líder: as propostas estão no relatório ao main.
2. A ponte: a rima pela forma (no arquivo) ou uma das alternativas do relatório.
3. A frase do limite da D3, logo depois da pedra: fica como está (a mesma forma da linha da D3 da Reportagem) ou dá lugar à fórmula da #7, "Esta pedra só marca as datas. A reportagem de capa conta o resto." (en: "This stone only marks the dates. The cover story tells the rest."). Se o epitáfio escolhido já disser que a pedra não afirma a origem, a frase sai de qualquer jeito.
4. A linha de prompt, reusada da #7 (T7).
5. "No registro desde 21/ago/2026": o histórico anterior a 21/08 não foi conferido (`VER:58`). A frase do limite já diz que a pedra não afirma o que houve antes; se o líder quiser, o main confere esse histórico antes do GATE-CONTEUDO.
