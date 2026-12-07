<?php
/**
 * Module Template - Alpine product reviews
 *
 * Home-page testimonials / latest product reviews for the Alpine template.
 *
 * @copyright Copyright 2003-2026 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: ZenExpert 2026 Nov 26 Modified in v2.2.2 - Alpine template $
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
$reviews = alpine_latest_reviews(3);
if (!$reviews) {
    return;
}
$stats = alpine_reviews_stats();
$avgPct = max(0, min(100, (int)round(($stats['average'] / 5) * 100)));
?>
<section class="py-7 alpine-home-reviews">
  <div class="container">
    <h2 class="fs-1 fw-bold mb-5 text-center"><?= TEXT_ALPINE_REVIEWS_TITLE ?></h2>
    <div class="row g-3">
      <?php foreach ($reviews as $review) {
          $stars = max(1, min(5, (int)$review['reviews_rating']));
          $pct = (int)round(($stars / 5) * 100);
          $text = trim(preg_replace('/\s+/', ' ', strip_tags((string)$review['reviews_text'])));
          if (function_exists('mb_strlen') && mb_strlen($text) > 180) {
              $text = rtrim(mb_substr($text, 0, 177)) . '...';
          } elseif (strlen($text) > 180) {
              $text = rtrim(substr($text, 0, 177)) . '...';
          }
          $who = trim((string)($review['customers_name'] ?? ''));
          if ($who === '') {
              $who = TEXT_ALPINE_CUSTOMER;
          }
          $title = trim(strtok($text, '.!?')) ?: TEXT_ALPINE_REVIEWS_TITLE;
          if (function_exists('mb_strlen') && mb_strlen($title) > 42) {
              $title = rtrim(mb_substr($title, 0, 39)) . '...';
          } elseif (strlen($title) > 42) {
              $title = rtrim(substr($title, 0, 39)) . '...';
          }
      ?>
      <div class="col-12 col-lg-4">
        <div class="bg-light p-4 d-flex h-100 justify-content-start align-items-center flex-column text-center">
          <p class="fw-bolder lead"><?= zen_output_string_protected($title) ?></p>
          <p class="mb-3"><?= zen_output_string_protected($text) ?></p>
          <small class="text-muted d-block mb-2 fw-bolder"><?= zen_output_string_protected($who) ?></small>
          <div class="rating position-relative d-table" role="img" aria-label="<?= zen_output_string_protected(sprintf(TEXT_ALPINE_RATING_OF, $stars)) ?>">
            <div class="position-absolute stars" style="width: <?= $pct ?>%" aria-hidden="true">
              <i class="bi bi-star-fill text-dark mr-1"></i><i class="bi bi-star-fill text-dark mr-1"></i><i class="bi bi-star-fill text-dark mr-1"></i><i class="bi bi-star-fill text-dark mr-1"></i><i class="bi bi-star-fill text-dark mr-1"></i>
            </div>
            <div class="stars" aria-hidden="true">
              <i class="bi bi-star-fill mr-1 text-muted opacity-25"></i><i class="bi bi-star-fill mr-1 text-muted opacity-25"></i><i class="bi bi-star-fill mr-1 text-muted opacity-25"></i><i class="bi bi-star-fill mr-1 text-muted opacity-25"></i><i class="bi bi-star-fill mr-1 text-muted opacity-25"></i>
            </div>
          </div>
        </div>
      </div>
      <?php } ?>
    </div>
    <?php if ($stats['count'] > 0) { ?>
    <div class="d-flex justify-content-center flex-column mt-7 align-items-center">
      <h3 class="mb-4 fw-bold fs-4"><?= TEXT_ALPINE_REVIEWS_MORE_HEADING ?></h3>
      <div class="d-flex justify-content-center align-items-center flex-wrap gap-3">
        <span class="fs-3 fw-bold"><?= number_format($stats['average'], 2) ?> / 5</span>
        <div class="rating position-relative d-table" role="img" aria-label="<?= zen_output_string_protected(sprintf(TEXT_ALPINE_RATING_OF, number_format($stats['average'], 2))) ?>">
          <div class="position-absolute stars" style="width: <?= $avgPct ?>%" aria-hidden="true">
            <i class="bi bi-star-fill text-dark bi-2x mr-1"></i><i class="bi bi-star-fill text-dark bi-2x mr-1"></i><i class="bi bi-star-fill text-dark bi-2x mr-1"></i><i class="bi bi-star-fill text-dark bi-2x mr-1"></i><i class="bi bi-star-fill text-dark bi-2x mr-1"></i>
          </div>
          <div class="stars" aria-hidden="true">
            <i class="bi bi-star-fill bi-2x mr-1 text-muted"></i><i class="bi bi-star-fill bi-2x mr-1 text-muted"></i><i class="bi bi-star-fill bi-2x mr-1 text-muted"></i><i class="bi bi-star-fill bi-2x mr-1 text-muted"></i><i class="bi bi-star-fill bi-2x mr-1 text-muted"></i>
          </div>
        </div>
      </div>
      <?php if ($stats['count'] > count($reviews)) { ?>
      <a href="<?= zen_href_link(FILENAME_REVIEWS) ?>" class="btn btn-dark rounded-0 mt-4"><?= sprintf(TEXT_ALPINE_REVIEWS_MORE_BTN, number_format($stats['count'])) ?></a>
      <?php } ?>
    </div>
    <?php } ?>
  </div>
</section>
