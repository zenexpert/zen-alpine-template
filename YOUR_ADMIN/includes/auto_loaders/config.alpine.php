<?php
/**
 * Alpine template - admin installer / page registration (after admin auth).
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

$autoLoadConfig[210][] = [
    'autoType' => 'init_script',
    'loadFile' => 'init_alpine.php',
];
