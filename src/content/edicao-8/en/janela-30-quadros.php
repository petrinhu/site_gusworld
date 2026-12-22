<?php /* Approved by the leader (PAUTA-EDICAO-8.md, D14 and PQ2/PQ3; switch label on 2026-12-22). Galeria toy, linked from sec-06.php. (BRIEFS-EDICAO-8 §4.12.)
   30-frame window in pure CSS, no JS. Caption: docs/content/edicao-8-copies-curtas.md, block "Brinquedo, legenda" (EN, agent translation). */ ?>
<figure class="ed8-janela30">
  <input type="checkbox" id="ed8-j30-interruptor" class="ed8-janela30-chk" autocomplete="off" aria-describedby="ed8-j30-legenda">
  <label for="ed8-j30-interruptor" class="ed8-janela30-rotulo">Switch: show only the first image</label>
  <div class="ed8-janela30-janela" role="region" aria-label="Toy window, 30 images">
    <div class="ed8-janela30-tira">
<?php for ($i = 0; $i < 30; $i++) : ?>
      <span class="ed8-janela30-cel" style="--i:<?= $i ?>"><span class="ed8-janela30-sq"></span></span>
<?php endfor; ?>
    </div>
  </div>
  <figcaption id="ed8-j30-legenda" class="ed8-janela30-legenda">Stopped? It is on purpose. The page is not broken: no one needs to tell the newsroom. Flip the switch and the green square stops on the first image, as the GlintFX window did on Linux until the fix went into the code on October 9. Flip it back and the other images come back. On devices set to reduce motion, the 30 images appear side by side, still, and with the switch on only the first one stays.</figcaption>
</figure>
