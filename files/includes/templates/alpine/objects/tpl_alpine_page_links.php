<?php
/**
 * Demo-style listing pagination. Vars from alpine_page_links(): $alpine_pager
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
$p = $alpine_pager ?? [];
$navClass = (string)($p['nav_class'] ?? '');
$aria = (string)($p['aria'] ?? '');
$current = (int)($p['current'] ?? 1);
$pages = (int)($p['pages'] ?? 1);
$prevUrl = (string)($p['prev_url'] ?? '');
$nextUrl = (string)($p['next_url'] ?? '');
$pageUrls = $p['page_urls'] ?? [];
?>
<nav class="<?= zen_output_string_protected($navClass) ?>" aria-label="<?= zen_output_string_protected($aria) ?>">
  <?php if ($prevUrl !== '') { ?>
  <ul class="pagination mb-0">
    <li class="page-item"><a class="page-link" href="<?= $prevUrl ?>"><i class="bi bi-arrow-left align-bottom" aria-hidden="true"></i> <?= TEXT_ALPINE_PREV ?></a></li>
  </ul>
  <?php } else { ?>
  <span class="alpine-listing-pagination-spacer"></span>
  <?php } ?>

  <ul class="pagination mb-0">
    <?php foreach ($pageUrls as $num => $url) {
        $active = ((int)$num === $current) ? ' active' : '';
    ?>
    <li class="page-item<?= $active ?> mx-1"><a class="page-link" href="<?= $url ?>"><?= (int)$num ?></a></li>
    <?php } ?>
  </ul>

  <?php if ($nextUrl !== '') { ?>
  <ul class="pagination mb-0">
    <li class="page-item"><a class="page-link" href="<?= $nextUrl ?>"><?= TEXT_ALPINE_NEXT ?> <i class="bi bi-arrow-right align-bottom" aria-hidden="true"></i></a></li>
  </ul>
  <?php } else { ?>
  <span class="alpine-listing-pagination-spacer"></span>
  <?php } ?>
</nav>
