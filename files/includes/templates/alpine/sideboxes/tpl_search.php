<?php
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
$content = '';
$content .= '<div id="' . str_replace('_', '-', $box_id . 'Content') . '" class="sideBoxContent centeredContent">';
$content .= zen_draw_form('quick_find', zen_href_link(FILENAME_SEARCH_RESULT, '', $request_type, false), 'get', 'class="alpine-sidebox-form d-grid gap-2"');
$content .= zen_draw_hidden_field('main_page', FILENAME_SEARCH_RESULT);
$content .= tpl_search . phpzen_draw_hidden_field('search_in_description', '1') . zen_hide_session_id();
$content .= zen_draw_input_field('keyword', $_GET['keyword'] ?? '', 'class="form-control form-control-sm" maxlength="100" placeholder="' . SEARCH_DEFAULT_TEXT . '" aria-label="' . SEARCH_DEFAULT_TEXT . '"');
$content .= '<button type="submit" class="btn btn-dark btn-sm text-white">' . HEADER_SEARCH_BUTTON . '</button>';
$content .= '<a class="small" href="' . zen_href_link(FILENAME_SEARCH) . '">' . BOX_SEARCH_ADVANCED_SEARCH . '</a>';
$content .= '</form></div>';
