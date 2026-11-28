<?php
/**
 * Module Template
 *
 * @copyright Copyright 2003-2024 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Nov 26 Modified in v2.2.2 - Alpine template $
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
if (empty($expectedItems) || !is_array($expectedItems)) {
    return;
}
?>
<div class="alpine-centerbox alpine-upcoming mb-5">
  <h2 class="fw-bold mb-4"><?= TABLE_HEADING_UPCOMING_PRODUCTS ?></h2>
  <div class="table-responsive border rounded-3">
    <table class="table align-middle mb-0">
      <caption class="visually-hidden"><?= CAPTION_UPCOMING_PRODUCTS ?></caption>
      <thead>
        <tr>
          <th scope="col"><?= TABLE_HEADING_PRODUCTS ?></th>
          <th scope="col" class="text-end"><?= TABLE_HEADING_DATE_EXPECTED ?></th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($expectedItems as $item) {
          $pid = (int)$item['products_id'];
          $cPath = $productsInCategory[$pid] ?? '';
      ?>
        <tr>
          <td>
            <a class="fw-semibold text-decoration-none text-body" href="<?= zen_href_link(zen_get_info_page($pid), 'cPath=' . $cPath . '&products_id=' . $pid) ?>"><?= $item['products_name'] ?></a>
          </td>
          <td class="text-end text-muted"><?= zen_date_short($item['date_expected']) ?></td>
        </tr>
      <?php } ?>
      </tbody>
    </table>
  </div>
</div>
