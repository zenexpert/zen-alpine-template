<?php
/**
 * Page Template
 *
 * Loaded automatically by index.php?main_page=account_password.
 * Allows customer to change their password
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
<section class="container py-5 alpine-inner-page alpine-account-page" id="accountPassword">
  <h1 class="display-6 fw-bold mb-4"><?= HEADING_TITLE ?></h1>
  <?php if ($messageStack->size('account_password') > 0) {
      echo $messageStack->output('account_password');
  } ?>
  <div class="border rounded-3 p-4 p-md-5 bg-white">
    <?= tpl_account_password_default . phpzen_draw_form('account_password', zen_href_link(FILENAME_ACCOUNT_PASSWORD, '', 'SSL'), 'post', 'onsubmit="return check_form(account_password);" class="alpine-form"') . zen_draw_hidden_field('action', 'process') ?>
    <p class="small text-muted mb-4"><?= FORM_REQUIRED_INFORMATION ?></p>

    <div class="mb-3">
      <label class="form-label" for="password-current"><?= ENTRY_PASSWORD_CURRENT ?></label>
      <?= zen_draw_password_field('password_current', '', 'id="password-current" class="form-control" autocomplete="current-password" placeholder="' . ENTRY_PASSWORD_CURRENT_TEXT . '" required autofocus') ?>
    </div>
    <div class="mb-3">
      <label class="form-label" for="password-new"><?= ENTRY_PASSWORD_NEW ?></label>
      <?= zen_draw_password_field('password_new', '', 'id="password-new" class="form-control" autocomplete="new-password" placeholder="' . ENTRY_PASSWORD_NEW_TEXT . '" required') ?>
    </div>
    <div class="mb-4">
      <label class="form-label" for="password-confirm"><?= ENTRY_PASSWORD_CONFIRMATION ?></label>
      <?= zen_draw_password_field('password_confirmation', '', 'id="password-confirm" class="form-control" autocomplete="new-password" placeholder="' . ENTRY_PASSWORD_CONFIRMATION_TEXT . '" required') ?>
    </div>

    <div class="d-flex flex-wrap gap-2">
      <button type="submit" class="btn btn-dark btn-dark-chunky text-white"><?= BUTTON_SUBMIT_ALT ?></button>
      <a class="btn btn-outline-dark" href="<?= zen_href_link(FILENAME_ACCOUNT, '', 'SSL') ?>"><?= BUTTON_BACK_ALT ?></a>
    </div>
    </form>
  </div>
</section>
