<?php
/**
 * Saito > Saito Top Bar : ouvre la configuration du module.
 *
 * @license   https://opensource.org/licenses/AFL-3.0 AFL-3.0
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

class AdminSaitoTopBarController extends ModuleAdminController
{
    public function initContent()
    {
        Tools::redirectAdmin($this->context->link->getAdminLink('AdminModules', true, [], ['configure' => 'saitotopbar']));
    }
}
