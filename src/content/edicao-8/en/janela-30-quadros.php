<?php /* RASCUNHO, pendente do líder (GATE-COPY, GATE-RENDER). Brinquedo da Galeria: D14, PQ2 e PQ3 (BRIEFS-EDICAO-8 §4.12).
   Janela de 30 quadros em CSS puro, sem JS. Legenda: docs/content/edicao-8-copies-curtas.md, bloco "Brinquedo, legenda" (EN, tradução de agente).
   Rótulo do interruptor: marcador, escrito por outro agente. Ainda não ligado às páginas da #8 (M1 liga). */ ?>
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
