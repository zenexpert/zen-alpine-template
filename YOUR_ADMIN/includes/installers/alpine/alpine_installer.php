<?php
/**
 * Alpine admin installer - config keys, layout boxes, newsletter table, versioned upgrades.
 *
 * Fresh installs land on 1.0.0 (full baseline in install.php).
 * Future schema bumps go in upgrades/ as N.N.N.php or N.N.N.sql and raise
 * ALPINE_INSTALLER_TARGET_VERSION to match.
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

const ALPINE_INSTALLER_TARGET_VERSION = '1.0.0';

/**
 * @return array{ok:bool,from:string,to:string,changed:bool}
 */
function alpine_installer_run(string $installerDir): array
{
    global $db;
    $result = [
        'ok' => false,
        'from' => '0',
        'to' => '0',
        'changed' => false,
    ];
    if (!isset($db) || !defined('TABLE_CONFIGURATION')) {
        return $result;
    }

    require_once $installerDir . 'install.php';

    $current = alpine_installer_get_version();
    $from = $current;
    $result['from'] = $from;

    // Fresh install: create baseline and stamp 1.0.0.
    if (version_compare($current, '1.0.0', '<')) {
        alpine_installer_install_base();
        alpine_installer_set_version('1.0.0');
        $current = '1.0.0';
    } else {
        // Already installed: keep keys/boxes/table in sync (idempotent).
        alpine_installer_install_base();
    }

    // Future upgrades only (files newer than current, up to target).
    $upgradesDir = $installerDir . 'upgrades/';
    if (is_dir($upgradesDir)) {
        $files = array_merge(
            glob($upgradesDir . '*.php') ?: [],
            glob($upgradesDir . '*.sql') ?: []
        );
        usort($files, static function ($a, $b) {
            return version_compare(alpine_installer_version_from_filename($a), alpine_installer_version_from_filename($b));
        });
        foreach ($files as $file) {
            $ver = alpine_installer_version_from_filename($file);
            if ($ver === '' || version_compare($ver, $current, '<=') || version_compare($ver, ALPINE_INSTALLER_TARGET_VERSION, '>')) {
                continue;
            }
            if (str_ends_with(strtolower($file), '.sql')) {
                alpine_installer_run_sql_file($file);
            } else {
                require $file;
            }
            alpine_installer_set_version($ver);
            $current = $ver;
        }
    }

    alpine_installer_register_configuration_page();
    alpine_installer_define_missing_constants();

    $result['ok'] = true;
    $result['to'] = $current;
    $result['changed'] = version_compare((string)$from, (string)$current, '!=');
    return $result;
}

function alpine_installer_version_from_filename(string $path): string
{
    $base = basename($path);
    if (preg_match('/^(\d+\.\d+\.\d+)\.(php|sql)$/i', $base, $m)) {
        return $m[1];
    }
    return '';
}

function alpine_installer_get_version(): string
{
    global $db;
    // Prefer runtime stamp from this request (constants cannot be redefined).
    if (isset($GLOBALS['alpine_template_version_runtime'])) {
        return (string)$GLOBALS['alpine_template_version_runtime'];
    }
    $r = $db->Execute(
        "SELECT configuration_value FROM " . TABLE_CONFIGURATION . "
         WHERE configuration_key = 'ALPINE_TEMPLATE_VERSION' LIMIT 1"
    );
    if (!$r->EOF) {
        return (string)$r->fields['configuration_value'];
    }
    if (defined('ALPINE_TEMPLATE_VERSION')) {
        return (string)ALPINE_TEMPLATE_VERSION;
    }
    return '0';
}

function alpine_installer_set_version(string $version): void
{
    global $db;
    $gid = alpine_installer_group_id();
    $db->Execute(
        "INSERT INTO " . TABLE_CONFIGURATION . "
         (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, date_added)
         VALUES ('ALPINE TEMPLATE VERSION', 'ALPINE_TEMPLATE_VERSION', '" . zen_db_input($version) . "',
                 'Internal Alpine template schema version. Do not edit.', " . (int)$gid . ", 999, now())
         ON DUPLICATE KEY UPDATE configuration_value = VALUES(configuration_value)"
    );
    $GLOBALS['alpine_template_version_runtime'] = $version;
    if (!defined('ALPINE_TEMPLATE_VERSION')) {
        define('ALPINE_TEMPLATE_VERSION', $version);
    }
}

function alpine_installer_group_id(): int
{
    global $db;
    $group = $db->Execute(
        "SELECT configuration_group_id FROM " . TABLE_CONFIGURATION_GROUP . "
         WHERE configuration_group_title = 'Alpine Template' LIMIT 1"
    );
    if ($group->EOF) {
        $db->Execute(
            "INSERT INTO " . TABLE_CONFIGURATION_GROUP . "
             (configuration_group_title, configuration_group_description, sort_order, visible)
             VALUES ('Alpine Template', 'Controls for the Alpine Bootstrap storefront template.', 1, 1)"
        );
        $gid = (int)$db->Insert_ID();
        if ($gid > 0) {
            $db->Execute(
                "UPDATE " . TABLE_CONFIGURATION_GROUP . "
                 SET sort_order = " . $gid . "
                 WHERE configuration_group_id = " . $gid . " LIMIT 1"
            );
            return $gid;
        }
        $group = $db->Execute(
            "SELECT configuration_group_id FROM " . TABLE_CONFIGURATION_GROUP . "
             WHERE configuration_group_title = 'Alpine Template' LIMIT 1"
        );
    }
    return $group->EOF ? 0 : (int)$group->fields['configuration_group_id'];
}

function alpine_installer_register_configuration_page(): void
{
    if (!function_exists('zen_page_key_exists') || !function_exists('zen_register_admin_page')) {
        return;
    }
    if (function_exists('zen_deregister_admin_pages')) {
        if (zen_page_key_exists('toolsAlpineInstaller')) {
            zen_deregister_admin_pages(['toolsAlpineInstaller']);
        }
        if (zen_page_key_exists('configAlpineTemplate')) {
            zen_deregister_admin_pages(['configAlpineTemplate']);
        }
    }
    $gid = alpine_installer_group_id();
    if ($gid > 0) {
        global $db;
        $db->Execute(
            "UPDATE " . TABLE_CONFIGURATION_GROUP . "
             SET visible = 0
             WHERE configuration_group_id = " . (int)$gid . " LIMIT 1"
        );
    }
    if (!defined('FILENAME_ALPINE_CONTROL')) {
        define('FILENAME_ALPINE_CONTROL', 'alpine_control');
    }
    if (!zen_page_key_exists('toolsAlpineControl')) {
        zen_register_admin_page(
            'toolsAlpineControl',
            'BOX_TOOLS_ALPINE_CONTROL',
            'FILENAME_ALPINE_CONTROL',
            '',
            'tools',
            'Y',
            85
        );
    }
}

function alpine_installer_insert_key(string $key, string $title, string $value, string $desc, ?string $setFunction, int $sort, int $gid): void
{
    global $db;
    $exists = $db->Execute(
        "SELECT configuration_id, configuration_value, set_function, configuration_description FROM " . TABLE_CONFIGURATION . "
         WHERE configuration_key = '" . zen_db_input($key) . "' LIMIT 1"
    );
    if ($exists->EOF) {
        $setSql = $setFunction === null ? 'NULL' : "'" . zen_db_input($setFunction) . "'";
        $db->Execute(
            "INSERT INTO " . TABLE_CONFIGURATION . "
             (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, date_added, set_function)
             VALUES ('" . zen_db_input($title) . "', '" . zen_db_input($key) . "', '" . zen_db_input($value) . "',
                     '" . zen_db_input($desc) . "', " . (int)$gid . ", " . (int)$sort . ", now(), " . $setSql . ")"
        );
        $stored = $value;
    } else {
        $stored = $exists->fields['configuration_value'];
        // Keep set_function / description in sync when installer definitions change (e.g. input -> textarea).
        $currentSet = (string)($exists->fields['set_function'] ?? '');
        $wantedSet = (string)($setFunction ?? '');
        $updates = [];
        if ($wantedSet !== '' && $currentSet !== $wantedSet) {
            $updates[] = "set_function = '" . zen_db_input($wantedSet) . "'";
        }
        if ($desc !== '' && (string)($exists->fields['configuration_description'] ?? '') !== $desc) {
            $updates[] = "configuration_description = '" . zen_db_input($desc) . "'";
        }
        if ($updates !== []) {
            $db->Execute(
                "UPDATE " . TABLE_CONFIGURATION . " SET " . implode(', ', $updates) . "
                 WHERE configuration_id = " . (int)$exists->fields['configuration_id']
            );
        }
    }
    if (!defined($key)) {
        define($key, $stored);
    }
}

function alpine_installer_define_missing_constants(): void
{
    global $db;
    $r = $db->Execute(
        "SELECT configuration_key, configuration_value FROM " . TABLE_CONFIGURATION . "
         WHERE configuration_key LIKE 'ALPINE_%'"
    );
    while (!$r->EOF) {
        $k = $r->fields['configuration_key'];
        if (!defined($k)) {
            define($k, $r->fields['configuration_value']);
        }
        $r->MoveNext();
    }
}

function alpine_installer_run_sql_file(string $file): void
{
    global $db;
    $sql = file_get_contents($file);
    if ($sql === false || trim($sql) === '') {
        return;
    }
    $sql = preg_replace('/^\s*--.*$/m', '', $sql);
    $parts = preg_split('/;\s*[\r\n]+/', $sql) ?: [];
    foreach ($parts as $stmt) {
        $stmt = trim($stmt);
        if ($stmt === '') {
            continue;
        }
        $db->Execute($stmt);
    }
}
