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
<div class="alert alert-light border small mb-4"><?= FORM_REQUIRED_INFORMATION ?></div>

<?php if (DISPLAY_PRIVACY_CONDITIONS == 'true') { ?>
<fieldset class="mb-4">
  <legend><?= TABLE_HEADING_PRIVACY_CONDITIONS ?></legend>
  <div class="information mb-2"><?= TEXT_PRIVACY_CONDITIONS_DESCRIPTION ?></div>
  <div class="form-check">
    <?= zen_draw_checkbox_field('privacy_conditions', '1', false, 'id="privacy" class="form-check-input"') ?>
    <label class="form-check-label" for="privacy"><?= TEXT_PRIVACY_CONDITIONS_CONFIRM ?></label>
  </div>
</fieldset>
<?php } ?>

<?php if (ACCOUNT_COMPANY == 'true') { ?>
<fieldset class="mb-4">
  <legend><?= CATEGORY_COMPANY ?></legend>
  <label class="form-label" for="company"><?= ENTRY_COMPANY ?></label>
  <?= zen_draw_input_field('company', '', zen_set_field_length(TABLE_ADDRESS_BOOK, 'entry_company', '40') . ' id="company" class="form-control" autocomplete="organization" placeholder="' . ENTRY_COMPANY_TEXT . '"' . (ACCOUNT_COMPANY == 'true' && (int)ENTRY_COMPANY_MIN_LENGTH != 0 ? ' required' : '')) ?>
</fieldset>
<?php } ?>

<fieldset class="mb-4">
  <legend><?= TABLE_HEADING_ADDRESS_DETAILS ?></legend>
<?php if (ACCOUNT_GENDER == 'true') { ?>
  <div class="mb-3 d-flex flex-wrap gap-3 align-items-center">
    <?= zen_draw_radio_field('gender', 'm', '', 'id="gender-male" class="form-check-input"') ?>
    <label class="form-check-label" for="gender-male"><?= MALE ?></label>
    <?= zen_draw_radio_field('gender', 'f', '', 'id="gender-female" class="form-check-input"') ?>
    <label class="form-check-label" for="gender-female"><?= FEMALE ?></label>
    <?php if (!empty(ENTRY_GENDER_TEXT)) { ?><span class="alert"><?= ENTRY_GENDER_TEXT ?></span><?php } ?>
  </div>
<?php } ?>

  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label" for="firstname"><?= ENTRY_FIRST_NAME ?></label>
      <?= zen_draw_input_field('firstname', '', zen_set_field_length(TABLE_CUSTOMERS, 'customers_firstname', '40') . ' id="firstname" class="form-control" placeholder="' . ENTRY_FIRST_NAME_TEXT . '"' . ((int)ENTRY_FIRST_NAME_MIN_LENGTH > 0 ? ' required' : '')) ?>
    </div>
    <div class="col-md-6">
      <label class="form-label" for="lastname"><?= ENTRY_LAST_NAME ?></label>
      <?= zen_draw_input_field('lastname', '', zen_set_field_length(TABLE_CUSTOMERS, 'customers_lastname', '40') . ' id="lastname" class="form-control" placeholder="' . ENTRY_LAST_NAME_TEXT . '"' . ((int)ENTRY_LAST_NAME_MIN_LENGTH > 0 ? ' required' : '')) ?>
    </div>
  </div>

  <div class="mt-3">
    <label class="form-label" for="country"><?= ENTRY_COUNTRY ?></label>
    <?= zen_get_country_list('zone_country_id', $selected_country, 'id="country" class="form-select form-control" ' . ($flag_show_pulldown_states == true ? 'onchange="update_zone(this.form);"' : '')) ?>
    <?php if (!empty(ENTRY_COUNTRY_TEXT)) { ?><span class="alert"><?= ENTRY_COUNTRY_TEXT ?></span><?php } ?>
  </div>

  <div class="mt-3">
    <label class="form-label" for="street-address"><?= ENTRY_STREET_ADDRESS ?></label>
    <?= zen_draw_input_field('street_address', '', zen_set_field_length(TABLE_ADDRESS_BOOK, 'entry_street_address', '40') . ' id="street-address" class="form-control" placeholder="' . ENTRY_STREET_ADDRESS_TEXT . '"' . ((int)ENTRY_STREET_ADDRESS_MIN_LENGTH > 0 ? ' required' : '')) ?>
  </div>

  <?= zen_draw_input_field($antiSpamFieldName ?? 'should_be_empty', '', ' size="40" id="CAAS" style="visibility:hidden; display:none;" autocomplete="off"') ?>

<?php if (ACCOUNT_SUBURB == 'true') { ?>
  <div class="mt-3">
    <label class="form-label" for="suburb"><?= ENTRY_SUBURB ?></label>
    <?= zen_draw_input_field('suburb', '', zen_set_field_length(TABLE_ADDRESS_BOOK, 'entry_suburb', '40') . ' id="suburb" class="form-control" autocomplete="address-line2" placeholder="' . ENTRY_SUBURB_TEXT . '"') ?>
  </div>
<?php } ?>

  <div class="row g-3 mt-1">
    <div class="col-md-8">
      <label class="form-label" for="city"><?= ENTRY_CITY ?></label>
      <?= zen_draw_input_field('city', '', zen_set_field_length(TABLE_ADDRESS_BOOK, 'entry_city', '40') . ' id="city" class="form-control" placeholder="' . ENTRY_CITY_TEXT . '"' . ((int)ENTRY_CITY_MIN_LENGTH > 0 ? ' required' : '')) ?>
    </div>
    <div class="col-md-4">
      <label class="form-label" for="postcode"><?= ENTRY_POST_CODE ?></label>
      <?= zen_draw_input_field('postcode', '', zen_set_field_length(TABLE_ADDRESS_BOOK, 'entry_postcode', '40') . ' id="postcode" class="form-control" placeholder="' . ENTRY_POST_CODE_TEXT . '"' . ((int)ENTRY_POSTCODE_MIN_LENGTH > 0 ? ' required' : '')) ?>
    </div>
  </div>

<?php if (ACCOUNT_STATE == 'true') { ?>
  <div class="row g-3 mt-1">
    <?php if ($flag_show_pulldown_states == true) { ?>
    <div class="col-md-6">
      <label class="form-label" for="stateZone" id="zoneLabel"><?= ENTRY_STATE ?></label>
      <?= zen_draw_pull_down_menu('zone_id', zen_prepare_country_zones_pull_down($selected_country), $zone_id, 'id="stateZone" class="form-select form-control"') ?>
      <?php if (!empty(ENTRY_STATE_TEXT)) { ?><span class="alert"><?= ENTRY_STATE_TEXT ?></span><?php } ?>
    </div>
    <?php } ?>
    <div class="<?= $flag_show_pulldown_states == true ? 'col-md-6' : 'col-12' ?>">
      <label class="form-label" for="state" id="stateLabel"><?= $state_field_label ?></label>
      <?php
      echo zen_draw_input_field('state', '', zen_set_field_length(TABLE_ADDRESS_BOOK, 'entry_state', '40') . ' id="state" class="form-control" placeholder="' . ENTRY_STATE_TEXT . '"');
      if ($flag_show_pulldown_states == false) {
          echo zen_draw_hidden_field('zone_id', $zone_name, ' ');
      }
      ?>
    </div>
  </div>
<?php } ?>
</fieldset>

<fieldset class="mb-4">
  <legend><?= TABLE_HEADING_PHONE_FAX_DETAILS ?></legend>
  <div class="row g-3">
    <div class="<?= ACCOUNT_FAX_NUMBER == 'true' ? 'col-md-6' : 'col-12' ?>">
      <label class="form-label" for="telephone"><?= ENTRY_TELEPHONE_NUMBER ?></label>
      <?= zen_draw_input_field('telephone', '', zen_set_field_length(TABLE_CUSTOMERS, 'customers_telephone', '40') . ' id="telephone" class="form-control" placeholder="' . ENTRY_TELEPHONE_NUMBER_TEXT . '"' . ((int)ENTRY_TELEPHONE_MIN_LENGTH > 0 ? ' required' : ''), 'tel') ?>
    </div>
<?php if (ACCOUNT_FAX_NUMBER == 'true') { ?>
    <div class="col-md-6">
      <label class="form-label" for="fax"><?= ENTRY_FAX_NUMBER ?></label>
      <?= zen_draw_input_field('fax', '', zen_set_field_length(TABLE_CUSTOMERS, 'customers_fax', '32') . ' id="fax" class="form-control" placeholder="' . ENTRY_FAX_NUMBER_TEXT . '"', 'tel') ?>
    </div>
<?php } ?>
  </div>
</fieldset>

<?php if (ACCOUNT_DOB == 'true') { ?>
<fieldset class="mb-4">
  <legend><?= TABLE_HEADING_DATE_OF_BIRTH ?></legend>
  <label class="form-label" for="dob"><?= ENTRY_DATE_OF_BIRTH ?></label>
  <?= zen_draw_input_field('dob', '', zen_set_field_length(TABLE_CUSTOMERS, 'customers_dob', '20') . ' id="dob" class="form-control" placeholder="' . ENTRY_DATE_OF_BIRTH_TEXT . '"' . (ACCOUNT_DOB == 'true' && (int)ENTRY_DOB_MIN_LENGTH != 0 ? ' required' : '')) ?>
</fieldset>
<?php } ?>

<fieldset class="mb-4">
  <legend><?= TABLE_HEADING_LOGIN_DETAILS ?></legend>
  <div class="mb-3">
    <label class="form-label" for="email-address"><?= ENTRY_EMAIL_ADDRESS ?></label>
    <?= zen_draw_input_field('email_address', '', zen_set_field_length(TABLE_CUSTOMERS, 'customers_email_address', '40') . ' id="email-address" class="form-control" autocomplete="username" placeholder="' . ENTRY_EMAIL_ADDRESS_TEXT . '"' . ((int)ENTRY_EMAIL_ADDRESS_MIN_LENGTH > 0 ? ' required' : ''), 'email') ?>
  </div>
<?php if (!empty($display_nick_field)) { ?>
  <div class="mb-3">
    <label class="form-label" for="nickname"><?= ENTRY_NICK ?></label>
    <?= zen_draw_input_field('nick', '', zen_set_field_length(TABLE_CUSTOMERS, 'customers_nick', '32') . ' id="nickname" class="form-control" placeholder="' . ENTRY_NICK_TEXT . '"') ?>
  </div>
<?php } ?>
  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label" for="password-new"><?= ENTRY_PASSWORD ?></label>
      <?= zen_draw_password_field('password', '', zen_set_field_length(TABLE_CUSTOMERS, 'customers_password', '20') . ' id="password-new" class="form-control" autocomplete="new-password" placeholder="' . ENTRY_PASSWORD_TEXT . '"' . ((int)ENTRY_PASSWORD_MIN_LENGTH > 0 ? ' required' : '')) ?>
    </div>
    <div class="col-md-6">
      <label class="form-label" for="password-confirm"><?= ENTRY_PASSWORD_CONFIRMATION ?></label>
      <?= zen_draw_password_field('confirmation', '', zen_set_field_length(TABLE_CUSTOMERS, 'customers_password', '20') . ' id="password-confirm" class="form-control" autocomplete="new-password" placeholder="' . ENTRY_PASSWORD_CONFIRMATION_TEXT . '"' . ((int)ENTRY_PASSWORD_MIN_LENGTH > 0 ? ' required' : '')) ?>
    </div>
  </div>
</fieldset>

<fieldset class="mb-4">
  <legend><?= ENTRY_EMAIL_PREFERENCE ?></legend>
<?php if (ACCOUNT_NEWSLETTER_STATUS != 0) { ?>
  <div class="form-check mb-3">
    <?= zen_draw_checkbox_field('newsletter', '1', $newsletter, 'id="newsletter-checkbox" class="form-check-input"') ?>
    <label class="form-check-label" for="newsletter-checkbox"><?= ENTRY_NEWSLETTER ?></label>
  </div>
<?php } ?>
  <div class="d-flex flex-wrap gap-3 align-items-center">
    <?= zen_draw_radio_field('email_format', 'HTML', ($email_format == 'HTML'), 'id="email-format-html" class="form-check-input"') ?>
    <label class="form-check-label" for="email-format-html"><?= ENTRY_EMAIL_HTML_DISPLAY ?></label>
    <?= zen_draw_radio_field('email_format', 'TEXT', ($email_format == 'TEXT'), 'id="email-format-text" class="form-check-input"') ?>
    <label class="form-check-label" for="email-format-text"><?= ENTRY_EMAIL_TEXT_DISPLAY ?></label>
  </div>
</fieldset>

<?php if (CUSTOMERS_REFERRAL_STATUS == 2) { ?>
<fieldset class="mb-4">
  <legend><?= TABLE_HEADING_REFERRAL_DETAILS ?></legend>
  <label class="form-label" for="customers_referral"><?= ENTRY_CUSTOMERS_REFERRAL ?></label>
  <?= zen_draw_input_field('customers_referral', '', zen_set_field_length(TABLE_CUSTOMERS, 'customers_referral', '15') . ' id="customers_referral" class="form-control"') ?>
</fieldset>
<?php } ?>
