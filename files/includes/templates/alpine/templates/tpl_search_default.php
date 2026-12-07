<?php
/**
 * Page Template
 *
 * Loaded automatically by index.php?main_page=search.
 * Displays options fields upon which a product search will be run
 *
 * @copyright Copyright 2003-2022 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Nov 26 Modified in v2.2.2 - Alpine template $
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
?>
<section class="container py-4" id="searchDefault">
  <h1 class="fw-bold mb-4"><?= HEADING_TITLE_1 ?></h1>
  <?php if ($messageStack->size('search') > 0) echo $messageStack->output('search'); ?>
  <?= tpl_search_default . phpzen_draw_form('search', zen_href_link(FILENAME_SEARCH_RESULT, '', $request_type, false), 'get', 'onsubmit="return check_form(this);" class="card p-4"') . zen_hide_session_id() ?>
  <?= zen_draw_hidden_field('main_page', FILENAME_SEARCH_RESULT) ?>
  <div class="mb-3">
    <label class="form-label fw-bolder" for="search-keyword"><?= HEADING_SEARCH_CRITERIA ?></label>
    <?= zen_draw_input_field('keyword', $sData['keyword'], 'class="form-control" id="search-keyword" autofocus', 'search') ?>
  </div>
  <div class="form-check mb-3">
    <?= zen_draw_checkbox_field('search_in_description', '1', $sData['search_in_description'], 'class="form-check-input" id="search-in-description"') ?>
    <label class="form-check-label" for="search-in-description"><?= TEXT_SEARCH_IN_DESCRIPTION ?></label>
  </div>
  <div class="mb-3">
    <label class="form-label" for="searchCategoryId"><?= ENTRY_CATEGORIES ?></label>
    <?= zen_draw_pull_down_menu('categories_id', zen_get_categories([['id' => '', 'text' => TEXT_ALL_CATEGORIES]], '0', '', '1'), $sData['categories_id'], 'class="form-select" id="searchCategoryId"') ?>
  </div>
  <button type="submit" class="btn btn-dark text-white"><?= BUTTON_SEARCH_SUBMIT ?></button>
  </form>
</section>
