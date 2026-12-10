<?php
/**
 * Prépare les variables du gabarit à partir des réglages d'une langue (fonction pure).
 *
 * @author    Lucas Troteseil <https://lucas-troteseil.fr/>
 * @copyright 2026 Lucas Troteseil
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0 (AFL-3.0)
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

class SaitoTopBarSlidesPresenter
{
    /**
     * @param array<string, string> $s réglages (SaitoTopBarSettings::forLang)
     *
     * @return array|null variables « saitotb » du gabarit, null s'il n'y a rien à afficher
     */
    public static function present(array $s)
    {
        $rating = max(0, min(5, (float) $s['RATING']));
        $slides = [];
        if ($rating > 0 || $s['RATING_TEXT'] !== '') {
            $slides[] = [
                'type' => 'rating',
                'bg' => $s['BG_RATING'],
                'text' => $s['RATING_TEXT'],
                'text_short' => $s['RATING_TEXT_SHORT'],
            ];
        }
        for ($i = 1; $i <= SaitoTopBarSettings::MAX_MESSAGES; ++$i) {
            if (SaitoTopBarHtmlCleaner::hasText($s['MSG_' . $i])) {
                $slides[] = ['type' => 'promo', 'bg' => $s['BG_PROMO'], 'html' => $s['MSG_' . $i]];
            }
        }
        if (!$slides) {
            return null;
        }

        return [
            'slides' => $slides,
            'rating' => $rating,
            'rating_display' => str_replace('.', ',', sprintf('%.1f', $rating)),
            'rating_percent' => round($rating / 5 * 100, 1),
            'link' => $s['RATING_LINK'],
            'interval' => (int) $s['INTERVAL'],
            'color_text' => $s['COLOR_TEXT'],
            'color_stars' => $s['COLOR_STARS'],
        ];
    }
}
