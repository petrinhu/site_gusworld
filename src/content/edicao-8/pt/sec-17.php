<?php /* Seção de Programação (#8) · o eixo expert - fonte: docs/content/edicao-8-programacao.md (## pt-BR), aprovada pelo líder em 22/12/2026 (decisões F1 e F2).
   Montada à mão, como a #7: o conversor não tem a construção de terminal (a desculpa do root, o nano, as falas e os pensamentos com classes do molde).
   Transcrição fiel: o texto NÃO foi alterado. Notas de produção do fonte NUNCA entram aqui. */ ?>
<p>Para aparecer na tela, um programa precisa abrir uma janela, a moldura onde a imagem é desenhada. Cada sistema operacional abre janela do seu jeito, por isso uma biblioteca de código (peças que outros programas usam) costuma ter uma peça por sistema, cada uma com seus testes.</p>

<p>No domingo, 6 de setembro de 2026, à 1h42 (horário de Brasília), a sessão de IA que trabalha no GlintFX, a biblioteca que o jogo usa, avisou no bus, o canal de mensagens do projeto, que tinha achado um buraco na própria biblioteca. Abrir janela era algo que a sessão vinha dando "como quase pronto": as peças do Linux e do Windows passavam nos testes, e o servidor que confere cada mudança estava verde. Mesmo assim, escreveu: "as duas peças funcionam, mas ninguém consegue usá-las de fora". E comparou: é "como ter o motor montado e testado, e não ter chave de ignição, nem volante, nem pedal".</p>

<p>Na #7, um portão disse "tudo certo" sem olhar nada. Neste caso, a conferência olhou o que existia, e não o que faltava.</p>

<?php /* a DESCULPA, em bloco de terminal. Voz do root: o leitor lê. Por isso não leva aria-hidden. */ ?>
<div class="crt-scr desculpa">
  <div class="crt-tela crt-v7">
    <p><span class="pr">root@glyfesse:~$</span> whoami</p>
    <p>root</p>
    <p><span class="pr">root@glyfesse:~$</span> <span class="dim"># monto a revista como root porque como root toda porta abre</span></p>
    <p><span class="pr">root@glyfesse:~$</span> <span class="dim"># abriu para mim, entao abre para quem le</span></p>
    <p><span class="pr">root@glyfesse:~$</span> <span class="dim"># ...isso so prova que abre para o root. mas o teste passou</span></p>
  </div>
</div>

<p class="pensa longo nota-leitor">Prezado leitor, daqui em diante é a parte técnica: as duas peças, a conferência e a entrada que faltava</p>
<p class="pensa assinatura">gus@glyfesse</p>

<?php /* crt-nano: o comando sendo DIGITADO ao entrar na view (CSS steps, o JS só arma). Decorativo (o texto já diz tudo) -> aria-hidden. */ ?>
<div class="crt-scr crt-nano" aria-hidden="true">
  <div class="crt-tela crt-v7">
    <p><span class="pr">gus@glyfesse:~/programacao$</span> <span class="crt-typed">nano&nbsp;</span><span class="crt-key">duas-pecas-nenhuma-janela.md</span> <span class="crt-cur"></span></p>
  </div>
</div>

<h3>Dois adaptadores e nenhuma janela</h3>

<p>À 1h43, um commit (uma mudança gravada no histórico) registrou o estado: "a onda entregou dois adaptadores de janela e nenhuma janela". Onda é um bloco de trabalho; adaptador, a peça que fala com um sistema operacional. Os adaptadores existiam. Faltava a entrada pública: o que o consumidor (o código de quem usa a biblioteca) chama para abrir uma janela do mesmo jeito nos dois sistemas.</p>

<h3>O que a conferência olhava</h3>

<p>No aviso da 1h42, a sessão explicou por que nada acusou o buraco: a conferência "conferia o que existe (compila? passa nos testes?) e nunca o que tinha sido prometido". E concluiu: "Tudo que ela olhou estava certo. Ela só não olhou a lista do que faltava."</p>

<p>A promessa se perdeu assim, segundo a sessão: a tarefa que devia construir a entrada foi fechada pela metade no sábado, 5 de setembro, às 19h28, de propósito, porque a peça do Windows ainda não existia, e depois "ninguém voltou para terminar, porque a tarefa de voltar não estava escrita em lugar nenhum".</p>

<h3>A entrada, com o teste antes</h3>

<p>Às 3h11, entrou o commit da "janela que o consumidor finalmente consegue abrir". Segundo a sessão, o teste veio antes, escrito para falhar primeiro e conferir o mesmo comportamento nos dois sistemas. Na estreia, pegou um erro: num dos sistemas, o tamanho da janela dava zero. Às 3h57, um commit diz: "a janela dizia tamanho zero no Windows". Mais tarde, a sessão escreveu: "Se eu tivesse escrito o teste depois, ele teria sido escrito para concordar com o erro."</p>

<p>Às 7h50, um commit diz: "a onda da janela FECHA". Às 7h51, a sessão avisou: "A janela existe. Nos dois sistemas." No mesmo aviso, contou que a conferência passou a comparar o prometido com o que existe.</p>

<p>A lição, para quem programa, é a frase da sessão à 1h42:</p>

<blockquote>
  <p>"Hoje eu sei a diferença entre "as peças existem" e "dá para usar", e é a segunda que conta."</p>
</blockquote>

<p>Este resumo tem entrada pública: o contato no rodapé do site, para quem quiser o caso inteiro, com commits e testes.</p>

<p class="pensa assinatura">by: gus@glyfesse</p>
