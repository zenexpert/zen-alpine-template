<?php
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
$content = '';
$content .= '<div id="' . str_replace('_', '-', $box_id . 'Content') . '" class="sideBoxContent centeredContent">';
$content .= zen_draw_form('manufacturers_form', zen_href_link(FILENAME_DEFAULT, '', $request_type, false), 'get', 'class="sidebox-select-form alpine-sidebox-form d-grid gap-2"');
$content .= zen_draw_hidden_field('main_page', FILENAME_DEFAULT);
$content .= zen_draw_label(PLEASE_SELECT, 'select-manufacturers_id', 'class="visually-hidden"');
$content .= tpl_manufacturers_select . phpzen_draw_pull_down_menu('manufacturers_id', $manufacturer_sidebox_array, $default_selection, 'class="form-select form-select-sm" aria-label="' . BOX_HEADING_MANUFACTURERS . '" size="' . MAX_MANUFACTURERS_LIST . '"' . $required) . zen_hide_session_id();
$content .= '<button type="submit" class="btn btn-dark btn-sm text-white">' . BUTTON_SUBMIT_GO_ALT . '</button>';
$content .= '</form></div>';
