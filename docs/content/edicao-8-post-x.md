# APROVADO pelo líder em 22/12/2026: versão A, sem o nome; link /pt/?ed=8 nas duas línguas. Quem posta é o líder: lançamento da Edição #8, "Pronto Não É Pronto" (item de board: `ED8-PAUTA`)

> **RASCUNHO v1. Vai ao líder para aprovação (passo 7 do `PIPELINE-EDICAO.md` §1.5, "aprovar postagem X"). Não publica nada. Quem posta no X é sempre o líder (passo 8).**
>
> Escrito em 2026-12-22 (data do ambiente da sessão). A sessão não tinha Bash, então `date` não foi consultado e o texto não carrega hora. A contagem de caracteres foi medida com a ferramenta Grep (ver Verificação).
>
> Fontes lidas antes de escrever: `docs/editorial/PIPELINE-EDICAO.md` §1.5; `docs/editorial/LANCAMENTO-EDICAO-7.md` (molde de forma), `docs/editorial/LANCAMENTO-EDICAO-6.md` e `docs/editorial/LANCAMENTO-EDICAO-5.md`; o publicado da #8 em `src/content/edicao-8/pt/` (seções 3, 4, 5, 6, 7, 8, 9, 12, 17, 18 e 19) e em `src/content/edicao-8/en/` (seções 4 e 7); `docs/content/edicao-8-editorial.md` (blocos pt e EN e Notas); a entrada da #8 em `data/edicoes.php` (o dek); o card `public_html/assets/edicao-8/og-edicao-8.jpg`; `docs/editorial/PAUTA-EDICAO-8.md` (§0 a §2 e as decisões de 22/12/2026); `docs/editorial/BRIEFS-EDICAO-8.md` (travas T1 a T14); `GODS_LAWS.md` do site (L-01, L-08, L-09, L-15, L-24 e L-25); e as memórias `reference_registro_lancamentos`, `reference_primeiro_post_x`, `voz_prompt_shell`, `canon_gus_ahsd_personalidade`, `a_voz_do_site`, `reference_titulo_gus_dragon`, `parecer_marketing_canal_ia` e `reference_disclosure_ia_e_licenca`.

---

## Antes de aprovar (para o líder e para o main)

1. **A decisão desta rodada: o nome do Gus Dragon no post.** Nenhum post de lançamento guardado, da #1 à #7, o nomeou, nem o da #5, cuja reportagem de capa também era achado dele (aquele post dizia só "a segunda sabia onde procurar"). Em 22/12/2026, por volta das 11:40, o líder escolheu "Crédito completo" na Carta da #8, em vez da forma sem nome (`PAUTA-EDICAO-8.md:765`). O consentimento do responsável registrado no mesmo dia, por volta das 09:35 (`PAUTA-EDICAO-8.md:702`), cobre o crédito dentro da edição; nada no registro o estende ao X. Por isso, três versões, que só diferem no bloco do root:
   - **A (recomendada): sem o nome.** O pensamento do root aponta para a reportagem de capa ("conta de quem foi o achado"), onde está o crédito completo, como também na Carta, na Galeria e no Expediente.
   - **B: com o crédito completo**, uma vez, na fala do root, na forma da T3 ("Gus Dragon, playtester, Revisor Adversarial de Design"), e com a frase do próprio root na regra reescrita como pensamento dele.
   - **C: com o crédito completo, sem a frase do root**: o pensamento dele retoma o fecho da Reportagem.

   Em B ou C, o apelido entra num post de lançamento pela primeira vez: ele não aparece em nenhum dos guardados, da #1 à #7 (`resources/historico_do_site/canal_x/` e `docs/editorial/LANCAMENTO-EDICAO-5.md` a `LANCAMENTO-EDICAO-7.md`). Nas três: zero palavras do Gus Dragon (o título e o corpo da issue 11 ficam só na Reportagem) e zero usuário de GitHub dele.
2. **A frase do root em B é verbatim.** "ele achou muito pouco 8h e concordo com ele" é a frase impressa na Reportagem (`src/content/edicao-8/pt/sec-04.php:38`), com o "Ele" do início em minúscula; a EN usa a tradução impressa (`src/content/edicao-8/en/sec-04.php:38`). É a primeira vez que palavras escritas pelo root na regra do jogo iriam ao X. O "ele" é o Gus Dragon, por isso a frase só existe na versão com o nome.
3. **Ordem do release.** A #8 está publicada: `data/edicoes.php`, entrada da #8, estado `publicada`; o registro de lançamentos marca o deploy em 22/12/2026, 11:46. O fetch desta rodada de `https://gusworld.site/pt/?ed=8` devolveu a banca com "Pronto Não É Pronto", "nº 8", a #8 como "nova" e "8 edições publicadas". As meta tags `og:` não vieram no fetch, então não foram lidas. Antes de postar, conferir a prévia do card (a imagem que o X mostra embaixo do link) na caixa de composição do X.
4. **Card.** O card que aparece no X é `public_html/assets/edicao-8/og-edicao-8.jpg` (e `og-edicao-8-en.jpg` na versão en). Ele já mostra o título, o dek e a linha "// por Gus, que ainda não chama nada disso de pronto": nenhum dos três se repete no post. A miniatura da capa dentro do card é arte gerada por IA (Grok Imagine), declarada no Expediente (`src/content/edicao-8/pt/sec-19.php:13`) e no rodapé (`src/i18n/pt.php:264`).
5. **Declaração de IA.** O post não declara, por decisão do líder de 05/09/2026 (memória `reference_disclosure_ia_e_licenca`). Nenhuma frase foi acrescentada, e não há versão "com declaração", porque a pergunta já foi respondida.
6. **Título no corpo.** Nenhuma das três versões traz "Pronto Não É Pronto", como os posts da #5, da #6 e da #7.
7. **Repetição.** Nenhuma frase da Carta, do dek ou do card entra igual. A fala do Gus reescreve imagens da Carta (a conta de quanto falta; tirar da conta o que chamam de pronto). "a conta saiu maior" é inferência minha: o "tudo" maior e o "pronto" menor da Carta dão uma conta maior. O pensamento do Gus junta os pensamentos 3 e 4 da Carta e repete deles só o pedaço "uma parte de mim gostou".
8. **"campanha" sem "principal".** A Reportagem diz "4 a 8 horas de campanha principal" (`sec-04.php:6`); o post diz "4 a 8 horas de campanha". A forma inteira custa 10 caracteres.
9. **O número antes do caractere 280.** Em A, "4 a 8 horas" ocupa as posições 252 a 262 do post, para o caso de a linha do tempo do X mostrar só o começo de um post longo (comportamento não conferido nesta rodada).
10. **Aviso ao Gus Dragon.** A L-15 do site pede aviso a ele quando a edição sai. Esse texto não foi escrito, porque não estava no pedido. Decisão do main.
11. **Hora e contagem.** Sem Bash, a hora não foi medida (L-04 do site). A contagem é da ferramenta Grep (Verificação); o número que vale é o que a caixa de composição do X mostrar.
12. **Erro de digitação.** Zero, como nos moldes da #5, da #6 e da #7.
13. **Onde este arquivo mora.** Os textos aprovados da #5, da #6 e da #7 estão em `docs/editorial/LANCAMENTO-EDICAO-N.md`, e o registro de lançamentos aponta para lá. Este foi escrito em `docs/content/edicao-8-post-x.md`, pela ordem do main; seguir o molde é trocar nome e pasta.

---

## Texto 1: o post do X, recomendado (A, sem o nome)

**Forma do molde #7:** prompt `gus@glyfesse:~$` (fala solta, sem seção, por isso `~`); fala; `//` logo abaixo; linha em branco; `root@glyfesse:~$`; `//`; linha em branco; link. Acentuação completa nas duas vozes. Fala do Gus sem ponto final, com reticências. Cada `//` cabe numa linha de até 72 caracteres.

**Trava de L-08 e L-07 registrada:** a fala e o pensamento do Gus são preenchimento meu (L-07 global), escritos a partir de imagens da Carta aprovada, e vão ao líder (L-08 do site e T7). A fala e o pensamento do root também vão ao líder (T7). Travas de L-25 conferidas: a fala do Gus não tem palavra de produção (nada de pixel, sprite, commit, repositório, build) e não tem a palavra "jogo". Sem nome real, sem usuário de GitHub, sem marcação de pessoa, sem travessão, meia-risca, ponto de exclamação ou emoji. Nada posterior a 11/10/2026, 15:23 (T1); nada sobre quem pôs o número nem de onde ele veio (T14); nenhuma frase de sessão de IA (T2).

**Fatos do root, com a fonte:** "a regra dava 4 a 8 horas de campanha" (`sec-04.php:6`); "pouco para o tamanho do jogo" (`:24`); "seguia escrito em seis documentos e saiu deles em 5 de setembro" (`:26` e `:32`; `sec-07.php:14`); "em 11 de outubro, a regra foi reescrita" (`:36`); "de quem foi o achado" (`:26`, "isso é um achado teu", e `:28`).

```
gus@glyfesse:~$ Glyfesse #8 no ar. eu fazia a conta de quanto falta e tirava dela tudo o que alguém chamava de pronto... nesta edição, a conta saiu maior
// mais caminho pela frente. uma parte de mim gostou, a outra não

root@glyfesse:~$ a regra dava 4 a 8 horas de campanha, pouco para o tamanho do jogo. o número seguia escrito em seis documentos e saiu deles em 5 de setembro. em 11 de outubro, a regra foi reescrita
// a reportagem de capa conta de quem foi o achado

https://gusworld.site/pt/?ed=8
```

**Contagem: 495 caracteres, com a URL contada como 23.** Passa de 280, então exige conta X Premium (premissa confirmada em 25/07/2026 e usada nos moldes #5 a #7).

### Versão EN (escrita por referência, não postada)

Mesmo padrão do PT, com o "I" maiúsculo, como no post EN da #7. Termos da EN impressa da #8: "count", "done" e "path" (Carta); "4 to 8 hours", "the rule", "six documents", "cover story" e "finding" (Reportagem). O link segue `/pt/?ed=8`, como manda o `PIPELINE-EDICAO.md` §1.5. Se o líder preferir `/en/?ed=8` na versão en, a troca é de uma linha.

```
gus@glyfesse:~$ Glyfesse #8 is up. I kept a count of how much is left and subtracted everything someone called done... in this issue, the count came out bigger
// a longer path ahead. part of me liked it, the other part didn't

root@glyfesse:~$ the rule gave the campaign 4 to 8 hours, too little for the size of the game. the number was still written in six documents and left them on September 5. on October 11, the rule was rewritten
// the cover story tells whose finding it was

https://gusworld.site/pt/?ed=8
```

**Contagem EN: 507 caracteres, com a URL como 23.**

---

## Alternativa B: com o crédito completo e a frase do root

Muda só o bloco do root; a fala e o pensamento do Gus são os de A. A ordem segue a da Reportagem: o número já tinha caído da regra e só sobrevivia nos documentos quando o Gus Dragon entra (`sec-04.php:24` e `:26`), sem dizer quem o derrubou (T14). Fontes novas: a issue de 5 de setembro (`sec-04.php:12`); o argumento de escopo (`:20`), na forma aprovada da Carta, "mostrou que não cabia nesse tempo" (`sec-03.php:6`); a saída dos documentos no mesmo dia (`sec-04.php:32`); o pensamento é a frase do root, verbatim (`:38`; item 2 do topo).

```
gus@glyfesse:~$ Glyfesse #8 no ar. eu fazia a conta de quanto falta e tirava dela tudo o que alguém chamava de pronto... nesta edição, a conta saiu maior
// mais caminho pela frente. uma parte de mim gostou, a outra não

root@glyfesse:~$ a regra dava 4 a 8 horas de campanha. o número já tinha caído dela, mas seguia escrito em seis documentos. em 5 de setembro, o Gus Dragon, playtester, Revisor Adversarial de Design, mostrou que o jogo não cabia nesse tempo, e o número saiu deles no mesmo dia. em 11 de outubro, a regra foi reescrita
// ele achou muito pouco 8h e concordo com ele

https://gusworld.site/pt/?ed=8
```

**Contagem: 609 caracteres.**

```
gus@glyfesse:~$ Glyfesse #8 is up. I kept a count of how much is left and subtracted everything someone called done... in this issue, the count came out bigger
// a longer path ahead. part of me liked it, the other part didn't

root@glyfesse:~$ the rule gave the campaign 4 to 8 hours. the number had already fallen from the rule but was still written in six documents. on September 5, Gus Dragon, playtester, Adversarial Design Reviewer, showed the game didn't fit in that time, and the number left those documents the same day. on October 11, the rule was rewritten
// he thought 8h was way too little and I agree with him

https://gusworld.site/pt/?ed=8
```

**Contagem EN: 649 caracteres.**

## Alternativa C: com o crédito completo, sem a frase do root

Igual a B, com outro pensamento do root: ele retoma o fecho da Reportagem (`sec-04.php:42`, "nem se, desta vez, a regra ficou pronta") e o pensamento do root no post da #7 ("a reportagem para no ponto em que a regra já estava escrita").

```
gus@glyfesse:~$ Glyfesse #8 no ar. eu fazia a conta de quanto falta e tirava dela tudo o que alguém chamava de pronto... nesta edição, a conta saiu maior
// mais caminho pela frente. uma parte de mim gostou, a outra não

root@glyfesse:~$ a regra dava 4 a 8 horas de campanha. o número já tinha caído dela, mas seguia escrito em seis documentos. em 5 de setembro, o Gus Dragon, playtester, Revisor Adversarial de Design, mostrou que o jogo não cabia nesse tempo, e o número saiu deles no mesmo dia. em 11 de outubro, a regra foi reescrita
// a reportagem para aí, sem dizer se a regra ficou pronta

https://gusworld.site/pt/?ed=8
```

**Contagem: 621 caracteres.**

```
gus@glyfesse:~$ Glyfesse #8 is up. I kept a count of how much is left and subtracted everything someone called done... in this issue, the count came out bigger
// a longer path ahead. part of me liked it, the other part didn't

root@glyfesse:~$ the rule gave the campaign 4 to 8 hours. the number had already fallen from the rule but was still written in six documents. on September 5, Gus Dragon, playtester, Adversarial Design Reviewer, showed the game didn't fit in that time, and the number left those documents the same day. on October 11, the rule was rewritten
// the story stops there, without saying whether the rule is done

https://gusworld.site/pt/?ed=8
```

**Contagem EN: 658 caracteres.**

---

## Verificação

Contagem do Texto 1 (A, PT), por bloco. Medida com a ferramenta Grep sobre uma cópia das linhas (padrão `.{1,10}` com `-o`, que corta cada linha em pedaços de 10 caracteres; letra acentuada conta 1, como no X):

| Bloco | Caracteres |
|---|---|
| Fala do Gus (`gus@glyfesse:~$ ...`) | 153 |
| Pensamento do Gus (`// ...`) | 65 |
| Fala do root (`root@glyfesse:~$ ...`) | 198 |
| Pensamento do root (`// ...`) | 50 |
| Quebras de linha (6) | 6 |
| Link (contado como 23) | 23 |
| **Total** | **495** |

As outras versões, pelo mesmo método:

| Versão | Fala do Gus | `//` do Gus | Fala do root | `//` do root | Quebras | Link | Total |
|---|---|---|---|---|---|---|---|
| A, EN | 159 | 66 | 208 | 45 | 6 | 23 | 507 |
| B, PT | 153 | 65 | 316 | 46 | 6 | 23 | 609 |
| B, EN | 159 | 66 | 339 | 56 | 6 | 23 | 649 |
| C, PT | 153 | 65 | 316 | 58 | 6 | 23 | 621 |
| C, EN | 159 | 66 | 339 | 65 | 6 | 23 | 658 |

Pensamentos sem a marca `// `: o maior tem 63 caracteres (o do Gus em EN), abaixo do limite de 72.

Conferências no arquivo, com a ferramenta Grep (depois de escrito):

- Travessão longo (U+2014) e meia-risca (U+2013), como caractere ou como entidade HTML, e ponto de exclamação: 0 no arquivo inteiro.
- Emoji: 0 no arquivo inteiro.
- Usuário de GitHub e nome de batismo de menor: 0 no arquivo inteiro. O nome do usuário não é repetido aqui.
- "Dragon": 0 nos blocos de A; 1 em cada bloco de B e de C (PT e EN), sempre com os dois papéis. Fora dos blocos, só nas notas.
- "Bento", "Brunus" e o nome da ferramenta de IA do texto: 0 nos blocos de post.
- "jogo" e palavras de produção (pixel, sprite, commit, repo, build) nas falas e pensamentos do Gus: 0.
- Link: `https://gusworld.site/pt/?ed=8`, uma vez em cada bloco.

---

## O que eu NÃO toquei

Não usei git (sem commit, sem `git add`). Não postei nada. Não alterei `data/`, `src/`, `public_html/` nem nenhum outro arquivo do projeto: o único tocado é este. Fora do projeto, só uma cópia de rascunho das linhas, usada para a contagem.
