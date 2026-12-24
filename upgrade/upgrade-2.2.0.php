<?php
if (!defined('_PS_VERSION_')) {
    exit;
}

function upgrade_module_2_2_0($module)
{
    // The last check is now kept in the configuration
    $cache = _PS_MODULE_DIR_ . $module->name . '/cache/update_check.json';
    if (file_exists($cache)) {
        @unlink($cache);
    }

    Configuration::updateValue('CFB_VERSION', '2.2.0');

    // Notice of new versions on the dashboard
    return (bool) $module->registerHook('displayDashboardTop');
}
