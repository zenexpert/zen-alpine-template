<?php
/**
 * Page Template
 *
 * @copyright Copyright 2003-2024 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Nov 26 Modified in v2.2.2 - Alpine template $
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
?>
<div class="centerColumn" id="specialsListing">
  <h1 class="fw-bold mb-3" id="specialsListingHeading"><?= HEADING_TITLE ?><?php if (!empty($_GET['sale_category'])) { echo ' : ' . zen_get_category_name((int)$_GET['sale_category']); } ?></h1>
  <div class="alpine-listing-toolbar d-flex flex-wrap align-items-end gap-3 mb-4">
<?php
require $template->get_template_dir('/tpl_modules_listing_display_order.php', DIR_WS_TEMPLATE, $current_page_base, 'templates') . '/tpl_modules_listing_display_order.php';
?>
  </div>
<?php
require $template->get_template_dir('tpl_modules_product_listing.php', DIR_WS_TEMPLATE, $current_page_base, 'templates') . '/tpl_modules_product_listing.php';
?>
</div>
