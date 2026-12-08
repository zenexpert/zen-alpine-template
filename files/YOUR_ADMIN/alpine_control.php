<?php
require 'includes/application_top.php';

/**
 * @return string bool|multioption|select|textarea|color|text
 */
function alpine_control_field_type(string $setFunction, string $key): string
{
    if ($key === 'ALPINE_PRIMARY_COLOR') {
        return 'color';
    }
    if ($key === 'ALPINE_ADDRESS' || $key === 'ALPINE_DISABLE_COLUMNS_PAGES') {
        return 'textarea';
    }
    if (strpos($setFunction, 'zen_cfg_textarea') === 0) {
        return 'textarea';
    }
    if (strpos($setFunction, 'zen_cfg_select_multioption') === 0) {
        return 'multioption';
    }
    if (strpos($setFunction, 'zen_cfg_select_option') === 0) {
        if (preg_match("/array\s*\(\s*'true'\s*,\s*'false'\s*\)/", $setFunction)) {
            return 'bool';
        }
        return 'select';
    }
    return 'text';
}

/**
 * @return list<string>
 */
function alpine_control_option_choices(string $setFunction): array
{
    if (!preg_match("/array\s*\(\s*((?:'[^']*'\s*,?\s*)+)\)/s", $setFunction, $m)) {
        return [];
    }
    if (!preg_match_all("/'([^']*)'/", $m[1], $matches)) {
        return [];
    }
    return $matches[1];
}

$alpine_tabs = [
    'general' => [
        'label' => TEXT_ALPINE_TAB_GENERAL,
        'keys' => ['ALPINE_PRIMARY_COLOR', 'ALPINE_PHONE', 'ALPINE_ADDRESS', 'ALPINE_PAYMENT_ICONS'],
    ],
    'header' => [
        'label' => TEXT_ALPINE_TAB_HEADER,
        'keys' => [
            'ALPINE_HEADER_SEARCH', 'ALPINE_CART_OFFCANVAS',
            'ALPINE_SOCIAL_FACEBOOK', 'ALPINE_SOCIAL_INSTAGRAM', 'ALPINE_SOCIAL_X',
            'ALPINE_SOCIAL_PINTEREST', 'ALPINE_SOCIAL_YOUTUBE',
        ],
    ],
    'home' => [
        'label' => TEXT_ALPINE_TAB_HOME,
        'keys' => [
            'ALPINE_SIDE_COLUMNS', 'ALPINE_SLIDESHOW', 'ALPINE_SLIDESHOW_GROUP',
            'ALPINE_SLIDESHOW_LAYOUT', 'ALPINE_SLIDESHOW_WIDTH', 'ALPINE_SLIDESHOW_CONTROLS',
            'ALPINE_SLIDESHOW_NAVIGATION', 'ALPINE_FEATURED', 'ALPINE_SPECIALS',
            'ALPINE_BANNER_GROUP', 'ALPINE_REVIEWS', 'ALPINE_INSTAGRAM',
            'ALPINE_INSTAGRAM_HANDLE', 'ALPINE_INSTAGRAM_GROUP',
        ],
    ],
    'shop' => [
        'label' => TEXT_ALPINE_TAB_SHOP,
        'keys' => [
            'ALPINE_SHOP_FILTERS', 'ALPINE_LISTING_WIDTH', 'ALPINE_CENTERBOX_BUTTON',
            'ALPINE_DISABLE_COLUMNS_PAGES',             'ALPINE_TAB_DESCRIPTION', 'ALPINE_TAB_REVIEWS',
            'ALPINE_TAB_DELIVERY', 'ALPINE_TAB_RETURNS',
            'ALPINE_PRODUCT_SHARE',
        ],
    ],
    'footer' => [
        'label' => TEXT_ALPINE_TAB_FOOTER,
        'keys' => ['ALPINE_FOOTER_SOCIAL'],
    ],
    'newsletter' => [
        'label' => TEXT_ALPINE_TAB_NEWSLETTER,
        'keys' => ['ALPINE_FOOTER_NEWSLETTER', 'ALPINE_NEWSLETTER_DOUBLE_OPTIN'],
        'subscribers' => true,
    ],
    'version' => [
        'label' => TEXT_ALPINE_TAB_VERSION,
        'keys' => [],
        'info' => true,
    ],
];

$tab = $_GET['tab'] ?? $_POST['tab'] ?? 'general';
if (!isset($alpine_tabs[$tab])) {
    $tab = 'general';
}
$alpine_tab_is_info = !empty($alpine_tabs[$tab]['info']);
$alpine_tab_has_subscribers = !empty($alpine_tabs[$tab]['subscribers']);

$rows = $db->Execute(
    "SELECT configuration_id, configuration_key, configuration_title, configuration_value, configuration_description, set_function
     FROM " . TABLE_CONFIGURATION . "
     WHERE configuration_key LIKE 'ALPINE\\_%'
     ORDER BY sort_order, configuration_title"
);
$settings = [];
foreach ($rows as $row) {
    $settings[$row['configuration_key']] = $row;
}

$known = [];
foreach ($alpine_tabs as $meta) {
    foreach ($meta['keys'] as $key) {
        $known[$key] = true;
    }
}
foreach (array_keys($settings) as $key) {
    if ($key === 'ALPINE_TEMPLATE_VERSION' || isset($known[$key])) {
        continue;
    }
    $alpine_tabs['shop']['keys'][] = $key;
    $known[$key] = true;
}

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['securityToken'])
    && $_POST['securityToken'] === $_SESSION['securityToken']
) {
    $newsletterAction = (string)($_POST['newsletter_action'] ?? '');
    if ($tab === 'newsletter' && $newsletterAction === 'delete') {
        $subscriberId = (int)($_POST['subscriber_id'] ?? 0);
        if ($subscriberId > 0) {
            $existing = $db->Execute(
                "SELECT email_address FROM " . TABLE_ALPINE_NEWSLETTER . "
                 WHERE subscriber_id = " . $subscriberId . " LIMIT 1"
            );
            if (!$existing->EOF) {
                $db->Execute(
                    "DELETE FROM " . TABLE_ALPINE_NEWSLETTER . "
                     WHERE subscriber_id = " . $subscriberId . " LIMIT 1"
                );
                $messageStack->add_session(TEXT_ALPINE_NEWSLETTER_DELETED, 'success');
            }
        }
        zen_redirect(zen_href_link(FILENAME_ALPINE_CONTROL, 'tab=newsletter'));
    }
    if (!$alpine_tab_is_info) {
    foreach ($alpine_tabs[$tab]['keys'] as $key) {
        if (!isset($settings[$key]) || $key === 'ALPINE_TEMPLATE_VERSION') {
            continue;
        }
        $sf = (string)($settings[$key]['set_function'] ?? '');
        $type = alpine_control_field_type($sf, $key);
        if ($type === 'bool') {
            $value = isset($_POST['cfg'][$key]) ? 'true' : 'false';
        } elseif ($type === 'multioption') {
            $picked = $_POST['cfg'][$key] ?? [];
            if (!is_array($picked)) {
                $picked = [];
            }
            $value = implode(', ', array_map('trim', $picked));
        } else {
            $value = (string)($_POST['cfg'][$key] ?? '');
        }
        $db->Execute(
            "UPDATE " . TABLE_CONFIGURATION . "
             SET configuration_value = '" . zen_db_input($value) . "', last_modified = now()
             WHERE configuration_key = '" . zen_db_input($key) . "'"
        );
        $settings[$key]['configuration_value'] = $value;
    }
    $messageStack->add_session(TEXT_ALPINE_ADMIN_SAVED, 'success');
    zen_redirect(zen_href_link(FILENAME_ALPINE_CONTROL, 'tab=' . $tab));
    }
}
$alpine_subscribers = [];
if ($alpine_tab_has_subscribers) {
    $tableCheck = $db->Execute(
        "SHOW TABLES LIKE '" . zen_db_input(TABLE_ALPINE_NEWSLETTER) . "'"
    );
    if (!$tableCheck->EOF) {
        $subs = $db->Execute(
            "SELECT subscriber_id, email_address, status, date_added, date_confirmed
             FROM " . TABLE_ALPINE_NEWSLETTER . "
             ORDER BY date_added DESC, subscriber_id DESC
             LIMIT 200"
        );
        while (!$subs->EOF) {
            $alpine_subscribers[] = $subs->fields;
            $subs->MoveNext();
        }
    }
}
?>
<!doctype html>
<html <?php echo HTML_PARAMS; ?>>
<head>
<?php require DIR_WS_INCLUDES . 'admin_html_head.php'; ?>
<style>
.alpine-admin { display: grid; grid-template-columns: 220px 1fr; gap: 0; background: #f6f6f6; border: 1px solid #e9e9e9; border-radius: 16px; overflow: hidden; }
.alpine-admin aside { background: #fff; border-right: 1px solid #e9e9e9; padding: 20px; }
.alpine-admin aside p { font-size: 12px; color: #696e73; letter-spacing: .08em; text-transform: uppercase; }
.alpine-admin aside a { display: block; padding: 10px 12px; border-radius: 8px; margin-bottom: 4px; font-weight: 600; color: #101010; text-decoration: none; }
.alpine-admin aside a.active { background: #f27a1a; color: #fff; }
.alpine-admin main { padding: 28px; }
.alpine-card { background: #fff; border-radius: 16px; padding: 24px; box-shadow: 0 8px 30px rgba(16,16,16,.04); }
.alpine-field { display: grid; gap: 6px; margin-bottom: 16px; font-weight: 600; font-size: 13px; }
.alpine-field span { font-weight: 400; color: #696e73; }
.alpine-field input[type=text], .alpine-field input[type=number], .alpine-field textarea, .alpine-field select { width: 100%; max-width: 640px; border: 1px solid #e9e9e9; border-radius: 8px; padding: 10px 12px; font-weight: 400; }
.alpine-multi { display: grid; gap: 8px; max-width: 640px; font-weight: 400; }
.alpine-multi label { font-weight: 500; display: flex; align-items: center; gap: 8px; }
.alpine-switch { display: flex; justify-content: space-between; gap: 16px; align-items: center; padding: 12px 0; border-bottom: 1px solid #f0f0f0; }
.alpine-toggle { position: relative; width: 46px; height: 26px; flex: none; }
.alpine-toggle input { position: absolute; opacity: 0; width: 0; height: 0; }
.alpine-toggle span { position: absolute; inset: 0; background: #d5d5d5; border-radius: 999px; transition: .2s; cursor: pointer; }
.alpine-toggle span:before { content: ""; position: absolute; width: 20px; height: 20px; left: 3px; top: 3px; background: #fff; border-radius: 50%; transition: .2s; }
.alpine-toggle input:checked + span { background: #f27a1a; }
.alpine-toggle input:checked + span:before { transform: translateX(20px); }
.alpine-save { background: #101010; color: #fff; border: 0; border-radius: 999px; padding: 10px 18px; font-weight: 700; }
.alpine-version-meta { font-size: 1.35rem; font-weight: 700; margin: 0 0 1rem; }
.alpine-version-about { max-width: 40rem; line-height: 1.55; color: #444; margin-bottom: 1.25rem; }
.alpine-version-links { display: flex; flex-wrap: wrap; gap: .75rem 1.25rem; }
.alpine-version-links a { font-weight: 600; }
.alpine-subscribers { margin-top: 28px; }
.alpine-subscribers h2 { font-size: 1rem; font-weight: 700; margin: 0 0 12px; }
.alpine-subscribers table { width: 100%; border-collapse: collapse; font-size: 13px; }
.alpine-subscribers th, .alpine-subscribers td { text-align: left; padding: 10px 8px; border-bottom: 1px solid #f0f0f0; vertical-align: middle; }
.alpine-subscribers th { color: #696e73; font-weight: 600; text-transform: uppercase; letter-spacing: .04em; font-size: 11px; }
.alpine-status { display: inline-block; border-radius: 999px; padding: 2px 10px; font-size: 12px; font-weight: 600; }
.alpine-status-confirmed { background: #e8f6ee; color: #146c2e; }
.alpine-status-pending { background: #fff4e5; color: #9a5b00; }
.alpine-sub-delete { background: transparent; border: 1px solid #e9e9e9; border-radius: 999px; padding: 4px 10px; font-size: 12px; font-weight: 600; color: #9a1f1f; }
</style>
</head>
<body>
<?php require DIR_WS_INCLUDES . 'header.php'; ?>
<div class="container-fluid">
  <h1><?php echo HEADING_TITLE; ?></h1>
  <p class="text-muted"><?php echo TEXT_ALPINE_ADMIN_KICKER; ?></p>
  <div class="alpine-admin">
    <aside>
      <p><?php echo TEXT_ALPINE_ADMIN_GROUP; ?></p>
      <?php foreach ($alpine_tabs as $id => $meta) { ?>
      <a class="<?php echo $id === $tab ? 'active' : ''; ?>" href="<?php echo zen_href_link(FILENAME_ALPINE_CONTROL, 'tab=' . $id); ?>"><?php echo $meta['label']; ?></a>
      <?php } ?>
    </aside>
    <main>
      <div class="alpine-card">
        <?php if ($alpine_tab_is_info) {
            $alpineVersion = '0';
            if (function_exists('alpine_installer_get_version')) {
                $alpineVersion = alpine_installer_get_version();
            } elseif (defined('ALPINE_TEMPLATE_VERSION')) {
                $alpineVersion = (string)ALPINE_TEMPLATE_VERSION;
            } elseif (isset($settings['ALPINE_TEMPLATE_VERSION']['configuration_value'])) {
                $alpineVersion = (string)$settings['ALPINE_TEMPLATE_VERSION']['configuration_value'];
            } elseif (defined('ALPINE_INSTALLER_TARGET_VERSION')) {
                $alpineVersion = (string)ALPINE_INSTALLER_TARGET_VERSION;
            }
            ?>
        <p class="text-muted mb-1"><?php echo TEXT_ALPINE_VERSION_LABEL; ?></p>
        <p class="alpine-version-meta"><code><?php echo htmlspecialchars($alpineVersion, ENT_QUOTES, CHARSET); ?></code></p>
        <div class="alpine-version-about"><?php echo TEXT_ALPINE_VERSION_ABOUT; ?></div>
        <div class="alpine-version-links">
          <a href="<?php echo htmlspecialchars(TEXT_ALPINE_VERSION_SITE_URL, ENT_QUOTES, CHARSET); ?>" target="_blank" rel="noopener noreferrer"><?php echo TEXT_ALPINE_VERSION_SITE; ?></a>
          <a href="<?php echo htmlspecialchars(TEXT_ALPINE_VERSION_CHANGELOG_URL, ENT_QUOTES, CHARSET); ?>" target="_blank" rel="noopener noreferrer"><?php echo TEXT_ALPINE_VERSION_CHANGELOG; ?></a>
        </div>
        <?php } else { ?>
      <?php echo zen_draw_form('alpine_control', FILENAME_ALPINE_CONTROL, 'tab=' . $tab, 'post'); ?>
      <?php echo zen_draw_hidden_field('securityToken', $_SESSION['securityToken']); ?>
      <?php echo zen_draw_hidden_field('tab', $tab); ?>
        <?php foreach ($alpine_tabs[$tab]['keys'] as $key) {
            if (!isset($settings[$key]) || $key === 'ALPINE_TEMPLATE_VERSION') {
                continue;
            }
            $row = $settings[$key];
            $sf = (string)($row['set_function'] ?? '');
            $type = alpine_control_field_type($sf, $key);
            $val = $row['configuration_value'];
            ?>
        <?php if ($type === 'bool') { ?>
        <label class="alpine-switch">
          <span><strong><?php echo htmlspecialchars($row['configuration_title'], ENT_QUOTES, CHARSET); ?></strong><br><?php echo $row['configuration_description']; ?></span>
          <span class="alpine-toggle">
            <input type="checkbox" name="cfg[<?php echo htmlspecialchars($key, ENT_QUOTES, CHARSET); ?>]" value="true" <?php echo ($val === 'true') ? 'checked' : ''; ?>>
            <span></span>
          </span>
        </label>
        <?php } elseif ($type === 'multioption') {
            $choices = alpine_control_option_choices($sf);
            $selected = array_filter(array_map('trim', preg_split('/\s*,\s*/', (string)$val) ?: []));
            ?>
        <fieldset class="alpine-field">
          <legend><?php echo htmlspecialchars($row['configuration_title'], ENT_QUOTES, CHARSET); ?></legend>
          <span><?php echo $row['configuration_description']; ?></span>
          <div class="alpine-multi">
            <?php foreach ($choices as $choice) {
                if ($choice === '--none--') {
                    continue;
                }
                $checked = in_array($choice, $selected, true) ? 'checked' : '';
                ?>
            <label><input type="checkbox" name="cfg[<?php echo htmlspecialchars($key, ENT_QUOTES, CHARSET); ?>][]" value="<?php echo htmlspecialchars($choice, ENT_QUOTES, CHARSET); ?>" <?php echo $checked; ?>> <?php echo htmlspecialchars($choice, ENT_QUOTES, CHARSET); ?></label>
                <?php
            } ?>
          </div>
        </fieldset>
        <?php } elseif ($type === 'select') {
            $choices = alpine_control_option_choices($sf);
            ?>
        <label class="alpine-field">
          <?php echo htmlspecialchars($row['configuration_title'], ENT_QUOTES, CHARSET); ?>
          <span><?php echo $row['configuration_description']; ?></span>
          <select name="cfg[<?php echo htmlspecialchars($key, ENT_QUOTES, CHARSET); ?>]">
            <?php foreach ($choices as $choice) {
                $sel = ((string)$val === (string)$choice) ? ' selected' : '';
                ?>
            <option value="<?php echo htmlspecialchars($choice, ENT_QUOTES, CHARSET); ?>"<?php echo $sel; ?>><?php echo htmlspecialchars($choice, ENT_QUOTES, CHARSET); ?></option>
            <?php } ?>
          </select>
        </label>
        <?php } elseif ($type === 'textarea') { ?>
        <label class="alpine-field">
          <?php echo htmlspecialchars($row['configuration_title'], ENT_QUOTES, CHARSET); ?>
          <span><?php echo $row['configuration_description']; ?></span>
          <textarea name="cfg[<?php echo htmlspecialchars($key, ENT_QUOTES, CHARSET); ?>]" rows="3"><?php echo htmlspecialchars($val, ENT_QUOTES, CHARSET); ?></textarea>
        </label>
        <?php } elseif ($type === 'color') { ?>
        <label class="alpine-field">
          <?php echo htmlspecialchars($row['configuration_title'], ENT_QUOTES, CHARSET); ?>
          <span><?php echo $row['configuration_description']; ?></span>
          <input type="color" name="cfg[<?php echo htmlspecialchars($key, ENT_QUOTES, CHARSET); ?>]" value="<?php echo htmlspecialchars($val, ENT_QUOTES, CHARSET); ?>">
        </label>
        <?php } else { ?>
        <label class="alpine-field">
          <?php echo htmlspecialchars($row['configuration_title'], ENT_QUOTES, CHARSET); ?>
          <span><?php echo $row['configuration_description']; ?></span>
          <input type="text" name="cfg[<?php echo htmlspecialchars($key, ENT_QUOTES, CHARSET); ?>]" value="<?php echo htmlspecialchars($val, ENT_QUOTES, CHARSET); ?>">
        </label>
        <?php } ?>
        <?php } ?>
        <button type="submit" class="alpine-save"><?php echo TEXT_ALPINE_ADMIN_SAVE; ?></button>
      </form>
        <?php if ($alpine_tab_has_subscribers) { ?>
        <div class="alpine-subscribers">
          <h2><?php echo TEXT_ALPINE_NEWSLETTER_SUBSCRIBERS; ?></h2>
          <?php if ($alpine_subscribers === []) { ?>
          <p class="text-muted mb-0"><?php echo TEXT_ALPINE_NEWSLETTER_NONE; ?></p>
          <?php } else { ?>
          <table>
            <thead>
              <tr>
                <th><?php echo TEXT_ALPINE_NEWSLETTER_EMAIL; ?></th>
                <th><?php echo TEXT_ALPINE_NEWSLETTER_STATUS; ?></th>
                <th><?php echo TEXT_ALPINE_NEWSLETTER_ADDED; ?></th>
                <th><?php echo TEXT_ALPINE_NEWSLETTER_CONFIRMED; ?></th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($alpine_subscribers as $sub) {
                  $status = strtolower((string)($sub['status'] ?? 'confirmed'));
                  $statusLabel = $status === 'pending'
                      ? TEXT_ALPINE_NEWSLETTER_STATUS_PENDING
                      : TEXT_ALPINE_NEWSLETTER_STATUS_CONFIRMED;
                  $statusClass = $status === 'pending' ? 'alpine-status-pending' : 'alpine-status-confirmed';
                  ?>
              <tr>
                <td><?php echo htmlspecialchars((string)$sub['email_address'], ENT_QUOTES, CHARSET); ?></td>
                <td><span class="alpine-status <?php echo $statusClass; ?>"><?php echo $statusLabel; ?></span></td>
                <td><?php echo htmlspecialchars((string)($sub['date_added'] ?? ''), ENT_QUOTES, CHARSET); ?></td>
                <td><?php echo htmlspecialchars((string)($sub['date_confirmed'] ?? '—'), ENT_QUOTES, CHARSET); ?></td>
                <td>
                  <?php echo zen_draw_form('alpine_newsletter_delete_' . (int)$sub['subscriber_id'], FILENAME_ALPINE_CONTROL, 'tab=newsletter', 'post'); ?>
                    <?php echo zen_draw_hidden_field('securityToken', $_SESSION['securityToken']); ?>
                    <?php echo zen_draw_hidden_field('tab', 'newsletter'); ?>
                    <?php echo zen_draw_hidden_field('newsletter_action', 'delete'); ?>
                    <?php echo zen_draw_hidden_field('subscriber_id', (string)(int)$sub['subscriber_id']); ?>
                    <button type="submit" class="alpine-sub-delete" onclick="return confirm('<?php echo zen_output_string_protected(TEXT_ALPINE_NEWSLETTER_DELETE_CONFIRM); ?>');"><?php echo TEXT_ALPINE_NEWSLETTER_DELETE; ?></button>
                  </form>
                </td>
              </tr>
              <?php } ?>
            </tbody>
          </table>
          <?php } ?>
        </div>
        <?php } ?>
        <?php } ?>
      </div>
    </main>
  </div>
</div>
<?php require DIR_WS_INCLUDES . 'footer.php'; ?>
</body>
</html>
<?php require DIR_WS_INCLUDES . 'application_bottom.php'; ?>