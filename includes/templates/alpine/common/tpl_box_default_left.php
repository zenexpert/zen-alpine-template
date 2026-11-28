<?php
/**
 * Common Template - tpl_box_default_left.php
 *
 * @copyright Copyright 2003-2022 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
* @version $Id: ZenExpert 2026 Nov 26 Modified in v2.2.2 $
 * Alpine sidebox wrapper - one collapse toggle with ::before chevron for every box.
 * Title is plain text inside the toggle (no nested links / no separate button).
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
$box_id_safe = preg_replace('/[^a-z0-9_-]/i', '-', (string)$box_id);
$collapseId = 'filter-' . $box_id_safe;
$titleText = strip_tags((string)$title);
$headingId = $box_id_safe . 'Heading';
?>
<div class="py-4 widget-filter border-top alpine-sidebox" id="<?= $box_id_safe ?>">
  <a class="small text-body text-decoration-none text-secondary-hover transition-all fs-6 fw-bolder d-block collapse-icon-chevron"
     data-bs-toggle="collapse"
     href="#<?= $collapseId ?>"
     role="button"
     aria-expanded="true"
     aria-controls="<?= $collapseId ?>"
     id="<?= $headingId ?>"><?= zen_output_string_protected($titleText) ?></a>
  <div id="<?= $collapseId ?>" class="collapse show">
    <div class="filter-options mt-3" id="<?= $box_id_safe ?>Content"><?= $content ?></div>
  </div>
</div>
