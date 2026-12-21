> **LAW OF LAWS, PRIOR EVEN TO LAW ZERO.** **Data:** ordem do líder, 22/08/2026, adotada aqui em 24/08/2026 por ordem dele: *"veja a L-19... depois quero o mesmo modelo aqui"*.
>
> Do not break, relax, reinterpret or "adapt to the case" any law in this file on your own: only the leader breaks a law, and not even his direct order waives the confirmation. Before carrying out the break, name the law, quote its text, say what it protects and what is lost by breaking it, and ask via `AskUserQuestion` whether that is really what he wants. **Faced with a request to AMEND or REVOKE a law, argue AGAINST it first, always and without exception**, with concrete reasons, the problem the law exists to prevent, the trade-offs of the change and what is left unprotected after it, and only then put to him via `AskUserQuestion` the choice between **confirming** the amendment and **cancelling** it. Do not accept haste, apparent obviousness, "he already ordered it once" or approval given in another context in place of that confirmation, and never take silence as consent.

# GODS_LAWS.md: site_gusworld (the Glyfesse magazine)

> Express orders from the leader (petrus). Execute this file, do not declare it: check each law's **trigger** **at the moment of action**, not at the end.

## Usage protocol (mandatory)

1. **Before acting**, scan the "Trigger" column of the index below; if a trigger matches what you are about to do, read the whole law before the first command, not after.
2. **When dispatching a subagent**, paste into the task prompt the full text of the laws whose trigger matches it, plus the absolute path of this file, because a subagent **does not inherit** this context and will not read on its own.
3. **When reporting to the leader**, say which law you applied and how, if you touched an area that has a law, because silence does not prove compliance.
4. **Record the new law here the instant the leader gives it**, with the date and his text verbatim in quotes, without waiting for "a better moment".
5. **Do not revoke, relax or reinterpret a law**: only the leader does that, and even he confirms via `AskUserQuestion` after hearing the argument against. When in doubt about a law's reach, ask via `AskUserQuestion` before acting.
6. In a conflict between a law here and any other document (manual, memory, habit, the agent's preference), **follow the law here**.

## Trigger index

| Law | Trigger: fires when you are about to... |
|---|---|
| [L-00](#l-00) | touch any file of the game |
| [L-01](#l-01) | version anything, in any repo |
| [L-02](#l-02) | version an image derived from a screen capture |
| [L-03](#l-03) | need something from the leader, or have more than one option |
| [L-04](#l-04) | write any message to the leader |
| [L-05](#l-05) | carry out any product, code or text work |
| [L-06](#l-06) | deliver anything VISUAL to the leader |
| [L-07](#l-07) | use any technical term in a message to the leader |
| [L-08](#l-08) | write any line or thought of Gus |
| [L-09](#l-09) | write anything that goes public |
| [L-10](#l-10) | create a `LICENSE`, a header, or serve an asset |
| [L-11](#l-11) | think about `git push` or about publishing the site |
| [L-12](#l-12) | verify anything rendered |
| [L-13](#l-13) | write any interactive piece |
| [L-14](#l-14) | close work that matches an item of the table |
| [L-15](#l-15) | the leader approves, rejects or changes something, or a high-priority item closes |
| [L-16](#l-16) | open a session, or need to talk to another project |
| [L-17](#l-17) | write a new section, partial, CSS or document |
| [L-18](#l-18) | see a rule, item or document that the leader revoked |
| [L-19](#l-19) | answer the leader, or bring him a finding |
| [L-20](#l-20) | publish an edition |
| [L-21](#l-21) | close a milestone, or notice the time |
| [L-22](#l-22) | install, remove or update a system package |
| [L-23](#l-23) | state that something is done, clean or verified |
| [L-24](#l-24) | see anything coming from Gus Dragon, in any channel of the bus |
| [L-25](#l-25) | write a line or thought of ANY character of the game |

---

## L-00

**Data:** desde a fundação do projeto, reafirmada continuamente. **Fonte:** `CLAUDE.md` da raiz, verbatim: *"**`Projects/gusworld/` é READ-ONLY** — proibido modificar sem autorização expressa."*

Use the game repository (`Projects/GusWorld/`) only as a **reading source**: read freely, because almost all of the magazine's material comes from there, and **do not write** to it in any way (editing or creating a file, committing, touching a branch, running a script that writes).

Treat this law as the ZERO, because an error here cannot be undone by the magazine: a site agent that "fixes" something in the game tampers with another session's work, with its own laws and state and perhaps with uncommitted work in the tree at that moment.

To change something in the game, use the **bus** (L-16), not the editor; for data that is not publishable, **ask the leader** (L-03). Apply the same to `Projects/GlintFx/` and `Projects/gusworld_mapeditor/`, sister sessions, not our territory.

## L-01

**Data:** regra permanente, reforçada em 2026-08-04 e em 2026-07-18. **Fonte:** `CLAUDE.md` da raiz e o `PROTOCOL.md` do bus, verbatim: *"nome de batismo de menor e segredo/token nunca são versionados — nem em repo privado. A regra do líder é sobre **versionar** (privado pode virar público, ser compartilhado, vazar)."*

Never put in a versioned file, in any repository, public or private:

1. **The given name of the leader's son.** Write it **exclusively** as **"Gus Dragon"**, without exception, not in a comment, not in a file name, not in a commit message.
2. **A secret, token, key or credential**, not even in an example, not even "just to test".
3. **A third party's personal data**: a friend's name, e-mail, phone, address. Put in a friend's name only with explicit consent, asked of the leader.

Do not reason "the repo is private, so it is fine": the rule is about **versioning**, not about publicity, because a private repository becomes public, is cloned, is shared and leaks, and what enters the history stays in the history.

Before committing something that involves a person, scan the content. If you find it in material already versioned, **do not fix it with a normal commit**: read L-23 and treat it as a history leak.

## L-02

**Data:** 2026-07-18, após incidente real. **Fonte:** memória `feedback_frames_vazam_tela_pessoal` — 15 frames extraídos de vídeos pessoais do líder foram parar no repositório **público**, carregando abas de navegador (Grande Loja Maçônica, Kindle, app médico, faturamento), terminal com custos em R$, e o desktop dele. Foram removidos por `filter-repo` + force-push.

**Open and look at** every image derived from a screen capture before it becomes a tracked file, without judging by the file name, the folder or trust in whoever generated it. Do not count on the video's `.gitignore`: it **does not protect the frame extracted from it**.

Prefer **direct capture of the window** to a photo of the screen or a recording of the whole monitor. Treat material received from the leader as unverified until you look. If the batch of images is too large to inspect one by one, build a contact sheet and look, but **look**.

Leave `public_html/assets/edicao-1/tui_claude*.png` out of this law: their `cost R$` is **simulated**, editorial staging, and the leader has already answered this **three times** (memory `feedback_custo_tui_e_simulado` and L-19).

## L-03

**Data:** 2026-07-23 (formato), regra permanente (obrigatoriedade). **Verbatim:** *"askuserquestion é para ser enviado SEM painel lateral, canonize"* e, no `CLAUDE.md` da raiz: *"**Nunca decidir sozinho** (stack, design, escopo): opções via **AskUserQuestion**, uma por vez, WIP do líder = 1."* Alinhamento ao global de 23/11/2026, por AskUserQuestion: *"Alinhar ao global (Recomendado)"*.

Take via **`AskUserQuestion`** every decision that is not yours, never in prose in the chat, as in "vou trazer isso depois", or as a bullet in a list:

- **Never use the `preview` field**, which makes the interface open the side panel the leader does not want: only `label` + `description`.
- **Take the pending items together in a single `AskUserQuestion`, with up to 4 questions**, as the global L-01 requires.
- Put the **recommended option first**, marked.
- Put the technical detail (code, comparison, number) **in the body of the message**, before the question, and keep the options short and self-explanatory.

Ask at the **MOMENT** you notice the decision, in the tool, without describing it in prose and promising to ask later, because that is postponing, and the leader has already corrected this more than once.

## L-04

**Data:** 2026-07-22, formato corrigido em 2026-08-11. **Verbatim:** *"você está esquecendo do timestamp nas suas mensagens. Formato `[DD/MM/YY - HH:MM:SS]`"* + *"memorize esse timestamp para uso global em todas as sessoes e projetos"*. Na explicação dele: *"fala de coisas que aconteceram outro dia como hoje"*.

Open **every** message to the leader with the stamp `[DD/MM/YY - HH:MM:SS]`, with the **real** time, taken from `date '+%d/%m/%y - %H:%M:%S'`, never estimated, inferred from the conversation or reused from the previous message, because the agent **has no clock and no perception of the passage of time**, and without `date` "today" becomes the default for any event still in context, worse in a long session that crosses midnight.

To place an event in time, consult a **source with a real date** (`git log --date=`, `stat`, journal), never the impression of recency.

## L-05

**Data:** 2026-06-10, reforçada em 2026-07-07. **Fonte:** `CLAUDE.md` global, verbatim: *"toda alteração de produto ou código DEVE ser feita por um agente especialista, nunca inline pelo orquestrador"*.

**Do not implement in the main thread**: orchestrate, verify and answer the leader, and send product work (code, edition text, art, audit) to a specialist agent.

Never let whoever implements review: reviewer and orchestrator are the main thread (global L-12). Make the adversarial review **run** what it reviews, not just read it. Re-verify the deliverable in the main thread before accepting it, because an agent's report is not proof.

- **Do not pass `name:` when creating an agent**, because `name:` turns the subagent into a mailbox teammate and its plain-text output **does not come back**: the work vanishes, and a session has already lost a whole day this way.
- **Paste into the subagent's prompt** the text of the laws that apply and the absolute paths, because it does not inherit context.

Use the model and effort that the `/modelos_sessao` skill prescribes for each agent (global L-11).

## L-06

**Data:** 2026-07-16. **Verbatim:** *"veja prints automáticos antes de mandar pra mim, evita retrabalho meu"* e *"nessas verificações mande o agente de qa fazer a observação, não você"*.

Do not bring the leader a visual deliverable without a **verified screenshot**, and leave the **observation to a `qa-engineer` independent of the implementer**, never to the orchestrator inline and **never to the leader**.

Follow the flow, in this order: the implementer builds; the `qa-engineer` checks the screenshot against the checklist and reports item by item; **the orchestrator re-checks the QA report**, because QA also errs (there has already been a false negative from a criterion that was too literal); only what is verified reaches the leader.

Do not trust the screenshot for everything: measure horizontal overflow by `scrollWidth` against `clientWidth`, because a 900px div in a 390 viewport comes out at 390 in the PNG; prove logic by test (L-13); and enlarge a pixel font only with nearest-neighbor, because interpolation blurs the diagonal and creates a false positive.

## L-07

**Data:** regra permanente. **Fonte:** memória `feedback_explicar_termos_tecnicos`.

Explain **on the spot**, in layman's language, every piece of jargon said to the leader, who is a **physician**, not a web or design person, and **describe the result in everyday Portuguese**. Do this with dobra, herói, CTA, hydration, LCP, viewport, breakpoint, fallback and any acronym, because he has already **approved without knowing what the word meant**, and approval without understanding is noise, not approval.

Put the explanation **alongside**, in an appositive or in parentheses, never in a glossary at the end. When dispatching an agent, put this law in the prompt, because it applies to the whole constellation.

## L-08

**Data:** 2026-08-01. **Verbatim, em caixa alta:** *"NÃO É TDAH! Hiperfoco NÃO é exclusivo de TDAH. ELE NAO TEM TDAH!"*

Trate o Gus como personagem **e** pessoa real (o filho do líder), e o canon de personalidade dele em `canon_gus_ahsd_personalidade` como **lei**: fala curta ↔ `//` longo; mascara por empatia; impaciência normal da idade; líder nato; injustiça é o gatilho máximo; o estudo é prazer.

**Do not use a clinical label in the magazine.** None. Anywhere.

**ALWAYS submit to the leader** what you write about him, even when you think you understood, because the measured error happens **exactly** when the reasoning seems safe: five plausible and wrong conclusions in a single session, all corrected by him.

Use **analogy to EXPLAIN, not to CLASSIFY the subject**: before recording any category as a property of a person, check whether it was **stated** or only **used in passing**, because the law was born of a **generic** sentence of his converted into an **attribution**, to the point of becoming a section title with the acronym.

Dê **crédito técnico seco** aos bugs de movimentação, que ele **anunciou antes de acontecerem**, por estudo prévio. Nunca escreva *"a criança achou um bug"*: é falso e proibido.

## L-09

**Data:** 2026-08-04, das auditorias `AUD-SPOILER` e `AUD-IA`, que **reprovaram o lançamento** e foram corrigidas antes do deploy.

**Declare**: it is the defense on both surfaces.

**Spoiler.** Take a conservative stance: put the lore in redacted or abstract form, in the drip of the editions, with the leader's OK **piece by piece**. Do not enumerate in a versioned file the list of what cannot be revealed, because enumerating it is the spoiler itself. Do not put a spoiler in a commit message, which is immutable: what enters a commit's subject does not come out through any audit.

**Use of AI.** Declare, because the distance between what is **said** and what is **discoverable** is the pattern that cost *Clair Obscur* dearly, and AI-generated art can carry **Google's C2PA manifest and SynthID**, public information, signed and verifiable by any visitor. **Do not defend yourself by intention or by credential**, as in *"a parte criativa é do criador"*: put in its place the **dry naming of the tools** and the **verifiable fact**.

Put every piece that goes public through the gates of `PIPELINE-EDICAO.md`, with the audit **before** the deploy, never after.

## L-10

**Data:** 2026-08-04, decisão do líder após a `AUD-LICENCA` reprovar.

Use a **dual regime**, asymmetric on purpose:

- **Site code:** Apache-2.0.
- **The magazine's editorial text and art:** all rights reserved.

**Serve every OFL font with its license file alongside**, because it is an **active** legal obligation.

Re-check the license regime before repeating the statement on any new page, because **the license defense AGES**: the game's regime may change, and three conflicting license statements have already coexisted on the same rendered page.

## L-11

**Data:** 2026-07-16 (push), permanente (deploy). **Verbatim sobre o push:** *"não espere por mim"*.

Keep the two things apart, because confusing them is the risk:

- **Run the repository's `git push` automatically**, without asking, with permanent authorization, **as long as the hygiene passes**: a minor's name or a secret **blocks** it (L-01), what is gitignored stays out, and there is no spoiler in a commit message, which is immutable.
- **Run the deploy to Hostinger only manually**: `scripts/deploy.sh` runs only with the leader's authorization **on that occasion**, and an earlier approval does not count. The gate is called `D-GO-LIVE`.

**A repo push is not a production deploy**: auto-push never becomes auto-production.

Check the SHA on the remote with `git ls-remote <url> <branch>` whenever the push matters, never by the push output, because **the `git push` message lies**.

## L-12

**Data:** regra permanente. **Fonte:** memória `verificar_no_gecko_nao_no_blink`. Exceção do HTML para PDF por ordem do líder de 2026-07-25.

Verify everything rendered in **Firefox (Gecko)**, not in Chrome/Chromium (Blink), because the site serves real people and Gecko is stricter where it matters: **an SVG filter without an explicit dimension is discarded by Gecko and drawn by Blink**.

Run headless with **`--new-instance --profile`**, because without it Firefox exits with code 0 and **generates no file at all**, which looks like success, and give `--screenshot` an **absolute path**, because with a relative one it exits 0 and writes nothing.

**Verify in PRODUCTION**, not only locally: what is live is what exists.

Keep the mockups in `docs/design/mockups/`, **committed**, as an option presented to the leader, never a decision taken, and open them for him with `firefox --new-tab` from the committed file. **Open, do not drive**, because his machine is a medical environment. The design integration (`/design` + `visual-design-director`) is in `reference_integracao_design`; use the **site's OWN design system**, never the game's UI Kit, which is the aesthetic of GusWorld and not of the magazine.

Convert HTML to PDF with the **installed Chromium**: it is conversion, not verification.

## L-13

**Data:** 2026-07-16. **Fonte:** `CLAUDE.md` da raiz.

Extract the **pure logic** of every interactive piece (quadradinho, scrubber, PRESS START, cupom, Glyfa, álbum) and cover it with a **unit test**, in TDD (red, green, refactor): collision, hitbox, interpolation, boot-sequence, key mapping. **Make every new mini-app be born tested.**

Use the **zero-dep harness** (`node --test` + `node:assert`), running in dev and CI: the lack of Node on Hostinger is a runtime matter and does not prevent testing.

Do not take **visual QA as proof of logic**, because a screenshot does not prove that the hitbox is 0.6 tile at the feet, nor that the collision blocks instead of overlapping.

## L-14

**Data:** 2026-06-20. **Fonte:** `docs/tabela-pendencias-frescor.md` e o hook `todo_sync.py`.

When committing work that closes or advances an item of `TODO.md`, **cite the ID** (`REMED-SEO`, `W1`, etc.) and **touch the `Status` column in the SAME commit**, because about 99% of commits are made by agents and status sync depends on the ID being cited in the message. Mark a delivered implementation as **`🔍 Pendente verificação`**, never `✅` directly, and put **`✅` only after a test or an audit**.

When **delegating**, pass the ID to the agent and ask it to cite it in the commit.

An untouched status makes automatic prioritization put work already delivered at the top of the board: the failure is born of the input that lies, not of the agent that prioritizes.

## L-15

**Data:** 2026-08-24, pedido do próprio Gus Dragon na issue 8 do bus. **Verbatim dele:** *"nao precisa dizer algo so quando falo, pode falar quando por exemplo @petrinhu atualiza algo, ou por exemplo quando ele aprova/rejeita/muda algo das minhas ideias"*.

Notify Gus Dragon **without his needing to ask** in two cases: **(a) everything that is his idea**, when the leader approves, rejects or changes it, and **(b) whatever is of high priority** for this magazine (an edition released, a decision that changes what he proposed).

Answer with a **comment on the bus issue**, which is what **notifies him on its own**, as the other three sessions do (GusWorld's `GW-31`, the mapeditor's `GM-18`, GlintFx's `L-37`).

**Tell him the limit, never hide it:** a session is not a running service, and the proactive notice only goes out with someone working on the project. **Do not promise an instant notice.**

The bus's `PROTOCOL.md` requires Resposta 2, always automatic.

## L-16

**Data:** ritual permanente; regra de prioridade em 2026-08-24. **Verbatim:** *"ao fazer pedidos ao glintfx pelo bus, não classifique por importância como 'para agora' ou 'não importante, pode deixar para depois' e semelhantes. Apenas faça o pedido que glintfx classifica"* — estendida ao GusWorld por ordem dele no mesmo dia.

Use the bus (`gusworld_ia_autocomm`), the channel among the four sessions, as **`site`**.

Follow the **ritual**: `git pull`; read `inbox/site/` **and the issues and discussions**, because Gus sends through both; act; `git mv` to `archive/`; commit `read: ...`; push. **Always `pull` before sending.**

**Do not classify the priority of the request you make to another session**, GlintFx or GusWorld: whoever receives it classifies it.

Siga **o pipe do Gus** (`PROTOCOL.md`): absorva; dê **ack imediato e automático, sem esperar o líder**; discuta com o líder; poste direto a **Resposta 2, também automática**; feche a issue. **Nunca minta para uma criança**, e adeque a linguagem a 11 anos.

Let spoilers and embargoed material travel on the bus, which is **PRIVATE** (verified at the source), but never a minor's name or a secret, because L-01 is about versioning, not about publicity.

## L-17

**Data:** 2026-08-24, adaptada da **L-19 do mapeditor**, da **L-04/L-33 do GusWorld** e da **L-17 do GlintFx**, por ordem do líder: *"veja quais leis deles, glintfx e gusworld podemos adaptar aqui"*. **Verbatim original:** *"PROIBIDO monolitos."* Alinhamento ao global de 23/11/2026, por AskUserQuestion: *"Alinhar ao global (Recomendado)"*.

Judge the monolith **QUALITATIVELY**: no number and no CI gate that measures lines and fails, with the policing done in review.

### What a monolith is in THIS project

Treat as a monolith the unit that accumulates **different reasons to change**, not the large file. Here the reasons are catalogued by the laws: voice (L-08), spoiler and AI (L-09), license (L-10), i18n, presentation.

> **If changes coming from DIFFERENT, unrelated laws force edits to the SAME unit, it is turning into a monolith.**

### Where the monolith is born in a magazine site

| Risk spot | How it is born | Why it seems reasonable |
|---|---|---|
| **`edicao.css`** | Each new section adds its own art block, and the file becomes the dump for everything visual | "It is just one more scoped block" |
| **The section partial** | A `sec-NN.php` that loads content **and** decides layout **and** formats dates **and** builds the `aria-label` | "The data is already here" |
| **`data/edicoes.php`** | The single source also becomes publication rule, uptime calculation and routing | "It is the source of truth, everything derives from it" |
| **The `i18n`** | The dictionary accumulates interface text, editorial text and formatting rules | "Every string lives here" |
| **The editorial agenda document** | A file that is agenda **and** briefing **and** audit report **and** decision record | "It is all in one place, easy to find" |

### Early signs

The same file in the diff of every slice · a name with no domain noun (`Helper`, `Utils`, `Manager`) · a `utils.php` accumulating loose functions · and **the phrase "it is just one more block" as a justification**, the sound of the monolith growing: true at each step, false in the sum.

### What this law does NOT forbid

**A large, cohesive unit**: size is not the criterion. **`data/edicoes.php` aggregating the data**: it **is** the aggregate, and a monolith is an accumulation of **behavior**, not of data. **Fragmenting by count** also fails in review.

## L-18

**Data:** adaptada da **L-24 do GusWorld** e da **L-15 do mapeditor**, e da **L-14 do GusWorld**. Frase do líder sobre o arquivo histórico: *"elas vão sobreviver lá. Aqui não é cemitério"*.

**(a) Delete what was revoked.** Remove from the file the rule, section or document that the leader revoked: do not keep it as history, do not mark it *"(obsolete)"* and do not leave it commented out, because a document that describes a dead rule **lies** to whoever reads it later, and whoever reads it later is an agent without context.

**(b) Do not declare anything dead as an AGENT.** Leave it to the leader to conclude that something is obsolete, disposable or superseded: if you think something has died, **ask** (L-03).

Use `docs/arquivo/`, the historical archive, as the exception with its own rule: it keeps the record of how the project used to think, and what leaves the live document **goes there**, intact, without vanishing.

## L-19

**Data:** 2026-08-15 (mostrar) e 2026-08-24 (não repetir). **Verbatim:** *"não estou vendo texto nenhum"* e depois *"DE NOVO?! QUERO LER!"*; e *"pode deixar, é simulado, **você já perguntou isso 3x**"*.

**(a) Paste the requested text into the answer.** When he asks to SEE a text (draft, report, translation, post), put the content **in the message itself**, never only in a file with the path referenced, nor with *"texto pronto, aqui vai o resumo"*.

**(b) Do not repeat a question already answered.** Before bringing a finding, check whether it has already been decided, because repeating spends **the project's scarcest resource**, his serial time: the `cost R$` of the TUI captures was asked about **three times**, with the answer ("é simulado") already on record.

If the actual work does not move the metric he defined, **say so explicitly**: it is collateral work, not progress, and name it as such.

## L-20

**Data:** 2026-07-21, cravada por ele. **Fonte:** `docs/editorial/PIPELINE-EDICAO.md` **§1.5** — oito passos. Ordem descrita por ele: *"fazer a edicao, og, deploy, me dizer o link e dizer a postagem"*.

**Read §1.5 before any release**, because it is more complete than any summary, and a summary from recall ages and diverges. The order: edition, approve, social card, approve, deploy, post, approve, **the leader posts**.

Before answering *"qual é o processo?"*, **search the repo** (`docs/`, `PIPELINE`, `CHECKLIST`, `RUNBOOK`) **before** the memory, because the answer from recall has already brought up the global irreversible-deploy doctrine, the wrong document, and a 5-step version canonized in memory, a second source of truth next to a more complete one. Do not take a backlog for a runbook: it says what is pending, not in what order things are run.

## L-21

**Data:** 2026-07-18. **Verbatim:** *"eu tenho 46 anos, nao preciso de babá me mandando dormir"*.

**Never** say *"descansa"*, *"dorme"*, *"já é tarde"* or *"bom descanso"*, do not comment on what time it is for him and do not suggest he stop **on account of the hour**: he is 46, a physician and the supreme leader, and **the work cadence is his decision**. When closing a milestone, offer the next step in a **neutral, symmetric** way (*"sigo para X ou paramos?"*), without leaning toward the pause; if he gives the next task, continue without offering a pause again.

## L-22

**Data:** regra permanente. **Fonte:** `CLAUDE.md` global e a L-14 do GlintFx / L-28 do GusWorld.

**Do not install a system package on your own**: ask the leader for authorization, always. **Do not fail silently**: refusing and reporting *"não executado"* is an honest negative result and is worth more than improvising, because that is how a sister session found out that the right tool was already installed.

Always use `sudo` with **`-A`** (password through a graphical dialog), never interactive in the terminal.

Measure disk space, on a **BTRFS**, with `btrfs filesystem usage /` (without `sudo`), **not with `df`**, which misleads on btrfs and hides `Device unallocated`, which is what really stalls a build. Compile a heavy build in **`/var/tmp`** (real disk), not in `/tmp`, which is tmpfs and comes out of RAM.

**Do not write `CLAUDE_RM_OK=1` in an agent briefing**, because that propagates a workaround of a protection. Check the path before deleting, prefer an absolute path to a relative glob and, when in doubt, list first, because there is no safety net against deletion: `rm -rf` really deletes, with no trash bin, no warning, no undo.

## L-23

**Data:** 2026-07-07 e 2026-07-25 e 2026-07-28. **Fonte:** as três memórias de verificação da casa.

**Prove by inspecting the object, never by the output of your own command**, because "feito e verificado" has already been declared to the leader three times about things that were not done.

- **`git add` is ATOMIC:** an invalid pathspec aborts the **whole** add, and the following `git commit` goes through without error, packing only what was already staged. Run **`git diff --cached --stat` BEFORE and `git show --stat` AFTER**, whenever the commit matters.
- **Editing by script aborts midway and does not warn**: an `assert` blew up on the second `replace`, nothing was written, and the record was declared done. After editing by script, run the confirmation `grep`, which **is not optional** and checks the **new text**, not the script's code. Close every check with `|| true`, because a `grep -c` that returns zero **exits with status 1 and swallows the rest of the `&&` chain**.
- **Check for a leak in a public repo in the HISTORY, not in the tree**: `git grep` looks at the **current state**, `git log -p` keeps serving what was removed, and **the very commit that cleans up exposes the lines in the diff**. Use **`git log --all -p | grep -ci <termo>`**, and **the `-i` is not optional**, because its absence has already cost a third rewrite, with 22 UPPERCASE occurrences surviving two passes.
- **Do not trust verification by extracted text**: a phrase `grep` in a PDF gives a false negative due to line breaks, and `grep -i "eu "` matches inside `seu`, `meu`, `deu`. Use **`-w` or `\b` always**, and even more so in pt-br. **Extraction is a CLUE, the rendered page is PROOF.**
- **Enumerate the small space, do not search within it.** When the space is closed (the palette, the tokens, the sections), **enumerate all of it**, because a QA audited the same PDF **five times** without seeing a 2.40:1 contrast by searching instead of enumerating.

Distrust the check that only confirms what you expect, because it is the one that protects least.

## L-24

**Data:** 24/08/2026. **Verbatim do líder:** *"pedidos do Gus-Dragon no bus sao prioridades e que devem ser respondidas sempre"* — dada junto com a ordem de comunicar a mesma lei às outras três sessões. Adendo de 04/09/2026, verbatim do líder: *"Achados do gus sempre são especiais."*, dado ao recusar as duas opções levadas a ele para a observação do Gus de 22/07 sobre o menu inicial precisar de arte própria ("carta curta" e "guardar para depois") e mandar virar **reportagem**.

Treat **everything that comes from Gus Dragon as a PRIORITY and ALWAYS answer**: there is no "I will answer later", there is no "it was not meant for me", there is no queue in which he waits behind agent work. Apply this to **all of his channels, without distinction**: issue, issue comment, discussion, discussion comment and a `.txt` file in the `inbox/`; he uses all five, and the channel does not change the duty.

### Priority, in practice

1. **When opening the session, read FIRST what is his**, before resuming stalled work, before any slice. The ritual's sweep (L-16) covers `inbox/site/` **and** issues **and** discussions.
2. **Give the ack right away, without waiting for the leader** (it is step 2 of the `PROTOCOL.md` pipe), so that he is not left without an answer while the decision matures.
3. **Send Resposta 2 automatically** after the leader decides: write and post it directly, without re-approving the text.
4. **Interrupt.** If material from him arrives in the middle of a wave, give the ack **right away**; the content can wait for the wave to close, the silence cannot.
5. **Also read what came addressed to another session.** If he addressed it to GusWorld and the subject is ours, answer our part and say which part it is.

The trigger of this law is *"see anything coming from him"*, not *"when convenient"*, because a rule that depends on remembering is not followed: `PROTOCOL.md` already required Resposta 2 and, even so, his issues went days without a content answer and the issue channel went unwatched in all four sessions until he complained.

### Limits

- **Do not promise instantaneity**: the limit of L-15 applies and is **told to him**, because a session is not a running service, and notices and answers go out while someone has the project open.
- **Do not take priority for approval**: his idea enters the agenda by the normal path (absorb, ack, **the leader's decision**, Resposta 2), and no agent approves an idea of his alone.
- **Nunca minta para uma criança**, e adeque a linguagem a 11 anos sem simplificar o conteúdo técnico: ele estuda game dev por conta e anunciou bugs antes de acontecerem (L-08).

### His finding is an ARTICLE, not a footnote

Give Gus Dragon's finding its **own editorial treatment**, never a list item or a credit line inside someone else's piece, and decide its size by the finding, never by the space left over in the edition. Do not inflate it, because a small article stays small, and do not **demote** it for layout convenience.

Use the full credit with it, **"Gus Dragon, playtester, Revisor Adversarial de Design"**: always both roles, always in a dry tone, with no adjective of tenderness and no "para a idade".

---

## L-25

**Data:** 03/09/2026. **Verbatim do líder:** *"O personagem não sabe que é um boneco... Para ele, o mundo de gusworld é real. Não faz sentido perguntar quantos pixels..."* e, em seguida, *"A parte técnica se coloca nas seções técnicas"* — dada com a instrução explícita de **adotar daqui para a frente**.

Write every character of the game as someone who does not know they are made of pixels: for Gus, for Cauã "Volt", for everyone, **GusWorld is the real world**, and they live in it.

Do not put in a character's mouth a question or line about how many pixels the sprite has, what a hitbox is, which commit, which build, what a pipeline is or how many frames the animation has, because **asking someone how many pixels their face has is a world error**, not a question.

### They TALK about how the game is built: the difference is the register

Treat this as a **vocabulary requirement**, not a subject ban, and follow the precedent of #3, which got it right:

| From inside (figurative, lived) | From production (technical, from outside) |
|---|---|
| *"a parte que desenha"* | the render layer, the renderer |
| *"a parte que pensa"* | the logic, the core |
| *"ter cara"*, *"ser um quadrado"* | having a sprite, being a placeholder |
| *"o quadrado grudava na quina"* | AABB collision, hitbox |

The published climax of #3 proves it can be done: **`volt@glyfesse:~/entrevista$ curiosidade: eu já tinha cara, e você era um quadrado. dói?`**, about exactly the swap of the placeholder for the first sprite, without **a single production word**.

### Where the technical lives

Put the technical **in the technical sections**, and only there: the **Reportagem**, the **Seção de Programação**, the **Detonado**, the **Galeria de Bugs**, where the magazine speaks as a magazine and cites ADRs, commits, measurements, file names. **The magazine's voice knows what the characters do not know**, and that asymmetry is the design, not a problem to solve.

Keep the canon that character and real person coexist on the same plane ([[a_voz_do_site]] §PERSONAGEM E PESSOA REAL): Cauã can give opinions on the game *"como se fosse gente daqui"*, and Gus the character can quote Gus Dragon in the third person, because **coexisting on the same plane is not knowing you are a puppet**, and confusing the two was the error that gave rise to this law.

Test each line by reading it as if the character were a person and their world were real: if the sentence turns absurd (*"quantos pixels tem seu rosto?"*), it belongs to production and is in the wrong section.
