<?php
if (!defined('_PS_VERSION_')) {
    exit;
}

function upgrade_module_2_1_1($module)
{
    // Forget the answer of the old update address
    $cache = _PS_MODULE_DIR_ . $module->name . '/cache/update_check.json';
    if (file_exists($cache)) {
        @unlink($cache);
    }

    Configuration::updateValue('CFB_VERSION', '2.1.1');

    // Versions 1.x did not load the panel styles and scripts through this hook
    $module->unregisterHook('actionCronJob');

    return (bool) $module->registerHook('displayBackOfficeHeader');
}
