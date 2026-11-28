<?php
/**
 * Module Template
 *
 * Template used to render attribute display/input fields (Alpine layout).
 *
 * @copyright Copyright 2003-2022 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Nov 26 Modified in v2.2.2 - Alpine template $
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

/**
 * Wrap each radio/checkbox + label pair for inline layout.
 *
 * @param string $html
 */
function alpine_wrap_attrib_choices(string $html): string
{
    $wrapped = preg_replace(
        '/(<input[^>]*\btype=["\']?(?:radio|checkbox)["\']?[^>]*>)\s*(<label\b[^>]*>.*?<\/label>)\s*(?:<br\s*\/?>)?/is',
        '<div class="attrib-choice d-inline-flex align-items-center flex-nowrap me-3 mb-2">$1$2</div>',
        $html
    );
    return is_string($wrapped) ? $wrapped : $html;
}
?>
<div id="productAttributes" class="border-top mt-4 mb-3 alpine-attributes">
<?php if ($zv_display_select_option > 0) { ?>
<p class="text-uppercase fw-bolder small mb-3"><?= TEXT_PRODUCT_OPTIONS ?></p>
<?php } ?>
<?php
    for ($i = 0, $j = sizeof($options_name); $i < $j; $i++) {
        $alpine_attr_id = $options_html_id[$i];
        $menuHtml = alpine_wrap_attrib_choices((string)$options_menu[$i]);
?>
<div class="product-option mb-4 attribBlock" id="attrib-block-<?= zen_output_string_protected((string)$alpine_attr_id) ?>">
<?php if ($options_comment[$i] != '' && $options_comment_position[$i] == '0') { ?>
<div class="attributesComments small mb-2"><?= $options_comment[$i] ?></div>
<?php } ?>
<div class="wrapperAttribsOptions" id="<?= $alpine_attr_id ?>">
<small class="text-uppercase d-block fw-bolder mb-2"><?= $options_name[$i] ?></small>
<div class="variant-picker-values alpine-attrib-choices"><?= "\n" . $menuHtml ?></div>
</div>
<?php if ($options_comment[$i] != '' && $options_comment_position[$i] == '1') { ?>
<div class="ProductInfoComments small mt-2"><?= $options_comment[$i] ?></div>
<?php } ?>
<?php if (!empty($options_attributes_image[$i])) { echo $options_attributes_image[$i]; } ?>
</div>
<?php
    }
?>
<?php if ($show_onetime_charges_description) { ?>
<div class="wrapperAttribsOneTime small"><?= TEXT_ONETIME_CHARGE_SYMBOL . TEXT_ONETIME_CHARGE_DESCRIPTION ?></div>
<?php } ?>
</div>
