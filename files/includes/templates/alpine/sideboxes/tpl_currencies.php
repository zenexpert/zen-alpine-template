<?php
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
$content = '';
$content .= '<div id="' . str_replace('_', '-', $box_id . 'Content') . '" class="sideBoxContent centeredContent">';
$content .= zen_draw_label(PLEASE_SELECT, 'select-currency', 'class="visually-hidden"');
$content .= zen_draw_form('currencies_form', zen_href_link(basename(preg_replace('/.php/','', $PHP_SELF)), '', $request_type, false), 'get', 'class="alpine-sidebox-form d-grid gap-2"');
$content .= tpl_currencies . phpzen_draw_pull_down_menu('currency', $currencies_array, $_SESSION['currency'], 'class="form-select form-select-sm"') . $hidden_get_variables . zen_hide_session_id();
$content .= '<button type="submit" class="btn btn-dark btn-sm text-white">' . BUTTON_SUBMIT_GO_ALT . '</button>';
$content .= '</form></div>';
