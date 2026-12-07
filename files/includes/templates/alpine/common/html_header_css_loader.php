<?php
/**
 * Common Template
 *
 * Outputs the html header's CSS files.
 *
 * @copyright Copyright 2003-2025 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Nov 26 Modified in v2.2.2 - Alpine template $
 * Alpine CSS loader - theme bundles first, then standard Zen Cart stylesheet discovery
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

echo '<link rel="stylesheet" href="' . DIR_WS_TEMPLATE . 'css/libs.bundle.css">' . "\n";
echo '<link rel="stylesheet" href="' . DIR_WS_TEMPLATE . 'css/theme.bundle.css">' . "\n";
echo '<link rel="stylesheet" href="' . DIR_WS_TEMPLATE . 'css/alpine-icons.css">' . "\n";

$alpine_primary = (string)alpine_cfg('PRIMARY_COLOR', '#fc6229');
if (!preg_match('/^#[0-9A-Fa-f]{3}([0-9A-Fa-f]{3})?$/', $alpine_primary)) {
    $alpine_primary = '#fc6229';
}
echo '<style>:root{--alpine-primary:' . zen_output_string_protected($alpine_primary)
    . ';--bs-orange:' . zen_output_string_protected($alpine_primary)
    . ';}</style>' . "\n";
echo '<noscript><style>.simplebar-content-wrapper{overflow:auto;}</style></noscript>' . "\n";

/**
 * load all template-specific stylesheets, named like "style*.css", alphabetically
 */
$directory_array = $template->get_template_part($template->get_template_dir('^style.*\.css', DIR_WS_TEMPLATE, $current_page_base, 'css'), '/^style/', '.css');
foreach ($directory_array as $value) {
    echo '<link rel="stylesheet" href="' . $template->get_template_dir('^' . $value, DIR_WS_TEMPLATE, $current_page_base, 'css') . '/' . $value . '">' . "\n";
}

/**
 * load stylesheets on a per-page/per-language/per-product/per-manufacturer/per-category basis.
 */
$manufacturers_id = $_GET['manufacturers_id'] ?? '';
$tmp_products_id = (int)($_GET['products_id'] ?? 0);
$tmp_pagename = ($this_is_home_page) ? 'index_home' : $current_page_base;
if ($current_page_base === 'page' && isset($ezpage_id)) {
    $tmp_pagename = $current_page_base . (int)$ezpage_id;
}
$sheets_array = [
    '/' . $_SESSION['language'] . '_stylesheet',
    '/' . $tmp_pagename,
    '/' . $_SESSION['language'] . '_' . $tmp_pagename,
    '/c_' . $cPath,
    '/' . $_SESSION['language'] . '_c_' . $cPath,
    '/m_' . $manufacturers_id,
    '/' . $_SESSION['language'] . '_m_' . (int)$manufacturers_id,
    '/p_' . $tmp_products_id,
    '/' . $_SESSION['language'] . '_p_' . $tmp_products_id,
];
foreach ($sheets_array as $value) {
    $perpagefile = $template->get_template_dir('^' . $value . '.css', DIR_WS_TEMPLATE, $current_page_base, 'css') . $value . '.css';
    if (file_exists($perpagefile)) {
        echo '<link rel="stylesheet" href="' . $perpagefile . '">' . "\n";
    }
}

/**
 * custom category handling for a parent and all its children
 */
$tmp_cats = explode('_', (string)$cPath);
$value = '';
foreach ($tmp_cats as $val) {
    $value .= $val;
    $ppfile = 'c_' . $value . '_children.css';
    $perpagefile = $template->get_template_dir('^' . $ppfile, DIR_WS_TEMPLATE, $current_page_base, 'css') . 'html_header_css_loader.php/' . $ppfile;
    if (file_exists($perpagefile)) {
        echo '<link rel="stylesheet" href="' . $perpagefile . '">' . "\n";
    }
    $ppfile = $_SESSION['language'] . '_c_' . $value . '_children.css';
    $perpagefile = $template->get_template_dir('^' . $ppfile, DIR_WS_TEMPLATE, $current_page_base, 'css') . 'html_header_css_loader.php/' . $ppfile;
    if (file_exists($perpagefile)) {
        echo '<link rel="stylesheet" href="' . $perpagefile . '">' . "\n";
    }
    $value .= '_';
}

/**
 * load printer-friendly stylesheets -- named like "print*.css", alphabetically
 */
$directory_array = $template->get_template_part($template->get_template_dir('^print.*\.css', DIR_WS_TEMPLATE, $current_page_base, 'css'), '/^print/', '.css');
foreach ($directory_array as $value) {
    echo '<link rel="stylesheet" media="print" href="' . $template->get_template_dir('^' . $value, DIR_WS_TEMPLATE, $current_page_base, 'css') . '/' . $value . '">' . "\n";
}

/**
 * load all DYNAMIC template-specific stylesheets, named like "style*.php", alphabetically
 */
$directory_array = $template->get_template_part($template->get_template_dir('^style.*\.php', DIR_WS_TEMPLATE, $current_page_base, 'css'), '/^style/', '.php');
foreach ($directory_array as $value) {
    require $template->get_template_dir('^' . $value, DIR_WS_TEMPLATE, $current_page_base, 'css') . 'html_header_css_loader.php/' . $value;
}

$user_styles = $template->get_template_dir('^site_specific_styles.php', DIR_WS_TEMPLATE, $current_page_base, 'css') . '/site_specific_styles.php';
if (file_exists($user_styles)) {
    require $user_styles;
}
