<?php
/**
 * Page Template
 *
 * Loaded automatically by index.php?main_page=account_edit.
 * View or change Customer Account Information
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
<section class="container py-5 alpine-inner-page alpine-account-page" id="accountEditDefault">
  <h1 class="display-6 fw-bold mb-4"><?= HEADING_TITLE ?></h1>
  <?php if ($messageStack->size('account_edit') > 0) {
      echo $messageStack->output('account_edit');
  } ?>
  <div class="border rounded-3 p-4 p-md-5 bg-white">
    <?= tpl_account_edit_default . phpzen_draw_form('account_edit', zen_href_link(FILENAME_ACCOUNT_EDIT, '', 'SSL'), 'post', 'onsubmit="return check_form(account_edit);" class="alpine-form"') . zen_draw_hidden_field('action', 'process') ?>
    <p class="small text-muted mb-4"><?= FORM_REQUIRED_INFORMATION ?></p>

    <?php if (ACCOUNT_GENDER == 'true') { ?>
    <div class="mb-3 d-flex flex-wrap gap-3 align-items-center">
      <?= zen_draw_radio_field('gender', 'm', $male, 'id="gender-male" class="form-check-input"') ?>
      <label class="form-check-label" for="gender-male"><?= MALE ?></label>
      <?= zen_draw_radio_field('gender', 'f', $female, 'id="gender-female" class="form-check-input"') ?>
      <label class="form-check-label" for="gender-female"><?= FEMALE ?></label>
      <?php if (!empty(ENTRY_GENDER_TEXT)) { ?><span class="text-danger small"><?= ENTRY_GENDER_TEXT ?></span><?php } ?>
    </div>
    <?php } ?>

    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label" for="firstname"><?= ENTRY_FIRST_NAME ?></label>
        <?= zen_draw_input_field('firstname', $account->fields['customers_firstname'], 'id="firstname" class="form-control" placeholder="' . ENTRY_FIRST_NAME_TEXT . '"' . ((int)ENTRY_FIRST_NAME_MIN_LENGTH > 0 ? ' required' : '')) ?>
      </div>
      <div class="col-md-6">
        <label class="form-label" for="lastname"><?= ENTRY_LAST_NAME ?></label>
        <?= zen_draw_input_field('lastname', $account->fields['customers_lastname'], 'id="lastname" class="form-control" placeholder="' . ENTRY_LAST_NAME_TEXT . '"' . ((int)ENTRY_LAST_NAME_MIN_LENGTH > 0 ? ' required' : '')) ?>
      </div>
    </div>

    <?php if (ACCOUNT_DOB == 'true') { ?>
    <div class="mt-3">
      <label class="form-label" for="dob"><?= ENTRY_DATE_OF_BIRTH ?></label>
      <?= zen_draw_input_field('dob', zen_date_short($account->fields['customers_dob']), 'id="dob" class="form-control" placeholder="' . ENTRY_DATE_OF_BIRTH_TEXT . '"' . (ACCOUNT_DOB == 'true' && (int)ENTRY_DOB_MIN_LENGTH != 0 ? ' required' : '')) ?>
    </div>
    <?php } ?>

    <div class="mt-3">
      <label class="form-label" for="email-address"><?= ENTRY_EMAIL_ADDRESS ?></label>
      <?= zen_draw_input_field('email_address', $account->fields['customers_email_address'], 'id="email-address" class="form-control" placeholder="' . ENTRY_EMAIL_ADDRESS_TEXT . '"' . ((int)ENTRY_EMAIL_ADDRESS_MIN_LENGTH > 0 ? ' required' : ''), 'email') ?>
    </div>

    <div class="mt-3">
      <label class="form-label" for="telephone"><?= ENTRY_TELEPHONE_NUMBER ?></label>
      <?= zen_draw_input_field('telephone', $account->fields['customers_telephone'], 'id="telephone" class="form-control" placeholder="' . ENTRY_TELEPHONE_NUMBER_TEXT . '"' . ((int)ENTRY_TELEPHONE_MIN_LENGTH > 0 ? ' required' : ''), 'tel') ?>
    </div>

    <?php if (ACCOUNT_FAX_NUMBER == 'true') { ?>
    <div class="mt-3">
      <label class="form-label" for="fax"><?= ENTRY_FAX_NUMBER ?></label>
      <?= zen_draw_input_field('fax', $account->fields['customers_fax'], 'id="fax" class="form-control" placeholder="' . ENTRY_FAX_NUMBER_TEXT . '"', 'tel') ?>
    </div>
    <?php } ?>

    <?php if (CUSTOMERS_REFERRAL_STATUS == 2 && $customers_referral == '') { ?>
    <div class="mt-3">
      <label class="form-label" for="customers-referral"><?= ENTRY_CUSTOMERS_REFERRAL ?></label>
      <?= zen_draw_input_field('customers_referral', '', zen_set_field_length(TABLE_CUSTOMERS, 'customers_referral', 15) . ' id="customers-referral" class="form-control"') ?>
    </div>
    <?php } ?>

    <?php if (CUSTOMERS_REFERRAL_STATUS == 2 && $customers_referral != '') { ?>
    <div class="mt-3">
      <label class="form-label" for="customers-referral-readonly"><?= ENTRY_CUSTOMERS_REFERRAL ?></label>
      <p class="mb-0"><?= $customers_referral ?></p>
      <?= zen_draw_hidden_field('customers_referral', $customers_referral, 'id="customers-referral-readonly"') ?>
    </div>
    <?php } ?>

    <fieldset class="mt-4 mb-0">
      <legend class="h6 fw-bold"><?= ENTRY_EMAIL_PREFERENCE ?></legend>
      <div class="d-flex flex-wrap gap-3 align-items-center">
        <?= zen_draw_radio_field('email_format', 'HTML', $email_pref_html, 'id="email-format-html" class="form-check-input"') ?>
        <label class="form-check-label" for="email-format-html"><?= ENTRY_EMAIL_HTML_DISPLAY ?></label>
        <?= zen_draw_radio_field('email_format', 'TEXT', $email_pref_text, 'id="email-format-text" class="form-check-input"') ?>
        <label class="form-check-label" for="email-format-text"><?= ENTRY_EMAIL_TEXT_DISPLAY ?></label>
      </div>
    </fieldset>

    <div class="d-flex flex-wrap gap-2 mt-4">
      <button type="submit" class="btn btn-dark btn-dark-chunky text-white"><?= BUTTON_UPDATE_ALT ?></button>
      <a class="btn btn-outline-dark" href="<?= zen_href_link(FILENAME_ACCOUNT, '', 'SSL') ?>"><?= BUTTON_BACK_ALT ?></a>
    </div>
    </form>
  </div>
</section>
