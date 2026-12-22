<?php /* Cut-out coupon (#8), section 15, en. The same mini-app as #1 to #7 and the site's only live backend, the poll (api/cupom-voto.php). No copy block: the copy comes from i18n ($t['banca']['cupom']) and the partial only delegates to the shared include src/includes/cupom.php. Only PERCENTAGE leaves here (leader's call). Degrades without JS (native form). Styles: edicao.css (.cupom-*). */
$cp = $t['banca']['cupom'];
require __DIR__ . '/../../../includes/cupom.php';
