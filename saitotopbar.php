<?php
/**
 * Saito Top Bar — barre d'information défilante pour PrestaShop (famille Saito)
 *
 * Une seule barre en haut du site qui alterne la note des avis clients (étoiles + note + texte)
 * et jusqu'à 4 messages promotionnels. Chevrons, balayage tactile, défilement automatique
 * accessible ; non fixe au défilement. Compatible PrestaShop 1.7.5 → 8.x.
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

require_once __DIR__ . '/saitohub/load.php';

foreach (['Settings', 'Validator', 'HtmlCleaner', 'InfobannerImport', 'LegacyImport', 'SlidesPresenter', 'SettingsForm'] as $saitotbClass) {
    require_once __DIR__ . '/classes/SaitoTopBar' . $saitotbClass . '.php';
}

class SaitoTopBar extends Module
{
    /** Documentation publique du module (à mettre à jour si le dépôt change d'adresse) */
    const DOC_URL = 'https://lucas-troteseil.fr/saito/saito-topbar';
    const AUTHOR_URL = 'https://lucas-troteseil.fr/';

    public function __construct()
    {
        $this->name = 'saitotopbar';
        $this->tab = 'front_office_features';
        $this->version = '2.1.5';
        $this->author = 'Lucas Troteseil';
        $this->author_uri = self::AUTHOR_URL;
        $this->need_instance = 0;
        $this->bootstrap = true;
        $this->ps_versions_compliancy = ['min' => '1.7.5.0', 'max' => _PS_VERSION_];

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
            ))
            && $this->installSaitoMenu();
    }

    /**
     * Menu Saito du back-office (Personnaliser > Saito > Saito Top Bar),
     * commun aux modules Saito : voir saitohub/.
     *
     * @return bool
     */
    public function installSaitoMenu()
    {
        $hub = saito_hub();

        return $hub::install($this, ['AdminSaitoTopBar' => ['fr' => 'Saito Top Bar', 'en' => 'Saito Top Bar']]);
    }

    public function hookDisplayBackOfficeHeader()
    {
        $hub = saito_hub();

        return $hub::backOfficeHeader();
    }

    public function hookActionAdminMenuTabsModifier($params)
    {
        // Configuration du module : le menu Saito reste ouvert.
        $hub = saito_hub();
        $hub::menuTabs($params['tabs']);
    }

    public function enable($force_all = false)
    {
        if (!parent::enable($force_all)) {
            return false;
        }
        // Le menu Saito, masqué avec un module Saito désactivé, revient.
        $hub = saito_hub();

        return $hub::enable($this);
    }

    public function disable($force_all = false)
    {
        // Avant parent::disable() (qui masque les onglets du module) : le
        // menu Saito passe à un autre module Saito actif, s'il y en a un.
        $hub = saito_hub();
        $hub::disable($this);

        return parent::disable($force_all);
    }

    public function uninstall()
    {
        // Avant parent::uninstall() : le menu Saito passe à un autre module Saito.
        $hub = saito_hub();
        $hub::uninstall($this);

        return SaitoTopBarSettings::deleteAll() && parent::uninstall();
    }

    public function getContent()
    {
        $hub = saito_hub();

        return (new SaitoTopBarSettingsForm($this, $this->table, $this->identifier))->render() . $hub::supportLink();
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
