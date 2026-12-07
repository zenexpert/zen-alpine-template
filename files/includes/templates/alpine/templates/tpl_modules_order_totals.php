<?php
/**
 * Module Template - Alpine order totals
 *
 * Order-totals rows with flex title/amount layout for Alpine checkout sidebar.
 *
 * @copyright Copyright 2003-2026 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Nov 26 Modified in v2.2.2 - Alpine template $
 */
for ($i = 0; $i < $size; $i++) {
    $code = str_replace('_', '', $GLOBALS[$class]->code);
    $isTotal = (strpos($GLOBALS[$class]->code, 'total') !== false && $GLOBALS[$class]->code !== 'ot_subtotal');
    ?>
<div id="<?= $code ?>" class="alpine-ot-row d-flex justify-content-between align-items-baseline gap-3 py-1<?= $isTotal ? ' alpine-ot-grand border-top mt-2 pt-2 fw-bold' : '' ?>">
  <span class="alpine-ot-title lineTitle"><?= $GLOBALS[$class]->output[$i]['title'] ?></span>
  <span class="alpine-ot-amount totalBox text-nowrap"><?= $GLOBALS[$class]->output[$i]['text'] ?></span>
</div>
<?php } ?>
