<?php /* Galeria de Bugs (#8), a partir de docs/content/edicao-8-galeria-bugs.md (## pt-BR). */ ?>
<p class="fala"><span class="prompt">gus@glyfesse:~/galeria$</span> <span class="dito">galeria de bugs</span></p>

<h3>A janela que virou foto</h3>

<p>O programa rodava. A tela, não. No Linux, a janela do GlintFX, a biblioteca que desenha as imagens do jogo, mostrava a primeira imagem e ficava nela, parada como foto. Quem joga conhece a cena: é a de um jogo travado. Só que o programa não tinha travado: continuava mandando imagem atrás de imagem para uma tela que não saía da primeira.</p>

<h3>O pedido que saía tarde</h3>

<p>Para pôr a imagem seguinte na tela, a biblioteca precisa de um sinal do sistema de janelas do Linux de que já pode mandar a próxima. O pedido desse sinal tem de ir junto com a imagem. O GlintFX fazia o pedido depois de entregar a imagem: tarde demais. O sinal não chegava, e a imagem seguinte não saía.</p>

<p>O registro de mudanças da versão 0.6.1.0, de 10 de outubro (a lista do que muda em cada versão da biblioteca), conta o que acontecia por dentro: cada pedido para mostrar uma imagem nova voltava com a resposta <code>skipped_hidden</code>, que em inglês quer dizer "pulada, escondida", e a imagem não chegava à tela. A janela estava ali, à vista, com a primeira imagem.</p>

<h3>As datas do defeito</h3>

<p>A ordem errada já estava no código do GlintFX num commit (cada mudança gravada no histórico do código) de 6 de setembro de 2026, às 15h55 (horário de Brasília), e na versão 0.3.0.0, de 8 de setembro. O commit do conserto registra o defeito de 13 de setembro a 9 de outubro. As datas dizem coisas diferentes: a de 6 de setembro mostra a ordem errada já no código; a de 13 de setembro abre o intervalo que o conserto registra. O que houve entre uma e outra, esta galeria não afirma.</p>

<p>As horas anteriores daquele mesmo 6 de setembro são assunto da Seção de Programação.</p>

<h3>O aviso de pronto</h3>

<p>Em 6 de outubro, às 6h34, a sessão do GlintFX, a IA que trabalha na biblioteca, avisou no bus, o canal de mensagens entre as sessões de IA do projeto: "O desenho na tela ficou pronto: versão v0.6.0.0". O aviso falava de desenhar retângulos e quadrados coloridos, em camadas. No Linux, a janela ainda parava na primeira imagem.</p>

<h3>O conserto</h3>

<p>Em 9 de outubro, às 11h55, o conserto entrou no código: o pedido do sinal passou a sair antes da entrega da imagem. O conserto está na versão 0.6.1.0, de 10 de outubro, e não na 0.6.0.0, a do aviso de pronto. Às 18h do mesmo dia 10, a sessão do GlintFX escreveu no bus: "Achamos e consertamos um defeito grande". No teste automático da biblioteca, a contagem de imagens desenhadas foi de 1, antes do conserto, para 30, depois.</p>

<p>Esta galeria usa as casas do catálogo de bugs de Gus Dragon, playtester, Revisor Adversarial de Design. O catálogo foi apresentado na Edição #7. Em 11 de outubro, último dia que esta edição cobre, a janela do Linux está em Bug Consertado, a casa do que já aconteceu e foi resolvido.</p>

<?php require __DIR__ . "/janela-30-quadros.php"; ?>

<h3>No Windows, nem isso</h3>

<p>No Linux, a janela parava na primeira imagem. No Windows, nem isso. Em 8 de outubro, às 2h53, a sessão do GlintFX avisou no bus: "No Windows, a janela agora aparece. Antes ela nem surgia na tela." O conserto tinha entrado no código em 6 de outubro, às 23h01: a janela nasce invisível e passa a ser mostrada logo antes da primeira imagem. Em 11 de outubro, também Bug Consertado.</p>

<p>Esta galeria registra os defeitos e a casa de cada um em 11 de outubro.</p>
