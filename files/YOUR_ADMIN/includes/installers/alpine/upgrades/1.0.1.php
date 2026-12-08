<?php
/**
 * Alpine 1.0.1 - newsletter double opt-in columns + configuration key.
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

alpine_installer_install_newsletter_table();

$gid = alpine_installer_group_id();
if ($gid > 0) {
    $bool = "zen_cfg_select_option(array('true', 'false'),";
    alpine_installer_insert_key(
        'ALPINE_NEWSLETTER_DOUBLE_OPTIN',
        'NEWSLETTER DOUBLE OPT-IN',
        'true',
        'Require email confirmation before a footer newsletter signup is marked subscribed. Recommended for GDPR / anti-spam compliance.',
        $bool,
        8,
        $gid
    );
}
