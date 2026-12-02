<?php
/**
 * Alpine side box - New Products
 */
$content = '<div class="sideBoxContent alpine-sidebox-products">';
foreach ($random_whats_new_sidebox_product as $row) {
    $data = (new Product((int)$row['products_id']))->withDefaultLanguage()->getData();
    if (empty($data['products_id'])) {
        continue;
    }
    $pid = (int)$data['products_id'];
    $href = zen_href_link(zen_get_info_page($pid), 'cPath=' . zen_get_generated_category_path_rev($data['master_categories_id']) . '&products_id=' . $pid);
    $nameRaw = alpine_plain($data['products_name'] ?? '');
    $name = zen_output_string_protected($nameRaw);
    $content .= '<div class="alpine-sidebox-product d-flex gap-3 align-items-start py-2">';
    $content .= '<a class="alpine-sidebox-product-img flex-shrink-0 text-decoration-none" href="' . $href . '">';
    $content .= zen_image(DIR_WS_IMAGES . $data['products_image'], $nameRaw, SMALL_IMAGE_WIDTH, SMALL_IMAGE_HEIGHT, 'class="rounded"');
    $content .= '</a>';
    $content .= '<div class="min-w-0">';
    $content .= '<a class="alpine-sidebox-product-name text-decoration-none fw-semibold d-block" href="' . $href . '">' . $name . '</a>';
    $content .= '<div class="alpine-sidebox-product-price alpine-price mt-1">' . zen_get_products_display_price($pid) . '</div>';
    $content .= '</div></div>';
}
$content .= '</div>';
