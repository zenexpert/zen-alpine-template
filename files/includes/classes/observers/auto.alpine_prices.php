<?php
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

class zcObserverAlpinePrices extends base
{
    public function __construct()
    {
        $this->attach($this, [
            'NOTIFY_ZEN_GET_PRODUCTS_DISPLAY_PRICE_SALE',
            'NOTIFY_ZEN_GET_PRODUCTS_DISPLAY_PRICE_SPECIAL',
            'NOTIFY_ZEN_GET_PRODUCTS_DISPLAY_PRICE_NORMAL',
        ]);
    }

    public function update(&$class, $eventID, $params = [], &$pricing_handled = null, &$show_normal_price = null, &$show_special_price = null, &$show_sale_price = null)
    {
        if (!defined('DIR_WS_TEMPLATE') || strpos(DIR_WS_TEMPLATE, 'alpine') === false) {
            return;
        }
        if ($eventID === 'NOTIFY_ZEN_GET_PRODUCTS_DISPLAY_PRICE_SALE') {
            $pricing_handled = true;
            $show_normal_price = '';
            return;
        }
        if (!is_array($params)) {
            return;
        }
        global $currencies;
        $tax = zen_get_tax_rate($params['products_tax_class_id'] ?? 0);
        $retail = $currencies->display_price($params['display_normal_price'] ?? 0, $tax);
        $current = false;
        if (!empty($params['display_sale_price'])) {
            $current = $params['display_sale_price'];
        } elseif (!empty($params['display_special_price'])) {
            $current = $params['display_special_price'];
        }
        if ($current !== false && (string)$current !== (string)($params['display_normal_price'] ?? '')) {
            // Match Alpine demo: sale in text-danger, struck retail in text-muted
            $html = '<p class="mb-0 me-2 text-danger fw-bolder">' . $currencies->display_price($current, $tax) . '</p>'
                . '<p class="mb-0 text-muted fw-bolder"><s>' . $retail . '</s></p>';
        } else {
            $html = '<p class="mb-0 fw-bolder">' . $retail . '</p>';
        }
        $pricing_handled = true;
        if (($params['display_normal_price'] ?? 0) == 0) {
            $show_normal_price = '';
            $show_special_price = $html;
        } else {
            $show_normal_price = $html;
            $show_special_price = '';
        }
        $show_sale_price = '';
    }
}