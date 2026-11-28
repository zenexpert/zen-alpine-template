<?php
/**
 * Alpine side box - Best Sellers
 */
$content = '<div class="sideBoxContent alpine-sidebox-list"><ul class="list-unstyled mb-0">';
foreach ($bestsellers_list as $next_bestseller) {
    $href = zen_href_link(zen_get_info_page($next_bestseller['id']), 'products_id=' . $next_bestseller['id']);
    $content .= '<li class="py-1"><a class="text-decoration-none text-body fw-semibold" href="' . $href . '">'
        . zen_trunc_string($next_bestseller['name'], (int)BEST_SELLERS_TRUNCATE, BEST_SELLERS_TRUNCATE_MORE)
        . '</a></li>';
}
$content .= '</ul></div>';
