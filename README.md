![Saito Top Bar](.github/banner.png)

# Saito Top Bar pour PrestaShop

Module PrestaShop de la famille Saito. Il remplace la top bar du thème par une seule barre défilante,
où la note des avis clients (étoiles, note et phrase de réassurance) alterne avec vos messages
promotionnels. On passe d'une diapositive à l'autre avec les chevrons, d'un balayage au doigt, ou on
laisse le défilement automatique.

Compatible PrestaShop 1.7.5 à 8.x, PHP 7.1 à 8.3. Aucune dépendance JavaScript.

📖 **Documentation et captures : [lucas-troteseil.fr/saito/saito-topbar](https://lucas-troteseil.fr/saito/saito-topbar)**

## En production : Physiomins

Le module a été conçu pour la boutique [Physiomins](https://www.physiomins.com), où il a remplacé le
bandeau « infobanner » et la top bar du thème. Les captures ci-dessous viennent de cette boutique, avec
sa charte (fonds beige, police Montserrat).

| Ordinateur, avis | Ordinateur, message promo |
|---|---|
| ![Barre sur ordinateur, note des avis](docs/screenshots/desktop-avis.png) | ![Barre sur ordinateur, message promo](docs/screenshots/desktop-promo.png) |

| Mobile, avis (texte court) | Mobile, message promo |
|---|---|
| <img src="docs/screenshots/mobile-avis.png" alt="Barre sur mobile, note des avis" width="390"> | <img src="docs/screenshots/mobile-promo.png" alt="Barre sur mobile, message promo" width="390"> |

Jusqu'à la version 1.0.2, le module s'appelait `pmtopbar`. Il a pris le nom `saitotopbar` en 2.0.0
(voir [Passer de pmtopbar à saitotopbar](#passer-de-pmtopbar-à-saitotopbar)).

## Fonctionnalités

- Diapositive « avis » : 5 étoiles remplies au dixième près (une note de 4,8 remplit 96 %), la note
  « 4,8/5 », une phrase de réassurance et un lien facultatif vers la page des avis. Sur mobile, un texte
  plus court permet de tenir sur une ligne.
- Jusqu'à 4 messages promo en HTML (gras, liens), saisis dans l'éditeur du back-office.
- Une couleur de fond pour les avis et une autre pour les promos, pour que le visiteur distingue les deux.
- Chevrons précédent et suivant, balayage au doigt sur mobile.
- Défilement automatique réglable (0 le désactive). Il se met en pause au survol et au focus clavier,
  s'arrête pour de bon dès que le visiteur navigue lui-même, et ne démarre pas si le système demande
  de réduire les animations.
- La barre tient sur une ligne et ne reste pas fixée en haut de l'écran : elle ne masque ni la navigation
  ni le bouton d'ajout au panier.
- Les diapositives sont superposées, donc la hauteur ne change pas d'un message à l'autre et la page ne
  se décale pas.
- À l'enregistrement, le module retire du HTML collé les `aria-hidden`, les classes, les `data-*` et les
  scripts. Un texte copié depuis une page web ou une interface de chat peut sinon rester invisible aux
  lecteurs d'écran.
- À l'installation, le message et la couleur du module « infobanner » deviennent le message n° 1, et les
  réglages de l'ancien module `pmtopbar` sont repris s'ils existent.

## Compatibilité

| | |
|---|---|
| PrestaShop | 1.7.5 à 8.x (testé sur 1.7.5.2, 1.7.7.5 et 8.2.9) |
| PHP | 7.1 à 8.3 (syntaxe et tests vérifiés par la CI sur 7.1, 7.4, 8.1 et 8.3) |
| Thème | tout thème qui appelle le hook `displayBanner` (Classic et dérivés) |
| Dépendances | aucune : JavaScript natif, sans jQuery ni bibliothèque de carrousel |

## Installation

1. Télécharger `saitotopbar-x.y.z.zip` depuis la page
   [Releases](https://github.com/Lucas-tsl/saito-topbar-prestashop/releases) (ou l'artefact de la CI).
2. Dans le back-office : Modules › Gestionnaire de modules › Installer un module, puis déposer le zip.
3. Si le module Bannière d'information (infobanner) est actif, le désactiver, sinon deux bandeaux s'affichent.
4. Paramètres avancés › Performances › Vider le cache.

Par FTP, on peut aussi copier le dossier `saitotopbar/` dans `modules/`, puis installer le module depuis
le gestionnaire de modules.

## Passer de pmtopbar à saitotopbar

Pour PrestaShop, `saitotopbar` est un nouveau module : il ne remplace pas `pmtopbar` comme une mise à jour.

1. Installer `saitotopbar` **sans désinstaller `pmtopbar` avant** : à l'installation, chaque réglage
   `PMTOPBAR_*` encore présent est recopié sur la clé `SAITOTOPBAR_*` correspondante (textes par langue,
   messages, couleurs, délai). Ces réglages priment sur ceux d'infobanner.
2. Désinstaller `pmtopbar`. Tant qu'il est actif, la page de réglages de `saitotopbar` affiche un
   avertissement, car deux barres s'afficheraient.
3. Si le thème utilisait une police de gras à part (Montserrat chez Physiomins), la redéfinir dans le
   CSS du thème, la barre ne l'impose plus :

   ```css
   .saito-topbar { --saitotb-font-bold: montserrat-bold, sans-serif; }
   ```

4. Les sélecteurs CSS passent de `.pm-topbar…` à `.saito-topbar…`. Une surcharge de thème qui ciblait les
   anciennes classes doit être renommée.

## Menu Saito du back-office

Le module ajoute le menu **Personnaliser > Saito**, commun aux modules Saito pour PrestaShop
(Saito Navi, Saito AI Disclosure, Saito Cache, Saito Top Bar) :

- **Tableau de bord** : les modules Saito, installés ou non, avec leur version et un lien vers leurs réglages ;
- **Saito Top Bar** : ouvre la configuration du module ;
- **Documentation** : chaque module, sa description et un lien vers sa page sur lucas-troteseil.fr/saito.

Le menu est embarqué dans chaque module (dossier `saitohub/`, copie du dépôt
[saito-hub](https://github.com/Lucas-tsl/saito-hub)). Il reste en place tant qu'un module Saito
est installé : si le module qui le porte est désinstallé ou désactivé, un autre module Saito le reprend.

## Réglages

Personnaliser › Saito › Saito Top Bar (ou Modules › Saito Top Bar › Configurer)

| Réglage | Par défaut | Remarque |
|---|---|---|
| Afficher la barre | Oui | |
| Note moyenne | 4,8 | de 0 à 5, avec une virgule ou un point ; 0 masque les étoiles |
| Texte de réassurance | « Des milliers de clients satisfaits » | par langue |
| Texte court (mobile) | « Clients satisfaits » | affiché sous 768 px ; laissé vide, le texte complet s'affiche |
| Lien des avis | aucun | `https://…` ou `/chemin` ; recommandé (voir la partie SEO) |
| Messages promo 1 à 4 | message d'infobanner | un message vide n'est pas affiché |
| Défilement automatique | 5 s | de 0 à 30 ; à 0, seuls les chevrons font défiler |
| Fond des avis, fond des promos | `#E5E7EB`, `#F3F4F6` | |
| Texte et chevrons, étoiles | `#000000`, `#000000` | gardez un contraste d'au moins 3:1 pour les étoiles |

La police vient du thème. Variable CSS facultative : `--saitotb-font-bold`, pour un thème dont le gras
est une police à part.

## Accessibilité

- La barre est déclarée comme carrousel (`role="region"`, `aria-roledescription`) et chaque diapositive
  est numérotée (« 1 / 3 »).
- Les chevrons sont de vrais boutons, avec une étiquette, utilisables au clavier et avec un focus visible.
- Les diapositives cachées sont retirées de la lecture (`aria-hidden` et `visibility: hidden`).
- Les étoiles sont décoratives et masquées. Le lecteur d'écran lit « Note moyenne : 4,8 sur 5 ».
- Le défilement se met en pause au survol et au focus, s'arrête après une action du visiteur et respecte
  `prefers-reduced-motion` (critère WCAG 2.2.2).

## SEO et moteurs génératifs (GEO)

- Tout le texte, y compris celui des diapositives cachées, est rendu côté serveur. Les robots d'indexation
  et les moteurs génératifs le lisent, même sans JavaScript.
- La barre ne contient aucun titre (`h1` à `h6`), pour ne pas perturber la hiérarchie des titres de la page.
- La hauteur est fixée par la diapositive la plus haute, donc la barre ne provoque pas de décalage de mise
  en page (CLS). Le CSS pèse environ 4 Ko et le JS environ 3 Ko ; l'option CCC de PrestaShop les regroupe
  avec ceux du thème.
- Le module n'ajoute pas de données structurées `AggregateRating`, et c'est voulu. Google n'accepte pas les
  avis qu'une entreprise publie sur elle-même (avis sur `Organization` ou `LocalBusiness`), et une note
  saisie à la main peut ne pas correspondre aux avis publiés. Ce balisage exposerait la boutique à une
  action manuelle. Les étoiles des fiches produits restent l'affaire du module d'avis.
- Renseignez le lien des avis : le visiteur, comme un moteur génératif, peut alors vérifier d'où vient
  la note « 4,8/5 ».

## Développement

```bash
php tests/run.php        # logique pure, sans PrestaShop
python3 bin/build.py     # → dist/saitotopbar-<version>.zip (dossier saitotopbar/ prêt à installer)
```

La CI (`.github/workflows/ci.yml`) vérifie la syntaxe PHP sur 7.1, 7.4, 8.1 et 8.3, lance les tests, vérifie
le JavaScript, puis publie le zip en artefact.

Pour publier une version :

1. Mettre à jour `$this->version` dans `saitotopbar.php`, ainsi que `CHANGELOG.md`.
2. Construire le zip, commiter, puis taguer : `git tag -a vX.Y.Z -m "saitotopbar X.Y.Z"`.
3. `git push origin main --tags`
4. `gh release create vX.Y.Z dist/saitotopbar-X.Y.Z.zip --title "Saito Top Bar X.Y.Z" --notes-file <notes>`

La page de réglages du module renvoie à la documentation du module sur lucas-troteseil.fr (constante
`SaitoTopBar::DOC_URL` dans `saitotopbar.php`). Si la page change d'adresse, il faut la mettre à jour.

## Structure

```
saitotopbar.php                              point d'entrée : installation, hooks displayHeader / displayBanner
classes/SaitoTopBarSettings.php              schéma unique des réglages (type, défaut, multilingue) + lecture / écriture
classes/SaitoTopBarValidator.php             validation et normalisation d'une saisie selon son type (pur)
classes/SaitoTopBarHtmlCleaner.php           nettoyage du HTML collé, détection d'un message vide (pur)
classes/SaitoTopBarInfobannerImport.php      reprise du message et de la couleur du module infobanner
classes/SaitoTopBarLegacyImport.php          reprise des réglages de l'ancien module pmtopbar
classes/SaitoTopBarSlidesPresenter.php       réglages → variables du gabarit (pur)
classes/SaitoTopBarSettingsForm.php          page de réglages du back-office (HelperForm)
views/templates/hook/topbar.tpl              gabarit de la barre
views/css/saitotopbar.css                    styles (une ligne, mobile, réduction des animations)
views/js/saitotopbar.js                      chevrons, balayage, défilement automatique
controllers/admin/                           onglets du menu Saito (communs + Saito Top Bar)
saitohub/                                    menu Saito, copie de saito-hub (ne pas modifier ici)
upgrade/                                     scripts de mise à jour
tests/run.php                                tests de la logique pure, sans PrestaShop
bin/build.py                                 construction du zip de release
docs/screenshots/                            captures de la documentation (boutique Physiomins)
```

Pour ajouter un réglage, il suffit d'une ligne dans `SaitoTopBarSettings::fields()` : l'installation, la
désinstallation, l'enregistrement, les valeurs du formulaire et la reprise de pmtopbar en découlent. Il
reste à écrire son libellé dans `SaitoTopBarSettingsForm::inputs()`, puis à l'utiliser dans
`SaitoTopBarSlidesPresenter` et le gabarit.

## Tests

`php tests/run.php` lance 55 tests : validation, nettoyage HTML, import infobanner, reprise de pmtopbar,
diapositives, sans PrestaShop.

La version 1.0.x a aussi été testée dans une boutique PrestaShop 8.2.7 sous PHP 8.1 : installation,
désinstallation, reprise d'infobanner et rendu. Dans le navigateur, Playwright a vérifié à 390, 768 et
1366 px les chevrons, le clavier, le balayage, le défilement automatique, la pause au survol et le fait
que la barre ne reste pas fixée en haut.

## Auteur et licence

Lucas Troteseil, [lucas-troteseil.fr](https://lucas-troteseil.fr/)

Distribué sous licence [Academic Free License 3.0 (AFL-3.0)](https://opensource.org/licenses/AFL-3.0),
la licence habituelle des modules PrestaShop. Voir [LICENSE](LICENSE).
