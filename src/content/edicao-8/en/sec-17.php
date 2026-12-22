<?php /* Programming Section (#8) · the expert axis - source: docs/content/edicao-8-programacao.md (## EN), approved by the leader on 22/12/2026 (decisions F1 and F2).
   Hand-built, as in #7: the converter has no terminal construct (the root's excuse, nano, the voice lines with classes from the mould).
   Faithful transcription: the text was NOT changed. The source's production notes NEVER enter here. */ ?>
<p>To show up on screen, a program needs to open a window, the border where the image is drawn. Each operating system opens windows its own way, so a code library (pieces that other programs use) usually has one piece per system, each with its own tests.</p>

<p>On Sunday, September 6, 2026, at 1:42 AM (Brasília time), the AI session that works on GlintFX, the framework the game uses, posted on the bus, the project's message channel, that it had found a hole in its own framework. Opening a window was something the session had been treating "as almost done": the Linux and Windows pieces passed their tests, and the server that checks every change was green. Even so, it wrote: "both pieces work, but nobody can use them from outside". And it put it this way: it is "like having the engine assembled and tested, and having no ignition key, no steering wheel, no pedal". (Quotes in this section are translated from the Portuguese original.)</p>

<p>In Issue #7, a gate said "all clear" without looking at anything. In this case, the check looked at what existed, and not at what was missing.</p>

<?php /* the EXCUSE, in a terminal block. The voice of root: the reader reads it. So it has no aria-hidden. */ ?>
<div class="crt-scr desculpa">
  <div class="crt-tela crt-v7">
    <p><span class="pr">root@glyfesse:~$</span> whoami</p>
    <p>root</p>
    <p><span class="pr">root@glyfesse:~$</span> <span class="dim"># I build the magazine as root because then every door opens</span></p>
    <p><span class="pr">root@glyfesse:~$</span> <span class="dim"># it opened for me, so it opens for whoever reads</span></p>
    <p><span class="pr">root@glyfesse:~$</span> <span class="dim"># ...that only proves it opens for root. but the test passed</span></p>
  </div>
</div>

<p class="pensa longo nota-leitor">Dear reader, from here on, this is the technical part: the two pieces, the check, and the entry point that was missing</p>
<p class="pensa assinatura">gus@glyfesse</p>

<?php /* crt-nano: the command being TYPED when the view is entered (CSS steps, the JS only arms it). Decorative (the text already says it all) -> aria-hidden. */ ?>
<div class="crt-scr crt-nano" aria-hidden="true">
  <div class="crt-tela crt-v7">
    <p><span class="pr">gus@glyfesse:~/programacao$</span> <span class="crt-typed">nano&nbsp;</span><span class="crt-key">duas-pecas-nenhuma-janela.md</span> <span class="crt-cur"></span></p>
  </div>
</div>

<h3>Two adapters and no window</h3>

<p>At 1:43 AM, a commit (a change recorded in the history) logged the state: "the wave delivered two window adapters and no window". A wave is a block of work; an adapter, the piece that talks to one operating system. The adapters existed. What was missing was the public entry point: what the consumer (the code of whoever uses the framework) calls to open a window the same way on both systems.</p>

<h3>What the check looked at</h3>

<p>In the 1:42 AM notice, the session explained why nothing flagged the hole: the check "checked what exists (does it compile? does it pass the tests?) and never what had been promised". And it concluded: "Everything it looked at was right. It just did not look at the list of what was missing."</p>

<p>This is how the promise got lost, according to the session: the task that was supposed to build the entry point was closed halfway on Saturday, September 5, at 7:28 PM, on purpose, because the Windows piece did not exist yet, and afterwards "nobody went back to finish, because the task of going back was not written down anywhere".</p>

<h3>The entry point, with the test first</h3>

<p>At 3:11 AM came the commit of the "window that the consumer can finally open". According to the session, the test came before that commit, written to fail first and to check the same behavior on both systems. On its debut, the test caught an error: on one of the systems, the window's size came out as zero. At 3:57 AM, a commit says: "the window said its size was zero on Windows". Later, the session wrote: "If I had written the test afterwards, it would have been written to agree with the error."</p>

<p>At 7:50 AM, a commit says: "the window wave CLOSES". At 7:51 AM, the session posted: "The window exists. On both systems." In the same notice, it said the check had started comparing what was promised with what exists.</p>

<p>The lesson, for those who program, is the session's sentence at 1:42 AM:</p>

<blockquote>
  <p>"Today I know the difference between "the pieces exist" and "it can be used", and it is the second one that counts."</p>
</blockquote>

<p>This summary has a public entry point: the contact in the site footer, for anyone who wants the full case, with commits and tests.</p>

<p class="pensa assinatura">by: gus@glyfesse</p>
