<?php
/**
 * Page Template
 *
 * Loaded automatically by index.php?main_page=adress_book.
 * Allows customer to manage entries in their address book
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
<section class="container py-5 alpine-inner-page alpine-account-page" id="addressBookDefault">
  <h1 class="display-6 fw-bold mb-4"><?= HEADING_TITLE ?></h1>
  <?php if ($messageStack->size('addressbook') > 0) {
      echo $messageStack->output('addressbook');
  } ?>

  <div class="border rounded-3 p-4 p-md-5 bg-white mb-4">
    <h2 class="h5 fw-bold mb-3"><?= PRIMARY_ADDRESS_TITLE ?></h2>
    <address class="mb-2"><?= zen_address_label($_SESSION['customer_id'], $_SESSION['customer_default_address_id'], true, ' ', '<br>') ?></address>
    <p class="text-muted small mb-0"><?= PRIMARY_ADDRESS_DESCRIPTION ?></p>
  </div>

  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h2 class="h5 fw-bold mb-0"><?= ADDRESS_BOOK_TITLE ?></h2>
    <p class="small text-muted mb-0"><?= sprintf(TEXT_MAXIMUM_ENTRIES, MAX_ADDRESS_BOOK_ENTRIES) ?></p>
  </div>

  <div class="row g-4 mb-4">
    <?php foreach ($addressArray as $addresses) { ?>
    <div class="col-md-6">
      <article class="border rounded-3 p-4 h-100">
        <h3 class="h6 fw-bold mb-2">
          <?= zen_output_string_protected($addresses['firstname'] . ' ' . $addresses['lastname']) ?>
          <?php if ($addresses['address_book_id'] == $_SESSION['customer_default_address_id']) {
              echo ' <span class="badge text-bg-dark">' . PRIMARY_ADDRESS . '</span>';
          } ?>
        </h3>
        <address class="text-muted mb-3"><?= zen_address_format($addresses['format_id'], $addresses['address'], true, ' ', '<br>') ?></address>
        <div class="d-flex flex-wrap gap-2">
          <a class="btn btn-sm btn-outline-dark" href="<?= zen_href_link(FILENAME_ADDRESS_BOOK_PROCESS, 'edit=' . (int)$addresses['address_book_id'], 'SSL') ?>"><?= BUTTON_EDIT_SMALL_ALT ?></a>
          <a class="btn btn-sm btn-link text-danger text-decoration-none" href="<?= zen_href_link(FILENAME_ADDRESS_BOOK_PROCESS, 'delete=' . (int)$addresses['address_book_id'], 'SSL') ?>"><?= BUTTON_DELETE_SMALL_ALT ?></a>
        </div>
      </article>
    </div>
    <?php } ?>
  </div>

  <div class="d-flex flex-wrap gap-2">
    <?php if (count($addressArray) < MAX_ADDRESS_BOOK_ENTRIES) { ?>
    <a class="btn btn-dark btn-dark-chunky text-white" href="<?= zen_href_link(FILENAME_ADDRESS_BOOK_PROCESS, '', 'SSL') ?>"><?= BUTTON_ADD_ADDRESS_ALT ?></a>
    <?php } ?>
    <a class="btn btn-outline-dark" href="<?= zen_href_link(FILENAME_ACCOUNT, '', 'SSL') ?>"><?= BUTTON_BACK_ALT ?></a>
  </div>
</section>
