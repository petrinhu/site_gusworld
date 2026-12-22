<?php /* HQ (secao 11) da #8: "o que vem depois do tudo certo", versao A do roteiro
   aprovada pelo lider em 22/12/2026 (docs/content/edicao-8-hq-roteiro.md, pt-BR).
   Tres quadros de terminal RECRIADOS em CSS (texto, nao imagem). Sem personagem,
   sem imagem, sem sprite, sem JS. Texto de tela em ASCII, sem acento (regra tela x papel).
   O "_" do roteiro e o cursor (.crt-cur), nao e texto. As barras sao texto: "#" e a
   parte feita, "." a que falta; o rotulo do role="img" diz o estado para o leitor de tela.
   Estilos: edicao.css, classes da #7 (.hq-q-col, .hq-leg) e as existentes (.hq-strip,
   .hq-q, .crt-tela, .crt-v7, .pr, .dim). */ ?>
<figure class="hq ed8-hq">
  <div class="hq-strip">

    <?php /* Quadro 1: a conferencia deu tudo certo, a instalacao comeca e vai pela metade. */ ?>
    <div class="hq-q-col">
      <div class="hq-q">
        <span class="hq-n" aria-hidden="true">1</span>
        <div class="crt-tela crt-v7">
          <p><span class="pr">resultado: tudo certo</span></p>
          <p>instalando...</p>
          <p role="img" aria-label="barra de progresso pela metade">[#####<span class="dim">.....</span>]</p>
          <p><span class="crt-cur" aria-hidden="true"></span></p>
        </div>
      </div>
      <p class="hq-leg">instalando.</p>
    </div>

    <?php /* Quadro 2: a barra cheia e o pronto. O final falso que o leitor acredita. */ ?>
    <div class="hq-q-col">
      <div class="hq-q">
        <span class="hq-n" aria-hidden="true">2</span>
        <div class="crt-tela crt-v7">
          <p><span class="pr">resultado: tudo certo</span></p>
          <p>instalando...</p>
          <p role="img" aria-label="barra de progresso completa">[##########]</p>
          <p><span class="pr">pronto</span></p>
          <p><span class="crt-cur" aria-hidden="true"></span></p>
        </div>
      </div>
      <p class="hq-leg">pronto.</p>
    </div>

    <?php /* Quadro 3: o pronto continua aceso; embaixo, uma etapa nova com barra vazia. Sem comentario na tela. */ ?>
    <div class="hq-q-col">
      <div class="hq-q">
        <span class="hq-n" aria-hidden="true">3</span>
        <div class="crt-tela crt-v7">
          <p><span class="pr">resultado: tudo certo</span></p>
          <p>instalando...</p>
          <p role="img" aria-label="barra de progresso completa">[##########]</p>
          <p><span class="pr">pronto</span></p>
          <p>finalizando...</p>
          <p role="img" aria-label="barra de progresso vazia">[<span class="dim">..........</span>]</p>
          <p><span class="crt-cur" aria-hidden="true"></span></p>
        </div>
      </div>
      <p class="hq-leg">pronto.</p>
    </div>

  </div>
</figure>
