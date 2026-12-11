<?php
/**
 * Saito Top Bar 2.1.0 : menu Saito du back-office (Personnaliser > Saito).
 *
 * @license   https://opensource.org/licenses/AFL-3.0 AFL-3.0
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * @param SaitoTopBar $module
 *
 * @return bool
 */
function upgrade_module_2_1_0($module)
{
    return $module->installSaitoMenu();
}
