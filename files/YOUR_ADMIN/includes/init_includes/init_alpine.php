<?php
/**
 * Alpine template admin installer.
 * Runs automatically when an admin is logged in; registers Tools -> Alpine Template control.
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

// Only after admin login (same pattern as ZCA Bootstrap Colors / template admin).
if (empty($_SESSION['admin_id'])) {
    return;
}

$alpineInstallerDir = dirname(__DIR__) . '/installers/alpine/';
if (!is_file($alpineInstallerDir . '/alpine_installer.php')) {
    return;
}
$alpineInstallerDir = rtrim(str_replace('\\', '/', $alpineInstallerDir), '/') . 'init_alpine.php/';

require_once $alpineInstallerDir . 'alpine_installer.php';

// Always ensure Tools -> Alpine control is registered (and drop obsolete Configuration entry).
alpine_installer_register_configuration_page();

$alpineCurrent = alpine_installer_get_version();
if (version_compare($alpineCurrent, ALPINE_INSTALLER_TARGET_VERSION, '>=')) {
    return;
}

$result = alpine_installer_run($alpineInstallerDir);
if (!empty($result['ok']) && !empty($result['changed']) && isset($messageStack) && is_object($messageStack)) {
    $messageStack->add_session(
        sprintf('Alpine template schema updated from %s to %s.', $result['from'], $result['to']),
        'success'
    );
}
