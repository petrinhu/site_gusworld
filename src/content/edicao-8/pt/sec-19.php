<?php /* Expediente (colofão) #8, pt. Molde da #7: DATA-DRIVEN, título e data saem do $ctx (data/edicoes.php), nunca digitados à mão; data_por_extenso() é o formatador do masthead (src/lib/view.php). Separador do título: middot (&middot;), não travessão.
   Textos: docs/content/edicao-8-copies-curtas.md, "## Seção 19, Expediente: linhas" (bloco "## pt-BR") e "## Seção 19, Expediente: nota do editor" (PROPOSTA A, escolhida pelo líder em 22/12/2026: "A, a da Errata"). Todas as linhas aprovadas pelo líder em 22/12/2026 (PAUTA-EDICAO-8.md). Ordem: capa, pôster, HQ, crédito do Gus Dragon, entrevista, texto, traduções, direitos.
   O crédito ao Gus Dragon sai nos dois papéis (T3), sem dinheiro e sem nenhuma palavra dele. Notas de produção do fonte NUNCA entram aqui. */ ?>
<div class="colofao">
  <p class="colo-titulo">GLYFESSE #<?= h((string) $ctx['numero']) ?> &middot; <?= h((string) $ctx['titulo']) ?></p>
  <p class="colo-data"><?= h(data_por_extenso((string) $ctx['data'], (string) $ctx['idioma'], $t)) ?></p>

  <p class="colo-creditos">
    Escrito por <span class="prompt">gus@glyfesse:~$</span><br>
    Editado por <span class="prompt">root@glyfesse:~$</span>
  </p>

  <p class="colo-creditos">A capa desta edição é arte gerada por IA. Prompt: Claude &middot; Imagem gerada: Grok Imagine.</p>

  <p class="colo-creditos">A imagem do pôster central foi desenhada por um programa de exemplo do GlintFX, uma biblioteca escrita com agentes de IA, e capturada por um teste automático. Crédito da imagem: GlintFX.</p>

  <p class="colo-creditos">A HQ desta edição foi criada pela revista: roteiro e arte de agentes de IA, aprovados pelo editor. Não houve artista nesta edição.</p>

  <p class="colo-creditos">A issue 11, de onde parte a reportagem de capa, e o catálogo de bugs usado na Galeria são de Gus Dragon, playtester, Revisor Adversarial de Design.</p>

  <p class="colo-creditos">As respostas do Bento são de um personagem, escritas por agentes de IA a partir da ficha dele, e aprovadas pelo editor.</p>

  <p class="colo-creditos">Texto: rascunhado com agentes de IA e revisado pelo editor.</p>

  <p class="colo-creditos">As traduções para o inglês são de agente de IA, aprovadas pelo editor.</p>

  <p class="colo-direitos">Todos os direitos reservados.</p>
</div>

<hr class="colo-sep">

<p class="fala"><span class="prompt">root@glyfesse:~/expediente$</span> <span class="dito">nota do editor</span></p>

<p>Na edição passada eu escrevi que a decisão e a frase estavam aqui, com as datas. Estavam. Na mesma edição havia uma palavra que a fonte não tinha. Esta edição tira a palavra e diz onde ela estava.</p>
