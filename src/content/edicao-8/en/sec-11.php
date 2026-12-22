<?php /* HQ (section 11) of #8 in EN: "what comes after all clear", version A of the
   script approved by the leader on 22/12/2026 (docs/content/edicao-8-hq-roteiro.md, EN).
   Three terminal panels RECREATED in CSS (text, not image). No character, no image,
   no sprite, no JS. Screen text in ASCII, no accents.
   The "_" in the script is the cursor (.crt-cur), not text. The bars are text: "#" is
   the done part, "." the part left; the role="img" label tells the screen reader the state.
   Styles: edicao.css, the #7 classes (.hq-q-col, .hq-leg) and the existing ones (.hq-strip,
   .hq-q, .crt-tela, .crt-v7, .pr, .dim). */ ?>
<figure class="hq ed8-hq">
  <div class="hq-strip">

    <?php /* Panel 1: the check said all clear, so the install starts and gets halfway. */ ?>
    <div class="hq-q-col">
      <div class="hq-q">
        <span class="hq-n" aria-hidden="true">1</span>
        <div class="crt-tela crt-v7">
          <p><span class="pr">result: all clear</span></p>
          <p>installing...</p>
          <p role="img" aria-label="progress bar halfway">[#####<span class="dim">.....</span>]</p>
          <p><span class="crt-cur" aria-hidden="true"></span></p>
        </div>
      </div>
      <p class="hq-leg">installing.</p>
    </div>

    <?php /* Panel 2: the bar is full and the screen says done. The false ending the reader believes. */ ?>
    <div class="hq-q-col">
      <div class="hq-q">
        <span class="hq-n" aria-hidden="true">2</span>
        <div class="crt-tela crt-v7">
          <p><span class="pr">result: all clear</span></p>
          <p>installing...</p>
          <p role="img" aria-label="progress bar complete">[##########]</p>
          <p><span class="pr">done</span></p>
          <p><span class="crt-cur" aria-hidden="true"></span></p>
        </div>
      </div>
      <p class="hq-leg">done.</p>
    </div>

    <?php /* Panel 3: done stays lit; below, a new step with an empty bar. No line comments on it. */ ?>
    <div class="hq-q-col">
      <div class="hq-q">
        <span class="hq-n" aria-hidden="true">3</span>
        <div class="crt-tela crt-v7">
          <p><span class="pr">result: all clear</span></p>
          <p>installing...</p>
          <p role="img" aria-label="progress bar complete">[##########]</p>
          <p><span class="pr">done</span></p>
          <p>finishing...</p>
          <p role="img" aria-label="progress bar empty">[<span class="dim">..........</span>]</p>
          <p><span class="crt-cur" aria-hidden="true"></span></p>
        </div>
      </div>
      <p class="hq-leg">done.</p>
    </div>

  </div>
</figure>
