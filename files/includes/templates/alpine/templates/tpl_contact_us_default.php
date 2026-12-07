<?php
/**
 * Page Template
 *
 * Loaded automatically by index.php?main_page=contact_us.
 * Displays contact us page form.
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
<section class="container py-5 alpine-inner-page">
  <h1 class="display-6 fw-bold text-center mb-5"><?= HEADING_TITLE ?></h1>
  <?php if ($messageStack->size('contact') > 0) {
      echo $messageStack->output('contact');
  } ?>
  <div class="row g-5">
    <div class="col-md-5">
      <h2 class="h5 fw-bold mb-3"><?= TEXT_ALPINE_CONTACT ?></h2>
      <p class="text-muted"><?= nl2br(zen_output_string_protected(alpine_cfg('ADDRESS', STORE_NAME_ADDRESS))) ?>
      <?php if (trim((string)alpine_cfg('PHONE', '')) !== '') { ?>
      <p class="mb-1"><a class="fw-bolder text-decoration-underline" href="tel:<?= zen_output_string_protected(alpine_cfg('PHONE', '')) ?>"><?= zen_output_string_protected(alpine_cfg('PHONE', '')) ?></a></p>
      <?php } ?>
      <p><a class="text-decoration-none" href="mailto:<?= zen_output_string_protected(STORE_OWNER_EMAIL_ADDRESS) ?>"><?= zen_output_string_protected(STORE_OWNER_EMAIL_ADDRESS) ?></a></p>
      <?php if (DEFINE_CONTACT_US_STATUS >= 1 && DEFINE_CONTACT_US_STATUS <= 2) {
          require $define_page;
      } ?>
    </div>
    <div class="col-md-7">
      <div class="border rounded-3 p-4 p-md-5 bg-white">
        <?= zen_draw_form('contact_us', zen_href_link(FILENAME_CONTACT_US, 'action=send', 'SSL'), 'post', 'class="alpine-form"') ?>
          <label class="form-label" for="contactname"><?= ENTRY_NAME ?></label>
          <?= zen_draw_input_field('contactname', $name ?? '', 'size="40" id="contactname" class="form-control" required') ?>
          <label class="form-label" for="email-address"><?= ENTRY_EMAIL ?></label>
          <?= zen_draw_input_field('email', $email_address ?? '', 'size="40" id="email-address" class="form-control" autocomplete="email" required', 'email') ?>
          <label class="form-label" for="telephone"><?= ENTRY_TELEPHONE_NUMBER ?></label>
          <?= zen_draw_input_field('telephone', $telephone ?? '', 'size="20" id="telephone" class="form-control" autocomplete="tel"', 'tel') ?>
          <label class="form-label" for="enquiry"><?= ENTRY_ENQUIRY ?></label>
          <?= zen_draw_textarea_field('enquiry', '30', '7', $enquiry ?? '', 'id="enquiry" class="form-control" required') ?>
          <?= zen_draw_input_field($antiSpamFieldName ?? 'should_be_empty', '', 'size="40" id="CUAS" style="visibility:hidden;display:none;" autocomplete="off"') ?>
          <button type="submit" class="btn btn-dark btn-dark-chunky text-white mt-2"><?= BUTTON_SEND_ALT ?></button>
        </form>
      </div>
    </div>
  </div>
</section>
