<?php
/**
 * Page Template
 *
 * Loaded automatically by index.php?main_page=account_newsletters.
 * Subscribe/Unsubscribe from General Newsletter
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
<section class="container py-5 alpine-inner-page alpine-account-page" id="acctNewslettersDefault">
  <h1 class="display-6 fw-bold mb-4"><?= HEADING_TITLE ?></h1>
  <?php if ($messageStack->size('newsletter') > 0) {
      echo $messageStack->output('newsletter');
  } ?>
  <div class="border rounded-3 p-4 p-md-5 bg-white">
    <?= tpl_account_newsletters_default . phpzen_draw_form('account_newsletter', zen_href_link(FILENAME_ACCOUNT_NEWSLETTERS, '', 'SSL'), 'post', 'class="alpine-form"') . zen_draw_hidden_field('action', 'process') ?>
    <h2 class="h5 fw-bold mb-3"><?= MY_NEWSLETTERS_GENERAL_NEWSLETTER ?></h2>
    <label class="alpine-choice d-flex align-items-start gap-2 mb-4" for="newsletter">
      <?= zen_draw_checkbox_field('newsletter_general', '1', (($newsletter->fields['customers_newsletter'] == '1') ? true : false), 'id="newsletter" class="form-check-input mt-1"') ?>
      <span><?= MY_NEWSLETTERS_GENERAL_NEWSLETTER_DESCRIPTION ?></span>
    </label>
    <div class="d-flex flex-wrap gap-2">
      <button type="submit" class="btn btn-dark btn-dark-chunky text-white"><?= BUTTON_UPDATE_ALT ?></button>
      <a class="btn btn-outline-dark" href="<?= zen_href_link(FILENAME_ACCOUNT, '', 'SSL') ?>"><?= BUTTON_BACK_ALT ?></a>
    </div>
    </form>
  </div>
</section>
