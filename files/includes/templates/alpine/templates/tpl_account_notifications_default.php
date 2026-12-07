<?php
/**
 * Page Template
 *
 * Loaded automatically by index.php?main_page=account_notifications.
 * Allows customer to manage product notifications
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
<section class="container py-5 alpine-inner-page alpine-account-page" id="accountNotifications">
  <h1 class="display-6 fw-bold mb-4"><?= HEADING_TITLE ?></h1>
  <div class="border rounded-3 p-4 p-md-5 bg-white">
    <?= tpl_account_notifications_default . phpzen_draw_form('account_notifications', zen_href_link(FILENAME_ACCOUNT_NOTIFICATIONS, '', 'SSL'), 'post', 'class="alpine-form"') . zen_draw_hidden_field('action', 'process') ?>
    <p class="text-muted mb-4"><?= MY_NOTIFICATIONS_DESCRIPTION ?></p>

    <h2 class="h5 fw-bold mb-3"><?= GLOBAL_NOTIFICATIONS_TITLE ?></h2>
    <label class="alpine-choice d-flex align-items-start gap-2 mb-4" for="globalnotify">
      <?= zen_draw_checkbox_field('product_global', '1', (($global->fields['global_product_notifications'] == '1') ? true : false), 'id="globalnotify" class="form-check-input mt-1"') ?>
      <span><?= GLOBAL_NOTIFICATIONS_DESCRIPTION ?></span>
    </label>

    <?php if ($flag_global_notifications != '1') { ?>
    <h2 class="h5 fw-bold mb-3"><?= NOTIFICATIONS_TITLE ?></h2>
    <?php if ($flag_products_check) { ?>
    <p class="text-muted mb-3"><?= NOTIFICATIONS_DESCRIPTION ?></p>
    <div class="mb-4">
      <?php foreach ($notificationsArray as $notifications) { ?>
      <label class="alpine-choice d-flex align-items-center gap-2 mb-2" for="notify-<?= $notifications['counter'] ?>">
        <?= zen_draw_checkbox_field('notify[]', $notifications['products_id'], true, 'id="notify-' . $notifications['counter'] . '" class="form-check-input"') ?>
        <span><?= $notifications['products_name'] ?></span>
      </label>
      <?php } ?>
    </div>
    <?php } else { ?>
    <p class="text-muted mb-4"><?= NOTIFICATIONS_NON_EXISTING ?></p>
    <?php } ?>
    <?php } ?>

    <div class="d-flex flex-wrap gap-2">
      <button type="submit" class="btn btn-dark btn-dark-chunky text-white"><?= BUTTON_UPDATE_ALT ?></button>
      <a class="btn btn-outline-dark" href="<?= zen_href_link(FILENAME_ACCOUNT, '', 'SSL') ?>"><?= BUTTON_BACK_ALT ?></a>
    </div>
    </form>
  </div>
</section>
