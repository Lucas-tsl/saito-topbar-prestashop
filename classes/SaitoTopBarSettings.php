<?php
/**
 * Réglages du module : schéma unique (type, valeur par défaut, multilingue) utilisé
 * par l'installation, la désinstallation, l'enregistrement et le formulaire.
 *
 * @author    Lucas Troteseil <https://lucas-troteseil.fr/>
 * @copyright 2026 Lucas Troteseil
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0 (AFL-3.0)
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

class SaitoTopBarSettings
{
    const PREFIX = 'SAITOTOPBAR_';
    const MAX_MESSAGES = 4;

    /**
     * nom => [type, défaut, multilingue]. Types : bool, rating, int, url, color, text, html.
     *
     * @return array<string, array{0: string, 1: mixed, 2?: bool}>
     */
    public static function fields()
    {
        $fields = [
            'ACTIVE' => ['bool', 1],
            'RATING' => ['rating', '4.8'],
            'RATING_TEXT' => ['text', 'Des milliers de clients satisfaits', true],
            'RATING_TEXT_SHORT' => ['text', 'Clients satisfaits', true],
            'RATING_LINK' => ['url', ''],
            'INTERVAL' => ['int', 5],
            'BG_RATING' => ['color', '#E5E7EB'],
            'BG_PROMO' => ['color', '#F3F4F6'],
            'COLOR_TEXT' => ['color', '#000000'],
            'COLOR_STARS' => ['color', '#000000'],
        ];
        for ($i = 1; $i <= self::MAX_MESSAGES; ++$i) {
            $fields['MSG_' . $i] = ['html', '', true];
        }

        return $fields;
    }

    public static function isLang($name)
    {
        $fields = self::fields();

        return !empty($fields[$name][2]);
    }

    /** @return int[] */
    public static function langIds()
    {
        return array_map('intval', array_column(Language::getLanguages(false), 'id_lang'));
    }

    /** Toutes les valeurs dans la langue donnée (chaînes). */
    public static function forLang($idLang)
    {
        $values = [];
        foreach (array_keys(self::fields()) as $name) {
            $values[$name] = (string) Configuration::get(self::PREFIX . $name, self::isLang($name) ? (int) $idLang : null);
        }

        return $values;
    }

    /** @param array<string, mixed> $values nom => valeur, ou [id_lang => valeur] si multilingue */
    public static function save(array $values)
    {
        $fields = self::fields();
        foreach ($values as $name => $value) {
            Configuration::updateValue(self::PREFIX . $name, $value, $fields[$name][0] === 'html');
        }
    }

    /**
     * Textes par défaut en anglais (les autres langues reçoivent le français).
     *
     * @return array<string, string>
     */
    public static function englishDefaults()
    {
        return [
            'RATING_TEXT' => 'Thousands of happy customers',
            'RATING_TEXT_SHORT' => 'Happy customers',
        ];
    }

    /**
     * Valeur par défaut d'un champ multilingue, pour chaque langue de la boutique.
     *
     * @param string $name
     * @param string $default
     *
     * @return array<int, string>
     */
    private static function langDefaults($name, $default)
    {
        $english = self::englishDefaults();
        $values = [];
        foreach (Language::getLanguages(false) as $lang) {
            $isEnglish = in_array(strtolower($lang['iso_code']), ['en', 'gb'], true);
            $values[(int) $lang['id_lang']] = $isEnglish && isset($english[$name]) ? $english[$name] : $default;
        }

        return $values;
    }

    /** Valeurs par défaut (multilingues remplies dans chaque langue), complétées par $overrides. */
    public static function installDefaults(array $overrides = [])
    {
        $values = [];
        foreach (self::fields() as $name => $def) {
            $values[$name] = empty($def[2]) ? $def[1] : self::langDefaults($name, $def[1]);
            if (isset($overrides[$name])) {
                $values[$name] = is_array($values[$name])
                    ? array_replace($values[$name], array_intersect_key($overrides[$name], $values[$name]))
                    : $overrides[$name];
            }
        }
        self::save($values);

        return true;
    }

    public static function deleteAll()
    {
        foreach (array_keys(self::fields()) as $name) {
            Configuration::deleteByName(self::PREFIX . $name);
        }

        return true;
    }

    /** Valeurs pour HelperForm : clés complètes, [id_lang => valeur] pour les champs multilingues. */
    public static function formValues()
    {
        $values = [];
        foreach (array_keys(self::fields()) as $name) {
            $key = self::PREFIX . $name;
            if (!self::isLang($name)) {
                $values[$key] = Tools::getValue($key, Configuration::get($key));
                continue;
            }
            foreach (self::langIds() as $id) {
                $values[$key][$id] = Tools::getValue($key . '_' . $id, Configuration::get($key, $id));
            }
        }
        $values[self::PREFIX . 'RATING'] = str_replace('.', ',', (string) $values[self::PREFIX . 'RATING']);

        return $values;
    }
}
