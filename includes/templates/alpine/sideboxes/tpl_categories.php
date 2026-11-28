<?php
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
$content = '<nav><ul class="list-unstyled mb-0 alpine-cat-nav">' . "\n";
for ($i = 0, $j = sizeof($box_categories_array); $i < $j; $i++) {
    if (zen_get_product_types_to_category($box_categories_array[$i]['path']) === 3
        || ($box_categories_array[$i]['top'] != 'true' && SHOW_CATEGORIES_SUBCATEGORIES_ALWAYS != 1)) {
        continue;
    }
    $style = 'category-products';
    if ($box_categories_array[$i]['top'] === 'true') {
        $style = 'category-top';
    } elseif (!empty($box_categories_array[$i]['has_sub_cat'])) {
        $style = 'category-subs';
    }
    $current = !empty($box_categories_array[$i]['current']) ? ' current' : '';
    $rawName = html_entity_decode(strip_tags((string)$box_categories_array[$i]['name']), ENT_QUOTES, CHARSET);
    $indent = substr_count($rawName, '|_');
    $catName = trim(str_replace(['|_', "\xc2\xa0", '&nbsp;'], '', $rawName));
    $padClass = $indent > 0 ? ' ps-' . min(5, $indent + 1) : '';
    $content .= '<li class="mb-2 ' . $style . $current . $padClass . '">';
    $content .= '<a class="text-decoration-none text-body text-secondary-hover transition-all d-flex justify-content-between align-items-center" href="'
        . zen_href_link(FILENAME_DEFAULT, $box_categories_array[$i]['path']) . '">';
    $content .= '<span><i class="bi bi-chevron-right align-bottom ms-n1"></i> ' . zen_output_string_protected($catName) . '</span>';
    if (SHOW_COUNTS == 'true' && ((CATEGORIES_COUNT_ZERO == '1' && $box_categories_array[$i]['count'] === 0) || $box_categories_array[$i]['count'] >= 1)) {
        $content .= '<span class="text-muted ms-4">(' . (int)$box_categories_array[$i]['count'] . ')</span>';
    }
    $content .= '</a></li>' . "\n";
}
if (SHOW_CATEGORIES_BOX_SPECIALS === 'true' && alpine_catalog_has_specials()) {
    $content .= '<li class="mb-2 category-links"><a class="text-decoration-none text-body text-secondary-hover" href="' . zen_href_link(FILENAME_SPECIALS) . '"><span><i class="bi bi-chevron-right align-bottom ms-n1"></i> ' . CATEGORIES_BOX_HEADING_SPECIALS . '</span></a></li>';
}
if (SHOW_CATEGORIES_BOX_PRODUCTS_NEW === 'true' && alpine_catalog_has_new_products()) {
    $content .= '<li class="mb-2 category-links"><a class="text-decoration-none text-body text-secondary-hover" href="' . zen_href_link(FILENAME_PRODUCTS_NEW) . '"><span><i class="bi bi-chevron-right align-bottom ms-n1"></i> ' . CATEGORIES_BOX_HEADING_WHATS_NEW . '</span></a></li>';
}
if (SHOW_CATEGORIES_BOX_FEATURED_PRODUCTS === 'true' && alpine_catalog_has_featured_products()) {
    $content .= '<li class="mb-2 category-links"><a class="text-decoration-none text-body text-secondary-hover" href="' . zen_href_link(FILENAME_FEATURED_PRODUCTS) . '"><span><i class="bi bi-chevron-right align-bottom ms-n1"></i> ' . CATEGORIES_BOX_HEADING_FEATURED_PRODUCTS . '</span></a></li>';
}
if (SHOW_CATEGORIES_BOX_PRODUCTS_ALL === 'true') {
    $content .= '<li class="mb-2 category-links"><a class="text-decoration-none text-body text-secondary-hover" href="' . zen_href_link(FILENAME_PRODUCTS_ALL) . '"><span><i class="bi bi-chevron-right align-bottom ms-n1"></i> ' . CATEGORIES_BOX_HEADING_PRODUCTS_ALL . '</span></a></li>';
}
$content .= '</ul></nav>';
