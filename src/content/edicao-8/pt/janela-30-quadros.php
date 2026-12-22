<?php /* Aprovado pelo líder (PAUTA-EDICAO-8.md, D14 e PQ2/PQ3; rótulo do interruptor em 22/12/2026). Brinquedo da Galeria, ligado em sec-06.php. (BRIEFS-EDICAO-8 §4.12.)
   Janela de 30 quadros em CSS puro, sem JS. Legenda: docs/content/edicao-8-copies-curtas.md, bloco "Brinquedo, legenda". */ ?>
<figure class="ed8-janela30">
  <input type="checkbox" id="ed8-j30-interruptor" class="ed8-janela30-chk" autocomplete="off" aria-describedby="ed8-j30-legenda">
  <label for="ed8-j30-interruptor" class="ed8-janela30-rotulo">Interruptor: mostrar só a primeira imagem</label>
  <div class="ed8-janela30-janela" role="region" aria-label="Janela do brinquedo, 30 imagens">
    <div class="ed8-janela30-tira">
<?php for ($i = 0; $i < 30; $i++) : ?>
      <span class="ed8-janela30-cel" style="--i:<?= $i ?>"><span class="ed8-janela30-sq"></span></span>
<?php endfor; ?>
    </div>
  </div>
  <figcaption id="ed8-j30-legenda" class="ed8-janela30-legenda">Parou? É de propósito. A página não está quebrada: ninguém precisa avisar a redação. Ligue o interruptor e o quadrado verde fica parado na primeira imagem, como a janela do GlintFX ficava no Linux até o conserto de 9 de outubro entrar no código. Desligue e as outras imagens voltam. Em aparelhos ajustados para reduzir movimento, as 30 imagens aparecem lado a lado, paradas, e com o interruptor ligado fica só a primeira.</figcaption>
</figure>
