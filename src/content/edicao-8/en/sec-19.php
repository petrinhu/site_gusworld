<?php /* Colophon #8, en. #7's mould: DATA-DRIVEN, title and date come from $ctx (data/edicoes.php), never typed by hand; data_por_extenso() is the masthead's formatter (src/lib/view.php). Title separator: middot (&middot;), not an em-dash.
   Texts: docs/content/edicao-8-copies-curtas.md, "## Seção 19, Expediente: linhas" (block "## EN") and "## Seção 19, Expediente: nota do editor" (PROPOSTA A, chosen by the lead on 2026-12-22: "A, a da Errata"). Every line approved by the lead on 2026-12-22 (PAUTA-EDICAO-8.md). Order: cover, poster, comic, Gus Dragon credit, interview, text, translations, rights.
   Gus Dragon's credit appears in both roles (T3), with no money and no word of his. The source's production notes NEVER enter here. */ ?>
<div class="colofao">
  <p class="colo-titulo">GLYFESSE #<?= h((string) $ctx['numero']) ?> &middot; <?= h((string) $ctx['titulo']) ?></p>
  <p class="colo-data"><?= h(data_por_extenso((string) $ctx['data'], (string) $ctx['idioma'], $t)) ?></p>

  <p class="colo-creditos">
    Written by <span class="prompt">gus@glyfesse:~$</span><br>
    Edited by <span class="prompt">root@glyfesse:~$</span>
  </p>

  <p class="colo-creditos">This issue's cover is AI-generated art. Prompt: Claude &middot; Image generated: Grok Imagine.</p>

  <p class="colo-creditos">The centerfold poster image was drawn by an example program from GlintFX, a framework written with AI agents, and captured by an automated test. Image credit: GlintFX.</p>

  <p class="colo-creditos">The comic in this issue was made by the magazine itself: script and art by AI agents, approved by the editor. There was no artist in this issue.</p>

  <p class="colo-creditos">Issue 11, where the cover story starts, and the bug catalog used in the Bug Gallery are by Gus Dragon, playtester, Adversarial Design Reviewer.</p>

  <p class="colo-creditos">Bento's answers are a character's, written by AI agents from his character sheet, and approved by the editor.</p>

  <p class="colo-creditos">Text: drafted with AI agents and reviewed by the editor.</p>

  <p class="colo-creditos">The English translations are by an AI agent, approved by the editor.</p>

  <p class="colo-direitos">All rights reserved.</p>
</div>

<hr class="colo-sep">

<p class="fala"><span class="prompt">root@glyfesse:~/expediente$</span> <span class="dito">editor's note</span></p>

<p>Last issue I wrote that the decision and the sentence were here, with their dates. They were. The same issue had a word the source did not have. This issue takes the word out and says where it was.</p>
