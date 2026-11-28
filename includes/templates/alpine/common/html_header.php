<?php
/**
 * Common Template
 *
 * outputs the html header. i,e, everything that comes before the \</head\> tag
 *
 * @copyright Copyright 2003-2025 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Nov 27 Modified in v2.2.2 $
 */

if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

$zco_notifier->notify('NOTIFY_HTML_HEAD_START', $current_page_base, $template_dir);

header('X-Frame-Options:SAMEORIGIN');

require DIR_WS_MODULES . zen_get_module_directory('meta_tags.php');
?>
<!DOCTYPE html>
<html <?= HTML_PARAMS ?>>
<head>
    <?php
    $zco_notifier->notify('NOTIFY_HTML_HEAD_TAG_START', $current_page_base);
    ?>
    <meta charset="<?= CHARSET ?>">
    <title><?= META_TAG_TITLE ?></title>
    <meta name="keywords" content="<?= META_TAG_KEYWORDS ?>">
    <meta name="description" content="<?= META_TAG_DESCRIPTION ?>">
    <?php if (defined('ROBOTS_PAGES_TO_SKIP') && in_array($current_page_base, explode(',', constant('ROBOTS_PAGES_TO_SKIP')), true) || $current_page_base === 'down_for_maintenance' || $robotsNoIndex === true) { ?>
        <meta name="robots" content="noindex, nofollow">
    <?php } ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <base href="<?= (($request_type == 'SSL') ? HTTPS_SERVER . DIR_WS_HTTPS_CATALOG : HTTP_SERVER . DIR_WS_CATALOG) ?>">
    <?php if (isset($canonicalLink) && $canonicalLink != '') { ?>
        <link rel="canonical" href="<?= $canonicalLink ?>">
    <?php } ?>
    <?php
    require DIR_WS_MODULES . zen_get_module_directory('hreflang.php');
    ?>
    <link rel="apple-touch-icon" sizes="180x180" href="<?= DIR_WS_TEMPLATE ?>favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= DIR_WS_TEMPLATE ?>favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= DIR_WS_TEMPLATE ?>favicon/favicon-16x16.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <?php
    $zco_notifier->notify('NOTIFY_HTML_HEAD_CSS_BEGIN', $current_page_base);
    require $template->get_template_dir('html_header_css_loader.php', DIR_WS_TEMPLATE, $current_page_base, 'common') . '/html_header_css_loader.php';
    ?>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
            integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script
        title="jQuery check - alpine">window.jQuery || document.write('<script src="<?= DIR_WS_TEMPLATES ?>template_default/jscript/jquery.min.js"><\/script>');</script>
    <?php
    $zco_notifier->notify('NOTIFY_HTML_HEAD_JS_BEGIN', $current_page_base);
    require $template->get_template_dir('html_header_js_loader.php', DIR_WS_TEMPLATE, $current_page_base, 'common') . '/html_header_js_loader.php';
    $zco_notifier->notify('NOTIFY_HTML_HEAD_END', $current_page_base);
    ?>
</head>
