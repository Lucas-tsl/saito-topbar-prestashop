# Journal des modifications

Format inspiré de [Keep a Changelog](https://keepachangelog.com/fr/1.1.0/), versions [SemVer](https://semver.org/lang/fr/).

## [2.1.5]

### Ajouté
- Lien « Offrir un café » en bas de l'écran de configuration, pour soutenir le développement. Saito Hub 1.0.7.

## [2.1.4]

### Ajouté
- Module disponible en anglais (`en` et `gb`), menu Saito compris. Rien ne change en français. Saito Hub 1.0.6. Les textes déjà enregistrés gardent leur langue.

## [2.1.3] - 2027-01-01

### Modifié
- Nouvelle identité Saito : logo, icône du module et icône du menu. Saito Hub 1.0.5.

## [2.1.2] - 2026-12-27

### Corrigé
- Tableau de bord Saito : sur PrestaShop 8, l'icône des boutons Réglages et Télécharger ne colle plus au texte. Saito Hub 1.0.4.

## [2.1.1] - 2026-12-27

### Modifié
- Icône et logo Saito en vert. Saito Hub 1.0.3.
- Installation possible dès PrestaShop 1.7.5 et PHP 7.1.

## [2.1.0] - 2026-12-11

### Ajouté
- Menu **Personnaliser > Saito** du back-office, commun aux modules Saito pour PrestaShop (comme le menu
  Saito des plugins WordPress) : tableau de bord des modules Saito, onglet **Saito Top Bar** vers la
  configuration, documentation. Embarqué dans `saitohub/` (Saito Hub 1.0.2). Le menu reste ouvert sur la
  configuration du module.
- Si Saito Top Bar porte le menu et qu'on le désinstalle ou le désactive, un autre module Saito installé
  le reprend.

### Modifié
- Le lien « Documentation » de la page de réglages mène à la page du module sur
  [lucas-troteseil.fr/saito/saito-topbar](https://lucas-troteseil.fr/saito/saito-topbar).

### Licence
- Le menu Saito embarqué (`saitohub/`, contrôleurs `AdminSaito*`) est sous licence MIT (`saitohub/LICENSE`), le reste du module reste sous AFL-3.0.

### Mise à jour
- Depuis 2.0.0 : script `upgrade/upgrade-2.1.0.php`, réglages inchangés.

## [2.0.0] - 2026-12-10

Le module rejoint la famille Saito : `pmtopbar` devient `saitotopbar` (Saito Top Bar).

### Modifié
- Nom technique `saitotopbar`, classes `SaitoTopBar…`, clés de configuration `SAITOTOPBAR_*`, classes CSS
  `.saito-topbar…`, variables CSS `--saitotb-…`. Pour PrestaShop, c'est un nouveau module.
- Valeurs par défaut neutres (texte de réassurance, fonds gris clair) à la place de la charte Physiomins.
- La police de gras n'est plus imposée (`montserrat-bold`) : la barre suit le thème, et la variable
  `--saitotb-font-bold` permet de la redéfinir.
- Le dépôt devient `saito-topbar-prestashop` ; le lien de documentation de la page de réglages suit.

### Ajouté
- Reprise des réglages `PMTOPBAR_*` de l'ancien module à l'installation. Ils priment sur ceux d'infobanner.
- Avertissement dans la page de réglages tant que `pmtopbar` est actif.
- Logo Saito dans le gestionnaire de modules.
- CI GitHub : syntaxe PHP 7.4, 8.1 et 8.3, tests, syntaxe JS, zip en artefact.
- 4 tests (55 au total).

## [1.0.2] - 2026-11-30

### Modifié
- Dans la page de réglages, la mention de l'auteur et le lien vers la documentation passent sous le
  formulaire, en petit texte gris. Les réglages restent seuls en haut de la page.

## [1.0.1] - 2026-11-30

### Modifié
- Le code est réorganisé en classes (`classes/`). Un schéma unique des réglages pilote l'installation,
  la désinstallation, l'enregistrement et le formulaire. La validation, le nettoyage HTML, l'import
  d'infobanner et la préparation des diapositives sont séparés et testables. `pmtopbar.php` passe de
  425 à 91 lignes.
- Le JavaScript passe de 85 à 68 lignes, sans changement de comportement.
- Le message d'erreur sur une couleur affiche le libellé du champ au lieu de la clé technique.
- Aucune clé de configuration n'est renommée, donc la mise à jour conserve les réglages. Le HTML rendu
  est identique à celui de la 1.0.0.

### Corrigé
- Un message promo qui ne contenait qu'une espace insécable (`<p>&nbsp;</p>` ou le caractère brut, ce qui
  arrive souvent après avoir vidé l'éditeur) affichait une diapositive vide.
- La page de réglages du back-office plantait avec « Cannot access protected property PmTopBar::$table ».

### Ajouté
- `tests/run.php` : 51 tests de la logique pure, exécutables sans PrestaShop (PHP 7.4 à 8.1).

## [1.0.0] - 2026-11-30

### Ajouté
- Barre unique défilante : une diapositive « avis » (étoiles au dixième, note, texte, texte court sur
  mobile, lien) et jusqu'à 4 messages promo en HTML.
- Chevrons, balayage tactile et défilement automatique réglable. Le défilement se met en pause au survol
  et au focus, s'arrête après une action du visiteur et respecte `prefers-reduced-motion`.
- Une couleur de fond par type de diapositive ; couleurs du texte et des étoiles réglables.
- Nettoyage du HTML collé (`aria-hidden`, classes, `data-*`, scripts).
- Reprise du message et de la couleur du module « infobanner » à l'installation.
- Lien vers l'auteur et la documentation dans la page de réglages.
