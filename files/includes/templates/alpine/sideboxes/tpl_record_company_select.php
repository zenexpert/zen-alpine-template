<?php
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
$content = '';
$content .= '<div id="' . str_replace('_', '-', $box_id . 'Content') . '" class="sideBoxContent centeredContent">';
$content .= zen_draw_form('record_company_form', zen_href_link(FILENAME_DEFAULT, '', $request_type, false), 'get', 'class="sidebox-select-form alpine-sidebox-form d-grid gap-2"');
$content .= tpl_record_company_select . phpzen_draw_hidden_field('main_page', FILENAME_DEFAULT) . zen_hide_session_id() . zen_draw_hidden_field('typefilter', 'record_company');
$content .= zen_draw_label(PLEASE_SELECT, 'select-record_company_id', 'class="visually-hidden"');
$content .= zen_draw_pull_down_menu('record_company_id', $record_company_array, $default_selection, 'class="form-select form-select-sm" size="' . MAX_RECORD_COMPANY_LIST . '"' . $required);
$content .= '<button type="submit" class="btn btn-dark btn-sm text-white">' . BUTTON_SUBMIT_GO_ALT . '</button>';
$content .= '</form></div>';
