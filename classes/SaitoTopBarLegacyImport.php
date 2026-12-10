<?php
/**
 * Reprise des réglages de l'ancien module « pmtopbar » (versions 1.0.x, avant le passage sous
 * la marque Saito) : à l'installation, chaque clé PMTOPBAR_* encore présente est recopiée sur
 * la clé SAITOTOPBAR_* correspondante. Une boutique qui passe de pmtopbar à saitotopbar garde
 * donc ses textes, ses messages et ses couleurs.
 *
 * @author    Lucas Troteseil <https://lucas-troteseil.fr/>
 * @copyright 2026 Lucas Troteseil
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0 (AFL-3.0)
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

class SaitoTopBarLegacyImport
{
    const LEGACY_PREFIX = 'PMTOPBAR_';
    const LEGACY_MODULE = 'pmtopbar';

    /** Surcharges des valeurs par défaut, prêtes pour SaitoTopBarSettings::installDefaults(). */
    public static function overrides()
    {
        $raw = [];
        foreach (array_keys(SaitoTopBarSettings::fields()) as $name) {
            $key = self::LEGACY_PREFIX . $name;
            if (!Configuration::getIdByName($key)) {
                continue;
            }
            if (!SaitoTopBarSettings::isLang($name)) {
                $raw[$name] = Configuration::get($key);
                continue;
            }
            foreach (SaitoTopBarSettings::langIds() as $id) {
                $raw[$name][$id] = Configuration::get($key, $id);
            }
        }

        return self::normalize($raw);
    }

    /**
     * Valide les anciennes valeurs avec les règles actuelles : une valeur refusée est ignorée
     * (la valeur par défaut, ou celle d'infobanner, s'applique alors).
     *
     * @param array<string, mixed> $raw nom => valeur, ou [id_lang => valeur] si multilingue
     *
     * @return array<string, mixed>
     */
    public static function normalize(array $raw)
    {
        $fields = SaitoTopBarSettings::fields();
        $out = [];
        foreach ($raw as $name => $value) {
            if (!isset($fields[$name]) || $value === false || $value === null) {
                continue;
            }
            $type = $fields[$name][0];
            if (!is_array($value)) {
                list($clean, $error) = SaitoTopBarValidator::check($type, $value);
                if ($error === null) {
                    $out[$name] = $clean;
                }
                continue;
            }
            foreach ($value as $id => $text) {
                if ($text === false || $text === null) {
                    continue;
                }
                list($clean, $error) = SaitoTopBarValidator::check($type, $text);
                if ($error === null) {
                    $out[$name][(int) $id] = $clean;
                }
            }
        }

        return $out;
    }

    /** Vrai si l'ancien module est encore actif (deux barres s'afficheraient). */
    public static function legacyModuleEnabled()
    {
        return Module::isInstalled(self::LEGACY_MODULE) && Module::isEnabled(self::LEGACY_MODULE);
    }
}
