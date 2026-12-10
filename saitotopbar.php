<?php
/**
 * Saito Top Bar — barre d'information défilante pour PrestaShop (famille Saito)
 *
 * Une seule barre en haut du site qui alterne la note des avis clients (étoiles + note + texte)
 * et jusqu'à 4 messages promotionnels. Chevrons, balayage tactile, défilement automatique
 * accessible ; non fixe au défilement. Compatible PrestaShop 1.7.6 → 8.x.
 *
 * Le module « infobanner » (Mink / Prestaddons) n'est pas modifié : à l'installation,
 * son message et sa couleur de fond sont repris comme message promo n° 1. Les réglages de
 * l'ancien module « pmtopbar » (nom de ce module avant la 2.0.0), s'ils existent, priment.
 *
 * Organisation : classes/ (réglages, validation, nettoyage HTML, import, diapositives, formulaire).
 *
 * @author    Lucas Troteseil <https://lucas-troteseil.fr/>
 * @copyright 2026 Lucas Troteseil
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0 (AFL-3.0)
 * @link      https://github.com/Lucas-tsl/saito-topbar-prestashop Documentation
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

foreach (['Settings', 'Validator', 'HtmlCleaner', 'InfobannerImport', 'LegacyImport', 'SlidesPresenter', 'SettingsForm'] as $saitotbClass) {
    require_once __DIR__ . '/classes/SaitoTopBar' . $saitotbClass . '.php';
}

class SaitoTopBar extends Module
{
    /** Documentation publique du module (à mettre à jour si le dépôt change d'adresse) */
    const DOC_URL = 'https://github.com/Lucas-tsl/saito-topbar-prestashop#readme';
    const AUTHOR_URL = 'https://lucas-troteseil.fr/';

    public function __construct()
    {
        $this->name = 'saitotopbar';
        $this->tab = 'front_office_features';
        $this->version = '2.0.0';
        $this->author = 'Lucas Troteseil';
        $this->author_uri = self::AUTHOR_URL;
        $this->need_instance = 0;
        $this->bootstrap = true;
        $this->ps_versions_compliancy = ['min' => '1.7.6.0', 'max' => _PS_VERSION_];

        parent::__construct();

        $this->displayName = $this->l('Saito Top Bar');
        $this->description = $this->l('Bandeau en haut du site : note des avis clients et messages promotionnels, avec chevrons et défilement automatique.');
        $this->confirmUninstall = $this->l('Supprimer la barre et ses réglages ?');
    }

    public function install()
    {
        return parent::install()
            && $this->registerHook(['displayHeader', 'displayBanner'])
            && SaitoTopBarSettings::installDefaults(array_replace(
                SaitoTopBarInfobannerImport::overrides(),
                SaitoTopBarLegacyImport::overrides()
            ));
    }

    public function uninstall()
    {
        return SaitoTopBarSettings::deleteAll() && parent::uninstall();
    }

    public function getContent()
    {
        return (new SaitoTopBarSettingsForm($this, $this->table, $this->identifier))->render();
    }

    public function hookDisplayHeader($params)
    {
        if (!Configuration::get('SAITOTOPBAR_ACTIVE')) {
            return;
        }
        $path = 'modules/' . $this->name . '/views/';
        $this->context->controller->registerStylesheet('module-saitotopbar', $path . 'css/saitotopbar.css', ['media' => 'all', 'priority' => 150]);
        $this->context->controller->registerJavascript('module-saitotopbar', $path . 'js/saitotopbar.js', ['position' => 'bottom', 'priority' => 150]);
    }

    public function hookDisplayBanner($params)
    {
        if (!Configuration::get('SAITOTOPBAR_ACTIVE')) {
            return '';
        }
        $vars = SaitoTopBarSlidesPresenter::present(SaitoTopBarSettings::forLang($this->context->language->id));
        if ($vars === null) {
            return '';
        }
        $this->context->smarty->assign('saitotb', $vars);

        return $this->fetch('module:' . $this->name . '/views/templates/hook/topbar.tpl');
    }
}
