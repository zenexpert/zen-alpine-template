<?php
/**
 * Page Template
 *
 * Loaded automatically by index.php?main_page=account_history.
 * Displays all customers previous orders
 *
 * @copyright Copyright 2003-2022 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Nov 26 Modified in v2.2.2 - Alpine template $
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
?>
<section class="container py-5 alpine-inner-page alpine-account-page" id="accountHistoryDefault">
  <h1 class="display-6 fw-bold mb-4"><?= HEADING_TITLE ?></h1>

<?php if (!empty($accountHistory)) { ?>
  <div class="table-responsive mb-4">
    <table class="table align-middle">
      <thead>
        <tr>
          <th scope="col"><?= rtrim(TEXT_ORDER_DATE, ': ') ?></th>
          <th scope="col"><?= rtrim(TEXT_ORDER_NUMBER, ': ') ?></th>
          <th scope="col"><?= rtrim(TEXT_ORDER_STATUS, ': ') ?></th>
          <th scope="col"><?= rtrim(TEXT_ORDER_PRODUCTS, ': ') ?></th>
          <th scope="col"><?= rtrim(TEXT_ORDER_COST, ': ') ?></th>
          <th scope="col" class="text-end"></th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($accountHistory as $history) {
          $viewUrl = zen_href_link(
              FILENAME_ACCOUNT_HISTORY_INFO,
              (isset($_GET['page']) ? 'page=' . (int)$_GET['page'] . '&' : '') . 'order_id=' . (int)$history['orders_id'],
              'SSL'
          );
      ?>
        <tr>
          <td><?= zen_date_long($history['date_purchased']) ?></td>
          <td class="fw-bolder"><?= TEXT_NUMBER_SYMBOL . (int)$history['orders_id'] ?></td>
          <td><?= zen_output_string_protected((string)$history['orders_status_name']) ?></td>
          <td>
            <?= (int)$history['product_count'] ?>
            <div class="small text-muted"><?= zen_output_string_protected((string)$history['order_type']) ?> <?= zen_output_string_protected($history['order_name']) ?></div>
          </td>
          <td><?= strip_tags((string)$history['order_total']) ?></td>
          <td class="text-end">
            <a class="btn btn-sm btn-outline-dark" href="<?= $viewUrl ?>"><?= BUTTON_VIEW_SMALL_ALT ?></a>
          </td>
        </tr>
      <?php } ?>
      </tbody>
    </table>
  </div>

  <?php if (is_object($history_split)) { ?>
  <p class="small text-muted mb-2"><?= $history_split->display_count(TEXT_DISPLAY_NUMBER_OF_ORDERS) ?></p>
  <?= alpine_page_links($history_split) ?>
  <?php } ?>

<?php } else { ?>
  <p class="text-muted mb-4" id="noAcctHistoryDefault"><?= TEXT_NO_PURCHASES ?></p>
<?php } ?>

  <div class="mt-4">
    <a class="btn btn-outline-dark" href="<?= zen_href_link(FILENAME_ACCOUNT, '', 'SSL') ?>"><?= BUTTON_BACK_ALT ?></a>
  </div>
</section>
