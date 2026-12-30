<?php
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

define('FILENAME_ALPINE_INSTALLER', 'alpine_installer');
define('FILENAME_ALPINE_CONTROL', 'alpine_control');
define('TABLE_ALPINE_NEWSLETTER', DB_PREFIX . 'alpine_newsletter');
