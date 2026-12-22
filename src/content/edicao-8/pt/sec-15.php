<?php /* Cupom recortável (#8), seção 15, pt. O mesmo mini-app da #1 à #7 e o único backend vivo do site, o poll (api/cupom-voto.php). Sem bloco de copy: a copy vem do i18n ($t['banca']['cupom']) e o partial só delega ao include compartilhado src/includes/cupom.php. Só PERCENTUAL sai daqui (decisão do líder). Degrada sem JS (form nativo). Estilos: edicao.css (.cupom-*). */
$cp = $t['banca']['cupom'];
require __DIR__ . '/../../../includes/cupom.php';
