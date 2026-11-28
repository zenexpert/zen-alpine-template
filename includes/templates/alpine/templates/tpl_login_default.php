<?php
/**
 * Page Template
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
<section class="container py-5 alpine-auth-page">
  <div class="row justify-content-center">
    <div class="col-12 col-lg-10 col-xl-9">
      <h1 class="display-6 fw-bold text-center mb-5"><?= HEADING_TITLE ?></h1>
      <?php if ($messageStack->size('login') > 0) {
          echo $messageStack->output('login');
      } ?>
      <div class="row g-5">
        <div class="col-md-6">
          <div class="border rounded-3 p-4 p-md-5 h-100 bg-white">
            <h2 class="h4 fw-bold mb-3"><?= HEADING_RETURNING_CUSTOMER ?></h2>
            <p class="text-muted mb-4"><?= TEXT_RETURNING_CUSTOMER_SPLIT ?></p>
            <?= zen_draw_form('login', zen_href_link(FILENAME_LOGIN, 'action=process' . (isset($_GET['gv_no']) ? '&gv_no=' . preg_replace('/[^0-9.,%]/', '', $_GET['gv_no']) : ''), 'SSL'), 'post', 'class="alpine-form"') ?>
              <div class="mb-3">
                <label class="form-label fw-bolder small text-uppercase" for="login-email-address"><?= ENTRY_EMAIL_ADDRESS ?></label>
                <?= zen_draw_input_field('email_address', '', 'size="40" id="login-email-address" class="form-control form-control-lg" autocomplete="username" autofocus' . ((int)ENTRY_EMAIL_ADDRESS_MIN_LENGTH > 0 ? ' required' : ''), 'email') ?>
              </div>
              <div class="mb-3">
                <label class="form-label fw-bolder small text-uppercase" for="login-password"><?= ENTRY_PASSWORD ?></label>
                <?= zen_draw_password_field('password', '', 'size="40" id="login-password" class="form-control form-control-lg" autocomplete="current-password"' . ((int)ENTRY_PASSWORD_MIN_LENGTH > 0 ? ' required' : '')) ?>
              </div>
              <div class="d-flex justify-content-between align-items-center mb-4">
                <a class="small" href="<?= zen_href_link(FILENAME_PASSWORD_FORGOTTEN, '', 'SSL') ?>"><?= TEXT_PASSWORD_FORGOTTEN ?></a>
              </div>
              <button type="submit" class="btn btn-dark btn-dark-chunky text-white w-100"><?= BUTTON_LOGIN_ALT ?></button>
            </form>
          </div>
        </div>
        <div class="col-md-6">
          <div class="border rounded-3 p-4 p-md-5 h-100 bg-light">
            <h2 class="h4 fw-bold mb-3"><?= HEADING_NEW_CUSTOMER ?></h2>
            <p class="text-muted mb-4"><?= TEXT_NEW_CUSTOMER_INTRODUCTION ?></p>
            <a class="btn btn-orange btn-orange-chunky text-white" href="<?= zen_href_link(FILENAME_CREATE_ACCOUNT, (isset($_GET['gv_no']) ? 'gv_no=' . preg_replace('/[^0-9.,%]/', '', $_GET['gv_no']) : ''), 'SSL') ?>"><?= BUTTON_CREATE_ACCOUNT_ALT ?></a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
