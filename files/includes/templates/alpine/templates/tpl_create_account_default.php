<?php
/**
 * Page Template
 *
 * Loaded automatically by index.php?main_page=create_account.
 * Displays Create Account form.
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
<section class="container py-5 alpine-auth-page alpine-inner-page">
  <div class="row justify-content-center">
    <div class="col-12 col-lg-10">
      <h1 class="display-6 fw-bold text-center mb-3"><?= HEADING_TITLE ?></h1>
      <p class="text-center text-muted mb-5"><?= sprintf(TEXT_ORIGIN_LOGIN, zen_href_link(FILENAME_LOGIN, zen_get_all_get_params(['action']), 'SSL')) ?></p>
      <?php if ($messageStack->size('create_account') > 0) {
          echo $messageStack->output('create_account');
      } ?>
      <div class="border rounded-3 p-4 p-md-5 bg-white">
        <?= tpl_create_account_default . phpzen_draw_form('createAccountForm', zen_href_link(FILENAME_CREATE_ACCOUNT, '', 'SSL'), 'post', 'onsubmit="return check_form(createAccountForm);" id="createAccountForm" class="alpine-form"') . zen_draw_hidden_field('action', 'process') . zen_draw_hidden_field('email_pref_html', 'email_format') ?>
        <?php require $template->get_template_dir('tpl_modules_create_account.php', DIR_WS_TEMPLATE, $current_page_base, 'templates') . '/tpl_modules_create_account.php'; ?>
        <button type="submit" class="btn btn-dark btn-dark-chunky text-white w-100 mt-3"><?= BUTTON_SUBMIT_ALT ?></button>
        </form>
      </div>
    </div>
  </div>
</section>
