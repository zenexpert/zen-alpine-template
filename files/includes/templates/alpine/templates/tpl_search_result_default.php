<?php
/**
 * Page Template
 *
 * Loaded automatically by index.php?main_page=search_result.
 * Displays results of search
 *
 * @copyright Copyright 2003-2026 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Nov 26 Modified in v2.2.2 - Alpine template $
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
?>
<div class="centerColumn" id="searchResultsDefault">
  <h1 class="fw-bold mb-3" id="searchResultsDefaultHeading"><?= HEADING_TITLE ?></h1>
<?php
if ($messageStack->size('search') > 0) {
    echo $messageStack->output('search');
}
?>
  <div class="alpine-listing-toolbar d-flex flex-wrap align-items-end gap-3 mb-4">
<?php if ($do_filter_list || PRODUCT_LIST_ALPHA_SORTER === 'true') { ?>
    <div class="alpine-listing-filters">
      <?php
      echo zen_draw_form('filter', zen_href_link(FILENAME_SEARCH_RESULT), 'get', 'class="d-flex flex-wrap align-items-end gap-3"');
      if (empty($_GET['disp_order']) || $_GET['disp_order'] === '8') {
          unset($_GET['disp_order']);
      }
      if (!empty($_GET['sort']) && $_GET['sort'] === '20a') {
          unset($_GET['sort']);
      }
      echo zen_post_all_get_params(['currency', 'page']);
      require DIR_WS_MODULES . zen_get_module_directory(FILENAME_PRODUCT_LISTING_ALPHA_SORTER);
      echo '</form>';
      ?>
    </div>
<?php } ?>
<?php
require $template->get_template_dir('/tpl_modules_listing_display_order.php', DIR_WS_TEMPLATE, $current_page_base, 'templates') . '/tpl_modules_listing_display_order.php';
?>
  </div>
<?php
require $template->get_template_dir('tpl_modules_product_listing.php', DIR_WS_TEMPLATE, $current_page_base, 'templates') . '/tpl_modules_product_listing.php';
?>
  <div class="buttonRow back mt-4">
    <a class="btn btn-outline-dark btn-sm" href="<?= zen_href_link(FILENAME_SEARCH, zen_get_all_get_params(['sort', 'page', 'x', 'y']), 'NONSSL', true, false) ?>"><?= BUTTON_BACK_ALT ?></a>
  </div>
</div>
