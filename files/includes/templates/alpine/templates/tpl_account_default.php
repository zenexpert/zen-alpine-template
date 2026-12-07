<?php
/**
 * Page Template
 *
 * Loaded automatically by index.php?main_page=account.
 * Displays previous orders and options to change various Customer Account settings
 *
 * @copyright Copyright 2003-2024 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Nov 26 Modified in v2.2.2 - Alpine template $
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
?>
<section class="container py-5 alpine-inner-page alpine-account-page">
  <h1 class="display-6 fw-bold mb-4"><?= HEADING_TITLE ?></h1>
  <?php if ($messageStack->size('account') > 0) {
      echo $messageStack->output('account');
  } ?>
  <?php if (!empty($ordersArray)) { ?>
  <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h2 class="h5 fw-bold mb-0"><?= OVERVIEW_PREVIOUS_ORDERS ?></h2>
    <a class="fw-bolder" href="<?= zen_href_link(FILENAME_ACCOUNT_HISTORY, '', 'SSL') ?>"><?= OVERVIEW_SHOW_ALL_ORDERS ?></a>
  </div>
  <div class="table-responsive mb-5">
    <table class="table align-middle">
      <thead>
        <tr>
          <th><?= TABLE_HEADING_DATE ?></th>
          <th><?= TABLE_HEADING_ORDER_NUMBER ?></th>
          <th><?= TABLE_HEADING_SHIPPED_TO ?></th>
          <th><?= TABLE_HEADING_STATUS ?></th>
          <th><?= TABLE_HEADING_TOTAL ?></th>
          <th></th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($ordersArray as $orders) { ?>
        <tr>
          <td><?= zen_date_short($orders['date_purchased']) ?></td>
          <td class="fw-bolder"><?= TEXT_NUMBER_SYMBOL . $orders['orders_id'] ?></td>
          <td><?= zen_output_string_protected($orders['order_name']) . '<br>' . $orders['order_country'] ?></td>
          <td><?= $orders['orders_status_name'] ?></td>
          <td><?= $orders['order_total'] ?></td>
          <td><a class="btn btn-sm btn-outline-dark" href="<?= zen_href_link(FILENAME_ACCOUNT_HISTORY_INFO, 'order_id=' . (int)$orders['orders_id'], 'SSL') ?>"><?= BUTTON_VIEW_SMALL_ALT ?></a></td>
        </tr>
      <?php } ?>
      </tbody>
    </table>
  </div>
  <?php } ?>
  <div class="row g-4">
    <div class="col-md-6">
      <div class="border rounded-3 p-4 h-100">
        <h2 class="h5 fw-bold mb-3"><?= MY_ACCOUNT_TITLE ?></h2>
        <ul class="list-unstyled mb-0">
          <li class="mb-2"><a class="text-decoration-none" href="<?= zen_href_link(FILENAME_ACCOUNT_EDIT, '', 'SSL') ?>"><i class="bi bi-chevron-right"></i> <?= MY_ACCOUNT_INFORMATION ?></a></li>
          <li class="mb-2"><a class="text-decoration-none" href="<?= zen_href_link(FILENAME_ADDRESS_BOOK, '', 'SSL') ?>"><i class="bi bi-chevron-right"></i> <?= MY_ACCOUNT_ADDRESS_BOOK ?></a></li>
          <li class="mb-2"><a class="text-decoration-none" href="<?= zen_href_link(FILENAME_ACCOUNT_PASSWORD, '', 'SSL') ?>"><i class="bi bi-chevron-right"></i> <?= MY_ACCOUNT_PASSWORD ?></a></li>
        </ul>
      </div>
    </div>
    <?php if ((int)ACCOUNT_NEWSLETTER_STATUS > 0 || CUSTOMERS_PRODUCTS_NOTIFICATION_STATUS != '0') { ?>
    <div class="col-md-6">
      <div class="border rounded-3 p-4 h-100 bg-light">
        <h2 class="h5 fw-bold mb-3"><?= EMAIL_NOTIFICATIONS_TITLE ?></h2>
        <ul class="list-unstyled mb-0">
          <?php if ((int)ACCOUNT_NEWSLETTER_STATUS > 0) { ?>
          <li class="mb-2"><a class="text-decoration-none" href="<?= zen_href_link(FILENAME_ACCOUNT_NEWSLETTERS, '', 'SSL') ?>"><i class="bi bi-chevron-right"></i> <?= EMAIL_NOTIFICATIONS_NEWSLETTERS ?></a></li>
          <?php } ?>
          <?php if (CUSTOMERS_PRODUCTS_NOTIFICATION_STATUS == '1') { ?>
          <li class="mb-2"><a class="text-decoration-none" href="<?= zen_href_link(FILENAME_ACCOUNT_NOTIFICATIONS, '', 'SSL') ?>"><i class="bi bi-chevron-right"></i> <?= EMAIL_NOTIFICATIONS_PRODUCTS ?></a></li>
          <?php } ?>
        </ul>
      </div>
    </div>
    <?php } ?>
  </div>
  <div class="text-center mt-5">
    <a class="btn btn-outline-dark" href="<?= zen_href_link(FILENAME_LOGOFF, '', 'SSL') ?>"><?= HEADER_TITLE_LOGOFF ?></a>
  </div>
</section>
