# Changelog

Toutes les modifications notables de ce projet sont documentées dans ce fichier.

Le format s'inspire de [Keep a Changelog](https://keepachangelog.com/fr/1.1.0/)
et le projet adhère au [versionnage sémantique](https://semver.org/lang/fr/).

Les versions antérieures à 0.17.9 ne sont pas documentées ici ; se référer
à l'historique Git (`git log`, `git tag`).

## [Unreleased]

## [v3.1.3] — 2026-12-26

Clôture d'un contrôle tout ou rien, connexion à la base partagée et
filtres des journaux conservés.

### Fixed

- **Clôture d'un contrôle interrompue.** Une erreur en cours de clôture
  pouvait laisser un contrôle clôturé avec des équipements non mis à jour,
  sans possibilité de le clôturer de nouveau. La clôture est désormais tout
  ou rien : en cas d'erreur, le contrôle reste ouvert, rien n'est modifié et
  un message invite à réessayer.
- **Correction d'une acquisition** : l'acquisition et ses équipements sont
  réellement enregistrés dans la même transaction.
- **Filtres des journaux** conservés au retour vers la liste, comme pour
  les autres listes (oubli de la v3.1.0).

### Changed

- Une seule connexion MySQL par page, au lieu de 5 à 9
  (`ConnexionBase`). Coupée par le serveur pendant une opération longue
  (sauvegarde, restauration), elle est rouverte.
- Méthodes de transaction écrites une seule fois (`AbstractManager`).

## [v3.1.2] — 2026-12-25

Correctifs : ajout à un contrôle, filtre « Dernier contrôle », QR code
sauvegardé et journaux.

### Fixed

- **Matériel prêté remis « Disponible » par un contrôle.** Scanné avec
  l'appareil photo du téléphone pendant un contrôle ouvert, un matériel
  prêté était ajouté au contrôle ; il est désormais refusé, comme par le
  scanner intégré et la fiche contrôle. Un équipement prêté après son
  ajout au contrôle et contrôlé « OK » reste « Prêté » à la clôture, avec
  un message.
- **Filtre « Dernier contrôle » inversé.** « Plus d'un an » affichait les
  équipements contrôlés récemment, « Moins d'un an » les autres (liste,
  exports et fiche contrôle). « Plus d'un an » comprend les équipements
  jamais contrôlés.
- **QR code « Sauvegarder » illisible par les scanners.** Il contenait des
  données JSON au lieu de l'adresse de l'équipement. Les étiquettes et le
  téléchargement n'étaient pas concernés.
- **Équipement en double dans un contrôle** après un double envoi du
  bouton « Contrôler » : la fiche déjà créée s'ouvre.
- **Erreur 500 si la date du contrôle est vide ou invalide** : le
  formulaire est réaffiché avec la saisie et un message.
- **Remarques absentes des journaux.** Une ancienne remarque restée en
  clair s'affiche dans le journal et son PDF, comme sur la fiche contrôle.
- **Recherche** dans les lignes d'un contrôle et dans la liste des
  équipements : sans tenir compte des majuscules ni des accents.

### Changed

- Filtres, tri et recherche des équipements écrits une seule fois
  (`FiltreEquipements`) pour la liste et la fiche contrôle ; catégories et
  emplacements chargés en une requête chacun, au lieu d'une par équipement.
- Règle d'ajout à un contrôle unique (`AjoutControle`) pour les trois
  entrées : fiche contrôle, scanner intégré, QR code.

## [v3.1.1] — 2026-11-16

Correctif : filtres de la liste des équipements conservés.

### Fixed

- **Filtres de la liste des équipements perdus au retour.** Après un
  filtrage par le bouton « Appliquer », la consultation d'un équipement
  puis « Retour à la liste » affichait tous les équipements : le bouton
  envoie `action=filter`, que la mémorisation des filtres prenait pour un
  export. Seuls les exports sont désormais ignorés.

## [v3.1.0] — 2026-11-15

Lot sur la fiche contrôle et filtres des listes conservés.

### Added

- **Lot sur la fiche contrôle.** La fiche contrôle d'un équipement en lot
  indique le nombre d'éléments restants et le nombre initial.
- **Filtres des listes conservés.** Après la consultation, la
  modification ou le contrôle d'une fiche, le retour à la liste
  (« Retour à la liste », « Annuler », enregistrement) retrouve sa
  recherche, ses filtres, son tri et sa page ; de même pour la fiche d'un
  contrôle. La liste ouverte depuis le menu, « Retirer ce filtre » ou
  « Réinitialiser » repart de la liste complète (`FiltresListe`, filtres
  gardés dans la session).

## [v3.0.2] — 2026-11-15

Correctif : passkey de nouveau proposée après la mise à jour.

### Fixed

- **Passkey absente après la mise à jour en v3.0.0.** Le navigateur
  pouvait garder en cache l'ancien `passkey.js`, sans la fonction
  ajoutée par la traduction : le script de la page s'arrêtait sur une
  erreur et le bouton « Se connecter avec une passkey » (ainsi que l'ajout
  d'une passkey dans « Sécurité du compte ») n'apparaissait plus. Les
  scripts et feuilles de style de `/assets/` sont désormais chargés avec
  le numéro de version (`?v=…`), rechargés à chaque mise à jour, et un
  ancien `passkey.js` en cache ne bloque plus la page (messages alors en
  français). Contournement immédiat : recharger la page sans le cache
  (Cmd+Maj+R / Ctrl+F5).

## [v3.0.1] — 2026-11-15

Suites de l'audit du 2026-11-10 (`docs/audit-2026-11-10.md`), consacré
à la sauvegarde, à la restauration et au nettoyage. L'audit n'a relevé
aucune vulnérabilité : ce sont des durcissements et des notes
d'exploitation.

### Changed

- **Rétention des sauvegardes selon le nom (R2).** Les archives sont
  classées par l'horodatage de leur nom (puis le suffixe `-2`, `-3`…), et
  non plus par leur date de fichier : un dépôt FTP ou un `touch` ne change
  plus l'archive supprimée par la rétention ni la date affichée. Une
  archive au nom libre, déposée par FTP, garde sa date de fichier.
- **Sauvegarde planifiée sous un seul verrou (R1, R5).**
  `bin/sauvegarder.php` crée l'archive, applique la rétention et supprime
  les archives téléversées jamais restaurées depuis plus de 24 h, sans
  relâcher le verrou de l'instance (la purge ne dépendait que de la visite
  de la page Sauvegarde).
- **Contrôle d'accès de toutes les routes POST (R4).** La liste des routes
  qui doivent refuser un GET (405) est construite depuis `routes.php` :
  44 routes vérifiées au lieu de 20 (sauvegarde, prêts, double
  authentification…).
- **Documentation (R3, R6, R7)** : base de données dédiée à EPIClub (une
  restauration vide toute la base), docroot `public/` indispensable sous
  Nginx (les `.htaccess` y sont ignorés), surveillance de `var/backups/`
  (archives manuelles et dépôts FTP sans rétention).

## [v3.0.0] — 2026-11-15

EPIClub parle désormais anglais, espagnol et italien.

### Added

- **Interface en anglais, espagnol et italien.** Toute l'application est
  traduite : connexion et sécurité du compte, équipements, contrôles et
  scanner, acquisitions et import Excel / CSV, prêts, tableau de bord et
  administration, avec leurs messages et les textes affichés par les
  scripts des pages.
- **Langue réglée pour le club.** Un administrateur la choisit dans
  **Administration → Tableau de bord → Personnaliser le tableau de bord**
  (« 🌐 Langue de l'interface ») ; elle vaut pour tous les utilisateurs, la
  page de connexion, les e-mails, les PDF et les exports. Le mode
  **Automatique** (par défaut) suit la langue du navigateur de chacun,
  puis le français. Migration : `022_langue_club.sql` (appliquée
  automatiquement par la mise à jour intégrée).
- **Documents traduits** : e-mails (mot de passe oublié, compte créé,
  demande de modification, test SMTP), PDF (fiche et liste des
  équipements, étiquettes, fiche de prêt, journal de contrôle), exports
  CSV et Excel, en-tête de l'export du journal d'activité.
- **Installeur traduit** : l'assistant suit la langue du navigateur et
  propose un sélecteur ; la langue choisie devient celle du club.
- **Guide utilisateur en anglais, espagnol et italien**
  (`docs/guide_utilisateur.<langue>.md`), affiché selon la langue, le
  français servant à défaut.

Restent en français : la ligne de commande (`bin/`), les entrées du
journal d'activité (texte enregistré) et les catégories proposées à
l'installation (données). Le libellé automatique d'un nouveau contrôle
(« Contrôle du … ») est rédigé dans la langue de l'interface au moment de
sa création.

### Changed

- **Codes de secours hachés comme les mots de passe.** Ils passent eux
  aussi par `MotDePasse` (bcrypt coût 12, fixé explicitement). Aucun effet
  visible : avec PHP 8.4 et plus, le hachage par défaut utilisait déjà ce
  coût, et les codes déjà émis restent valides.

### Fixed

- La fenêtre « Nouvelle catégorie » du formulaire d'équipement et les
  alertes de la page système affichaient des boutons en anglais
  (« Close », « Save changes »).
- Modification groupée d'un seul équipement : « Appliquer à l'équipement »
  au lieu de « Appliquer aux 1 équipement ».
- Installeur, étape « Base de données » : les messages d'erreur sont
  échappés à l'affichage (ils l'étaient à la construction, de façon
  inégale).

## [v2.12.0] — 2026-11-09

Point R1 de l'audit du 2026-11-08 : les mises à jour sont signées.

### Security

- **Signature des releases (R1).** Jusqu'ici, l'archive de mise à jour
  n'était contrôlée que par sa somme SHA-256, publiée au même endroit
  qu'elle : un compte GitHub compromis pouvait publier une archive piégée
  avec la somme correspondante. Chaque archive est désormais signée hors
  ligne avec minisign (Ed25519), par une clé privée qui ne quitte pas la
  machine du mainteneur ; la clé publique est livrée dans l'application.
  L'updater (page *Mise à jour* et `bin/mettre-a-jour.php`) refuse toute
  archive sans signature valide, signée par une autre clé, ou signée pour
  une autre version (pas de retour vers une version plus ancienne). La
  vérification se fait en PHP via l'extension sodium, sans outil
  supplémentaire sur le serveur.
- **Version « en préparation » tant qu'elle n'est pas signée.** Entre la
  publication d'une release et l'ajout de sa signature, les instances
  l'affichent comme en préparation et ne téléchargent rien.

### Added

- **`bin/signer-release.sh <tag>`** (machine du mainteneur) : télécharge
  l'archive construite par la CI, contrôle sa somme et son `version.txt`,
  la signe avec minisign, vérifie la signature avec le code de l'updater
  et attache `epiclub-<tag>.zip.minisig` à la release.

## [v2.11.0] — 2026-11-09

Point R4 de l'audit du 2026-11-08 : une panne du limiteur de tentatives
ne passe plus inaperçue.

### Added

- **Alerte « limiteur de tentatives indisponible » pour le super-admin
  (R4).** Si la table du limiteur devient inaccessible (base en panne,
  migration non appliquée), la connexion reste possible mais sans
  protection contre la force brute. Désormais, la panne est consignée
  (`var/alertes/limiteur.json`) et un bandeau rouge s'affiche sur toutes
  les pages du super-admin : date de début, nombre d'occurrences, pages
  concernées et message d'erreur. Il reste affiché jusqu'à ce que le
  super-admin clique sur « Problème résolu, masquer l'alerte », et
  réapparaît à la panne suivante.
- **Journal d'activité : type « Sécurité ».** Le début d'une panne du
  limiteur et l'acquittement de l'alerte y sont inscrits.

## [v2.10.0] — 2026-11-09

Point R2 de l'audit du 2026-11-08 : déploiement derrière un reverse proxy.

### Added

- **Option `TRUSTED_PROXIES` dans `.env.local.php` (R2).** Elle déclare
  le ou les reverse proxys placés devant EPIClub (IP ou plages CIDR). Pour
  les requêtes qui en viennent, l'application lit l'adresse du visiteur et
  le protocole dans `X-Forwarded-For` / `X-Forwarded-Proto` : le cookie de
  session redevient `Secure`, HSTS est envoyé, et la limitation des
  tentatives de connexion compte chaque visiteur séparément au lieu de
  tous les regrouper sous l'adresse du proxy. Sans la clé, rien ne change
  et ces en-têtes restent ignorés. Voir le README, « Derrière un reverse
  proxy ».

### Changed

- Le journal d'une déconnexion avec jeton CSRF invalide note l'adresse du
  visiteur (et non celle du proxy).

## [v2.9.2] — 2026-11-09

Durcissements issus de l'audit du 2026-11-08 (`docs/audit-2026-11-08.md`,
points R3, R5, R6 et R7). Aucune faille corrigée : l'audit n'en a relevé
aucune.

### Security

- **Bootstrap chargé avec contrôle d'intégrité (R3).** Le script servi par
  `cdn.jsdelivr.net` porte désormais un attribut `integrity` (SHA-384) :
  un fichier modifié sur le CDN est refusé par le navigateur.
- **Mots de passe hachés en bcrypt coût 12 (R5)**, au lieu du coût 10 par
  défaut, via une classe unique `MotDePasse`. Les mots de passe existants
  restent valables et sont rehachés automatiquement à la prochaine
  connexion réussie. Les codes de secours de la double authentification,
  aléatoires et longs, gardent le coût par défaut.

### Changed

- **Durée de conservation des sessions côté serveur fixée (R7)** à
  30 minutes (`gc_maxlifetime`), indépendamment du `php.ini` de l'hébergeur ;
  l'expiration après 15 minutes d'inactivité est inchangée.
- **README : MySQL 8.0+ ou MariaDB 10.6+ recommandés (R6)**, MySQL 5.7
  n'étant plus maintenu.

## [v2.9.1] — 2026-11-08

Points restés ouverts dans le fichier de reprise.

### Changed

- **Twig : mode `debug` réservé au développement.** Il était forcé partout,
  prod comprise ; il suit désormais `APP_ENV` (actif seulement avec
  `APP_ENV=dev`, comme l'extension `dump()`). `config/twig.php` peut
  toujours le surcharger. Aucun changement visible pour les utilisateurs.

### Fixed

- **Tests d'intégration indépendants des données de la base de dev.**
  Les 3 échecs connus ne venaient pas du code : un code de catégorie
  « TCI » écrit en dur (déjà pris par une vraie catégorie) et des tests de
  contrôle qui comptaient sur `limit=1000`, ramené à 10 par la pagination
  depuis la v2.2. Les tests tirent maintenant un code de catégorie libre et
  filtrent la liste sur une catégorie de test dédiée. 175 tests au vert.

## [v2.9.0] — 2026-11-07

Journal d'activité : étapes des acquisitions, modifications de lots et
suppressions d'équipements.

### Added

- **Journal d'activité : acquisitions et équipements.** Deux nouveaux types,
  filtrables sur la page *Journal d'activité* et repris dans l'export :
  - **Acquisition** : création, modification, ligne ajoutée / modifiée /
    supprimée, facture téléversée, validation (avec les références des
    équipements générés), correction de la référence ou de la date,
    suppression d'un brouillon, import (une entrée par acquisition
    importée, créée déjà validée) ;
  - **Équipement** : dissociation d'un lot (répartition et nouvelles
    références), regroupement en lot (équipements archivés, taille du
    lot), changement du nombre d'éléments d'un lot sur la fiche (nombre
    actuel ou initial, transformation en lot ou retour à l'unité),
    suppression d'un équipement (avec son motif : hors service au dernier
    contrôle, ou égaré).
  Aucune migration : la colonne `type` accepte déjà ces valeurs. + 18 tests.

## [v2.8.0] — 2026-11-07

CSP stricte pour les scripts : dernier point de l'audit de sécurité du
2026-11-07.

### Security

- **CSP stricte pour les scripts** (dernier point de l'audit du
  2026-11-07) : `script-src 'self' 'nonce-…' https://cdn.jsdelivr.net`,
  sans `'unsafe-inline'` ni `'unsafe-eval'`. Un script injecté par une
  faille XSS ne connaît pas le nonce (renouvelé à chaque requête) et n'est
  pas exécuté. Les 31 scripts inline des gabarits portent le nonce ; les
  43 attributs `onclick` / `onsubmit` / `onchange` / `onerror` sont
  remplacés par `data-confirm`, `data-auto-submit`, `data-print`,
  `data-alert` et `data-fallback-src`, gérés par le nouveau
  `public/assets/js/app.js`. Les messages de confirmation sont désormais
  échappés comme du HTML : un nom contenant une apostrophe (fournisseur,
  catégorie, équipement…) ne casse plus la boîte de confirmation.
  + 122 tests (dont une garde sur tous les gabarits) ; parcours de 49
  pages en navigateur headless avec la CSP appliquée : aucune violation.

### Upgrade notes

- Après la mise à jour, vérifiez rapidement les boutons de suppression
  (boîte de confirmation), la pagination, le scan QR et la signature d'un
  prêt. Un script oublié serait bloqué par le navigateur sans message
  visible : la console du navigateur (F12) afficherait alors une erreur
  « Content Security Policy ».
- Personnalisation locale des gabarits : un `onclick=` ajouté à la main ne
  fonctionnera plus (voir « JavaScript et CSP » dans le README).

## [v2.7.3] — 2026-11-07

Jetons de réinitialisation du mot de passe stockés sous forme d'empreinte ;
code mort retiré.

### Security

- **Jetons de réinitialisation du mot de passe** : la base ne conserve plus
  que leur empreinte SHA-256. Le jeton lui-même n'existe que dans le lien
  envoyé par email. Une fuite de la base, ou d'une sauvegarde, ne permet donc
  plus de réinitialiser le mot de passe d'un compte. + 4 tests.

### Removed

- `AcquisitionController::serveFile()` : code mort, relié à aucune route
  (les factures sont servies par `UploadController`, route `/uploads/…`).

### Upgrade notes

- Les liens « mot de passe oublié » envoyés avant la mise à jour (valables
  24 h) ne fonctionnent plus : il suffit d'en redemander un.

## [v2.7.2] — 2026-11-07

Photos d'équipement refusées par Apache après une restauration en ligne de
commande ; photos de développement retirées de l'archive de release.

### Fixed

- **Photos en erreur 403 après une restauration en ligne de commande.**
  Lancée depuis SSH ou la console d'hébergement (umask 077 courant),
  `bin/restaurer.php` recréait photos et factures en `0600` et les dossiers
  en `0700` : Apache, qui ne tourne pas sous le propriétaire des fichiers,
  refusait de les servir (« file permissions deny server access »). La
  restauration et la mise à jour posent désormais des droits indépendants
  de l'umask (fichiers ≥ 0644, dossiers ≥ 0755). + 4 tests.

### Removed

- **Photos de développement** retirées du dépôt (`public/images/Harnais-….webp`,
  4 photos de `public/images/equipements/`) : suivies avant la règle
  `.gitignore`, elles partaient dans l'archive de release et arrivaient sur
  chaque nouvelle installation. La mise à jour ne supprime rien dans
  `public/images/` : sur une instance existante, elles restent en place
  (inoffensives ; supprimables à la main si aucun équipement ne les utilise).

### Upgrade notes

- Une instance déjà touchée se répare une fois, depuis la racine du projet :
  `find public/images -type d -exec chmod 755 {} +` puis
  `find public/images -type f -exec chmod 644 {} +`.

## [v2.7.1] — 2026-11-07

Correctifs de l'audit de sécurité du 2026-11-07.

### Security

- **Restauration d'une sauvegarde : archives signées.** Jusqu'ici, rien ne
  prouvait qu'une archive avait été produite par EPIClub : les sommes de
  contrôle étaient déclarées par le manifeste lui-même et l'empreinte de
  `SECRET_KEY` y figurait en clair. Une archive fabriquée ou modifiée
  pouvait donc faire exécuter n'importe quel SQL à la restauration
  (création de comptes ; écriture de fichiers sur le serveur si
  l'utilisateur MySQL a le droit `FILE`). Désormais :
  - chaque archive contient `manifest.sig`, un HMAC-SHA256 du manifeste
    calculé avec une clé dérivée de `SECRET_KEY` (le manifeste couvrant les
    sommes de la base et des fichiers, toute l'archive est authentifiée) ;
  - une signature fausse est toujours refusée, avant toute modification ;
  - l'import SQL n'accepte plus que les instructions produites par l'export
    (réglages de session, `DROP TABLE` / `CREATE TABLE` / `INSERT INTO`),
    en défense en profondeur.
  + 17 tests.
- **Dépendances** : Symfony http-foundation et routing 7.4.23, mailer et
  mime 7.4.22 (6 alertes de sécurité, dont une injection d'en-têtes d'email
  dans symfony/mime, CVE-2026-45070).
- **Journal d'activité** : un échec de connexion n'inscrit plus le texte
  saisi comme identifiant (un mot de passe tapé dans ce champ restait
  lisible par les administrateurs). L'entrée est rattachée au compte visé
  s'il existe, sinon notée « identifiant inconnu ».
- **Double authentification** : si le limiteur de tentatives est
  indisponible (base en panne), le code de second facteur et la
  confirmation du mot de passe sont refusés au lieu d'être acceptés sans
  limite. La connexion par mot de passe garde son comportement.
- **En-têtes HTTP** : CSP complétée sur les pages HTML (`object-src 'none'`,
  `base-uri 'self'`, `form-action 'self'`) ; HSTS (1 an, sans
  sous-domaines) quand le site est servi en HTTPS.
- **Exports** : CSV des équipements protégé contre l'injection de formules
  (cellule commençant par `=`, `+`, `-`, `@` préfixée d'une apostrophe) ;
  référence et nom forcés en texte dans l'export Excel avec photos.
- `bin/migrate.php` refuse de s'exécuter hors ligne de commande.

### Changed

- **Réinitialisation de la double authentification** d'un compte (appareil
  perdu) réservée au super-administrateur : un administrateur ne peut plus
  la retirer à un utilisateur ou à un contrôleur. La fiche utilisateur
  l'indique.

### Upgrade notes

- **Archives créées avant cette version** (non signées) : elles ne
  peuvent plus être restaurées depuis la page *Sauvegarde / restauration*.
  Si vous êtes certain de leur provenance, restaurez-les depuis le serveur :
  `php bin/restaurer.php --nom=… --accepter-non-signee`. Pensez à refaire
  une sauvegarde après la mise à jour : elle sera signée.

## [v2.7.0] — 2026-11-04

Test du SMTP en ligne de commande, pour la console d'hébergement.

### Added

- `bin/tester-smtp.php` : teste la configuration SMTP de l'instance depuis
  le serveur qui l'héberge (connexion et authentification avec
  `--connexion`, sinon email de test à `--destinataire`, par défaut
  l'expéditeur). Pour la fiche de l'instance dans la console d'hébergement.
- `bin/infos.php` rend aussi le résumé de la configuration SMTP (serveur,
  port, identifiant, expéditeur ; jamais le mot de passe).

## [v2.6.0] — 2026-11-03

Coordonnées du club en ligne de commande, pour la console d'hébergement.

### Added

- `bin/infos.php` : coordonnées du club (nom, activité, email, téléphone) en
  lecture seule, pour la fiche de l'instance dans la console d'hébergement.

## [v2.5.0] — 2026-11-03

Lien vers la notice du fabricant sur la fiche équipement ; mise à jour,
restauration et sauvegarde manuelle en ligne de commande.

### Added

- **Fiche équipement** : champ **« Lien vers la notice »** (URL `http://`
  ou `https://` de la notice du fabricant, facultatif). Lien
  « Consulter la notice » sur la fiche (nouvel onglet), adresse reprise
  dans la fiche PDF ; modifiable en modification groupée et recopié lors
  d'une dissociation de lot. Migration `021_notice_equipement.sql`
  (colonne `club_equipement.notice_url`).
- **Mise à jour en ligne de commande** : `bin/mettre-a-jour.php`, pour la
  console d'hébergement. Installe la dernière version si elle est plus
  récente (rien à faire sinon) ; `--verifier` indique la version installée
  et la version disponible sans rien modifier. Même déroulé que la page
  *Mise à jour* (somme de contrôle, archive complète exigée, sauvegarde SQL
  avant migrations, verrou de l'instance). `--json` et codes de sortie
  documentés : 5 archive rejetée, 7 sauvegarde impossible (rien n'a été
  modifié), 8 interrompue après modification.
- **Restauration en ligne de commande** : `bin/restaurer.php --nom=…`, pour
  la console d'hébergement. Même déroulé que le bouton « Restaurer » de la
  page *Sauvegarde / restauration* (sauvegarde « avant restauration »,
  retour automatique en cas d'échec, migrations manquantes appliquées).
  Code 8 si l'état précédent n'a pas pu être rétabli.
- `bin/sauvegarder.php --manuelle` : archive « manuelle », non concernée par
  la rétention des sauvegardes planifiées.

### Changed

- La logique de mise à jour est sortie de `AppUpdateController` dans
  `Epiclub\Process\MiseAJourService`, partagé par la page et la ligne de
  commande. La page garde son comportement.
- Le cache de la dernière release (`var/tmp/update/latest_release.json`)
  n'est plus effacé après une mise à jour.

## [v2.4.1] — 2026-11-02

Retouche du bandeau.

### Changed

- **Bandeau** : le bouton 🔐 Sécurité précède le nom de l'utilisateur
  connecté, désormais placé juste avant « Déconnexion ».

## [v2.4.0] — 2026-11-02

Double authentification facultative : application d'authentification et
passkeys.

### Added

- **Double authentification facultative**, pour tous les rôles (bouton
  🔐 Sécurité, page « Sécurité du compte », confirmation du mot de passe
  exigée pour la modifier) :
  - **application d'authentification** (codes TOTP à 6 chiffres, QR
    code) ; secret chiffré en base, rejeu d'un code refusé ;
  - **passkeys** (WebAuthn) : second facteur après le mot de passe, ou
    connexion sans mot de passe (« Se connecter avec une passkey »,
    vérification de l'utilisateur exigée). HTTPS requis ;
  - **10 codes de secours** à usage unique, affichés une seule fois ;
  - blocage progressif après 5 codes incorrects ; événements inscrits au
    journal d'activité ;
  - **réinitialisation** par un administrateur depuis la fiche
    utilisateur (appareil perdu), jamais sur le compte protégé d'un
    autre (migration 020).
- Dépendance `lbuchs/webauthn` (MIT, sans dépendance).

## [v2.3.0] — 2026-11-01

Journal d'activité ; notification des EPI non vérifiés ; installation et
sauvegarde en ligne de commande.

### Added

- **Installation en ligne de commande** : `bin/installer.php`, non
  interactif (même résultat que l'assistant web : base, migrations,
  super-administrateur protégé, `SECRET_KEY`, club, catégories). Les
  secrets passent par l'environnement ou un fichier, jamais en argument.
  Il propose `--json` et des codes de sortie documentés.
- **Sauvegarde planifiée** : `bin/sauvegarder.php` (archive complète
  restaurable depuis la page Sauvegarde, ou `--sql-seul`), avec
  rétention des sauvegardes planifiées (`--garder`). Ces archives sont
  marquées « planifiée » dans la page Sauvegarde.
- **Verrou commun** de l'instance (`var/epiclub.lock`) : installation,
  sauvegarde, restauration et mise à jour ne peuvent plus se
  chevaucher.
- **Journal d'activité** (Administration › Journal d'activité) :
  connexions (réussies, échouées, déconnexions), contrôles (création,
  clôture, suppression) et prêts (création, validation, fin, retour,
  suppression), avec l'utilisateur, la date et l'adresse IP. Les
  administrateurs le consultent (filtres par type, période, recherche)
  et l'exportent au format texte. Les super-administrateurs peuvent le
  réinitialiser en saisissant REINITIALISER. La réinitialisation est
  elle-même inscrite au journal (migration 019).
- **Notification « EPI non vérifiés »** (option des réglages du tableau
  de bord, désactivée par défaut) : sur le tableau de bord des
  contrôleurs et administrateurs, nombre d'EPI dont le dernier contrôle
  (ou, à défaut, la mise en service) date de plus de N mois, avec un
  lien vers la liste filtrée. Le délai est réglable par les
  administrateurs entre 3 et 12 mois (6 par défaut).

### Changed

- L'assistant d'installation (`setup/`) s'appuie sur un service commun
  avec la ligne de commande (`InstallationService`). Une base existante
  et vide est utilisée sans être recréée (utile chez un hébergeur sans
  droit `CREATE DATABASE`).
- Les prérequis et les listes de catégories quittent `setup/` pour
  `ressources/`.

### Fixed

- La clôture d'un contrôle ne renseignait plus la **date du dernier
  contrôle** des équipements vérifiés (OK, KO, hors service). Le filtre
  « Dernier contrôle » de la liste des équipements était donc faux. La
  migration 019 rattrape cette date depuis les contrôles clôturés.
- Assistant d'installation, étape Catégories : « jeton CSRF invalide »
  quand la liste était longue (session ouverte après l'envoi des
  en-têtes).
- Assistant d'installation : dès la création du compte admin,
  l'instance était considérée installée et les étapes SMTP, Club et
  Catégories étaient sautées (renvoi vers la connexion). Seule la
  session qui a créé le compte peut désormais terminer l'assistant ;
  pour tout autre visiteur, l'instance reste vue comme installée.

## [v2.2.0] — 2026-10-25

Connexion par email ; référentiels consultables, filtrables et triables ;
pagination homogène.

### Added

- **Connexion** au choix avec l'identifiant ou l'adresse mail.
- **Catégories, emplacements, fournisseurs** : consultables en lecture
  seule par tout utilisateur connecté (menu « Référentiels ») ; nombre
  d'équipements affectés, avec lien vers ces équipements ; recherche,
  filtres (avec / sans équipements ; EPI, durée max) et tri croissant /
  décroissant.
- **Liste des équipements** : filtre par fournisseur.

### Changed

- **Pagination** de toutes les listes (y compris matériel prêté,
  référentiels, utilisateurs, demandes) : affichée seulement au-delà de
  10 éléments, avec 10, 25, 50 ou 100 lignes par page (le choix 5 est
  retiré).
- Les boutons de modification des référentiels ne s'affichent plus qu'aux
  administrateurs ; la fiche emplacement est en lecture seule.

## [v2.1.0] — 2026-10-24

Listes déroulantes par ordre alphabétique ; mail de bienvenue.

### Added

- **Mail de bienvenue** : à la création d'un utilisateur, un mail
  l'informe de son compte (identifiant, rôle, lien de connexion et
  « Mot de passe oublié ») — jamais le mot de passe. La fiche
  utilisateur permet de le **renvoyer**. Nécessite l'email du club et le
  serveur SMTP configurés.

### Changed

- **Listes déroulantes** (catégories, emplacements, fournisseurs,
  contrôleurs, activités, catégories de l'import…) triées par ordre
  alphabétique, à la française (majuscules et accents ignorés, nombres
  dans l'ordre naturel).

## [v2.0.0] — 2026-10-24

Demandes de modification (tickets) ; libellé modifiable par un
administrateur.

### Added

- **Demander une modification** (contrôleurs et administrateurs) : sur la
  fiche d'un équipement, cocher les modifications que son rôle ne permet
  pas (statut, dates, nombre d'éléments, remarques ou photo, dissociation,
  regroupement, libellé ; référence, catégorie, lot, référence ou date de
  l'acquisition), avec une remarque obligatoire pour chacune. La demande
  ouvre un ticket par niveau requis (administrateur, super-administrateur).
- **Notification** des personnes capables de traiter : mail (sans relance
  tant qu'elles ne se sont pas reconnectées depuis le précédent) et
  tableau de bord, avec un lien vers le formulaire de modification de
  l'équipement.
- **Traitement** : « Modification faite » ou refus (motif obligatoire). Le
  ticket est clos et disparaît des tableaux de bord ; le demandeur est
  notifié sur le sien jusqu'à ce qu'il consulte la réponse. Liste des
  demandes : menu Contrôles → Demandes de modification.
- Migration 018 : tables `ticket` et `ticket_modification`, colonne
  `utilisateur.ticket_mail_envoye_le`.

### Changed

- **Libellé** d'un équipement : modifiable par un administrateur (et plus
  seulement par un super-administrateur), dans le formulaire de
  modification et en modification groupée.

## [v1.10.1] — 2026-10-24

Dissocier et regrouper accessibles depuis la roue dentée.

### Fixed

- **Formulaire de modification** : les cartes « Dissocier le lot » et
  « Regrouper en lot » s'ouvrent désormais juste sous la roue dentée du
  super-administrateur (« Modifier la référence, la catégorie et le lot
  (dissocier, regrouper) ») et sous le bouton de l'administrateur, au
  lieu du bas de la page où elles passaient inaperçues.

## [v1.10.0] — 2026-10-24

Correction de la référence et de la date d'une acquisition ; regroupement
d'équipements identiques en lot.

### Added

- **Acquisition — référence et date** (super-administrateur) : sur la
  fiche de l'acquisition, la roue dentée « Modifier la référence et la
  date » permet de corriger la référence de facture (disponibilité
  vérifiée pendant la saisie, mot `REFERENCE`) et la date d'achat (mot
  `DATE`). Les dates des équipements suivent : mise en service égale à
  l'ancienne date de facture et fin d'utilisation calculée (achat + 10 ans)
  recalculées ; les dates saisies à la main sont présentées pour être
  confirmées ou corrigées (jamais de mise en service avant la facture).
  Les références des équipements ne changent pas.
- **Regrouper en lot** (administrateur et plus) : depuis le formulaire de
  modification, des équipements identiques (même libellé, même catégorie,
  même acquisition) sont associés à l'équipement ouvert, qui garde sa
  référence et son historique ; leurs éléments s'ajoutent au lot et ils
  sont archivés. Validation par le mot `REGROUPER`. Impossible en contrôle
  en cours, sur un prêt ouvert, pour un statut hors service, prêté ou
  égaré, ou d'un statut différent.

## [v1.9.1] — 2026-10-24

Dissociation d'un lot ouverte aux administrateurs.

### Changed

- **Dissocier un lot** : un administrateur y accède par le bouton
  « Dissocier le lot » du formulaire de modification (le
  super-administrateur garde la roue dentée). Les références des nouveaux
  équipements lui sont attribuées automatiquement selon le modèle de
  référence, sans pouvoir les modifier ; seul un super-administrateur les
  choisit. Un administrateur ne modifie toujours ni la référence ni la
  catégorie d'un équipement.

## [v1.9.0] — 2026-10-24

Dissociation d'un lot en plusieurs lots ou en équipements individuels.

### Added

- **Dissocier un lot** (super-administrateur) : depuis la roue dentée du
  formulaire de modification, carte « Dissocier le lot ». On indique la
  répartition des éléments restants (ex. `4, 3, 3`, ou « En équipements
  individuels ») : la première partie reste à l'équipement actuel (même
  référence, historique conservé), chacune des autres devient un nouvel
  équipement (lot ou individuel) avec les mêmes caractéristiques. Une
  référence est proposée pour chaque nouvel équipement (numéros suivants
  du modèle, catégorie et année d'achat), modifiable et vérifiée à la
  volée. Validation par le mot `DISSOCIER`. Impossible pendant un
  contrôle en cours ou pour un équipement hors service, prêté ou égaré.

## [v1.8.2] — 2026-10-24

Lot et nombre initial modifiables par un super-administrateur.

### Added

- **Lot** : derrière la roue dentée « Modifier la référence, la catégorie
  et le lot » du formulaire de modification, un super-administrateur
  coche ou décoche **Lot** et modifie le **nombre initial**, sans mot de
  confirmation. Décocher **Lot** ramène le nombre initial et le nombre
  actuel à 1 ; un équipement unique passé en lot devient un lot complet
  (nombre actuel ajustable). Le nombre actuel reste plafonné au nombre
  initial.

## [v1.8.1] — 2026-10-24

Référence et catégorie verrouillées par défaut dans le formulaire de
modification.

### Changed

- **Référence et catégorie** (super-administrateur) : les deux champs
  sont verrouillés à l'ouverture du formulaire de modification ; la roue
  dentée « Modifier la référence et la catégorie » les active. Un nouveau
  clic les reverrouille et rétablit les valeurs d'origine.

## [v1.8.0] — 2026-10-24

Catégorie d'un équipement modifiable par un super-administrateur.

### Added

- **Catégorie** : un super-administrateur la modifie dans le formulaire de
  modification de l'équipement. Elle se saisit comme sur une ligne
  d'acquisition (liste des catégories ; un nouveau nom crée la catégorie
  à l'enregistrement). Une **référence libre** dans la nouvelle catégorie
  est proposée pendant la saisie, pour l'année d'achat, et sa
  disponibilité est vérifiée ; une référence tapée à la main n'est pas
  écrasée. Le changement se confirme en saisissant le mot `CATEGORIE`
  (et `REFERENCE` si la référence change aussi).

## [v1.7.5] — 2026-10-24

Tri, filtres et navigation dans la liste des acquisitions.

### Added

- **Liste des acquisitions** : tri au choix par ID, référence facture,
  date ou fournisseur (croissant / décroissant), filtres par fournisseur,
  statut (validée / en attente), période de facture et recherche sur la
  référence facture, et pagination (lignes par page, premier / précédent /
  suivant / dernier), comme la liste des équipements.

## [v1.7.4] — 2026-10-24

Export CSV des équipements conforme à la RFC 4180.

### Fixed

- **Export CSV** : plus d'avertissement de dépréciation `fputcsv()` sous
  PHP 8.4+. Les guillemets d'une valeur sont doublés, sans échappement
  par antislash : un libellé contenant `\"` est désormais relu
  correctement par Excel et les tableurs.

## [v1.7.3] — 2026-10-23

Emplacement et référence modifiables dans le formulaire de modification
(et non plus sur la fiche détail, comme en v1.7.0).

### Changed

- **Emplacement** : un contrôleur ouvre désormais le **formulaire de
  modification** de l'équipement (bouton « Modifier » de la liste et de la
  fiche) ; seul le champ emplacement y est actif, les autres sont grisés et
  ignorés côté serveur. Le formulaire « Déplacer » de la fiche détail est
  retiré.
- **Référence** : un super-administrateur la modifie dans le formulaire de
  modification, avec les mêmes garde-fous (unicité vérifiée à la volée et
  côté serveur, saisie du mot `REFERENCE`). La fenêtre « Changer la
  référence » de la fiche détail est retirée.
- Le bouton « Modifier » n'est plus affiché aux simples utilisateurs.

### Removed

- Routes `equipement_emplacement` et `equipement_reference` (v1.7.0).

## [v1.7.2] — 2026-10-23

PDF de liste avec le filtre « Emplacement : Non défini ».

### Fixed

- **PDF de la liste des équipements** : l'export échouait (erreur 500)
  lorsque le filtre emplacement était sur « Non défini », ou lorsque le
  paramètre `categorie` / `emplacement` de l'URL n'était pas numérique.
  Le résumé des filtres affiche désormais « Emplacement : Non défini », ou
  la valeur saisie telle quelle.

## [v1.7.1] — 2026-10-23

Échappement HTML dans les PDF d'équipements.

### Security

- **PDF d'équipements (fiche, liste, étiquettes)** : les valeurs insérées
  (référence, libellé, catégorie, emplacement, état d'usure, remarques,
  résumé des filtres) sont désormais échappées. Le résumé des filtres du
  PDF de liste reprenait le paramètre d'URL `acquisition` tel quel, ce qui
  permettait d'injecter du HTML dans le document ; un libellé contenant
  `<` ou `&` en altérait aussi la mise en page.

### Changed

- `EquipementController` factorisé (génération PDF / Excel, QR codes et
  photos des exports, chargement des relations, validations communes à la
  fiche et à la modification groupée), sans changement de comportement.

## [v1.7.0] — 2026-10-23

Emplacement et référence modifiables depuis la fiche équipement.

### Added

- **Changement d'emplacement depuis la fiche équipement** : les contrôleurs
  (et rôles supérieurs) déplacent un équipement directement depuis sa fiche
  (liste des emplacements + bouton « Déplacer »), sans passer par le
  formulaire de modification réservé aux administrateurs.
- **Changement de référence par un super-administrateur** depuis la fiche
  équipement (bouton « Changer » à côté de la référence). Garde-fous :
  unicité vérifiée à la volée (`/equipements/reference-disponible`, y compris
  les équipements supprimés), saisie du mot `REFERENCE` pour valider, puis
  nouvelle vérification côté serveur (format, unicité, contrainte UNIQUE).
  Le QR code reste valable ; le changement est tracé dans le journal PHP.

## [v1.6.3] — 2026-10-21

En-têtes de sécurité HTTP.

### Security

- **En-têtes de sécurité sur toutes les pages** de l'application
  (`Engine\SecurityHeaders`, posés par `public/index.php`, quel que soit
  le serveur web) : protection contre le *clickjacking*
  (`Content-Security-Policy: frame-ancestors 'self'`,
  `X-Frame-Options: SAMEORIGIN`), `X-Content-Type-Options: nosniff`,
  `Referrer-Policy: strict-origin-when-cross-origin`,
  `Permissions-Policy` (caméra réservée à l'application pour le scan QR,
  micro et géolocalisation désactivés).

## [v1.6.2] — 2026-10-21

Mise à jour intégrée : ménagement de la limite de l'API GitHub.

### Fixed

- **« Impossible de contacter GitHub »** : la limite de l'API GitHub
  (60 requêtes/heure par IP sans authentification) était vite atteinte,
  chaque affichage de la page Mise à jour réinterrogeant GitHub même
  juste après un refus. Un échec est désormais mémorisé 10 minutes, et
  une release dont l'archive n'est pas encore attachée par la CI est
  mise en cache 2 minutes (au lieu de pas du tout).

### Added

- **Jeton GitHub facultatif** : `GITHUB_TOKEN` dans `.env.local.php`
  porte la limite à 5 000 requêtes/heure (utile sur une IP partagée).
  Il n'est envoyé qu'à `api.github.com`.

### Changed

- Message d'erreur de la page Mise à jour plus explicite (limite de
  l'API ou réseau, nouvel essai automatique).

## [v1.6.1] — 2026-10-21

Correctifs issus d'un audit : sauvegarde SQL et chiffrement des remarques.

### Fixed

- **Sauvegarde / restauration SQL** : les colonnes `DEFAULT
  CURRENT_TIMESTAMP` (MySQL 8 : `Extra = DEFAULT_GENERATED`) étaient
  prises pour des colonnes calculées et omises du dump ; à la
  restauration, `pret.created_at` reprenait la date du jour. Seules les
  colonnes `VIRTUAL GENERATED` / `STORED GENERATED` sont désormais
  exclues.

### Security

- **Chiffrement des remarques en AES-256-GCM** (chiffrement authentifié) :
  toute altération du texte chiffré est détectée. Nouveau format
  `v2:base64(nonce ‖ tag ‖ ciphertext)`, clé dérivée de `SECRET_KEY`
  (HKDF-SHA256) ; aucune configuration à modifier. Les remarques
  chiffrées auparavant (AES-256-CBC) restent lisibles et passent au
  nouveau format lorsqu'elles sont réenregistrées.

### Changed

- Tests d'intégration : mot de passe du compte `admin` configurable par
  la variable d'environnement `EPICLUB_TEST_ADMIN_PASSWORD`
  (`adminadmin` par défaut, comme la fixture CI).

## [v1.6.0] — 2026-10-21

Prêts en retard sur le tableau de bord, suppression des équipements égarés.

### Added

- **Tableau de bord** : notification « N prêts en retard » (prêts en
  cours dont la date de retour prévue est dépassée) pour les
  contrôleurs, module de prêt activé ; lien vers la liste filtrée.
- **Suppression d'un équipement égaré** (administrateur) : possible
  une fois écoulé un délai depuis sa déclaration « Égaré » — **12 mois
  par défaut**, réglable sur la page Club (1 à 120 mois). La fiche
  affiche la date de déclaration et la date à partir de laquelle la
  suppression sera possible.
- Migration 017 : `club_equipement.date_egare` (posée par la clôture
  d'un contrôle ou le retour d'un prêt, effacée quand l'équipement
  quitte ce statut), `club.delai_suppression_egare_mois`. Les
  équipements déjà égarés prennent la date de la migration.

## [v1.5.1] — 2026-10-21

Correctif de la mise à jour intégrée.

### Fixed

- **Page de résultat de la mise à jour** : la requête de mise à jour
  s'exécute avec l'ancien code alors qu'elle remplace les gabarits ; la
  page de résultat pouvait donc appeler une fonction Twig inconnue de
  l'ancien code (cas v1.4.0 → v1.5.0 : `pret_actif()`), afficher une
  erreur après une mise à jour pourtant réussie, et sauter le
  remplacement de `vendor/` et le nettoyage. Les gabarits de la page
  de résultat sont désormais compilés **avant** la copie des fichiers,
  avec repli sur une page HTML minimale si l'affichage échoue.

### Notes

- Le correctif agit à partir des mises à jour lancées **depuis** la
  v1.5.1. Une instance mise à jour en v1.5.0 qui a affiché l'erreur
  fonctionne (fichiers et migration 016 appliqués) ; passer en v1.5.1
  remplace aussi `vendor/` et nettoie les fichiers temporaires.

## [v1.5.0] — 2026-10-21

Gestionnaire de prêt de matériel (module facultatif).

### Added

- **Prêts de matériel** (migration 016), à activer sur la page Club
  (super-admin), accessibles aux contrôleurs (menu « Prêts ») :
  - fiche de prêt : nom, prénom, téléphone, numéro de licence de
    l'emprunteur, date du prêt, date de retour prévue, remarques ;
  - **en saisie** : emprunteur modifiable, ajout de matériel depuis la
    fiche (liste filtrable), par **scan QR** dans la page, depuis la
    **liste** (cases à cocher) ou la **fiche** d'un équipement ; seul le
    matériel disponible, hors contrôle, non périmé et sur aucun autre
    prêt est accepté ;
  - **prêt en cours** (validation en transaction, éligibilité revérifiée) :
    matériel au statut **Prêté**, signature de l'emprunteur **à l'écran**
    (téléphone) facultative ; seul le téléphone reste modifiable ;
  - **prêt terminé** : vérification de chaque matériel rendu →
    Disponible, En maintenance ou **Égaré** (définitif) ;
  - **export PDF** (prêt en cours ou terminé) avec cadres de signature
    (signature recueillie à l'écran incluse) ;
  - prêts en retard signalés, historique des prêts sur la fiche équipement.
- **Statuts d'équipement « Prêté » et « Égaré »** (carré bleu / violet dans
  la liste). « Égaré » peut être saisi sur la fiche de contrôle ; à la
  clôture, l'équipement passe Égaré. Un contrôle OK le remet Disponible.

### Changed

- « Prêté » et « Égaré » sont, comme « Hors service », des statuts
  réservés : ni attribués ni levés depuis la fiche ou la modification
  groupée.
- Un équipement prêté ne peut pas être ajouté à un contrôle (liste,
  ajout, scan).

## [v1.4.0] — 2026-10-21

Sauvegarde automatique de la base avant les migrations.

### Added

- **Dump SQL avant migrations** : la mise à jour intégrée sauvegarde la
  base dans `var/backups/db_AAAA-MM-JJ_HHMMSS.sql` dès que la nouvelle
  version apporte une migration non appliquée (aucun dump sinon). Le
  dump est fait **avant** la copie des fichiers : s'il échoue (espace
  disque < 50 Mo, droits d'écriture…), la mise à jour est annulée sans
  rien modifier. `bin/migrate.php` fait de même (option
  `--sans-sauvegarde`). Écriture atomique, avertissement journalisé
  au-delà de 200 Mo. Classe `Epiclub\Engine\DatabaseBackup`, export
  par `MySqlDatabaseDumper` (PHP pur : ni `mysqldump`, ni shell, ni mot
  de passe exposé).
- **Rétention** : les 5 derniers dumps sont conservés ; réglable par
  `BACKUP_RETENTION` dans `.env.local.php`.
- README : section « Sauvegardes » (restauration avec `mysql … < db_….sql`).

### Notes

- La sauvegarde est faite par l'outil de mise à jour **déjà installé** :
  elle protège les mises à jour faites **depuis** la v1.4.0, pas le
  passage de la v1.3.0 à la v1.4.0 (qui n'a d'ailleurs pas de migration).
- L'installateur n'est pas concerné : il refuse une base non vide, il
  n'y a donc rien à sauvegarder.

## [v1.3.0] — 2026-10-21

Remplacement de l'élément textile des équipements (ex. sangles de
dégaines) suivi par le contrôle, avec report de la date de fin
d'utilisation.

### Added

- **Élément textile remplaçable** (migration 015) : case sur la
  catégorie (valeur par défaut des équipements générés) et sur la fiche
  équipement. Pour un tel équipement **en maintenance**, la fiche de
  contrôle propose « Élément textile remplacé » ; avec le statut OK, la
  clôture du contrôle remet l'équipement en service et fixe sa date de
  fin d'utilisation à la date du contrôle + 10 ans, au dernier jour du
  mois. Le remplacement est tracé sur la ligne de contrôle (badge
  « Textile remplacé » dans l'historique de la fiche).

## [v1.2.0] — 2026-10-21

Version stable : sauvegarde / restauration complètes, statut « Hors
service » réservé au contrôle, date limite d'utilisation automatique,
photos de téléphone remises à l'endroit, images AVIF, et tests complets
en CI. Reprend les nouveautés des pré-versions v1.2.0-beta.1 et
v1.2.0-beta.2 (détaillées plus bas), plus celles-ci :

### Added

- **Date limite d'utilisation à la validation d'une acquisition** : pour
  les catégories à « durée maximum d'utilisation », chaque équipement
  généré reçoit date d'achat (facture) + 10 ans, au dernier jour du mois
  (ex. 15/03/2026 → 31/03/2036). Une date de péremption saisie à
  l'import reste prioritaire ; les autres catégories restent sans date
  limite. Règle commune `Epiclub\Domain\DureeDeVie`.
- **Rattrapage des équipements existants** (migration 014, appliquée
  par la mise à jour) : les équipements à « durée maximum
  d'utilisation » sans date limite reçoivent la même date (facture
  + 10 ans, fin de mois). Une date déjà renseignée n'est jamais
  modifiée ; équipements supprimés exclus.
- **Images AVIF** (photos d'équipement, images de catégorie et du club) :
  acceptées et converties en WebP quand le GD du serveur sait les lire
  (PHP compilé avec libavif, `gd_info()` « AVIF Support ») ; sinon,
  refus avec un message explicite (« Les images AVIF ne sont pas prises
  en charge par ce serveur : envoyez un JPEG ou un PNG »). Les erreurs
  de photo de la fiche équipement et de la modification groupée
  affichent désormais le motif précis du refus.
- **CI : workflow « Tests »** — PHPUnit complet sur GitHub (suites Unit
  et Integration) avec un service MySQL 8 : schéma créé par les
  migrations, compte `admin` de test (`tests/Fixtures/ci-seed.php`),
  configuration `tests/Fixtures/env.ci.php`. Les ≈16 tests qui
  demandaient une base locale tournent désormais à chaque PR.

### Changed

- **Import Excel/CSV** : la fin de vie proposée pour un EPI à durée de
  vie limitée suit la même règle (achat + 10 ans, fin de mois) au lieu
  du 31/12 de l'année d'achat + 10 ans — y compris dans le formulaire
  d'import. Une date d'achat donnée en année seule (« 2019 » → 01/01)
  donne donc le 31/01/2029.

### Fixed

- **Photos prises au téléphone** : une photo prise téléphone vertical
  n'apparaît plus couchée. L'orientation enregistrée par l'appareil
  (EXIF, JPEG) est appliquée aux pixels avant le réencodage, qui
  supprime l'EXIF — sans dépendre de l'extension PHP exif. Concerne
  les photos d'équipement, les images de catégorie et celles du club.
  Les photos déjà enregistrées ne sont pas modifiées.
- **Photos d'équipement** : enregistrées par `ImageUploader`, comme les
  autres images (refus au-delà de 40 mégapixels avant décodage, nom
  de fichier `equipement-….webp`).
- **Tests d'intégration** : le nettoyage ne supprime plus les vraies
  données d'une base de développement. Les acquisitions `IMP-…` (même
  préfixe que les vrais imports Excel/CSV) et les équipements sans
  acquisition ne sont nettoyés que s'ils ont été créés pendant la
  série de tests ; un test d'import dont l'acquisition `IMP-AAAA-MM-JJ`
  existe déjà en base est ignoré (signalé) au lieu de l'écraser.

## [v1.2.0-beta.2] — 2026-10-21

Correctif de la mise à jour intégrée (incident v1.2.0-beta.1 : page
« Sauvegarde / restauration » en erreur après la mise à jour).

### Fixed

- **Mise à jour** : une archive sans dépendances (`vendor/`) n'est plus
  installée. Lancée avant que GitHub ait attaché l'archive complète,
  la mise à jour v1.2.0-beta.1 avait copié les sources sans régénérer
  l'autoloader : les nouvelles classes étaient introuvables
  (« Class "Epiclub\Controller\SauvegardeController" not found »).
  La page Mise à jour indique désormais que l'archive est en cours de
  préparation, et une release sans archive complète n'est plus mise
  en cache (la page réinterroge GitHub au rechargement).
- **Autoload** : filet PSR-4 pour les classes `Epiclub\…` en complément
  du classmap « authoritative » de l'archive, si `vendor/` n'est pas
  à jour.

### Removed

- Repli « composer install » de la mise à jour (composer absent des
  hébergements ; une archive sans `vendor/` est refusée).

## [v1.2.0-beta.1] — 2026-10-21

Sauvegarde et restauration complètes depuis l'application ; statut
« Hors service » réservé au contrôle et garde-fou de suppression.

### Added

- **Sauvegarde / restauration** (super-administrateur, menu
  Administration → 💾 Sauvegarde / restauration) :
  - **export** en un clic d'une archive `.zip` : base complète (export
    SQL en PHP pur, sans `mysqldump`) + fichiers des utilisateurs
    (`public/images` : photos, images du club et des catégories, QR
    codes ; `_storage/uploads` : factures), avec un manifeste et une
    somme SHA-256 par fichier. La configuration (`.env.local.php`)
    n'est jamais incluse ; seule une empreinte de `SECRET_KEY` l'est ;
  - **restauration** en deux temps : l'archive téléversée est d'abord
    analysée sans rien modifier (structure, liste blanche
    d'extensions, anti « zip slip », sommes de contrôle, version
    d'EPIClub, migrations connues, clé de chiffrement identique), puis
    appliquée après saisie de « RESTAURER » ;
  - **garde-fous** : sauvegarde automatique de l'état courant juste
    avant (les 3 dernières conservées dans `var/backups/`), retour
    automatique à cet état en cas d'échec, une seule opération à la
    fois, migrations appliquées après la restauration d'une archive
    plus ancienne ;
  - archives conservées sur le serveur listées (restaurer, télécharger,
    supprimer) ; une archive déposée par FTP dans `var/backups/`
    contourne la limite de téléversement de PHP.
- Lien vers la sauvegarde depuis la page de mise à jour ; section
  « Sauvegarde et restauration » dans le guide.
- `public/.user.ini` : téléversement jusqu'à 64 Mo (`upload_max_filesize`
  64M, `post_max_size` 66M) pour PHP-FPM / FastCGI ; fichier interdit
  au téléchargement par `public/.htaccess`.

### Changed

- **Statut « Hors service »** : ne s'attribue et ne se lève qu'à la
  clôture d'un contrôle. Il n'est plus proposé dans la fiche ni dans
  la modification groupée ; un équipement hors service garde ce statut
  (la modification groupée l'ignore et le signale).
- **Suppression d'un équipement** (administrateur) : uniquement si son
  dernier contrôle clôturé l'a déclaré hors service, sans contrôle en
  cours. Un équipement passé « Hors service » à la main avant cette
  version doit d'abord passer par un contrôle.

## [v1.1.2] — 2026-10-21

Correctif de sécurité mineur (journaux) et correction de la CI.

### Security

- **Journaux** : l'id de route de `voir` / `pdf` passe par
  `getValidId()` (strictement numérique) au lieu d'un cast `(int)` —
  dernier écart relevé par l'audit des contrôleurs.

### Fixed

- **CI (workflow Build)** : sur une pull request, le nom d'archive
  contenait un « / » (`85/merge`) et faisait échouer le job.

## [v1.1.1] — 2026-10-21

Correction de la liste des utilisateurs (bouton « Supprimer » et badge
du compte protégé).

### Fixed

- **Liste des utilisateurs** : le bouton « Supprimer » s'affiche
  désactivé, avec la raison en info-bulle, quand la suppression est
  impossible (son propre compte, compte protégé, dernier
  super-administrateur, droits insuffisants) ; il reposait encore sur
  l'ancienne protection du pseudo « admin ». Le compte protégé porte un
  badge « 🔒 Protégé ».

## [v1.1.0] — 2026-10-20

Compte super-administrateur protégé. **Migration** :
`013_utilisateur_protege.sql` (appliquée automatiquement par la mise à
jour intégrée).

### Added

- **Compte super-administrateur protégé** : le compte créé par le setup
  est marqué protégé (🔒). Il ne peut être ni supprimé, ni rétrogradé,
  et seul son titulaire peut modifier son email et son mot de passe
  (contrôles côté serveur). Migration `013_utilisateur_protege.sql`
  (`utilisateur.est_protege`) : sur les installations existantes, le
  premier super-administrateur devient le compte protégé.

### Changed

- La protection historique du pseudo « admin » est remplacée par le
  compte protégé. Le pseudo d'un utilisateur n'est plus modifiable
  côté serveur non plus (il ne l'était déjà plus dans le formulaire).

## [v1.0.0] — 2026-10-20

Première version stable d'EPIClub : gestion des équipements de
protection individuelle d'un club (acquisitions, import Excel/CSV,
référencement automatique, QR codes, contrôles et journaux, tableau de
bord, modification groupée, mise à jour intégrée).

Aucun changement fonctionnel depuis la v1.0.0-beta.12 ; voir les
versions bêta ci-dessous pour le détail.

### Changed

- Mention « (beta) » retirée de la page de connexion et de
  l'installateur.
- Publication : les futures versions bêta sont marquées
  « pre-release » sur GitHub (invisibles en canal `stable`).

## [v1.0.0-beta.12] — 2026-10-20

Scan avec un contrôle ouvert : l'équipement est ajouté et sa fiche
contrôle s'ouvre, retour au scanner après enregistrement.

### Changed

- **Scan avec un contrôle ouvert** : dans le scanner de l'application,
  l'équipement scanné est ajouté au contrôle (s'il n'y est pas déjà)
  puis sa **fiche contrôle s'ouvre** ; après enregistrement (ou « Retour
  au scanner »), on revient au scanner pour enchaîner. Le scan par
  l'appareil photo du téléphone (`/qr/{id}`) ouvrait déjà la fiche
  contrôle.

## [v1.0.0-beta.11] — 2026-10-20

Liste des équipements plus lisible : statut en couleur, « État »
retiré.

### Changed

- **Liste des équipements — statut** : le numéro de statut est remplacé
  par un carré de couleur (vert : disponible, jaune : en maintenance,
  rouge : hors service), avec le libellé en info-bulle.
- **Liste et fiche des équipements** : « État » retiré (l'état n'est
  saisi que pendant les contrôles, qui mettent à jour le statut).

## [v1.0.0-beta.10] — 2026-10-20

Modification groupée des équipements sélectionnés dans la liste
(administrateurs), photo comprise.

### Added

- **Modification groupée des équipements** (ROLE_ADMIN) : les cases à
  cocher de la liste mènent à une page « Modifier la sélection » où
  chaque champ n'est appliqué que si sa case « Modifier » est cochée :
  statut, emplacement, date de mise en service, date de fin
  d'utilisation, durée maximum, remarques (ajout à la suite ou
  remplacement), photo (partagée), et libellé pour un
  super-administrateur. Saisie validée en entier avant enregistrement ;
  la date de mise en service suit les règles de la fiche, équipement par
  équipement (équipements ignorés signalés). Les cases à cocher ne sont
  pas affichées en dessous du rôle administrateur.

### Changed

- La « photo groupée » de la v1.0.0-beta.8 est intégrée à la
  modification groupée (route `/equipements/photo-groupee` supprimée).

## [v1.0.0-beta.9] — 2026-10-20

Acquisitions : référence proposée selon le modèle, date de mise en
service issue de la facture ; libellé et date modifiables par un
super-administrateur ; code technique masqué.

### Added

- **Acquisition — référence proposée** : à l'ajout d'une ligne, dès que
  la catégorie est choisie, le champ « Référence équipement » est
  pré-rempli selon le modèle de référence (Administration › Référence)
  avec le n° de suivi suivant. Les équipements existants et les lignes
  en attente sont pris en compte (une ligne de N unités hors lot
  réserve N numéros). Une saisie manuelle n'est jamais écrasée.
- **Validation d'une acquisition** : une référence de ligne conforme au
  modèle devient la référence de la 1re unité, les suivantes prennent
  les numéros suivants (repli sur la référence automatique si un n° a
  été pris entre-temps). Une référence libre devient la référence forcée
  (suffixée -1..-n pour plusieurs unités).

### Changed

- **Date de mise en service** : renseignée à la validation de
  l'acquisition avec la date de facture. Dans la fiche équipement, elle
  peut être modifiée une seule fois (confirmation demandée), jamais
  avant la date de facture ; le verrouillage est appliqué côté serveur.
  La fiche affiche désormais la vraie date d'achat (date de facture).
  Un super-administrateur peut la modifier à tout moment, toujours pas
  avant la date de facture.
- **Libellé d'un équipement** : défini à l'acquisition, il est
  désormais modifiable dans la fiche équipement par un
  super-administrateur (toujours en lecture seule pour les autres rôles,
  contrôle côté serveur).
- **Code équipement masqué** : le code technique (`AAAA-acquisition-ligne-unité`)
  n'est plus affiché (fiche, formulaire, PDF, exports Excel/CSV, journaux
  de contrôle) : la référence identifie l'équipement. La colonne est
  conservée en base, toujours renseignée à la validation, pour la
  traçabilité vers la ligne d'acquisition.

## [v1.0.0-beta.8] — 2026-10-20

Photo groupée : une même photo pour plusieurs équipements identiques,
et recherche dans la liste des équipements.

### Added

- **Photo groupée** : dans la liste des équipements, les administrateurs
  peuvent cocher plusieurs équipements (case « tout cocher » incluse) et
  leur affecter une même photo en un seul envoi. La photo est
  enregistrée une seule fois et partagée ; les photos remplacées sont
  effacées dès qu'aucun équipement ne les utilise plus. Retour sur la
  même vue (filtres, tri, page conservés). Limite : 500 équipements.
- **Liste des équipements — recherche** : nouveau champ « Recherche »
  (libellé ou référence, insensible à la casse), pratique pour
  retrouver des équipements identiques ; pris en compte par les exports.

### Changed

- **Photo d'un équipement** : lors du remplacement depuis la fiche,
  l'ancienne photo n'est effacée que si plus aucun équipement ne
  l'utilise (photos partagées par l'affectation groupée).

## [v1.0.0-beta.7] — 2026-10-20

Tableau de bord personnalisable : bandeau du club, notification des EPI
à renouveler et accès direct au scan de QR codes.

### Added

- **Tableau de bord — bandeau du club** : la page d'accueil affiche, dans
  un bandeau vertical à gauche (au-dessus de la photo sur mobile), le
  logo et le nom du club, un lien direct vers le scan de QR codes et,
  pour les administrateurs, un lien vers les réglages.
- **Tableau de bord — notification « EPI à renouveler »** : nombre
  d'équipements dont la date de fin d'utilisation tombe dans les N
  prochains mois ou est déjà dépassée (hors équipements supprimés ou
  « Hors service »). Un clic ouvre la liste des équipements concernés
  triée par date de fin croissante (nouveau filtre `fin_avant` de la
  liste, conservé dans les exports). La notification peut être fermée
  jusqu'à la prochaine connexion.
- **Réglages du tableau de bord** (`/admin/tableau-de-bord`, ROLE_ADMIN,
  menu Administration) : logo du club, photo de fond (téléversement sûr
  via `ImageUploader`, retour possible à l'image par défaut) et durée de
  la notification (1 à 36 mois, 3 par défaut). Migration
  `012_tableau_de_bord.sql` (`club.logo`, `club.image_fond`,
  `club.alerte_renouvellement_mois`). + 25 tests.

### Changed

- La route `/tableau_de_bord` est servie par le nouveau
  `TableauDeBordController` (l'action `IndexController::dashboard()` est
  supprimée).

## [v1.0.0-beta.6] — 2026-10-20

Import Excel/CSV : contrôle ligne à ligne avant l'import (sélection,
catégories, stock des lots, dates des EPI à durée de vie limitée).

### Added

- **Import Excel/CSV — sélection des lignes** : à l'étape d'analyse,
  toutes les lignes de données sont listées avec une case à cocher
  (tout cocher/décocher, compteur sur le bouton d'import). Seules les
  lignes cochées sont importées ; les lignes non conformes sont
  décochées par défaut. Le rapport indique les lignes non
  sélectionnées.
- **Import Excel/CSV — catégories à créer** : nom et code (pré-remplis,
  codes suggérés sans collision) modifiables pour chaque catégorie
  inconnue ; possibilité de regrouper plusieurs valeurs du fichier dans
  une même catégorie à créer. Chaque ligne peut être affectée à une
  autre catégorie (du fichier, y compris à créer, ou existante). Une
  catégorie n'est créée que si une ligne importée l'utilise ; code
  invalide ou déjà pris → code automatique, noté au rapport. + 10 tests.
- **Import Excel/CSV — stock des lots** : nouvelle colonne « Stock
  actuel » (alias « stock réel », « stock actuel »…) à côté du nombre
  (stock max). Si une seule des deux valeurs est fournie, l'autre prend
  la même ; à défaut, les deux valent 1. Stock max et stock actuel sont
  modifiables ligne à ligne avant l'import (une ligne non conforme peut
  ainsi être corrigée puis cochée). Stock actuel > stock max → ligne
  refusée. Migration `011_nombre_actuel_import.sql`
  (`acquisition_ligne.nombre_actuel`), reporté sur
  `club_equipement.nombre` à la génération du lot. + 5 tests.
- **Import Excel/CSV — EPI à durée de vie limitée** (catégorie
  « durée maximum d'utilisation ») : importés seulement si la date
  d'achat est renseignée (plus de date du jour par défaut pour eux) ;
  fin de vie vide → 31 décembre de l'année d'achat + 10 ans. Colonnes
  « Date d'achat » et « Fin de vie » modifiables dans le tableau
  d'import ; la fin de vie proposée suit la date d'achat et la
  catégorie choisie (y compris catégorie imposée à la ligne). Case
  « Durée de vie limitée » pour les catégories créées à l'import.
  + 5 tests ; test d'intégration mis à jour (fin de vie 2029-12-31).

### Changed

- Pied de page : « (beta) » retiré, le numéro de version portant déjà
  la mention bêta.

## [v1.0.0-beta.5] — 2026-10-19

Deuxième cycle de correction de l'audit de sécurité du 2026-10-19 :
points à traiter avant diffusion, puis S4/S5.

### Security

- **S1 — upload d'image de catégorie** : le fichier envoyé n'est plus
  jamais copié tel quel dans `public/images/`. Nouveau service
  `ImageUploader` : liste blanche MIME, décodage puis réencodage GD en
  WebP, nom généré côté serveur. Un HTML ou un SVG piégé déguisé en
  `.jpg` (XSS stockée) est refusé. Nouveau `public/images/.htaccess` :
  aucun fichier interprétable (PHP, HTML, SVG, JS) servi depuis ce
  dossier. + 14 tests, dont 2 reproduisant la faille.
- **S2 — force brute** : limitation progressive des tentatives de
  connexion, par identifiant (5 échecs, puis blocage de 1 min, 2, 4…
  plafonné à 1 h) et par adresse IP (30 échecs). Le bon mot de passe
  est refusé pendant le blocage. Comptes inexistants traités
  exactement comme les autres (même message, même temps de réponse).
  « Mot de passe oublié » limité à 5 demandes par IP et par jour.
  Migration `010_login_throttle.sql` (clés hachées, purge automatique
  au-delà de 48 h). Si le limiteur est indisponible, la connexion reste
  possible (incident journalisé). + 16 tests.
- **S7 — énumération de comptes** : « mot de passe oublié » affiche un
  message unique, que l'adresse soit inscrite ou non.
- **S4 — redirection ouverte** : `?redirect=` après connexion n'accepte
  plus que des chemins locaux sans ambiguïté (`/\evil.com`, lu
  `//evil.com` par les navigateurs, passait l'ancienne garde).
  + 17 tests.
- **S5 — session** : l'utilisateur de session est relu en base à chaque
  requête. Un compte rétrogradé perd ses droits immédiatement, un
  compte supprimé est déconnecté. L'ancien identifiant de session est
  détruit à la connexion (`migrate(true)`). Cookie de session durci
  explicitement (HttpOnly, SameSite=Lax, Secure en HTTPS, mode strict).
  + 5 tests.
- **Updater** : téléchargements limités à HTTPS vers GitHub (`file://`,
  `php://`, hôtes tiers refusés, y compris depuis un cache altéré).

### Added

- **Archive de release complète** (F1) : `bin/build-release.sh` et la
  CI `.github/workflows/release.yml` (sur tag `v*`) publient
  `epiclub-<tag>.zip` (avec `vendor/`, sans tests) et sa somme
  `epiclub-<tag>.zip.sha256`. L'archive s'installe telle quelle.

### Changed

- **Updater** (F1, F2) :
  - télécharge l'archive complète et vérifie sa somme SHA-256
    (obligatoire), puis remplace `vendor/` d'un bloc (restauration de
    l'ancien en cas d'échec) ; `composer` n'est plus nécessaire. Repli
    sur l'ancien fonctionnement pour les releases sans archive complète ;
  - met désormais à jour `public/` (`index.php`, `.htaccess`, assets).
    Les données de `public/images/` (photos, QR codes, images de
    catégorie) ne sont jamais écrasées ; seuls ses `.htaccess` sont mis
    à jour.
- `imagedestroy()` retiré (déprécié en PHP 8.5).
- Tests Unit : 35 tests de plus tournent sans MySQL (synchronisation de
  session neutralisée dans les contrôleurs de test).

### Upgrade notes

- **Instances en v1.0.0-beta.4 ou antérieure** : la mise à jour vers
  cette version est faite par l'ANCIEN updater, qui ne copie pas
  `public/`. Après la mise à jour, copier une fois à la main
  `public/index.php`, `public/.htaccess`, `public/router.php`,
  `public/assets/` et `public/images/.htaccess` depuis l'archive (sans
  toucher au reste de `public/images/`). Les mises à jour suivantes le
  feront automatiquement.
- **Migration 009** (UNIQUE sur `club_equipement.reference`) : si
  l'instance contient des références en double (y compris
  d'équipements supprimés), la migration échoue ; les dédoublonner
  avant la mise à jour (requête de contrôle dans l'en-tête du fichier).
- **Derrière un reverse proxy**, toutes les requêtes semblent venir de
  la même IP : le blocage par IP s'appliquerait à tout le monde.

## [v1.0.0-beta.4] — 2026-10-19

### Security

- **Correctifs du rapport d'audit 2026-10-19** (constats bloquants et
  élevés, cycle de correction complet) :
  - **C1 — RCE via l'updater** : les archives de mise à jour sont
    désormais validées entrée par entrée AVANT extraction (rejet des
    « .. », chemins absolus et backslashes — zip slip) ; `public/` est
    exclu de la copie (le docroot ne peut plus recevoir de fichier
    déposé par un zip compromis) ; `composer install` est exécuté avec
    `--no-scripts` (les handlers Composer ne tournent plus sous le
    processus web). + 2 tests Unit (`testPerformRejectsMaliciousZip`,
    `testPerformRejectsZipWithAbsolutePath`).
  - **C1 bis — expositions HTTP** : nouveau `.htaccess` racine
    `Require all denied` (+ blocage explicite des `.env*`),
    `public/.htaccess` ré-autorise le docroot, et `setup/`, `bin/`,
    `migrations/`, `tests/` reçoivent chacun un `.htaccess` de refus.
    + 1 test Unit (`HtaccessProtectionTest`).
  - **C5 — doublons de référence équipement** : migration
    `009_unique_reference_equipement.sql` (`UNIQUE` sur
    `club_equipement.reference`, avec requête de contrôle préalable en
    en-tête) et conversion du `PDOException 1062` en erreur métier
    claire lors de la génération d'équipements. + 1 test Unit
    (`testImportAvecReferenceForceeDupliqueeEchoue`).
  - **C12 — XSS stockée dans le guide** : Parsedown passe en
    `setSafeMode(true)` — le HTML brut du Markdown est échappé au lieu
    d'être rendu. + 1 test Unit (`testGuideEchappeHtmlBrut`).
  - **C3 — mass assignment utilisateur** : `save()` en mise à jour ne
    réécrit plus `password`, `role` ni `reset_token*` (ALLOWED_FIELDS
    restreint) ; nouvelles méthodes dédiées `changePassword()` et
    `updateRole()`, utilisées par l'édition de compte et le reset de
    mot de passe. La création conserve ces champs. + 4 tests Unit.
  - **P34 — hash en session** : la session ne stocke plus que la
    projection non sensible de l'utilisateur (jamais `password` ni
    `reset_token*`). + 2 tests Unit.
  - **P1/P2 — bootstrap** : le fallback `SETUP_COMPLETE` ne réécrit
    plus `.env.local.php` (marquage en mémoire uniquement) ; le fichier
    de configuration n'est inclus qu'après gardes (existence,
    lisibilité, préfixe `<?php`, retour tableau).

## [v1.0.0-beta.3] — 2026-10-19

### Added

- **Canal de mise à jour paramétrable depuis l'interface** (décision
  produit 2026-10-19) : la page *Administration → Paramètres système*
  propose désormais un sélecteur « Canal de mise à jour » (Stable /
  Bêta) qui persiste `UPDATE_CHANNEL` dans `.env.local.php` — plus
  besoin d'éditer le fichier à la main. Une valeur absente ou
  invalide conserve le canal actuel (jamais de rétrogradation
  silencieuse). + 2 tests Unit.

## [v1.0.0-beta.2] — 2026-10-19

### Fixed

- **Mise à jour applicative : les pré-releases étaient invisibles.**
  L'endpoint GitHub `/releases/latest` ne retourne jamais les
  pré-releases : une instance en v0.32.0 ne voyait donc pas la
  v1.0.0-beta.1 (publiée en pré-release). Deux corrections :
  - nouveau **canal de mise à jour** `UPDATE_CHANNEL` dans
    `.env.local.php` : `stable` (défaut, comportement inchangé) ou
    `beta` — en canal `beta`, l'updater liste les releases et choisit
    la plus récente, **pré-releases incluses** (cache séparé par
    canal pour ne pas masquer les bêtas) ;
  - pendant la phase bêta, les releases ne sont **plus marquées
    « prerelease »** sur GitHub (la bêta vit dans le numéro de
    version, ex. `1.0.0-beta.2`) afin que les instances existantes
    voient la correction.

## [v1.0.0-beta.1] — 2026-10-19

> Première **version bêta fonctionnelle de test** : l'application couvre
> le cycle complet (installations assistées, acquisitions, import
> Excel/CSV, équipements, contrôles, QR codes, scan intégré).

### Added

- **Scan QR dans la page — menu Contrôles → « Scanner un équipement »**
  (décision produit 2026-10-19) : nouvelle page `/controles/scanner`
  utilisant la caméra du téléphone sans ouvrir une nouvelle page à
  chaque scan (bibliothèque `html5-qrcode` embarquée en local, aucune
  dépendance réseau sur le terrain) :
  - contrôleur avec un **contrôle ouvert** : chaque scan ajoute
    l'équipement au contrôle **en AJAX sans quitter la page**, avec
    confirmation visuelle et sonore, liste des équipements scannés et
    bouton « Terminer » vers la fiche contrôle ; les doublons sont
    signalés sans créer de ligne ;
  - sans contrôle ouvert : redirection (même onglet) vers la fiche
    équipement, comme le parcours `/qr/{id}` existant ;
  - ⚠️ la caméra exige un contexte sécurisé (HTTPS ou localhost) :
    la page le détecte et affiche un message explicite ;
  - nouvel endpoint AJAX `POST /controles/scanner/ajouter`.

- **Installeur — listes préparées de catégories par activité**
  (décision produit 2026-10-19) : nouvelle étape « Catégories » entre
  « Club » et « Final » du setup, qui propose une liste adaptée à
  l'activité déclarée (Escalade : harnais, dégaine, assureur,
  mousquetons, cordes, casque, cordelette, anneau de sangle, SAE,
  outillage — avec code, EPI et durée max pré-renseignés ; Alpinisme :
  même base + piolet, crampons, corde de randonnée/glacier, broche à
  glace, ski de randonnée, chaussures de ski, ARVA ; Spéléologie :
  casque, harnais, bloqueurs, descendeur, étriers, longe, corde,
  cordelette, anneau de sangle, mousquetons, éclairage, combinaison,
  sac, outillage) ; chaque ligne peut être décochée avant création, et
  l'étape est idempotente (pas de doublon si la catégorie existe déjà).

## [v0.32.0] — 2026-10-19

### Added

- **Import — rattachement des catégories inconnues** (décision produit
  2026-10-19) : à l'étape d'analyse, chaque catégorie du fichier qui ne
  correspond à aucune catégorie existante (ni par code ni par libellé)
  propose un **choix : rattacher à une catégorie existante ou créer la
  nouvelle catégorie** (comportement par défaut). Les catégories déjà
  résolues sont affichées avec leur code.
- **Import — lignes non conformes affichées en entier** : à l'étape
  d'analyse, chaque ligne non conforme est présentée avec son
  **contenu complet** (toutes les colonnes) pour vérification avant
  lancement.
- **Lots — nombre initial conservé et plafond** (décision produit
  2026-10-19) : nouvelle colonne `club_equipement.nombre_initial`
  (migration `008_nombre_initial.sql`) ; la fiche équipement d'un lot
  affiche le nombre initial (non modifiable) et permet de modifier le
  **nombre actuel entre 1 et le nombre initial** (plafond vérifié
  côté serveur) ; la fiche détail affiche « X restants sur Y initiaux »
  et la **liste des équipements affiche un badge « Lot : X/Y »** sur
  les lignes concernées.

### Changed

- **Code des lots sans suffixe « LOT »** : le code technique d'un lot
  se termine désormais par `-001` comme une unité (les codes existants
  ne sont pas réécrits).

## [v0.31.1] — 2026-10-19

### Added

- **Import — adaptation au fichier d'inventaire réel** (retour terrain
  2026-10-19) :
  - la **ligne d'en-tête est détectée automatiquement** dans les 10
    premières lignes (≥ 2 en-têtes reconnus, sinon première ligne non
    vide) ; les lignes au-dessus (titre fusionné, lignes vides…) sont
    ignorées et la ligne détectée est affichée à l'analyse ;
  - nouveaux alias d'en-têtes reconnus : `EPI` → désignation,
    `stock théorique`/`stock` → nombre, `HA- Périme`/`périmé` → date
    de péremption (`ACHAT`, `Catégorie` l'étaient déjà).

### Fixed

- **CSV : délimiteur détecté sur les 20 premières lignes non vides** —
  l'inférence native de PhpSpreadsheet se trompait quand les premières
  lignes (titre, vide) ne contiennent pas le délimiteur, ce qui
  empêchait la détection de l'en-tête.

## [v0.31.0] — 2026-10-19

### Added

- **Case « Durée maximum d'utilisation »** (décision produit
  2026-10-19) — nouveau booléen `categorie.duree_max_utilisation`
  (défaut par catégorie, ex. matériel limité à 10 ans par le fabricant)
  et `club_equipement.duree_max_utilisation` (hérité de la catégorie à
  la génération, modifiable dans la fiche équipement) ; affiché en badge
  sur la fiche équipement. Migration `007_duree_max_et_peremption.sql`.
- **Import v2 — étape d'analyse avant import** : après l'envoi du
  fichier, un écran d'analyse permet de **faire correspondre chaque
  colonne à un champ** (correspondance devinée par en-tête, modifiable,
  colonnes ignorables), avec aperçu des 5 premières lignes et liste des
  **lignes non conformes** (données incompatibles avec le champ de la
  colonne) présentées avant lancement — elles seront ignorées et
  rappelées dans le rapport d'import.
- **Import v2 — nouvelles règles métier** (décisions 2026-10-19) :
  - `nombre > 1` ⇒ **lot automatique** (colonne `lot` supprimée du
    format ; une ligne = un équipement = une référence) ;
  - nouvelle colonne `date_peremption` reportée sur
    `club_equipement.date_fin_utilisation` à la génération ;
  - dates : année seule ⇒ 1er janvier (achat) / 31 décembre
    (péremption) ; date d'achat vide ⇒ date courante ; séries Excel
    numériques reconnues ;
  - la **catégorie est résolue par code** (ex. `TCI`), sinon par
    libellé, sinon créée à la volée ;
  - sans `facture_reference`, les équipements de **même date d'achat**
    sont groupés dans une même acquisition `IMP-AAAA-MM-JJ` avec le
    placeholder « facture à importer » (le PDF groupé de factures peut
    être téléversé ensuite) ; fournisseur vide ⇒ « Divers » ;
  - à la validation, la date de facture est reportée comme **date de
    mise en service** sur les équipements qui n'en ont pas.

### Changed

- **Format d'import remanié** (rupture) : la colonne `lot` disparaît
  (déduit de `nombre`), la première ligne doit être un en-tête, et
  l'import passe par l'étape d'analyse/correspondance des colonnes.

## [v0.30.0] — 2026-10-18

### Added

- **Référencement automatique des équipements** (décision produit
  2026-10-18) — nouveau service `ReferenceGenerator` et modèle global
  configurable dans **Administration → Référence** (nouvel écran,
  `club.ref_modele`, défaut `YYCATNNN`) :
  - variables : `YY`/`YYYY` (année), `CAT` (code catégorie), `N…`
    (n° d'ordre, autant de N que de chiffres) avec aperçu en direct ;
  - chaque catégorie possède un **code** (nouveau champ
    `categorie.code`, UNIQUE) : pré-rempli à la saisie du libellé (3
    premières lettres normalisées, `CO1`/`CO2`… en cas de collision),
    modifiable, attribué et persisté à la volée si absent
    (self-healing) ;
  - à la **validation d'une acquisition**, chaque équipement généré
    reçoit une référence automatique selon le modèle (ex. `26COR001`) —
    le compteur est **remis à zéro chaque année**, par catégorie
    (première corde 2027 → `27COR001`) ; la référence produit de la
    ligne (`acquisition_ligne.reference`, UNIQUE) reste inchangée ;
  - une **référence forcée** (import, colonne `reference_forcee`) prime
    sur la génération automatique ;
  - la création/modification manuelle d'équipement reste en saisie
    libre (pas d'auto).
- **Import d'acquisitions Excel / CSV** (rôle ADMIN, bouton « Importer
  » sur `/admin/acquisitions`, route `/admin/acquisitions/import`) —
  colonnes : `reference` (optionnelle) `| designation | categorie |
  nombre | lot | facture_reference | facture_date | fournisseur` ;
  les lignes d'une même `facture_reference` sont groupées dans **une
  même acquisition automatiquement validée** (équipements générés,
  références auto ou forcées), avec `facture_document = « facture à
  importer »` ; le fournisseur est trouvé/créé par nom ; une référence
  de facture déjà connue → **groupe ignoré** (jamais de fusion) ;
  rapport d'import (acquisitions créées, groupes ignorés, lignes en
  erreur).
- **Facture téléversable après coup sur acquisition validée** —
  nouvelle action `update_facture` (`AcquisitionController::update()`)
  qui ne remplace QUE `facture_document`, même sur une acquisition
  validée ; formulaire inline sur la fiche acquisition ; le placeholder
  « facture à importer » (`AcquisitionManager::FACTURE_A_IMPORTER`)
  s'affiche en badge au lieu d'un lien cassé (liste/fiche acquisition,
  formulaire, fiche équipement).
- **Export « données » Excel + CSV** sur `/equipements` — deux
  nouvelles options du menu Exporter (« Excel (données) », « CSV
  (données) ») : format plat (référence, code, nom, catégorie,
  emplacement, EPI, statut, nombre, dates, n°/date de facture) reprenant
  les filtres courants, sans images ; CSV en UTF-8 BOM + `;` (Excel FR).
  Destiné à la consultation, pas au réimport.
- Migration `006_references_auto` : `categorie.code` (varchar(8),
  UNIQUE, NULL), `club.ref_modele` (défaut `YYCATNNN`),
  `acquisition_ligne.reference_forcee` (varchar(32), NULL).
- Tests : 32 tests Unit `ReferenceGeneratorTest` (+ sous-classe
  Testable) ; 5 tests Unit code catégorie dans
  `CategorieControllerHandlersTest` ; 6 tests Integration
  `AcquisitionImportTest` (import CSV multi-factures end-to-end,
  doublon ignoré, lignes en erreur, extension rejetée, références auto
  à la validation manuelle, `update_facture` sur acquisition validée) ;
  `HttpTestClient::postMultipart()` (CURLFile) ; fixture : nettoyage
  des fournisseurs de test.

## [v0.29.20] — 2026-10-18

### Fixed

- **Scan QR non connecté : le paramètre `?redirect=` était jamais
  émis** — dans `QrRedirectController::redirect()`,
  `deniAccessUnlessGranted('ROLE_USER')` levait `AccessDeniedException`
  AVANT le code produisant `/se_connecter?redirect=/qr/{id}` ; le
  dispatcher intercepte l'exception et redirige vers `/`, perdant le
  paramètre (code mort en pratique). La vérification « utilisateur
  connecté » précède désormais la garde de rôle : un anonyme est bien
  renvoyé vers `/se_connecter?redirect=/qr/{id}`, puis revient sur le
  QR après connexion (grâce au fix login de v0.29.19). Couvert par 1
  test unitaire (`QrRedirectControllerActionsTest` : anonyme avec garde
  ROLE_USER en échec → login avec redirect).
- **`DatabaseFixture::deleteAcquisition()` : suppression préalable des
  lignes de contrôle liées** — un équipement de test scanné dans un
  contrôle réel (non TEST-) ouvert faisait échouer toute la suite
  Integration (FK `fk_controle_ligne_equipement` sans CASCADE,
  SQLSTATE 23000). Les lignes `controle_ligne` pointant vers les
  équipements de l'acquisition sont supprimées en premier.

## [v0.29.19] — 2026-10-18

### Fixed

- **Login : le paramètre `?redirect=` est désormais honoré** —
  `QrRedirectController` envoie les utilisateurs non connectés vers
  `/se_connecter?redirect=/qr/{id}`, mais `AppUserAuthController::login()`
  ne lisait jamais ce paramètre : après connexion, l'utilisateur
  arrivait sur le tableau de bord au lieu de revenir sur le QR scanné
  (code mort côté login). Après authentification réussie, la
  redirection cible désormais `redirect` s'il s'agit d'un chemin local.
  [SÉCURITÉ] Garde anti open redirect : `^/(?!/)` rejette les URL
  absolues et scheme-relative. Couvert par 3 tests unitaires
  (`AppUserAuthControllerTest` : redirect honoré, URL absolue rejetée,
  `//hôte` rejeté).

## [v0.29.18] — 2026-10-18

### Fixed

- **Scan QR : la branche « contrôle » exige désormais
  ROLE_CONTROLLEUR** — `QrRedirectController::redirect()` basait
  l'aiguillage uniquement sur la possession d'un contrôle ouvert
  (`controleur_id`), sans vérifier le rôle. Un ex-contrôleur
  rétrogradé en ROLE_USER avec un contrôle resté ouvert ajoutait
  l'équipement au contrôle puis était redirigé vers
  `/admin/controles/update-ligne/{id}`, route refusée pour son rôle.
  Un simple utilisateur va désormais toujours sur la fiche équipement,
  et aucune ligne n'est créée. Couvert par 1 test unitaire
  (`QrRedirectControllerActionsTest`).

### Changed

- **Ajout d'équipement à un contrôle : ouverture directe de la fiche
  contrôle** — après le clic sur « Contrôler » dans la liste des
  équipements disponibles, `ControleController::addEquipement()`
  redirige désormais vers la fiche contrôle de la ligne créée
  (`/admin/controles/update-ligne/{ligne_id}`, saisie statut /
  remarque / date) au lieu de revenir sur la page du contrôle.
  Repli sur la page du contrôle si l'ID de la ligne n'a pas pu être
  récupéré. Couvert par 2 tests unitaires
  (`ControleControllerHandlersTest`) et 1 test d'intégration HTTP du
  parcours complet (`ControleControllerAddEquipementTest` : liste des
  disponibles → POST add-equipement → redirection vers la fiche →
  fiche affichée → ligne visible dans « Équipements déjà dans le
  contrôle » et équipement retiré des disponibles). Ajout de
  `DatabaseFixture::findControleLigne()`.

## [v0.29.17] — 2026-10-18

### Fixed

- **#113 — `hasPending` calculé avant filtrage dans `edit()`**
  (décision produit, option A) : un filtre actif (statut ou recherche)
  qui masquait les lignes « À contrôler » activait le bouton
  « Clôturer le contrôle », qui échouait ensuite au POST (la garde
  serveur `cloturer()` vérifie, elle, toutes les lignes). Le calcul est
  désormais aligné sur `index()` et `cloturer()` : le bouton reflète
  l'état réel du contrôle, quel que soit le filtre.
- **#114 — `idsDejaAjoutes` calculé avant filtrage** (finding #113,
  intégrité) : un équipement déjà ajouté au contrôle dont la ligne
  était masquée par le filtre réapparaissait dans « équipements
  disponibles » et pouvait être re-ajouté — `addEquipement()` n'a pas
  de garde anti-doublon et `controle_ligne` n'a pas de contrainte
  UNIQUE(controle_id, equipement_id). Fix minimal : calcul avant
  filtrage ; garde applicative et contrainte UNIQUE non retenues.

### Added

- **3 tests Integration HTTP** (`ControleControllerEditPendingTest`) :
  bouton « Clôturer » désactivé malgré un filtre masquant une ligne
  pendante, clôture proposée sans ligne pendante, équipement déjà
  ajouté non re-proposé malgré le filtre (+ témoin). Vérifiés rouges
  sans le fix, verts avec.
- **`DatabaseFixture::createControleLigne()`** + cleanup des contrôles
  TEST- et de leurs lignes avant les acquisitions dans
  `cleanupTestData()` (FK `controle_ligne → club_equipement` sans
  CASCADE).

## [v0.29.16] — 2026-10-18

### Performance

- **#112 — N+1 de `ControleController::edit()` supprimés** : le rendu
  GET du formulaire d'édition exécutait un `findId()` par ligne de
  contrôle (`enrichLignesWithEquipements`) et un `findId()` par FK
  catégorie/emplacement de chaque équipement disponible
  (`enrichEquipementsWithRelations`). Ajout de `findIds()` batch sur
  `EquipementManager` (filtre soft delete conservé) et
  `EmplacementManager`, sur le moule des #71/#72. Le rendu GET edit()
  passe à un nombre de requêtes constant (7 max), quelle que soit la
  taille des listes. Iso-comportement strict : `isset()` conservé,
  `?? null` sur FK orpheline et équipement soft-deleted, ordre
  préservé. `ControleControllerEditManagersTest` fige désormais le
  contrat batch (`findIds` avec IDs distincts).

### Added

- **4 tests Integration de caractérisation** :
  `EquipementManagerFindIdsIntegrationTest` (map indexée par id, id
  inconnu et soft-deleted absents, entrée vide) et
  `EmplacementManagerFindIdsIntegrationTest` (map indexée par id, id
  inconnu absent, entrée vide).
- **`Epiclub\Tests\Support\WebServer` — serveur de test auto-démarré** :
la suite `Integration` (tests HTTP + `AccessControlTest`) démarre
automatiquement `php -S localhost:8000 -t public public/router.php`
lorsque le port est libre, attend qu'il réponde (timeout 10 s, sortie
du processus incluse dans le message d'échec), puis le tue via un
shutdown handler en fin de processus PHPUnit. Idempotent et sans effet
sur un serveur déjà en écoute (dev manuel ou CI) : celui-ci est
réutilisé et n'est jamais arrêté par les tests. Hôte distant (`BASE_URL`
non-local) : aucun démarrage, environnement géré à l'extérieur.
Branché dans `AbstractControllerTestCase::setUp()` et
`AccessControlTest::setUp()`. Fini les 64 faux échecs « connexion
refusée » quand la suite était lancée sans serveur de dev.

## [v0.29.15] — 2026-10-17

### Refactored

- **#111 — `ControleController::edit()` découpé en handlers** (Priorité 4
  de l'audit, effort ~3 h) : la méthode (~315 lignes) est réduite à
  l'orchestration et ses blocs extraits en méthodes privées —
  `handleEditRemarquePost` (CSRF + chiffrement #52 + save + flash),
  `enrichLignesWithEquipements`, `decryptLignesRemarques`,
  `decryptControleRemarque`, `parseLignesQueryParams`, `filterLignes`,
  `sortLignesBy`, `paginate` + `buildPaginationUrls` (blocs identiques
  lignes/équipements factorisés), `hasPendingLignes`,
  `parseEquipementQueryParams`, `enrichEquipementsWithRelations`,
  `filterEquipementsDisponibles`, `sortEquipementsBy`.
  **Iso-comportement strict** : mouvements mécaniques uniquement —
  caractérisation 492 Unit + 106 Integration verte avant/après. Les
  findId() par équipement (N+1) sont volontairement inchangés : figés
  par `ControleControllerEditManagersTest` (« C'est LE point du test »),
  ils feront l'objet d'un ticket dédié. Écarts connus laissés tels quels
  et désormais documentés dans le code : `hasPending` calculé sur les
  lignes filtrées (le commentaire d'origine disait « avant filtrage »).

### Added

- 4 tests Unit `ControleControllerEditFlowTest` : redirection silencieuse
  quand le contrôle est absent, POST remarques générales (CSRF +
  chiffrement #52 vérifié — jamais stocké en clair — + flash + redirect),
  POST ignoré en readonly (clôturé), rendu du formulaire pour le
  propriétaire.

## [v0.29.14] — 2026-10-17

### Removed

- **#110 — Enums morts** : suppression de `Epiclub\Enum\EquipementStatuts`
  (pluriel, string, legacy) et `Epiclub\Enum\EquipementEtats` — zéro usage
  en dehors de leur propre fichier. `EquipementStatut` (singulier, int,
  utilisé par `EquipementController`) est conservé.

### Fixed

- **#110 — Derniers résiduels `$_ENV` hors bootstrap** :
  `AbstractController::getPublicPath()` lisait `$_ENV['PUBLIC_PATH']` —
  il lit désormais `configProvider()->get('PUBLIC_PATH')` (même fichier
  que celui dont le bootstrap alimentait `$_ENV`) ; le repli
  `$_SERVER['PUBLIC_PATH']` (SetEnv) et le défaut `{projet}/public` sont
  inchangés. `TwigRenderer` lisait `$_ENV['APP_ENV']` pour l'extension
  Debug — il lit désormais `ConfigProvider(ConfigFile::defaultPath())`.
  Iso-comportement au runtime web (bootstrap : `$_ENV = $config`).
  4 tests Unit nouveaux : `EnvResidualsRemovedTest` (fige l'absence de
  `$_ENV` dans les deux fichiers + comportement getPublicPath via
  ConfigProvider, rouge d'abord).

## [v0.29.13] — 2026-10-17

### Fixed

- **#109 — Tests Unit indépendants du `.env.local.php` gitignored** :
  68 tests Unit lisaient structurellement le `.env.local.php` réel
  (constructeur d'`AbstractManager` et factories `configProvider()` des
  abstractions incluant littéralement le chemin gitignored) : toute
  machine/CI sans ce fichier voyait 68 erreurs. Ajout de
  `Epiclub\Engine\ConfigFile::defaultPath()` — point de résolution
  unique qui honore la constante `EPICLUB_CONFIG_FILE` quand elle existe
  (bootstrap PHPUnit `tests/bootstrap.php`, qui pointe vers la fixture
  commitée `tests/Fixtures/env.test.php` enrichie des clés DB) et retombe
  sur le vrai `.env.local.php` en production (comportement inchangé).
  Vérifié : suite Unit entièrement verte (488 tests, 1215 assertions)
  avec le `.env.local.php` renommé, puis avec ; suite Integration
  inchangée (106 tests, 250 assertions). 3 tests Unit nouveaux
  (`ConfigFileTest`) : seam active en test, fixture chargeable,
  construction d'un Manager sans le fichier gitignored.

## [v0.29.12] — 2026-10-17

### Removed

- **Dette 28 (#108)** : suppression de `setup/demo/` (1,3 Mo de CSV et
  images d'escalade jamais utilisés) et de la checkbox « Installer les
  données par défaut » de `step_club` dont le handler n'était qu'un
  `@todo` mort — la case ne faisait strictement rien.

### Fixed

- **Dette 28 (#108)** : `setup/includes/footer.php` affichait
  « Epiclub 0.9.3 (beta) », version fantaisiste — il affiche désormais
  la version réelle lue dans `version.txt` (fallback `0.0.0`). Même
  correctif dans `templates/user_login.twig` (la page de login
  utilisait le global `app_version` existant, comme `_layout.twig`).
- **Dette 28 (#108)** : `setup/steps/step_smtp.php` ré-affichait le mot
  de passe saisi dans le formulaire après un POST en échec — cohérent
  avec step_dbms et la politique « jamais de mot de passe en clair »,
  le champ est désormais rendu vide et la clé `password` sort du
  tableau de ré-affichage.

## [v0.29.11] — 2026-10-17

### Security

- **Dette 25 (#108)** : `setup/steps/step_1.php` — le `.env.local.php`
  généré est désormais créé en `chmod 0600` (owner only) au lieu de
  `0664`. Le fichier contient `DB_PASS` et `SECRET_KEY` ; `0664` le
  rendait lisible par tous les utilisateurs locaux de la machine.
- **Dette 26 (#108)** : `setup/steps/step_admin.php` — l'étape
  « Administrateur » n'est plus re-exécutable. Une pré-garde vérifie via
  `UtilisateurManager::findAll()` qu'aucun compte n'existe déjà avant
  toute insertion (sinon erreur « Un compte administrateur existe déjà »).
  La clé `SECRET_KEY` n'est en outre régénérée que si elle est absente du
  fichier de configuration (elle n'écrase plus une clé existante, ce qui
  rendait indéchiffrables les données chiffrées antérieures).
- **Dette 27 (#108)** : `setup/install.php` — garde d'accès en tête de
  fichier : si `SETUP_COMPLETE` est vrai dans `.env.local.php`, tout
  accès à l'installeur renvoie HTTP 403 avec un message demandant la
  suppression de `setup/`. Défense en profondeur si le docroot inclut le
  projet au lieu de pointer sur `public/`.

## [v0.29.10] — 2026-10-17

### Security

- **Dette 23 (#106)** : suppression de
  `setup/includes/EnvironmentFileParser.php` — doublon legacy de
  `Epiclub\Engine\EnvironmentFileParser` (même namespace), chargé en
  premier par step_1 : c'était la version **pré-#49** qui gérait
  l'install, dont `_dump()` écrivait les valeurs sans échappement.
  Un mot de passe BDD contenant `'` ou `\` cassait (ou permettait
  d'injecter) le `.env.local.php`. L'installeur utilise désormais la
  classe de l'app (autoloadée, échappement `var_export`). step_1 :
  `load()` remplacé par un include direct (méthode absente de la
  classe app).
- **Dette 24 (#107)** : **CSRF dans l'installeur**. Pré-install,
  bootstrap sert `setup/install.php` sur toutes les URLs : sans jeton,
  un site tiers pouvait forger les POST des étapes — dont la création
  du compte SUPER_ADMIN avec les identifiants de l'attaquant
  (détournement d'installation). Helpers `setup_csrf_token()` /
  `setup_csrf_field()` / `setup_csrf_is_valid()` (helpers.php),
  champ caché et validation ajoutés aux 5 étapes (step_1, dbms, admin,
  smtp, club). Smoke test manuel : les 5 étapes rendent le champ.

### Added

- **Tests** : 6 tests Unit (`tests/Unit/Setup/`) —
  `SetupLegacyParserRemovedTest` (suppression figée + round-trip d'un
  mot de passe hostile via var_export) et `SetupCsrfHelpersTest`
  (génération/stable, champ caché, acceptation/rejet du jeton).

## [v0.29.9] — 2026-10-17

### Changed

- **Dette 19 (#99)** : `AcquisitionLineController`, **dernier contrôleur
  migré Vague 11** — les 7 `new` en dur (`AcquisitionLigneManager`,
  `CategorieManager`, `AcquisitionManager`, `AcquisitionProcess` dans
  `modifyLine()`/`deleteLine()`/validator) sont remplacés par 4
  factories `protected` (pattern des 16 autres contrôleurs). Vérifié
  par grep exhaustif : tous les `new XxxManager()/Process` restants
  dans `app/Controller/` vivent désormais dans des corps de factory.
  Iso-comportement strict.

### Added

- **Tests** : 6 tests Unit (`AcquisitionLineControllerTest` +
  `TestableAcquisitionLineController`) — modification réussie
  (save + redirection, `categorie_process` injecté), refus si
  acquisition validée, ré-affichage du formulaire avec erreurs,
  suppression réussie, refus si équipements générés, garde ROLE_ADMIN.

## [v0.29.8] — 2026-10-17

### Fixed

- **Dette 21 (#102)** : `AppUserAuthController` — deux bugs de sortie
  HTTP, correctifs documentés :
  - `login()` appelait `$response->send()` sans `return` puis continuait
    : le formulaire de login était rendu **en plus** de la redirection
    (double sortie, warnings « headers already sent »). Désormais
    `return new RedirectResponse('.')`.
  - `logout()` appelait `$response->send()` puis retournait `null` → le
    dispatcher exécutait `send()` sur `null` (**Error fatale**, masquée
    car le header Location partait avant le crash). Désormais
    `return new RedirectResponse('/')`.
  - `$_SERVER['REMOTE_ADDR']` migré vers `$request->server->get()`
    (dernière superglobale de lecture dans les contrôleurs).
  - Types de retour `: Response` ajoutés sur `login()`/`logout()`.

### Changed

- **Tests** : 5 tests Unit ajoutés (`AppUserAuthControllerTest` +
  `TestableAppUserAuthController`) — rendu GET, succès POST →
  redirection (avec régénération du token CSRF), échec → erreur
  affichée, CSRF invalide → authenticator jamais appelé, logout →
  redirection + session vidée. Factory `authenticator()` extraite
  (pattern Vague 11, mockable).

## [v0.29.7] — 2026-10-17

### Fixed

- **Dette 15 (#100)** : `JournalController::index()` — dernier contrôleur
  à lire `$_GET` directement et à refuser le `Request` du dispatcher.
  Signature migrée en `index(Request $request)` avec lecture des
  filtres via `$request->query` (valeurs et défauts strictement
  identiques). `index()` est désormais testable en Unit.

### Changed

- **Tests** : 3 tests Unit ajoutés (`JournalControllerIndexTest`) —
  filtres capturés depuis la query string, défauts sans paramètres,
  redirection anonyme vers `/se_connecter` (caractérisation).
  ⚠️ Sous-point de l'audit écarté documenté : la garde
  `if (!isGranted) redirectTo(/se_connecter)` est conservée
  (iso-comportement ; `deniAccessUnlessGranted` renverrait vers `/`,
  régression UX partagée avec `voir()`/`pdf()` et
  `IndexController::index()`).

## [v0.29.6] — 2026-10-17

### Fixed

- **Dette 16 (#101)** : `IndexController::systemSettings()` lisait la
  config SMTP via `getenv() ?: $_ENV` — l'environnement du **processus**,
  pouvant afficher des valeurs différentes de `.env.local.php` (le
  fichier réellement utilisé par MailerService #50c et bootstrap).
  Lecture unifiée via `ConfigProvider` (même garde fichier
  absent/illisible → chaînes vides, iso-comportement) ; la lecture
  ROOT_URL (#59) en profite (un seul ConfigProvider au lieu de deux).
- **Dette 17 (#101)** : `AppUpdateController::perform()` construisait
  le DSN PDO depuis `$_ENV['DB_*']` — dernier accès direct à `$_ENV`
  pour PDO. Extraction des factories protégées `databasePdo()` /
  `databaseDsn()` alimentées par `configProvider()`. Iso-comportement
  (bootstrap alimente `$_ENV` depuis le même fichier) ; bonus
  testabilité : la construction du DSN est vérifiable en Unit.

### Changed

- **Tests** : 4 tests Unit ajoutés — `IndexControllerSystemSettingsTest`
  (valeurs rendues depuis ConfigProvider, repli fichier illisible) et
  `AppUpdateDatabasePdoTest` (DSN + credentials issus de ConfigProvider,
  connexion court-circuitée). `TestableIndexController` et
  `TestableAppUpdateController` acceptent un `ConfigProvider` injecté.

## [v0.29.5] — 2026-10-17

### Security

- **Dette 22 (#104)** : `/guide` désormais réservé aux utilisateurs
  connectés. Décision produit du 2026-10-17 : la page était jusqu'ici
  la seule ressource publique hors authentification (atteignable
  anonymement via le lien du layout sur la page « mot de passe
  oublié »). Garde `deniAccessUnlessGranted('ROLE_USER')` dans
  `GuideController::index()` ; le lien de navigation n'apparaît plus
  aux anonymes ; le commentaire « public ? à vérifier » de routes.php
  est tranché.

### Changed

- **Tests** : `test_guide_is_publicly_accessible` remplacé par
  `test_guide_redirects_anonymous_to_login` (302 → /) ;
  `/guide` retiré de `tests/public_routes.php` avec note explicative ;
  2 tests Unit ajoutés (`GuideControllerTest` : refus anonyme →
  `AccessDeniedException`, rendu pour un utilisateur connecté) via
  `TestableGuideController`.

## [v0.29.4] — 2026-10-17

Suite à l'audit externe du 2026-10-16 (re-vérifié ligne à ligne contre
le code courant) et sa revue croisée. Dettes 15-22 documentées dans
`docs/REPRISE.md`.

### Removed

- **Dette 18 (#105)** : `Engine\DatabaseConnection` supprimée — classe
  legacy (dernier `$_ENV` direct pour PDO), zéro appelant hors
  d'elle-même. Suppression figée par
  `tests/Unit/Engine/DatabaseConnectionRemovedTest.php`.
- **Templates email orphelins** : `templates/email/account_validation.twig`
  et `templates/email/user_reset_password.twig` — aucun `render()` dans
  le code (vérifié par grep). Seul `email/reset_password.twig` est
  utilisé ; `email_layout.twig` conservé (étendu par celui-ci).

### Fixed

- **Dette 20 (#103)** : `@deprecated` trompeurs retirés de
  `UtilisateurController::edit()` et `::delete()` — méthodes actives
  servies par des routes vivantes (`/admin/utilisateurs/nouveau`, route
  DELETE). Remplacés par de vrais docblocks.

## [v0.29.3] — 2026-10-16

### Changed

- **`IndexController::updateSmtp()` renommée `updateSystemSettings()`
(#97, Dette 1 soldée).** L'action gère SMTP **et** ROOT_URL depuis #59 :
le nom est enfin raccord. Route canonique `POST /update-system-settings`
; l'ancienne `/update-smtp` est conservée en **alias** (double mapping
POST vers la même action — une redirection perdrait le corps POST) pour
ne pas casser les bookmarks. Formulaire `system_settings.twig` mis à
jour. 1 test Integration ajouté (route canonique) ; les 7 tests
existants continuent de couvrir l'alias historique.
- **`EnvironmentFileParser::setAll()` — une écriture pour N clés (#98,
Dette 2 soldée).** `set()` réécrivait le fichier à chaque appel :
`updateSystemSettings()` faisait 3-4 écritures disque successives
(MAILER_DSN, MAILER_FROM, MAILER_NAME, ± ROOT_URL) → désormais **1
seule** via `setAll()`. `_dump()` passé `protected` pour permettre le
comptage d'écritures en test (pattern projet). 3 tests Unit ajoutés
(clés en majuscules, préservation des entrées, 1 dump pour 4 clés).

## [v0.29.1] — 2026-10-16

### Removed

- **`QrCodeReader` supprimé — classe entièrement morte (#96).** Zéro
appelant pour `read()`, `readAsBase64()`, `exists()` et
`getFilePath()` ; la factory `qrCodeReader()` de
`QrRedirectController` n'était elle-même jamais appelée. C'est dans
`read($outputDirectly: true)` que vivait le **dernier `header()` +
`exit` du projet** : `app/` est désormais intégralement sur objets
`Response` (seuls `exit()` restants : le garde-fou d'installation et
le helper de debug `dd()` de `bootstrap.php`, hors dispatcher).
Suppression figée par les tests (`QrRedirectControllerTest`).

## [v0.29.0] — 2026-10-16

### Changed

- **`QrRedirectController` : `header()` + `exit` → objets `Response`
(#95, Dette 13 soldée).** Les 7 actions (`redirect`, `choicePage`,
`generateQr`, `downloadQr`, `viewQr`, `saveQr`, `apiGenerateQr`)
retournent désormais `RedirectResponse` / `Response` / `JsonResponse` —
le `->send()` est fait par le dispatcher (`public/index.php`), comme
partout ailleurs. **Les actions sont désormais testables en Unit** :
12 tests ajoutés (`QrRedirectControllerActionsTest`) couvrant les
aiguillages de `redirect()` (id absent, équipement inconnu + flash,
utilisateur non connecté, sans contrôle, ligne existante, ligne créée
après ajout) et les 400/404 JSON de `saveQr`/`apiGenerateQr`/
`generateQr`/`choicePage`.
- Extraction de l'id de route factorisée (`extractId()`, 7 copies).
- Factory `utilisateurManager()` retirée : elle ne servait qu'à
`getUtilisateurById()`, code mort supprimé en #94.
- `error_log()` de debug retirés de `generateQr()` et
`findControleEnCours()` (bruit) ; seuls les logs d'erreur réels sont
conservés.

## [v0.28.3] — 2026-10-16

### Fixed

- **Messages flash des écrans QR silencieusement perdus (#94, Dette
12).** `QrRedirectController::addFlash()` testait
`method_exists($this->session, 'addFlashBag')` — méthode absente de
`Epiclub\Engine\Session`, donc toujours fausse — puis écrivait dans
`$_SESSION['flash_bag']`, une clé jamais lue par les templates (qui
consomment `session.getFlashBag.all`). « Équipement non trouvé » et
consorts n'étaient jamais affichés. Alignement sur le reste du projet :
`getFlashBag()->add()`.

### Removed

- **`QrRedirectController::getControleById()` et
`getUtilisateurById()` supprimées (#94, Dette 12 soldée).** Chaînes
`method_exists($manager, 'find'|'findId'|'getById')` fragiles —
et surtout **code mort** : zéro appel dans tout le projet (méthodes
privées, aucun appelant interne). 2 tests Unit ajoutés (flash →
FlashBag Symfony, suppression figée).

## [v0.28.2] — 2026-10-16

### Security

- **`UtilisateurManager::findAll()` projeté sur `PUBLIC_FIELDS` (#93,
Dette 8 étendue).** La liste des utilisateurs ne ramène plus
`password` (hash), `reset_token`, `reset_token_expires`,
`reset_email_sent_at`, `last_activity` ni `controle_en_cours_id` —
fin du `SELECT *` qui exposait le hash de mot de passe aux vues Twig.
Consommateurs audités : `UtilisateurController::list()` (id, nom,
prenom, username, email, role), `isLastSuperAdmin()` (id, role),
`ControleController` (contrôleurs : id, nom, prenom) — tous couverts
par `PUBLIC_FIELDS`. Les flux d'édition passent par `findId()`, sans
ré-enregistrement d'une ligne `findAll()`. 2 tests Unit
(`UtilisateurManagerFindAllTest`).
- **Audit `findAll()` des autres Managers (#93)** : `categorie`,
`emplacement`, `fournisseur`, `acquisition`, `club_equipement`,
`controle` consomment toutes leurs colonnes dans les templates ou
l'hydratation PHP (sous-objets `equipement.categorie`,
`acquisition.fournisseur`, …) — pas de projection possible sans perte
fonctionnelle, `SELECT *` justifié et documenté.

## [v0.28.1] — 2026-10-16

### Changed

- **Migration des 4 derniers Managers aux écritures génériques (#92,
fin de la Vague 15 pour les `save()`).** `UtilisateurManager` aligné
sur `filteredInsert()`/`filteredUpdate()` (son SQL dynamique fait
désormais doublon) ; `ClubManager` migré avec `id=1` forcé en `_patch`
(singleton, iso-comportement du `WHERE id=1` littéral) ;
`AcquisitionLigneManager` migré en conservant les règles métier
(`equipements_generes` toujours forcé à 0 à la création,
`regrouper_en_lot ?? 0`, traduction duplicate key 1062 →
`DuplicateReferenceException`) ; `EquipementManager` migré en
conservant ses 9 coercitions `??` (un `null` explicite retombe sur
`0`/`1`/`null` comme avant). `tableName()` ajouté à `ClubManager` et
`AcquisitionLigneManager`. **Tous les `_create`/`_patch` du projet
passent désormais par les helpers #91.**

### Added

- **7 tests de caractérisation `save()`** (#92) :
`EquipementManagerSaveTest` (coercitions historiques, `null` explicite,
UPDATE partiel) et `AcquisitionLigneManagerSaveTest` (forçage
`equipements_generes=0`, traduction duplicate key INSERT/UPDATE —
PDOException construite par réflexion pour porter le SQLSTATE
`'23000'` en chaîne comme le driver).

## [v0.28.0] — 2026-10-16

### Added

- **`AbstractManager::filteredInsert()` / `filteredUpdate()` — écritures
génériques factorisées (Vague 15, #91).** Les `_create()`/`_patch()`
quasi identiques des Managers sont remplacés par deux helpers protégés :
SQL construit dynamiquement à partir des champs fournis (même approche
que `UtilisateurManager`), filtrage par liste de champs autorisés,
défauts via `array_merge`, table via le hook `tableName()` (#87),
validation des noms de colonnes (regex #68), gardes `RuntimeException`
(aucun champ valide, id manquant). **9 tests Unit** sur les helpers.
- 7 Managers migrés : `AcquisitionManager`, `CategorieManager`
(défauts préservés), `ControleManager`, `ControleLigneManager`,
`FournisseurManager`, `EmplacementManager`, `EquipementControleManager`.
`tableName()` ajouté à `ControleManager` et `ControleLigneManager`.
Hors périmètre (ticket suivant) : `ClubManager` (`WHERE id=1`),
`AcquisitionLigneManager` (valeur forcée + duplicate key),
`EquipementManager` (9 défauts + remplissage null), `UtilisateurManager`
(déjà dynamique).

### Changed

- **Changement de comportement documenté (#91)** — les `_create()` et
`_patch()` qui exécutaient le tableau brut filtrent désormais les clés :
une clé supplémentaire est ignorée au lieu de lever une PDOException
« Invalid parameter number » ; et le `_patch` dynamique permet la mise
à jour partielle (auparavant un champ manquant levait HY093), aligné
sur le contrat de `UtilisateurManager::_patch`. Les fixtures de 4 tests
de caractérisation #90 (Emplacement, EquipementControle) utilisaient
des clés arbitraires impossibles en production : corrigées avec les
vraies colonnes.

## [v0.27.3] — 2026-10-15

### Added

- **Caractérisation des `save()` — 11 tests** sur les 5 Managers du
ticket #88 (ClubManager, ControleManager, ControleLigneManager,
EmplacementManager, EquipementControleManager) : chemin INSERT
(sans `id` → `INSERT INTO` + `lastInsertId`), chemin UPDATE (avec
`id` → `UPDATE`), filtrage des champs non autorisés par `_patch`,
défaut `hash_remarques = null` sur le `_create` de ControleManager.
Tests de caractérisation purs : verts du premier run, ils figent le
contrat des requêtes d'écriture avant toute factorisation éventuelle.

## [v0.27.2] — 2026-10-15

### Changed

- **Contrat `findId()` uniformisé — divergence #88 corrigée.**
`ControleManager::findId()` et `ControleLigneManager::findId()`
retournaient le `fetch()` brut (`false` quand l'enregistrement est
absent), contrairement à tous les autres Managers (`null`). Désormais
`?: null` partout. Iso-comportement vérifié : tous les appelants
testent `!$controle` / `!$ligne` (falsy — `false` et `null` se
comportent identiquement). Tests de caractérisation #88 mis à jour.

## [v0.27.1] — 2026-10-15

### Added

- **Couverture Unit des Managers auparavant non testés — 17 tests de
caractérisation** (SQL capturé par mock PDO, style `TestableXxx`) :
  - `ClubManagerTest` : `findParameters()` (singleton `club` id=1,
    `?: null`).
  - `ControleManagerFindTest` : `findAll()` (LEFT JOIN utilisateur,
    ordre `date_debut DESC` par défaut, LIMIT/OFFSET),
    `findId()` — **caractérisé : retourne `fetch()` brut (false), pas
    null**, divergence assumée avec les autres Managers — et
    `findActiveByUser()`.
  - `ControleLigneManagerFindTest` : `findByControle()` (JOIN
    club_equipement), `findByEquipement()` (JOIN controle, statut),
    `findByControleAndEquipement()` (`?: null`), `findId()` (fetch()
    brut, même divergence).
  - `EmplacementManagerFindTest` : `findAll()`, `findId()`,
    `hasEquipements()`.
  - `EquipementControleManagerFindTest` : `findAll()`, `findId()`.
- 5 sous-classes de test `Testable{Club,Controle,ControleLigne,
Emplacement,EquipementControle}Manager` (injection PDO mockée).

### Notes

- Tests de caractérisation purs (aucun refactor associé) : verts dès
le premier run, ils figent le contrat avant les futures vagues.
- Divergence documentée à traiter en ticket dédié si souhaité :
`ControleManager::findId()` et `ControleLigneManager::findId()`
retournent `false` quand l'enregistrement est absent, alors que tous
les autres Managers retournent `null`.

## [v0.27.0] — 2026-10-15

### Changed

- **`AbstractManager::findOneByCriteria()` générique — factorisation
des 7 copies dupliquées.** Les Managers Utilisateur, Fournisseur,
Emplacement, Categorie et EquipementControle avaient une copie à
l'identique de la recherche par critères d'égalité ; ils déclarent
désormais uniquement `protected function tableName(): string`.
`AbstractManager` expose aussi le hook `baseWhereClause()` (filtre
WHERE permanent) :
  - `EquipementManager` migre son `deleted_at IS NULL` (soft delete)
    sur ce hook — iso-comportement strict.
  - `AcquisitionManager` surcharge la méthode pour conserver
    l'hydratation `fournisseur` / `redacteur` (projection publique,
    Dette 8) en appelant `parent::findOneByCriteria()`.
  - Manager sans `tableName()` → `RuntimeException` explicite au lieu
    d'une erreur SQL opaque.

### Fixed

- **Injection SQL potentielle dans `EquipementManager::findOneByCriteria()`**
: les clés du tableau `$criteria` étaient interpolées dans le SQL sans
validation (contrairement aux autres Managers qui utilisent
`buildWhereClause()` depuis #68). Désormais validées par regex —
colonne invalide → `InvalidArgumentException`. Non démontré
exploitable en l'état (tous les appelants passent des clés en dur),
mais surface fermée.

### Added

- `AbstractManagerFindOneByCriteriaTest` (7 tests Unit) :
caractérisation du contrat générique (SQL exact, `?: null`, colonne
invalide, `tableName()` absent, combinaison `baseWhereClause()` +
critères).

## [v0.26.1] — 2026-10-15

### Changed

- **Dette 4 soldée — fin des annotations docblock `@dataProvider`.**
Dernier usage retiré (`ControleControllerHandlersTest`, qui portait
déjà l'attribut `#[DataProvider]` en doublon). Toute la suite utilise
désormais l'attribut natif PHPUnit 11 — `--display-deprecations` ne
rapporte plus rien.

## [v0.26.0] — 2026-10-15

### Security

- **Dette 9 soldée — intégrité référentielle `acquisition` /
`acquisition_ligne`.** Aucune contrainte FOREIGN KEY n'existait sur
ces tables : rien n'empêchait un `fournisseur_id = 999999` ou un
`categorie_id = 999999` orphelin (d'où les `?? null` défensifs de
#71/#72/#79, réellement atteignables). Migration
`005_foreign_keys.sql` :
  - `fk_acquisition_fournisseur` → `fournisseur(id)` — RESTRICT
  - `fk_acquisition_saisie_par` → `utilisateur(id)` — RESTRICT
  - `fk_acquisition_ligne_acquisition` → `acquisition(id)` —
    **ON DELETE CASCADE** (les lignes n'ont pas d'existence
    indépendante ; le contrôleur supprime déjà les lignes avant
    l'acquisition, CASCADE est un filet de sécurité)
  - `fk_acquisition_ligne_categorie` → `categorie(id)` — RESTRICT
  Purge automatique dans la migration des lignes d'acquisition
  orphelines (inaccessibles applicativement) ; contrôles préalables
  documentés en tête de fichier pour les acquisitions orphelines
  (l'ALTER échoue franchement si des données violent la contrainte).

### Fixed

- **Suppression de catégorie référencée par des lignes d'acquisition**
: créait des lignes orphelines (garde `hasEquipements()` existante,
mais aucune garde côté lignes). Ajout de
`CategorieManager::hasLignesAcquisition()` + refus propre dans le
contrôleur (flash d'erreur au lieu d'un orphelin silencieux, et d'un
500 une fois la FK en place).
- **Suppression d'utilisateur ayant saisi des acquisitions** : même
trait. Ajout de `UtilisateurManager::hasAcquisitionsSaisies()` +
garde dans le contrôleur. (`FournisseurManager::hasAcquisitions()`
existait déjà.)

### Added

- `ForeignKeysIntegrationTest` : les 4 FK vérifiées via
information_schema (cible + DELETE_RULE). Skippé si MySQL
indisponible ou si la migration 005 n'est pas encore appliquée.
- `CategorieManagerHasLignesAcquisitionTest` (2 tests Unit),
  `UtilisateurManagerHasAcquisitionsSaisiesTest` (2 tests Unit).
- `AcquisitionLigneManagerFindIdIntegrationTest` : le cas « catégorie
orpheline » (inatteignable depuis la migration 005) devient un test
du refus d'insertion par la contrainte FK. Les `?? null` défensifs
restent couverts en Unit.

## [v0.25.4] — 2026-10-15

### Security

- **Dette 8 soldée — exposition du hash de mot de passe dans
`redacteur`.** `AcquisitionManager::findAll()`, `findId()` et
`findOneByCriteria()` hydrataient `redacteur` via
`UtilisateurManager::findIds()` / `findId()` (SELECT *) : les vues
Twig d'acquisition recevaient `password`, `reset_token`,
`reset_token_expires` et `reset_email_sent_at`. Nouvelle projection
publique `UtilisateurManager::PUBLIC_FIELDS` +
`findPublicId()` / `findPublicIds()` (id, nom, prenom, username,
email, role, date_creation — colonnes en dur, pas d'injection
possible) ; les trois points d'hydratation de `redacteur` sont
migrés. `findId()` / `findIds()` (SELECT *) restent disponibles
pour la logique interne (authentification) et sont documentés
comme tels.

### Added

- `UtilisateurManagerFindPublicTest` (5 tests Unit, 30 assertions) :
preuve par capture du SQL que la projection exclut les colonnes
sensibles ; constante `PUBLIC_FIELDS` contrôlée.
- `AcquisitionManagerFindAllIntegrationTest` : 1 test Integration
prouvant sur base réelle que `redacteur` ne contient aucune colonne
sensible. `AcquisitionManagerFindAllTest` : le mock utilisateur
cible désormais `findPublicIds()` (régression si `findIds()`
SELECT * rappelé).

## [v0.25.3] — 2026-10-15

### Fixed

- **`JournalManager::getControlesClotures()` — bornage de la pagination**
(Dette 7) : `limit &lt;= 0` produisait `LIMIT -5 OFFSET 0` (erreur MySQL
500), `limit = 0` un `DivisionByZeroError` dans `ceil($total / $limit)`
(prouvé en test), et `page &lt; 1` un offset négatif. Désormais
`limit &lt; 1` → `DEFAULT_LIMIT` (10), `page &lt; 1` → `DEFAULT_PAGE` (1).
Paramètres injectables par l'URL (`$_GET['limit']`, `$_GET['page']`)
→ réellement atteignables.
⚠️ Divergence assumée avec `AbstractManager::buildLimitClause()`
(`limit &lt;= 0` = pas de limite) : la pagination exige une limite
positive pour `totalPages`.
- **`JournalManager::buildOrderByClause()` — tri multi-colonnes**
(Dette 7) : `order_by='controleur'` générait `'u.nom, u.prenom ASC'`
où l'`ASC` ne s'appliquait qu'à `u.prenom` (`u.nom` en ASC implicite).
La direction est désormais appliquée à chaque colonne :
`'u.nom ASC, u.prenom ASC'`.

### Added

- `JournalManagerTest` Bloc D : 6 cas de bornage limit/page
(dataProvider, valeurs bindées capturées via `bindValue`).
Bloc B mis à jour pour le tri multi-colonnes.

### Notes

- Suite Unit : 379 tests verts, 913 assertions (vs 373/877).
- Suite Integration : 102 tests verts.
- Dette 7 soldée.

## [v0.25.2] — 2026-10-14

### Changed

- **`AbstractManager::configProvider()`** : nouvelle factory
  `protected` alignée sur `AbstractController::configProvider()`
  (#50a / #78). Les sous-classes de test peuvent la surcharger
  pour injecter un `ConfigProvider` pré-rempli.
- **`EquipementManager::encryptionService()`** utilise désormais
  `$this->configProvider()` (héritée d'`AbstractManager`) au lieu
  de `new ConfigProvider(__DIR__ . '/../../.env.local.php')` en dur.
  Import `ConfigProvider` retiré (orphelin). Dette 6 soldée.

### Added

- `TestableEquipementManager` (sous-classe de test, injecte un PDO mocké).
- `EquipementManagerEncryptionServiceTest` (2 tests Unit) : contrat
  de `configProvider()` sur `AbstractManager`, instanciation
  d'`EncryptionService` via la factory.

### Notes

- Suite Unit : 373 tests verts, 877 assertions (vs 371/874).

## [v0.25.1] — 2026-10-14

### Fixed

- **7 tests Integration `IndexControllerRootUrlTest` en échec** :
  `admin` en base de test n'a que `ROLE_ADMIN`, alors que
  `/admin/system-settings` et `/admin/update` exigent
  `ROLE_SUPER_ADMIN`. Ajout d'une fixture dans
  `AbstractControllerTestCase::setUp()` qui promeut `admin` en
  `ROLE_SUPER_ADMIN` avant chaque test. Idempotent, robuste aux
  nouvelles bases de test.

### Changed

- **`tests/Domain/` supprimé** : le seul fichier
  (`AcquisitionValidatorTest.php`) est déplacé vers
  `tests/Unit/Domain/`. La config `phpunit.xml` n'a plus qu'une
  seule entrée pour la suite Unit (`tests/Unit/`). Uniformise la
  nomenclature des tests.

### Notes

- Suite Unit : 371 tests verts.
- Suite Integration : 102 tests verts (0 failure, vs 7 avant).
- Dette 3 (admin en `ROLE_SUPER_ADMIN`) est **soldée** : la promotion
  est désormais automatique côté test, plus besoin de la faire
  manuellement en base.

## [v0.25.0] — 2026-10-14

### Added

- **Factory `AcquisitionManager::fournisseurManager()`** et
  **`AcquisitionManager::utilisateurManager()`** — mockables en test
  Unit. Alignent `findAll()`, `findId()` et `findOneByCriteria()` sur
  le pattern Vague 11.
- **Factory `AcquisitionLigneManager::categorieManager()`** — mockable
  en test Unit. Aligne `findByAcquisition()` (#72) et `findId()` (#79).
- **Surcharges correspondantes** dans `TestableAcquisitionManager` et
  `TestableAcquisitionLigneManager` (`withFournisseurManager()`,
  `withUtilisateurManager()`, `withCategorieManager()`).
- **Nouveau test Unit `AcquisitionLigneManagerFindIdTest`** (3 tests) :
  vérifie `fi ndId()` ligne trouvée, ligne introuvable, FK orpheline.

### Changed

- `AcquisitionManager::findAll()`, `findId()` et `findOneByCriteria()`
  utilisent désormais les factories `$this->fournisseurManager()` et
  `$this->utilisateurManager()` au lieu de `new ...()` en dur.
- `AcquisitionLigneManager::findByAcquisition()` et `findId()` idem
  avec `$this->categorieManager()`.
- `AcquisitionManagerFindAllTest` : 2 tests renforcés (comptage de
  requêtes + vérification des valeurs), 1 test ajouté.

### Notes

- **Dette 10 soldée.** Le comptage de requêtes est désormais testable
  en Unit. Les optimisations #71 (2N+1 → 3), #72 (N+1 → 2) et
  #79 (2 → 1) sont maintenant vérifiables par test Unit, plus seulement
  par lecture du code.

### Fixed

- Aucun bug corrigé.

### Removed

- Aucune suppression.

## [v0.24.2] — 2026-10-14

### Changed

- `AcquisitionLigneManager::findId()` : 2 requêtes → 1 requête via
  `CategorieManager::findIds([$id])`. Alignement sur le pattern
  `findByAcquisition()` (#72). Iso-comportement strict (FK orpheline
  → `categorie === null` conservé). Dette 11 soldée.

### Tests

- `DatabaseFixture::createCategorie()` ajouté (avec suffixe aléatoire
  pour éviter les collisions sur `libelle` UNIQUE).
- `DatabaseFixture::cleanupTestData()` : cleanup des catégories
  préfixées `TEST-`.
- 3 tests Integration de caractérisation dans
`AcquisitionLigneManagerFindIdIntegrationTest`.

### Notes

- Le comptage de requêtes en test n'est pas réalisable tant que
  `AbstractManager::__construct()` ouvre sa propre connexion PDO :
  un `CountingPdo` injecté dans un Manager ne capte pas les requêtes
  des Managers instanciés en dur. Le gain est donc prouvé par lecture
  du code, pas par test. Déblocage prévu par Dette 10.

## [v0.24.1] — 2026-10-14

### Changed

- Factorisation de la factory `encryptionService()` dans
  `AbstractController`. Auparavant dupliquée à l'identique dans
  `ControleController` (#50b) et `JournalController` (#70), elle est
  désormais héritée par les 17 contrôleurs de l'application. Dette 5
  soldée. Aucun changement de comportement observable.

## [v0.24.0] — 2026-10-14

### Removed

- Routes mortes `/mon_compte` et `/creer_compte` supprimées
  (`AppUserRegisterController::account()` et `::edit()`), ainsi que
  leur déclaration dans `ressources/routes.php`. Ces routes rendaient
  des templates inexistants (`user_account.twig`, `user_register.twig`)
  → 500 si tapées directement. Aucune référence dans l'UI, les
  templates, ou les emails. Doublons fonctionnels de
  `UtilisateurController` (qui utilise les vrais templates
  `utilisateur_show.twig` / `utilisateur_form.twig`). Dette 14 soldée.

## [0.23.0] — 2026-10-14

### Added (tests)

- **`tests/Unit/Controller/AppUserRegisterControllerTest.php`** :
  5 tests Unit sur les méthodes GET d'`AppUserRegisterController`
  qui n'étaient pas couvertes par `HandlersTest` (qui couvre les POST) :
- `account()` : garde `ROLE_USER` (accès refusé + flash) ;
- `edit()` : garde `ROLE_ADMIN` (accès refusé + flash) ;
- `forgotPassword()` GET : rendu du formulaire (200) ;
- `forgotPasswordConfirm()` : rendu de la page de confirmation (200) ;
- `resetPassword()` GET avec token valide : rendu du formulaire (200)
  (token manquant/invalide/expiré déjà couverts par `HandlersTest`).

### Notes

- ⚠️ **Périmètre limité** : les rendus de `account()` et `edit()`
  **ne sont pas testés** car les templates `user_account.twig` et
  `user_register.twig` n'existent pas (cf. Dette 14). Seules les
  gardes d'accès sont testées.
- **Dette 14 documentée** : les routes `/mon_compte` et
  `/creer_compte` sont déclarées dans `ressources/routes.php` mais
  rendent des templates manquants (renommés en `utilisateur_show.twig`
  et `utilisateur_form.twig`). Bug **dormant** : aucune référence
  dans l'UI ni les emails. Ticket #77 à ouvrir (corriger ou supprimer).

## [0.22.1] — 2026-10-13

### Fixed

- **#75 — `QrRedirectController::choicePage()`** : chemin du template
`choice_page.twig` corrigé en `qr/choice_page.twig`.
Le template existe dans `templates/qr/` mais le `render()` le
cherchait à la racine de `templates/`, produisant une
`Twig\Error\LoaderError: Unable to find template "choice_page.twig"`.
Symptôme : 500 à l'utilisateur sur la route `/qr/choix/{id}`.
Détecté en test manuel navigateur après #73.

### Added (tests)

- **`tests/Integration/Controller/QrRedirectControllerChoicePageTest.php`** :
test Integration `GET /qr/choix/{id}` → 200 + présence de la
référence et du libellé de l'équipement dans la page.
- **`DatabaseFixture::createEquipement()`** : helper pour créer un
équipement de test (acquisition + catégorie + référence uniques).
- **`DatabaseFixture::cleanupTestData()`** étendu : nettoyage des
équipements avec `reference LIKE 'TEST-%'` (filet de sécurité).

### Notes

- **Cause racine** : le template a probablement été déplacé dans
`templates/qr/` lors d'un rangement, mais le `render()` n'a pas
suivi. `choicePage()` retourne une `Response` normale (pas de
`header()` + `exit`), donc elle aurait pu être testée en Unit —
mais elle dépend de Twig et de la BDD, ce qui la place côté
Integration.
- **Dette 13 inchangée** : les autres méthodes publiques de
`QrRedirectController` (`redirect`, `generateQr`, `downloadQr`,
`viewQr`, `saveQr`, `apiGenerateQr`) utilisent toujours
`header()` + `exit`.

## [0.22.0] — 2026-10-13

### Changed

- **#74 — `IndexController` : rattrapage Vague 11.**
Deux dépendances instanciées en dur (`EnvironmentFileParser`,
`MailerService`) sont désormais fournies par des factories
`protected` mockables en test Unit (pattern Vague 11, aligné sur
`QrRedirectController` #73, `JournalController` #70).

Aucun changement observable : les routes, templates, flux HTTP et
la logique métier sont inchangés.

### Added (tests)

- **`tests/Unit/Controller/IndexControllerTest.php`** : 5 tests Unit
couvrant :
- `index()` : redirection vers `/se_connecter` si non authentifié,
vers `/tableau_de_bord` sinon ;
- `dashboard()` : rendu du template `tableau_de_bord.twig`
(statut 200 + contenu non vide — **pas d'assertion sur le HTML**,
cf. Points de vigilance) ;
- `updateSmtp()` : rejet si champs SMTP obligatoires vides (flash
error + redirect), rejet si `ROOT_URL` invalide (flash error +
redirect) — **branches non couvertes par les 7 tests Integration
`IndexControllerRootUrlTest`**.
- **`tests/Unit/Controller/Support/TestableIndexController.php`** :
sous-classe de test (pattern Vague 14) qui
- appelle le **vrai** `parent::__construct()` ;
- surcharge `updateLastActivity()` en no-op ;
- surcharge `validateCsrf()` en no-op (CSRF testé isolément dans
`CsrfValidatorTest`) ;
- injecte un mock `EnvironmentFileParser` et/ou
`MailerServiceInterface` via surcharge des factories.

### Notes

- ⚠️ **Périmètre limité** :
- `systemSettings()` n'est pas testé en Unit : couvert en
Integration (`IndexControllerRootUrlTest`, 7 tests) ;
- `testMail()` n'est pas testé en Unit : effet de bord réseau
(SMTP), à tester manuellement ou en Integration.
- `MailerServiceInterface` (Vague 8) permet de mocker `MailerService`
en Unit si on veut étendre la couverture à `testMail()` plus tard.

## [0.21.0] — 2026-10-13

### Changed

- **#73 — `QrRedirectController` : rattrapage Vague 11.**
Les 6 dépendances (`EquipementManager`, `ControleManager`,
`ControleLigneManager`, `UtilisateurManager`, `QrCodeGenerator`,
`QrCodeReader`) étaient instanciées en dur dans le constructeur
(6 `new`), ouvrant 4 connexions PDO à chaque instanciation.
Elles sont désormais fournies par des factories `protected`
mockables en test Unit (pattern Vague 11, aligné sur
`EquipementController`, `ControleController`, `AcquisitionController`).

Le constructeur ne fait plus que `parent::__construct($session)`.
Aucun changement observable : les routes, templates, flux HTTP et
logique métier sont inchangés.

### Added (tests)

- **`tests/Unit/Controller/QrRedirectControllerTest.php`** : 4 tests
Unit couvrant :
- `testConstructDoesNotOpenPdo` : instanciation sans `new XxxManager()`,
aucun PDO ouvert ;
- `testEquipementManagerFactoryReturnsInjectedMock` : la factory
`equipementManager()` retourne bien le mock injecté (via réflexion) ;
- `testGetCurrentUserReturnsNullWhenNoUserInSession` ;
- `testGetCurrentUserReturnsUserFromSession`.
- **`tests/Unit/Controller/Support/TestableQrRedirectController.php`** :
sous-classe de test (pattern Vague 14) qui
- appelle le **vrai** `parent::__construct()` ;
- surcharge `updateLastActivity()` en no-op (évite
`new UtilisateurManager()` → PDO) ;
- injecte 4 mocks via surcharge des factories.

### Notes

- ⚠️ **Périmètre limité** : les actions publiques (`redirect()`,
`choicePage()`, `generateQr()`, `downloadQr()`, `viewQr()`,
`saveQr()`, `apiGenerateQr()`) ne sont **pas** testées en Unit
car elles utilisent `header()` + `exit`, ce qui tue le processus
PHP. Un refactor architectural (retour de `Response` au lieu de
`header()` + `exit`) serait nécessaire. Documenté en **Dette 13**
de `docs/REPRISE.md`.
- `QrCodeGenerator` et `QrCodeReader` ne sont pas mockables (pas
d'interface). Ils sont laissés en réel dans le testable, comme
`FactureUploader` dans `TestableAcquisitionController`.

## [0.20.0] — 2026-10-13

### Changed

- **#72 — `AcquisitionLigneManager::findByAcquisition()` : N+1 → 2 requêtes.**
Remplace la boucle `CategorieManager::findId()` par un batch
`findIds()` (`IN (...)`). Pour 100 lignes d'acquisition :
**101 requêtes → 2 requêtes fixes** (ou 1 seule si le résultat
est vide).

Périmètre strict : `findId()` et `findByReference()` restent
inchangés (2 requêtes fixes, pas un N+1).

- **#72 — `AcquisitionLigneManager::delete()`** : suppression du
`new AcquisitionManager()` en dur, remplacé par une factory
`protected acquisitionManager()` (pattern Vague 11). Aucun
changement observable : la logique de refus sur acquisition
validée est inchangée.

Objectif : rendre `AcquisitionManager` mockable dans les tests
Unit de `delete()`.

Iso-comportement strict préservé :
- `isset()` conservé sur `categorie_id` → clé absente si `null` ;
- `?? null` sur le map → FK orpheline = clé présente + valeur
`null` ;
- ordre des lignes inchangé.

### Added

- `CategorieManager::findIds(array $ids): array` — récupération
batch, résultat indexé par `id`, déduplication, `$ids` vide = pas
de requête. Symétrique de `FournisseurManager::findIds()` (#71).

### Tests

- **Unit** : `CategorieManagerFindIdsTest` (3 tests),
`AcquisitionLigneManagerFindByAcquisitionTest` (4 tests),
`AcquisitionLigneManagerDeleteTest` (1 test).
- **Integration** : `AcquisitionLigneManagerFindByAcquisitionIntegrationTest`
(1 test de caractérisation — catégorie existante, catégorie
orpheline).
- Séquence de non-régression : test Integration **vert** sur
HEAD~1 (v0.19.0, ancien `findByAcquisition()`) puis **vert** sur
HEAD (refactor).

### Documentation

- `docs/REPRISE.md` : Dette 9 étendue à `acquisition_ligne`
(absence de FK sur `categorie_id` et `acquisition_id`).
- `docs/REPRISE.md` : Dette 10 étendue à `AcquisitionLigneManager`
(`findByAcquisition()` non testable unitairement sur le nombre de
requêtes).

## [0.19.0] - 2026-10-13

### Changed

- **#71 — `AcquisitionManager::findAll()` : 2N+1 → 3 requêtes.**
Remplace la boucle `findId()` par un batch `findIds()`
(`IN (...)`) sur `FournisseurManager` et `UtilisateurManager`.
Pour 100 acquisitions avec fournisseur + rédacteur :
**201 requêtes → 3 requêtes fixes** (ou 1 seule si le résultat
acquisition est vide).

Périmètre strict : seule `findAll()` est touchée. `findId()` et
`findOneByCriteria()` restent inchangés (3 requêtes fixes, pas un
N+1).

Iso-comportement strict préservé :
- `isset()` conservé sur `fournisseur_id` / `saisie_par` → clé
absente si `null` (comportement historique) ;
- `?? null` sur le map → FK orpheline = clé présente + valeur
`null` (comportement historique de `findId()` qui retournait
`null`) ;
- ordre des acquisitions inchangé.

### Added

- `FournisseurManager::findIds(array $ids): array` — récupération
batch, résultat indexé par `id`, déduplication, `$ids` vide = pas
de requête.
- `UtilisateurManager::findIds(array $ids): array` — idem.

### Tests

- **Unit** : `AcquisitionManagerFindAllTest` (4 tests — early return,
forme du résultat, FK null défensive, FK orpheline),
`FournisseurManagerFindIdsTest` (3 tests),
`UtilisateurManagerFindIdsTest` (3 tests).
- **Integration** : `AcquisitionManagerFindAllIntegrationTest`
(1 test de caractérisation — F+R, FK orpheline ; le cas
`fournisseur_id = NULL` n'est pas testable car la colonne est
`NOT NULL` en base).
- Séquence de non-régression : test Integration **vert** sur
HEAD~1 (v0.18.10, ancien `findAll()`) puis **vert** sur HEAD
(refactor) — preuve d'iso-comportement.

### Documentation

- `REPRISE.md` : Dette 8 (hash de mot de passe exposé dans
`redacteur`), Dette 9 (absence de contraintes FK sur
`acquisition`), Dette 10 (`findAll()` non testable unitairement
sur le nombre de requêtes — instanciation en dur de
`FournisseurManager` / `UtilisateurManager`).

## [Unreleased]

## [v3.1.1] — 2026-11-16

Correctif : filtres de la liste des équipements conservés.

### Fixed

- **Filtres de la liste des équipements perdus au retour.** Après un
  filtrage par le bouton « Appliquer », la consultation d'un équipement
  puis « Retour à la liste » affichait tous les équipements : le bouton
  envoie `action=filter`, que la mémorisation des filtres prenait pour un
  export. Seuls les exports sont désormais ignorés.

## [v3.1.0] — 2026-11-15

Lot sur la fiche contrôle et filtres des listes conservés.

## [0.18.10] — 2026-10-13

### Fixed

- **#70** : `JournalController` levait une `ArgumentCountError` à chaque
instanciation (`new EncryptionService()` sans argument, ligne 23) —
le constructeur d'`EncryptionService` exige un `ConfigProvider` depuis
#50b (v0.18.3). Symptôme : erreur 500 à l'utilisateur sur toute route
du journal (`/journaux`, `/journaux/{id}`, `/journaux/{id}/pdf`).
Détecté en test manuel dans le navigateur, jamais en test automatisé
car `JournalController` n'avait aucun test Unit.
- **Cause racine** : `JournalController` n'avait pas été migré au
pattern #50b/Vague 11. Son constructeur instanciait `JournalManager`
et `EncryptionService` en dur, sans factory mockable — invisible
pour la suite de tests existante.

### Changed

- **#70** : `JournalController` migre au pattern Vague 11 :
- factory `protected journalManager(): JournalManager` ;
- factory `protected encryptionService(): EncryptionService`
(reprend le pattern de `ControleController::encryptionService()`
#50b : `new EncryptionService($this->configProvider())`).
- **#70** : `JournalController::$journalManager` et
`JournalController::$encryptionService` passent de `private` à
`protected` pour être injectables dans `TestableJournalController`.
- Aucun autre changement observable : routes, templates, flux HTTP
et logique métier inchangés.

### Added (tests)

- **`tests/Unit/Controller/JournalControllerTest.php`** : 2 tests Unit
couvrant :
- `testConstructDoesNotThrow` : instanciation du contrôleur via
`TestableJournalController` sans `ArgumentCountError`. **Test rouge
avant fix** (pile d'appel `JournalController.php:23` →
`ArgumentCountError`).
- `testEncryptionServiceFactoryInstantiatesWithConfigProvider` :
la factory `encryptionService()` (appelée via réflexion sur la
classe parente) retourne bien une instance `EncryptionService`.
- **`tests/Unit/Controller/Support/TestableJournalController.php`** :
sous-classe de test qui
- appelle le **vrai** `parent::__construct()` (teste le constructeur
réel, contrairement à certaines sous-classes de la Vague 11 qui
court-circuitaient) ;
- surcharge `updateLastActivity()` en no-op (évite
`new UtilisateurManager()` → PDO) ;
- injecte des mocks `JournalManager` / `EncryptionService` via
surcharge des factories.

### Tests

- Unit : 336 → 338 tests (+2), 794 assertions (inchangées).
- Integration : 7 tests (inchangés, skippés si serveur absent).
- **Total : 338 tests verts, 0 warning, 0 dépréciation.**

### Notes

- **Leçon** : le bug est passé sous le radar parce que
`JournalController` n'avait **aucun test Unit**. Toutes les routes
du journal étaient à 500 depuis v0.18.3 (#50b), soit 7 versions.
Signal fort en faveur de la cible « Tests Unit sur les contrôleurs
non encore couverts » de la Vague 14 (les contrôleurs restants :
`IndexController`, `QrRedirectController`, `AppUpdateController`,
partiellement `AppUserRegisterController`).
- **Dette connexe** : le même bug de factorisation
`encryptionService()` peut se reproduire si `AbstractController`
n'expose pas de factory commune. `ControleController` et
`JournalController` dupliquent maintenant la même factory.
Factorisation à envisager dans un ticket séparé (cf. Dette 5).
- **Dépréciation PHP 8.5** : `ReflectionMethod::setAccessible(true)`
est no-op depuis PHP 8.1 et dépréciée depuis PHP 8.5. Le test
`testEncryptionServiceFactoryInstantiatesWithConfigProvider`
l'utilisait initialement — supprimé (cf. Points de vigilance de
`docs/REPRISE.md`).

## [0.18.9] — 2026-10-13

### Changed

- #69 : `JournalManager` supprime sa méthode privée `getPdo()` (15
lignes) et utilise directement `$this->db` hérité d'`AbstractManager`.
La méthode faisait `property_exists($this, 'pdo')` puis
`property_exists($this, 'db')` puis `method_exists($this,
'getConnection')` — or seule la 2ᵉ branche pouvait matcher, `$pdo` et
`getConnection()` n'ayant jamais existé. Code mort probablement copié
d'un projet où `JournalManager` n'héritait pas d'`AbstractManager`.
- #69 : `JournalManager` extrait une méthode `protected
buildOrderByClause(?string $orderBy, ?string $orderDir): string`
(pure, testable) qui remplace le `switch` + ternaire dans
`getControlesClotures()`. Whitelist explicite via
`const ORDER_BY_WHITELIST` (3 colonnes : `controleur`, `date_debut`,
`date_fin`), aligné sur le pattern `AbstractManager` (#68).
- #69 : direction par défaut `DESC` quand `order_dir` est absent ou
non whitelisté. La casse est normalisée (comparaison en lowercase,
sortie en uppercase).
- Aucun autre changement observable : routes, templates, flux HTTP
et logique métier inchangés.

### Fixed

- #69 : `JournalManager::getControlesClotures()` produisait un SQL
invalide (`ORDER BY c.date_debut DESC ASC`) quand `order_by` était
inconnu **et** `order_dir` non vide. Le `switch` tombait sur le
`default` (`c.date_debut DESC`) puis concaténait ` ASC` ou ` DESC`,
donnant une clause à deux directions. MySQL renvoyait une erreur 500.
Le bug était latent (aucun appelant ne le déclenchait — filtres
whitelistés côté Twig) mais atteignable via manipulation directe de
l'URL ou tout futur appelant.
- #69 : comportement de `order_by='controleur'` avec `order_dir`
absent : avant `u.nom, u.prenom` (MySQL appliquait `ASC` implicitement,
tri par nom croissant — incohérent avec l'intention d'un journal), après
`u.nom, u.prenom DESC` (les plus récents d'abord, cohérent avec le
défaut global `c.date_debut DESC`).

### Added (tests)

- **`tests/Unit/Domain/JournalManagerTest.php`** : 23 tests Unit
couvrant :
- `getPdo()` supprimé (vérification par `method_exists()`) ;
- 20 cas sur `buildOrderByClause()` via `#[DataProvider]` :
nominal, whitelist contrôlé, casse de direction, direction
invalide, colonne inconnue, 3 injections SQL (`'x; DROP TABLE'`,
`"x' OR '1'='1"`) ;
- 3 smoke tests sur `getControlesClotures()` avec PDO mocké :
retour du struct `['data', 'total', 'page', 'limit',
'totalPages']`, clause `ORDER BY` produite via whitelist, fix du
bug sur `order_by` inconnu + `order_dir='asc'`.
- **`tests/Unit/Domain/Support/TestableJournalManager.php`** :
sous-classe de test qui court-circuite `AbstractManager::__construct()`
(pas de PDO réel), expose `buildOrderByClause()` en public et injecte
un PDO mocké dans `$this->db`. **Piège** : la propriété du PDO mocké
est nommée `$mockPdo`, pas `$pdo`, pour ne pas faire matcher
`property_exists($this, 'pdo')` dans `getPdo()` tant que la méthode
n'est pas supprimée.

### Tests

- Unit : 313 → 336 tests (+23), 760 → 792 assertions (+32).
- Integration : 7 tests (inchangés, skippés si serveur absent).
- **Total : 336 tests verts.**

### Notes

- Amendement de la règle EPIClub « iso-comportement strict » : la
règle autorise désormais un fix de bug documenté dans le même commit
que le refactor, à condition qu'il soit isolé, testé (test rouge
d'abord) et documenté dans la section `### Fixed` du CHANGELOG.
C'est le premier ticket qui applique cette exception.
- Restent hors périmètre (tickets séparés si les cas se manifestent
en pratique) : le fix de `'u.nom, u.prenom ASC'` (le `ASC` ne
s'applique qu'à `u.prenom`, ambiguïté multi-colonnes) et le fix de
`limit <= 0` (`LIMIT -5` provoque une erreur MySQL).

## [0.18.8] — 2026-10-13

### Changed

- #68 : `AbstractManager` extrait une méthode `protected
buildWhereClause(array $criteria): array` qui centralise la
construction des clauses WHERE (Vague 14 — refactors Engine).
- #68 : 6 Managers migrés pour utiliser la nouvelle méthode :
`AcquisitionManager`, `CategorieManager`, `EmplacementManager`,
`EquipementControleManager`, `FournisseurManager`,
`UtilisateurManager`. La boucle `foreach` qui construisait
`WHERE col=:col AND col2=:col2` était **dupliquée à l'identique**
dans les 6 `findOneByCriteria()`.
- #68 : objectif — une seule source de vérité pour la clause WHERE,
et validation stricte des noms de colonne (`^[a-zA-Z_][a-zA-Z0-9_]*$`,
même regex que `buildOrderClause()`).
- #68 : `EquipementManager::findOneByCriteria()` **non touché**
(cas particulier : clause `deleted_at IS NULL` préfixée en dur,
qui ne rentre pas dans le pattern standard).
- Aucun changement de comportement observable hors refactor :
routes, templates, flux HTTP et logique métier inchangés.

### Security

- #68 : les noms de colonne passés à `findOneByCriteria()` sont
désormais validés par regex. Un `InvalidArgumentException` est
levé sur clé invalide, au lieu de concaténer la clé telle quelle
dans le SQL. Ferme une porte d'injection SQL théorique si un
appelant passait une clé non contrôlée (`'id OR 1=1'`,
`'id; DROP TABLE'`, …).
- Iso-comportement en pratique : les 6 Managers migrés ne
recevaient déjà que des littéraux propres de leurs appelants
(`'email'`, `'username'`, `'facture_reference'`, `'nom'`,
`'reset_token'`, `'libelle'`, …).

### Added (tests)

- **`tests/Unit/Engine/AbstractManagerBuildWhereClauseTest.php`** :
14 tests Unit sur `buildWhereClause()` couvrant :
- tableau vide → clause vide + params vides,
- 1 critère → ` WHERE col=:col`,
- N critères → ` WHERE a=:a AND b=:b`,
- ordre d'itération préservé,
- colonnes valides `reset_token`, `col_2` (underscore + digits),
- valeur passée telle quelle dans les params (apostrophe
`o'brien@x.y` préservée),
- 8 cas de colonnes invalides via `#[DataProvider]` :
`'id OR 1=1'`, `'id-col'`, `'u.id'`, `'id; DROP TABLE'`,
`'1col'`, `''`, `"id'"`, `'id)'` → `InvalidArgumentException`.
- **`TestableAbstractManager`** : sous-classe concrète de test
qui surcharge le constructeur en no-op (pas de PDO) et expose
`buildWhereClause()` en `public` via `exposeBuildWhereClause()`.

### Tests

- Unit : 299 → 313 tests (+14), 741 → 760 assertions (+19).
- Integration : 7 tests (inchangés, skippés si serveur absent).
- **Total : 313 tests verts.**

### Notes

- Ouverture de la Vague 14 (refactors Engine). Premier ticket
livré : #68. Candidats suivants : audit des requêtes SQL
concaténées restantes, tests Unit sur les Managers non couverts,
cache d'instance `EncryptionService`, migration
`@dataProvider` → `#[DataProvider]` (Dette 4).
- Le nouveau test utilise déjà l'attribut `#[DataProvider]`
(pas l'annotation `@dataProvider`) — la Dette 4 porte sur les
tests **existants** qui n'ont pas encore migré.

## [0.18.7] — 2026-10-12

### Changed

- #65 : `FournisseurController` extrait une factory `protected
fournisseurManager()` (Vague 11 — injection de dépendances) et
remplace les 4 `new FournisseurManager()` en dur (`list`, `show`,
`edit`, `delete`).
- #65 : objectif — rendre le manager **mockable** en test Unit et
supprimer l'ouverture PDO déclenchée par `AbstractManager::__construct()`.
- Aucun changement de comportement observable hors refactor :
routes, templates, flux HTTP et logique métier inchangés.
- 🎯 **Vague 11 complète** : les 3 derniers contrôleurs
(ClubController #63, EmplacementController #64, FournisseurController
#65) sont maintenant équipés de factories `protected`. Tous les
contrôleurs de l'app sont mockables en test Unit.

### Added (tests)

- **`TestableFournisseurController`** : sous-classe de test qui injecte
un `FournisseurManager` mocké, surcharge la factory
`fournisseurManager()`, `updateLastActivity()` en no-op, et
`validateCsrf()` en no-op (CSRF testé isolément dans `CsrfValidatorTest`).
- **`TestableFournisseurControllerBuilder`** : builder de test avec
mocks silencieux par défaut.
- **`FournisseurControllerTest`** : 20 tests Unit couvrant :
- `edit()` : GET nominal, GET avec id valide, GET avec id inconnu
→ redirect, POST `nom` vide / whitespace-only → pas de save,
troncature `nom` à 64 chars, POST valide → save + redirect.
- `edit()` : validation email souple via `#[DataProvider]` (6 cas) —
vide accepté, valide accepté, invalides rejetés.
- `edit()` : stockage `email` / `phone` à `null` si vides.
- `delete()` : GET rejeté, POST avec acquisitions → refus, POST sans
acquisitions → delete + redirect, POST id inconnu → redirect.
- `list()` / `show()` : smoke tests via factory mockée.

### Tests

- Unit : 279 → 299 tests (+20), 685 → 741 assertions (+56).
- Integration : 7 tests (inchangés, skippés si serveur absent).
- **Total : 299 tests verts.**

### Notes

- Fin de la Vague 11. Bilan : 3 contrôleurs (Club, Emplacement,
Fournisseur), **67 tests Unit ajoutés** sur cette vague
(#63 + #64 + #65).
- Pattern Vague 11 finalisé et documenté : factory `protected` sur le
contrôleur, `TestableXxxController` + builder, `postRequest()` avec
`replace()` puis `set('csrf_token', ...)`, `validateCsrf()` no-op
dans le testable.

## [0.18.6] — 2026-10-12

### Changed

- #64 : `EmplacementController` extrait une factory `protected
emplacementManager()` (Vague 11 — injection de dépendances) et
remplace les 4 `new EmplacementManager()` en dur (`list`, `show`,
`edit`, `delete`).
- #64 : objectif — rendre le manager **mockable** en test Unit et
supprimer l'ouverture PDO déclenchée par `AbstractManager::__construct()`.
- Aucun changement de comportement observable hors refactor :
routes, templates, flux HTTP et logique métier inchangés.

### Added (tests)

- **`TestableEmplacementController`** : sous-classe de test qui injecte
un `EmplacementManager` mocké, surcharge la factory
`emplacementManager()`, `updateLastActivity()` en no-op, et
`validateCsrf()` en no-op (CSRF testé isolément dans `CsrfValidatorTest`).
- **`TestableEmplacementControllerBuilder`** : builder de test avec
mocks silencieux par défaut.
- **`EmplacementControllerTest`** : 27 tests Unit couvrant :
- `edit()` : GET nominal, GET avec id valide, GET avec id inconnu
→ redirect, POST `libelle` vide / whitespace-only → pas de save,
troncature `libelle` à 64 chars, POST valide → save + redirect.
- `edit()` : validation URL `image` via `#[DataProvider]` (12 cas) —
`http`/`https` acceptés, `javascript:`/`data:`/`file:`/`ftp:`/
`mailto:`/sans schéma rejetés.
- `edit()` : stockage `image` (URL fournie) / `null` (vide).
- `delete()` : GET rejeté, POST avec équipements → refus,
POST sans équipements → delete + redirect, POST id inconnu → redirect.
- `list()` / `show()` : smoke tests via factory mockée.

### Tests

- Unit : 252 → 279 tests (+27), 615 → 685 assertions (+70).
- Integration : 7 tests (inchangés, skippés si serveur absent).
- **Total : 279 tests verts.**

## [0.18.5] — 2026-10-12

### Changed

- #63 : `ClubController` extrait une factory `protected clubManager()`
(Vague 11 — injection de dépendances) et remplace le `new ClubManager()`
en dur dans `show()`.
- #63 : objectif — rendre le manager **mockable** en test Unit et
supprimer l'ouverture PDO déclenchée par `AbstractManager::__construct()`.
- Aucun changement de comportement observable hors refactor :
routes, templates, flux HTTP et logique métier inchangés.

### Added (tests)

- **`TestableClubController`** : sous-classe de test qui injecte un
`ClubManager` mocké, surcharge la factory `clubManager()` et
`updateLastActivity()` en no-op (évite `new UtilisateurManager()`).
- **`TestableClubControllerBuilder`** : builder de test avec mocks
silencieux par défaut. Utilise `MockBuilder` directement car
`createMock()` est `protected` en PHPUnit 11.
- **`ClubControllerTest`** : 20 tests Unit sur `show()` :
- GET nominal : `findParameters()` appelé, `save()` jamais.
- `nom` vide / whitespace-only → pas de `save()`.
- `email` : 6 cas via `#[DataProvider]` (vide accepté, valide,
`+`, sans `@`, sans domaine, sans user).
- `activite` : 9 cas via `#[DataProvider]` — les 5 valeurs de
`self::ACTIVITES` acceptées, hors whitelist rejetées
(dont `injection SQL-like`, `casse différente`).
- POST valide : `save()` appelé avec les bonnes valeurs,
`RedirectResponse` vers `/admin/club`.
- Troncature défensive du `nom` à 64 chars (`varchar(64)`).

### Notes

- **Piège CSRF en test POST** : `private const CSRF_TOKEN` doit être
déclarée dans la classe de test. Sans elle, `self::CSRF_TOKEN` vaut
`null` silencieusement et `ParameterBag::replace()` filtre la clé,
d'où `submitted=NULL` côté `CsrfValidator`. Pattern retenu :
`$request->request->replace($params)` **puis**
`$request->request->set('csrf_token', self::CSRF_TOKEN)`.
- Les 3 fichiers de test sont dans `tests/Unit/Controller/` et
`tests/Unit/Controller/Support/`.

### Tests

- Unit : 232 → 252 tests (+20), 565 → 623 assertions (+58).
- Integration : 7 tests (inchangés, skippés si serveur absent).
- **Total : 252 tests verts.**

## [0.18.4] — 2026-10-11

### Changed
- #50c : `MailerService` reçoit désormais un `ConfigProvider` en constructeur (Vague 11) au lieu de lire `$_ENV['MAILER_DSN']`.
- #50c : les 2 appelants injectent leur `ConfigProvider` :
  - `AppUserRegisterController::mailerService()` → `$this->configProvider()`.
  - `IndexController::testMail()` → `new ConfigProvider($envFile)`.
- #50c : `Transport::fromDsn()` (DSN malformé) est normalisé en `MailDeliveryException` par `getMailer()` — l'appelant n'a qu'une seule exception à gérer.

### Notes
- Lecture du DSN **lazy** conservée : le transport est instancié au premier `sendEmail()`, pas au constructeur. Iso-comportement avec l'implémentation pré-#50c.
- La politique stricte reste inchangée : DSN absent ou vide → `MailDeliveryException`.
- Fin du chantier « ConfigProvider » (#50) : les 3 volets (#50a, #50b, #50c) sont livrés. `$_ENV` n'est plus utilisé directement dans les services (`EncryptionService`, `MailerService`).

### Tests
- Unit : 228 → 232 tests (+4), 561 → 565 assertions (+4).
- Integration : 7 tests (inchangés).
- **Total : 232 tests verts** (4 nouveaux sur `MailerService`).

## [0.18.3] — 2026-10-11

### Changed
- #50b : `EncryptionService` reçoit désormais un `ConfigProvider` en constructeur (Vague 11) et expose `isEncrypted()`.
- #50b : chiffrement/déchiffrement centralisés dans `EncryptionService` — `ControleController` (helpers `encryptRemarque`/`decryptRemarque`/`isEncrypted`) et `EquipementManager::getHistoriqueControles()` délèguent au service via une factory `protected encryptionService()`.
- #50b : politique stricte `SECRET_KEY` absente/invalide → `RuntimeException` au constructeur (aligné #52).

### Notes
- La partie « `IndexController::updateSmtp()` → `ConfigProvider::set()` » du ticket #50b a été absorbée par #59 (v0.18.2) : `updateSmtp()` utilise déjà `EnvironmentFileParser` et n'écrit plus manuellement. Aucun refactor supplémentaire.
- Le ciphertext reste au format `base64(IV || ciphertext)`, inchangé. Compatibilité totale avec les données existantes.
- `EncryptionService::decrypt()` retourne maintenant `null` pour les valeurs non déchiffrables (au lieu de retourner l'input) — aucun appelant avant #50b, donc iso-comportement observable préservé.

### Tests
- Unit : 216 → 228 tests (+12), 543 → 561 assertions (+18).
- Integration : 7 tests (inchangés).
- **Total : 228 tests verts** (12 nouveaux sur `EncryptionService`).

## [0.18.2] - 2026-10-11

### Added
- #59 : `ROOT_URL` est désormais éditable depuis l'écran d'administration *Configuration système*.
- #59 : nouveau validateur `Epiclub\Engine\RootUrlValidator` — URL absolue http/https, sans query ni fragment, slash final normalisé.
- #59 : tests Unit `RootUrlValidatorTest` (14 cas) et tests Integration `IndexControllerRootUrlTest` (7 cas).

### Changed
- #59 : `IndexController::updateSmtp()` migre l'écriture de `.env.local.php` vers `Epiclub\Engine\EnvironmentFileParser` (bénéficie de l'échappement `var_export()` de #49).
- #59 : `IndexController::systemSettings()` lit `ROOT_URL` via `ConfigProvider` (Vague 12).
- #59 : libellé de la card « Configuration système » (au lieu de « Serveur SMTP ») et du `<h3>` (au lieu de « Paramètres système – Configuration SMTP »).

### Notes
- Utilisateur `admin` de la base de test locale passé en `ROLE_SUPER_ADMIN` (setup des tests Integration, pas un changement projet).
- Dette identifiée : `updateSmtp()` gère désormais plus que SMTP. Renommage cosmétique (`updateSystemSettings()`, route `/update-system-settings`) à envisager dans un ticket séparé.
- Dette identifiée : `EnvironmentFileParser::set()` réécrit le fichier à chaque appel. Un `setAll()` éviterait 3-4 écritures par requête. Ticket séparé.

## [0.18.1] — 2026-10-09

### Fixed

- **ControleController** : la remarque générale d'un contrôle **ouvert**
s'affiche désormais en clair dans le formulaire d'édition
(régression #52, introduite en v0.17.27).
- Cause : depuis #52, `edit()` POST chiffre `hash_remarques` dès
l'écriture. Mais la vue `edit()` GET ne déchiffrait qu'à la condition
`$readonly && statut === 'cloture'`. Résultat : le textarea
`remarques_generales` affichait le ciphertext base64 pour tout
contrôle non clôturé.
- Fix : déchiffrement **inconditionnel** dans `edit()` GET.
`decryptRemarque()` retourne `null` pour les valeurs non chiffrées
(legacy, base64 invalide), auquel cas la valeur d'origine est
conservée — iso-comportement strict pour les données pré-#52.

- **Base de données** : `controle.hash_remarques` passe de
`VARCHAR(64)` à `TEXT` (régression #52, introduite en v0.17.27).
- Cause : le chiffrement `base64(IV || ciphertext)` gonfle la taille
d'environ 2× par rapport au plaintext. `VARCHAR(64)` ne laissait que
~16 octets de plaintext utile, soit ~15 caractères — toute remarque
plus longue déclenchait un
`SQLSTATE[22001] Data too long for column 'hash_remarques'`.
- Le bug était **latent avant #52** (chiffrement à la clôture
seulement), mais **bloquant dès #52** (chiffrement à l'écriture).
- Fix : migration `004_alter_controle_hash_remarques_text.sql`
(`ALTER TABLE controle MODIFY COLUMN hash_remarques TEXT NULL`),
alignée sur `controle_ligne.remarque` (#53).
- ⚠️ **Action requise** : exécuter la migration SQL sur les
installations existantes.

### Notes

- Le déchiffrement inconditionnel dans `edit()` GET n'a **aucun impact
sur la sécurité** : le contrôleur ou son propriétaire sont les seuls
à accéder à cette vue (garde `deniAccessUnlessGranted` + `canEdit`).
Un admin en `isAdminEdit` peut voir/modifier le contrôle d'un autre
utilisateur — comportement voulu, inchangé.
- ⚠️ **Dette technique identifiée** : `edit()` GET instancie
`new CategorieManager()` et `new EmplacementManager()` en dur
(non mockables en test Unit). La suite Vague 11 n'est pas complète
sur `ControleController`. À traiter dans une issue dédiée.

### Tests

- Unit : 201 tests (inchangés), 524 assertions (inchangées).
- Integration : 88 tests (inchangés), 165 assertions.
- **Total : 289 tests verts.**

### Added (tests)

- (aucun — le fix est comportemental, validé manuellement en prod
test et via les 5 tests #52 de non-régression)

## [0.18.0] — 2026-10-09

### BREAKING CHANGE

- **AbstractController** : `getBaseUrl()` ne fallback plus sur
`$_SERVER['SERVER_NAME']` (issue #50a-bis).
- `ROOT_URL` doit désormais être présent dans `.env.local.php`. En cas
d'absence, vide ou non-string, `getBaseUrl()` lance une
`RuntimeException` avec un message d'aide explicite.
- ⚠️ **Action requise avant déploiement** : vérifier que
`.env.local.php` contient la clé `ROOT_URL`. Les installations
antérieures à #50a (v0.17.24) n'ont probablement pas cette clé. Sans
`ROOT_URL`, toute génération de lien absolu (email de reset password,
QR codes d'équipement) échouera avec une 500.
- Ajouter au minimum :
`ROOT_URL="https://votre-domaine.fr"` (sans slash final).
- Le fallback transitoire `SERVER_NAME` introduit en v0.17.24 est
supprimé, comme planifié dans le CHANGELOG de cette version.

### Security

- `getBaseUrl()` échoue désormais explicitement si `ROOT_URL` est
absent, vide ou non-string, au lieu de produire silencieusement une
URL potentiellement incorrecte.
- Cas d'erreur silencieuse supprimés :
- **reverse-proxy / load-balancer** : `SERVER_NAME` peut ne pas
correspondre à l'URL publique vue par le client.
- **config serveur mal renseignée** : `SERVER_NAME` par défaut
`localhost` produisait des liens non cliquables.
- **installation partielle** : l'admin ne recevait aucune alerte
et l'app continuait avec une URL inutilisable.
- Le strict **fail loud** rend ces problèmes immédiatement visibles.

### Changed

- **AbstractController::getBaseUrl()** : suppression du `error_log`
de fallback, du calcul `HTTPS`/`SERVER_NAME`, et du default
`localhost`. La méthode fait désormais 4 lignes, une seule source de
vérité (`ConfigProvider::get('ROOT_URL')`).
- Aucun changement de comportement observable **lorsque `ROOT_URL` est
présent** : la valeur retournée est identique (URL rtrimée).

### Tests

- Unit : 199 → 201 tests (+2), 521 → 524 assertions (+3).
- Integration : 88 tests (inchangés), 165 assertions.
- **Total : 289 tests verts** (201 Unit + 88 Integration).

### Added (tests)

- **`testGetBaseUrlThrowsWhenRootUrlMissing`** : `ROOT_URL` absent
→ `RuntimeException`.
- **`testGetBaseUrlThrowsWhenRootUrlEmpty`** : `ROOT_URL = ''`
→ `RuntimeException`.
- **`testGetBaseUrlThrowsWhenRootUrlIsNotString`** : `ROOT_URL = 42`
→ `RuntimeException`.
- **`testGetBaseUrlThrowsWithExplicitMessage`** : le message
contient `ROOT_URL` et `.env.local.php` (aide au diagnostic).
- **`testGetBaseUrlDoesNotFallbackToServerNameNorHttps`** : garde-fou,
`SERVER_NAME` et `HTTPS` définis ne changent rien, on throw.

### Changed (tests)

- **`testGetBaseUrlDoesNotUseHttpHostHeader`** adapté : injecte un
`ROOT_URL` sûr + un `HTTP_HOST` hostile, vérifie que `ROOT_URL`
gagne et que `evil` n'apparaît pas dans le résultat.

### Removed (tests)

- **`testGetBaseUrlFallsBackToServerNameWhenRootUrlMissing`** :
fallback supprimé.
- **`testGetBaseUrlFallsBackToServerNameWhenRootUrlEmpty`** : idem.
- **`testGetBaseUrlFallsBackToLocalhostWhenServerNameMissing`** :
idem.

## [0.17.27] — 2026-10-09

### Security

- **ControleController** : chiffrement de `controle.hash_remarques` **dès
l'écriture** dans `edit()` (issue #52).
- La remarque générale du contrôle était stockée en clair dans
`controle.hash_remarques` jusqu'à la clôture. Elle n'était chiffrée
qu'à l'appel de `cloturer()`.
- Fenêtre d'exposition : entre `edit()` (POST) et `cloturer()`, la
remarque était lisible par quiconque accède à la BDD (dump, backup,
accès admin direct, log SQL).
- Fix : `edit()` chiffre via les nouveaux helpers `encryptRemarque()` /
`cryptoConfig()`, alimentés par `ConfigProvider` (Vague 11).
`edit()` en lecture (contrôle clôturé) déchiffre via
`decryptRemarque()`.

- **ControleController** : `cloturer()` **idempotent** sur
`hash_remarques` (issue #52).
- Avant : `cloturer()` re-chiffrait systématiquement
`hash_remarques`, ce qui aurait produit un **double chiffrement**
silencieux pour les contrôles ouverts au moment du déploiement du fix.
- Fix : `isEncrypted()` détecte les valeurs déjà chiffrées (via un
`openssl_decrypt` test) et les conserve telles quelles. Les valeurs
legacy en clair (contrôles créés avant le déploiement) sont chiffrées
à la clôture, préservant la compatibilité.
- Les remarques de lignes (`controle_ligne.remarque`) suivent la même
logique : chiffrées à la clôture si en clair, conservées si déjà
chiffrées.

- Politique stricte : `SECRET_KEY` absente ou invalide dans
`.env.local.php` → `RuntimeException`. On ne stocke jamais en clair,
on ne perd jamais silencieusement une remarque (mieux vaut une 500
visible qu'une fuite discrète).

### Changed

- **ControleController** : suppression de l'`include` en dur de
`.env.local.php` dans `edit()` (lecture) et `cloturer()`. Les 3 blocs
openssl dupliqués sont remplacés par les helpers `encryptRemarque()`,
`decryptRemarque()`, `isEncrypted()`, alimentés par
`ConfigProvider::get('SECRET_KEY')` et `get('CIPHER_METHOD')`.
- Prépare l'extraction d'un `EncryptionService` centralisé (#50b) :
la logique crypto est maintenant isolée dans 4 méthodes (dont
`cryptoConfig()` privée), prêtes à être déplacées dans un service.

- Aucun changement de comportement observable hors fix #52 : routes,
templates, flux HTTP et logique métier inchangés. La valeur affichée
à l'utilisateur est identique (déchiffrée à la lecture, chiffrée à
l'écriture).

### Added

- **`ControleController::encryptRemarque(?string): ?string`** :
chiffre une remarque libre en `base64(IV || ciphertext)`. Retourne
`null` si la valeur est vide. `protected` pour être testable.

- **`ControleController::decryptRemarque(?string): ?string`** :
déchiffre une remarque. Retourne `null` si la valeur n'est pas un
ciphertext valide (legacy en clair, base64 corrompu, mauvaise clé).
`protected` pour être testable.

- **`ControleController::isEncrypted(?string): bool`** : détecte si
une valeur est déjà chiffrée. Utilisé par `cloturer()` pour rester
idempotent.

- **`ControleController::cryptoConfig(): array`** : charge et valide
`SECRET_KEY` + `CIPHER_METHOD` depuis `ConfigProvider`.
`RuntimeException` si la clé est absente ou non-hex.

- **`tests/Fixtures/env.test.php`** : fixture de configuration
réutilisable (clé AES-256 de test, cipher, ROOT_URL). Prépare
#50b/#50c.

### Tests

- Unit : 194 → 199 tests (+5), 506 → 521 assertions (+15).
- Integration : 88 tests (inchangés), 165 assertions.
- **Total : 287 tests verts** (199 Unit + 88 Integration).

### Added (tests)

- **`ControleControllerEncryptionTest`** : 5 tests Unit couvrant :
- `testEditPostEncryptsHashRemarques` : `edit()` stocke un ciphertext
base64 déchiffrable (vérification round-trip avec la clé de fixture).
- `testEditPostStoresNullWhenRemarquesEmpty` : remarque vide → `null`,
pas de ciphertext.
- `testEditPostThrowsWhenSecretKeyMissing` : `SECRET_KEY` absente →
`RuntimeException`, `save()` non appelé.
- `testCloturerDoesNotDoubleEncryptAlreadyEncrypted` : une valeur déjà
chiffrée est conservée telle quelle (pas de double chiffrement).
- `testCloturerEncryptsLegacyPlaintextValue` : une valeur legacy en
clair est chiffrée à la clôture (compatibilité).

- **`TestableControleController`** : ajout du 6e paramètre
`?ConfigProvider` + surcharge `configProvider()`. Surcharge
`updateLastActivity()` en no-op pour éviter l'ouverture PDO en test
Unit (aucun test n'exerçait ce comportement, iso-comportement
observable).

- **`TestableControleControllerBuilder`** : ajout de
`withConfigProvider()` + `ConfigProvider` par défaut pointant sur la
fixture `env.test.php`.

## [0.17.26] — 2026-10-08

### Security

- **UtilisateurController** + **AppUserRegisterController** : longueur
minimale du mot de passe portée de **6 à 12 caractères** (issue #53,
recommandation ANSSI 2024).
- `AppUserRegisterController::resetPassword()` validait `strlen($password) < 6`.
- `UtilisateurController::edit()` (création admin) et `show()` (édition)
n'avaient **aucune** validation de longueur : un admin pouvait créer
un utilisateur avec un mot de passe d'1 caractère.
- Fix : constante `UtilisateurManager::MIN_PASSWORD_LENGTH = 12` +
méthode statique `UtilisateurManager::validatePassword()` utilisée
par les 3 points d'entrée. Une seule source de vérité.

- **4 contrôleurs** : troncature défensive des champs à longueur fixe
(issue #53).
- Les champs `varchar(32)`, `varchar(64)` et `TEXT` étaient écrits
sans troncature côté PHP. En mode MySQL non-strict, la valeur était
silencieusement coupée ; en mode strict, une erreur SQL était levée.
- Fix : `mb_substr()` (UTF-8 safe) sur les 5 champs restants :
`fournisseur.nom` (64), `emplacement.libelle` (64),
`club.nom` (64), `utilisateur.nom/prenom/username` (32),
`controle_ligne.remarque` (2000, TEXT).

### Added

- **`UtilisateurManager::MIN_PASSWORD_LENGTH`** : constante publique
(12).
- **`UtilisateurManager::validatePassword(string): ?string`** : méthode
statique retournant un message d'erreur ou `null` si valide.
- `strlen()` et non `mb_strlen()` : minimum en octets, conservateur
pour les caractères multi-octets (`é` = 2 octets).

### Changed

- **`UtilisateurController`** : extraction d'une factory `protected`
`utilisateurManager()` (Vague 11) + 5 remplacements
(`list`, `edit`, `show`, `delete`, `isLastSuperAdmin`).
- Objectif : rendre le manager mockable en test Unit.

- **`UtilisateurController::edit()`** et **`show()`** : troncature
`mb_substr(trim(...), 0, 32)` sur `nom`, `prenom`, `username`.
L'email (varchar 255) n'est pas tronqué mais reste validé par
`filter_var(FILTER_VALIDATE_EMAIL)`.

### Tests

- Unit : 181 → 194 tests (+13), 483 → 506 assertions (+23).
- Integration : 88 tests (inchangés), 165 assertions.
- **Total : 282 tests verts** (194 Unit + 88 Integration).

### Added (tests)

- **`UtilisateurManagerTest`** : 9 tests (constante + dataprovider
7 cas + message d'erreur).
- **`UtilisateurControllerHandlersTest`** : 3 tests (rejet MDP court,
acceptation MDP valide, troncature des 3 champs).
- **`ControleControllerHandlersTest`** : +1 test
(`testUpdateLigneTruncatesLongRemarque`).
- **`TestableUtilisateurController`** + builder (Vague 11).

## [0.17.25] — 2026-10-08

### Changed

- **AppUserRegisterController** : extraction du SQL reset password
vers `UtilisateurManager` (issue #51).
- Le contrôleur tapait directement dans PDO via
`$utilisateurManager->getDb()` dans deux méthodes
(`forgotPassword()` et `resetPassword()`), violant la séparation
des couches.
- Fix : `UtilisateurManager::setResetToken()` et
`UtilisateurManager::clearResetToken()` encapsulent ces requêtes.
Le contrôleur n'appelle plus que ces méthodes.

- **AppUserRegisterController** : extraction de 3 factories `protected`
pour la testabilité Unit (Vague 11) :
- `utilisateurManager()`
- `clubManager()`
- `mailerService()`
- Objectif : rendre ces dépendances mockables en test Unit et
supprimer les connexions PDO déclenchées par
`AbstractManager::__construct()`.

- **`resetPassword()`** : utilise désormais `clearResetToken()` au lieu
d'un `save()` partiel qui mettait à jour `password` + les 3 colonnes
reset en une seule requête. Le résultat observable est identique
(2 UPDATE au lieu d'1), mais la séparation des responsabilités est
plus nette (le manager gère le token, le contrôleur gère le flux).

### Added

- **`Epiclub\Engine\MailerServiceInterface`** (Vague 8) : interface
extraite pour rendre `MailerService` mockable en test Unit.
- `MailerService` implémente l'interface (la classe reste `final`).
- `AppUserRegisterController::mailerService()` retourne l'interface
au lieu de la classe concrète.
- ⚠️ Ce changement prépare la suppression de la dépendance à
`$_ENV['MAILER_DSN']` dans `MailerService` (traité dans #50c).

### Tests

- Unit : 168 → 181 tests (+13), 446 → 483 assertions (+37).
- Integration : 88 tests (inchangés), 165 assertions.
- **Total : 269 tests verts** (181 Unit + 88 Integration).

### Added (tests)

- **`AppUserRegisterControllerHandlersTest`** : 13 tests Unit couvrant :
- `forgotPassword()` : rejet email invalide, anti-énumération
(email inconnu → même réponse), anti-spam (délai < 5 min),
appel `setResetToken()` avec les bons arguments, envoi
d'email conditionnel, absorption silencieuse d'un échec SMTP.
- `resetPassword()` : token manquant/invalide/expiré, validation
mot de passe (longueur < 6, mismatch), succès (save +
clearResetToken).
- **`TestableAppUserRegisterController`** + builder (Vague 11).

## [0.17.24] — 2026-10-08

### Security

- **AbstractController** : suppression du fallback `$_SERVER['HTTP_HOST']`
dans `getBaseUrl()` (issue #50a).
- `$_SERVER['HTTP_HOST']` provient du header HTTP `Host:`, contrôlable
par le client. Un attaquant pouvait donc influencer les URL absolues
générées (QR codes, liens de reset password) et rediriger vers un
domaine malveillant (Host header injection).
- Fix : `getBaseUrl()` lit désormais `ROOT_URL` via `ConfigProvider`.
En l'absence de `ROOT_URL`, fallback sur `$_SERVER['SERVER_NAME']`
(issu de la config serveur, non spoofable) + `error_log` explicite.
- ⚠️ **Fallback transitoire** : `SERVER_NAME` reste un repli temporaire.
Le passage en strict (`RuntimeException` si `ROOT_URL` absent) est
planifié dans #50a-bis (cible v0.18.0).

### Changed

- **AbstractController** : extraction de `getBaseUrl()` (Vague 11).
- Le code était **dupliqué à l'identique** dans 3 contrôleurs
(`AppUserRegisterController`, `EquipementController`,
`QrRedirectController`).
- Fix : méthode unique dans `AbstractController`, alimentée par
`ConfigProvider::get('ROOT_URL')`.
- Les 3 contrôleurs suppriment leur copie locale et appellent
`$this->getBaseUrl()`.

- **AbstractController** : factory `protected configProvider()`
(Vague 11) pour injecter un `ConfigProvider` en test Unit.

### Added

- **`Epiclub\Engine\ConfigProvider`** : fournisseur centralisé de
configuration (issue #50a).
- Lecture unique au constructeur (cache en mémoire).
- `get($key, $default)`, `has($key)`, `set($key, $value)` (mémoire
uniquement), `all()`, `persist()` (écriture via
`EnvironmentFileParser`), `getFilePath()`.
- Strict : `RuntimeException` si le fichier est absent ou ne retourne
pas un tableau.

### Tests

- Unit : 148 → 168 tests (+20), 418 → 446 assertions (+28).
- Integration : 88 tests (inchangés), 165 assertions.
- **Total : 256 tests verts** (168 Unit + 88 Integration).

### Added (tests)

- **`ConfigProviderTest`** : 12 tests Unit (constructeur, get, has,
set mémoire, all, cache, filePath).
- **`AbstractControllerGetBaseUrlTest`** : 8 tests Unit dont
`testGetBaseUrlDoesNotUseHttpHostHeader` qui vérifie explicitement
que `HTTP_HOST` n'est plus utilisé.
- **`TestableAbstractController`** : sous-classe de test qui expose
`getBaseUrl()` en public et permet d'injecter un `ConfigProvider`
pré-configuré.

### Notes

- Le strict (`throw` si `ROOT_URL` absent) est reporté à #50a-bis.
- `ROOT_URL` n'est **pas encore** écrit par l'installateur : il doit
être ajouté manuellement dans `.env.local.php` pour éviter le
fallback `SERVER_NAME`.

## [0.17.23] — 2026-10-08

### Security

- **EnvironmentFileParser** : échappement des valeurs dans `_dump()`
(issue #49).
- `_dump()` écrivait les valeurs brutes dans le fichier
`.env.local.php` (un `return [...]` PHP) :

fputs($file, "    '$key' => '$value',\n");

- Conséquence 1 : une valeur contenant une apostrophe
(ex. `pass'word`) produisait un fichier PHP **syntaxiquement
invalide**, faisant planter l'application au prochain `require`
de `.env.local.php`.
- Conséquence 2 : une valeur contrôlée par un utilisateur
(ex. `MAILER_FROM` saisi dans `IndexController::updateSmtp`)
pouvait injecter des **clés arbitraires** dans le tableau
retourné (ex. `foo', 'APP_ENV' => 'dev` insère une clé
`APP_ENV` non désirée).
- Fix : `var_export((string) $key, true)` +
`var_export((string) $value, true)`. Le résultat est du PHP
valide quel que soit le contenu (`'`, `\`, `$`, `"`, `\n`,
balises `<?php`).

### Changed

- **EnvironmentFileParser** : injection du chemin de fichier au
constructeur (`?string $filePath = null`) pour rendre la classe
testable sans écrire dans le vrai `.env.local.php`.
- Défaut inchangé (`__DIR__ . '/../../.env.local.php'`), donc
iso-comportement strict pour tous les appelants existants.
- Aucun autre changement observable : la classe reste utilisée
par un seul appelant dans `app/`.

### Tests

- Unit : 139 → 148 tests (+9), 402 → 418 assertions (+16).
- Integration : 88 tests (inchangés), 165 assertions.
- **Total : 236 tests verts** (148 Unit + 88 Integration).

### Added (tests)

- **`EnvironmentFileParserTest`** : 9 tests Unit couvrant :
- `testDumpEscapesSingleQuote` : `pass'word` → PHP valide.
- `testDumpEscapesBackslash` : `C:\Windows\...` → PHP valide.
- `testDumpEscapesDollar` : `Hello $user` → PHP valide.
- `testDumpEscapesDoubleQuote` : `Say "hi"` → PHP valide.
- `testDumpMakesPhpTagInert` : `<?php system(...); ?>` reste
dans une string (pas exécuté au `require`).
- `testDumpMakesDoubleQuoteInjectionInert` :
`foo', 'INJECTED' => 'bar` ne crée pas de clé `INJECTED`.
- `testDumpPreservesNormalValues` : iso-comportement sur
valeurs saines.
- `testDumpUppercasesKeys` : `lower_key` → `LOWER_KEY`.
- `testDumpPreservesExistingEntries` : les entrées déjà
présentes dans le fichier ne sont pas perdues.


## [0.17.22] — 2026-10-07

### Fixed

- **CategorieController** : validation des champs dans `edit()`
(issue #48). Suppression du `/** @todo Need validation here */`.
- `libelle` était accepté vide et persisté tel quel.
Fix : `trim()` + rejet si vide (flash `form_errors['libelle']`).
- `libelle` pouvait dépasser 32 caractères (colonne `varchar(32)`).
Fix : `mb_substr($libelle, 0, 32)` — `mb_substr()` et non `substr()`
pour ne pas couper un caractère UTF-8 en deux.
- `description` n'était pas bornée (colonne `TEXT`, 65535 octets).
Fix : troncature à `self::DESCRIPTION_MAX_LENGTH` (2000).

- **CategorieController** : nettoyage du nom de fichier image
(issue #48).
- `pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME)`
seul pouvait produire un nom vide (`../../.jpg` → `''`) ou
conserver des caractères non désirables (`<`, `>`, unicode, …).
Fix : `sanitizeUploadedFilename()` (`protected`, testable) qui
applique `basename()` + regex `[^a-zA-Z0-9_-]` + `mb_substr(100)`
+ fallback `'image'` si le nom est vidé.

- **`categorie_form.twig`** : affichage des erreurs de validation
(issue #48).
- Le template n'affichait **aucune** `form_errors`, rendant les
rejets silencieux côté utilisateur.
Fix : alerte générale en tête de formulaire + `invalid-feedback`
sous les champs `libelle` et `image`.

### Added

- **Tests Unit** sur `CategorieController::edit()` :
- `testEditRejectsEmptyLibelle`, `testEditRejectsWhitespaceOnlyLibelle` :
rejet + pas de `save()`.
- `testEditTruncatesLongLibelle`, `testEditTruncatesLongDescription` :
troncature effective.
- `testEditAcceptsValidLibelle` : cas nominal.
- `testSanitizeUploadedFilename` (13 datasets) : traversal
(`../../evil.jpg`, `/etc/passwd/secret.jpg`), dotfiles
(`.htaccess`), ponctuation seule (`...`), caractères spéciaux,
unicode, accents, longueur extrême.

### Changed

- **CategorieController** : extraction d'une factory `protected`
pour le manager interne (Vague 11 du chantier « injection de
dépendances », issue #48) :
- `categorieManager()`
- Objectif : rendre cette dépendance **mockable** en test unitaire
et supprimer les connexions PDO déclenchées par
`AbstractManager::__construct()`.

- Extraction de `sanitizeUploadedFilename()` en méthode `protected`
(pure, string → string) pour la rendre testable sans monter un
`UploadedFile` réel ni écrire sur le disque.

- Aucun changement de comportement observable hors fix #48 :
routes, managers et logique métier inchangés.

### Tests

- Unit : 121 → 139 tests (+18), 371 → 402 assertions (+31).
- Integration : 88 tests (inchangés), 165 assertions.
- **Total : 227 tests verts** (139 Unit + 88 Integration).

### Added (tests)

- **`TestableCategorieController`** : sous-classe de test qui
injecte un `CategorieManager` mocké, surcharge la factory
`categorieManager()` et expose `sanitizeUploadedFilename()` en
`public` pour la tester en isolation.
- **`TestableCategorieControllerBuilder`** : builder de test qui
masque la complexité du constructeur. Utilise `MockBuilder`
directement car `createMock()` est `protected` en PHPUnit 11.

## [0.17.21] — 2026-10-07

### Security

- **EquipementController** : whitelist stricte du statut dans `edit()`
(issue #47).
- Le statut soumis via POST était assigné tel quel à
`$equipement['statut_id']` puis passé à `EquipementManager::save()`.
Or `_patch()` filtre les colonnes inconnues : `statut_id` n'existe
pas dans `$allowedFields`, donc **la colonne `statut` n'était jamais
mise à jour**. Le formulaire affichait un `<select>` fonctionnel,
mais le choix de l'utilisateur était silencieusement perdu.
- Un POST forgé (`statut='hacked'`, `''`, `'3'`) tombait
silencieusement sur `0` (Disponible) via le cast PHP `(int)`,
ou était tronqué côté BDD — sans trace.
- Fix : validation stricte via `ctype_digit()` puis
`EquipementStatut::tryFrom()`. Si la valeur est invalide, on log
et on redirige avec un flash d'erreur, sans appeler `save()`.
- Renommage du champ POST : `statut_id` → `statut`, aligné sur la
colonne BDD `club_equipement.statut`.

### Fixed

- **EquipementController** : suppression du champ `etat_usure_id`
du formulaire d'édition (issue #47).
- Colonne fantôme : aucune trace dans `club_equipement` ni dans
`EquipementManager::_patch()`. Le champ était affiché et sa valeur
ignorée. Retiré du template `equipement_form.twig` et du
`render()` de `edit()`.
- L'enum `EquipementEtats` est conservée en l'état (dette
documentée, non utilisée après ce fix).

### Added

- **`Epiclub\Enum\EquipementStatut`** : enum `int` pour les
3 statuts métier de `club_equipement.statut`
(`TINYINT`, cf. `migrations/001_initial.sql`) :
- `DISPONIBLE = 0`
- `EN_MAINTENANCE = 1`
- `HORS_SERVICE = 2`
- Expose `label()` (libellé humain) et `forSelect()`
(compatible Twig `for name, value in …`).
- ⚠️ Ne pas confondre avec `EquipementStatuts` (pluriel, `string`,
`'Libre'/'Assigné'/'Réservé'/'En controle'`) : cette dernière est
une enum **legacy** dont les valeurs ne correspondent pas à la
colonne BDD. Conservée en l'état, plus utilisée par le code après
ce fix.

### Changed

- **EquipementController** : extraction de 4 factories `protected`
pour les managers internes (Vague 11 du chantier
« injection de dépendances », issue #47) :
- `equipementManager()`
- `categorieManager()`
- `emplacementManager()`
- `acquisitionManager()`
- Tous les `new XxxManager()` en dur dans les méthodes publiques
(`list`, `getFilteredEquipments`, `show`, `edit`, `delete`,
`pdf`, `renderPdfListHtml`) sont remplacés par des appels à ces
factories.
- Objectif : rendre ces dépendances **mockables** en test unitaire
et supprimer les connexions PDO déclenchées par
`AbstractManager::__construct()`.

- Aucun changement de comportement observable hors fix #47 :
routes, templates, flux HTTP et logique métier inchangés.

### Tests

- Unit : 115 → 121 tests (+6), 350 → 371 assertions (+21).
- Integration : 88 tests (inchangés), 165 assertions.
- **Total : 209 tests verts** (121 Unit + 88 Integration).

### Added (tests)

- **`TestableEquipementController`** : sous-classe de test qui
injecte 4 managers mockés et surcharge les factories
correspondantes.
- **`TestableEquipementControllerBuilder`** : builder de test
qui masque la complexité du constructeur et fournit des mocks
silencieux par défaut. Utilise `MockBuilder` directement car
`createMock()` est `protected` en PHPUnit 11.

- **6 nouveaux tests Unit** sur `EquipementController::edit()` :
- Rejet `'hacked'` (non numérique) → pas de `save()` + redirect.
- Rejet `''` (vide) → pas de `save()` + redirect.
- Rejet `'3'` (hors enum) → pas de `save()` + redirect.
- Acceptation `'0'`, `'1'`, `'2'` via dataProvider
(3 tests) → `save()` appelé avec `statut === int` attendu.s

## [0.17.20] — 2026-10-07

### Fixed

- **ControleController** : whitelist stricte du statut dans
`updateLigne()` (issue #35).
- Le statut soumis via POST était assigné tel quel à
`$ligne['statut']` puis passé à `ControleLigneManager::save()`.
- Un POST forgé avec une valeur arbitraire (`'hacked'`) était
silencieusement tronqué par MySQL (ENUM) en chaîne vide,
produisant un état incohérent jamais matché par le `switch`
de `cloturer()`.
- Fix : validation via `ControleLigneStatut::tryFrom()`. Si la
valeur est invalide, on log et on redirige avec un flash
d'erreur, sans appeler `save()`.

- **ControleController** : `switch` exhaustif dans `cloturer()`
(issue #35).
- Le `switch` sur `$ligne['statut']` avait un `default: break`
silencieux. Une valeur BDD hors enum (héritage, corruption,
futur ajout non géré ici) laissait l'équipement avec
`controle_en_cours=0` mais `statut` inchangé — sans aucune
trace.
- Fix : `match()` exhaustif sur `ControleLigneStatut`. Les 4
cases sont couvertes explicitement. Une valeur hors enum est
loggée et traitée en `continue` (libération de l'équipement
sans toucher au statut).

### Added

- **`Epiclub\Enum\ControleLigneStatut`** : enum PHP 8.1 pour les
4 statuts de `controle_ligne`
(cf. `migrations/001_initial.sql`) :
- `a_controler`
- `controle_ok`
- `controle_ko`
- `hors_service`
- Expose `label()` (libellé humain) et `isTerminal()`.

### Changed

- **ControleController** : extraction de 4 factories `protected`
pour les managers internes (Vague 11 du chantier
« injection de dépendances », issue #35) :
- `controleManager()`
- `controleLigneManager()`
- `equipementManager()`
- `utilisateurManager()`
- Tous les `new XxxManager()` en dur dans les méthodes publiques
(`list`, `create`, `edit`, `addEquipement`, `updateLigne`,
`cloturer`, `delete`, `isUserOnline`) sont remplacés par des
appels à ces factories.
- Objectif : rendre ces dépendances **mockables** en test
unitaire et supprimer les connexions PDO déclenchées par
`AbstractManager::__construct()`.

- Aucun changement de comportement observable hors fix #35 :
routes, templates, flux HTTP et logique métier inchangés.

### Tests

- Unit : 103 → 115 tests (+12), 350 assertions.
- Integration : 88 tests (inchangés), 165 assertions.
- **Total : 203 tests verts** (115 Unit + 88 Integration).

### Added (tests)

- **`TestableControleController`** : sous-classe de test qui
injecte 4 managers mockés et surcharge les factories
correspondantes.
- **`TestableControleControllerBuilder`** : builder de test qui
masque la complexité du constructeur et fournit des mocks
silencieux par défaut.
- **12 nouveaux tests Unit** :
- `ControleLigneStatutTest` (5 tests) : intégrité des 4 cases,
`tryFrom()` valide et invalide, `label()`, `isTerminal()`.
- `ControleControllerHandlersTest` (7 tests) :
- `updateLigne` : statut invalide (rejet + pas de save),
statut valide (save avec la bonne valeur), statut vide
(rejet + pas de save).
- `cloturer` : statut hors enum (log + statut inchangé +
libération), mapping des 3 statuts valides
(`hors_service→2`, `controle_ko→1`, `controle_ok→0`)
via dataProvider.


## [0.17.19] — 2026-10-06

### Fixed

- **AppUpdateController** : les Releases GitHub **sans description**
(`body: null`) ne sont plus rejetées (issue #45).
- Cause : `isset($release['body'])` retourne `false` quand la clé
existe mais vaut `null`. Le contrôleur en déduisait à tort
« Impossible de contacter GitHub. »
- Fix : `GitHubReleaseProvider` accepte `body: null` et le convertit
en chaîne vide (`body: ''`).
- Effet : plus besoin d'ajouter manuellement un body aux Releases
GitHub pour que l'updater fonctionne.

- **AppUpdateController** : suppression de `curl_close()` dans
`GitHubReleaseProvider` (déprécié en PHP 8.5, no-op depuis 8.0).

### Changed

- **AppUpdateController** : extraction des appels réseau vers un
nouveau service `GitHubReleaseProvider` (Vague 10 du chantier
« injection de dépendances », issue #45) :
- `GitHubReleaseProviderInterface` : contrat pour
`getLatestRelease()` et `downloadUrl()`.
- `GitHubReleaseProvider` : implémentation concrète avec cache TTL,
fallback cURL, et logs de diagnostic (HTTP code, JSON invalide).
- Factory `protected githubReleaseProvider()` dans
`AppUpdateController`, surchargeable en test.
- Suppression des méthodes privées `getLatestRelease()` et
`downloadUrl()` (déplacées dans le service).

- Aucun changement de comportement observable hors fix #45 :
routes, templates, flux HTTP et logique métier inchangés.

### Added

- **`TestableAppUpdateController`** : sous-classe de test qui injecte
un `GitHubReleaseProviderInterface` mocké.

- **9 nouveaux tests Unit** :
- `GitHubReleaseProvider` (5 tests) : cache frais, cache expiré,
cache sans body, cache corrompu, `downloadUrl` sur URL invalide.
- `AppUpdateController::index()` (4 tests) : release plus récente,
release sans body (fix #45), provider null, version identique.

### Tests

- Unit : 94 → 103 tests (+9), 306 assertions.
- Integration : 88 tests (inchangés), 165 assertions.
- **Total : 191 tests verts** (103 Unit + 88 Integration).

## [0.17.18] — 2026-10-06

### Changed

- **AcquisitionProcess** : extraction de 5 factories `protected`
pour les managers internes (Vague 9 du chantier
« injection de dépendances », issue #46) :
- `acquisitionManager()`
- `acquisitionLigneManager()`
- `fournisseurManager()`
- `categorieManager()`
- `equipementManager()`
- Tous les `new XxxManager()` en dur dans les 4 méthodes publiques
(`acquisition_process`, `categorie_process`,
`create_equipement_process`, `validerAcquisition`) sont remplacés
par des appels à ces factories.
- Objectif : rendre ces dépendances **mockables** en test unitaire
et supprimer les connexions PDO déclenchées par
`AbstractManager::__construct()` lors de l'exécution de
`AcquisitionProcess`.

- Aucun changement de comportement observable : routes, templates,
flux HTTP et logique métier inchangés.

### Added

- **`TestableAcquisitionProcess`** : sous-classe de test qui accepte
les 5 managers mockés en constructeur et surcharge les factories
correspondantes.

- **19 nouveaux tests Unit** sur `AcquisitionProcess` :
- `acquisition_process()` : réutilisation fournisseur existant,
création si inconnu, application des defaults, cast en int.
- `categorie_process()` : réutilisation catégorie existante,
création avec `ucfirst`, retour id du manager.
- `create_equipement_process()` : ligne introuvable, ligne déjà
générée, `regrouper_en_lot` (1 vs N), suffixe aléatoire sur
collision de code, `est_epi` hérité de la catégorie (ou défaut 1).
- `validerAcquisition()` : skip si toutes lignes générées,
génération pour les lignes non générées, marquage
`est_validee=1`, gestion multi-lignes, cas acquisition introuvable.

### Tests

- Unit : 75 → 94 tests (+19), 286 assertions.
- Integration : 88 tests (inchangés), 165 assertions.
- **Total : 182 tests verts** (94 Unit + 88 Integration).

## [0.17.17] — 2026-10-06

### Tests

- **+5 tests Unit** sur les handlers d'`AcquisitionController`
(palier 70 → 75, cible haute de l'issue #43) :
- `handleCreateAction` : `facture_date` manquante (`null` remonté),
`fournisseur_nom` vide (passe quand même à
`acquisitionProcess->acquisition_process()`).
- `handleUpdateAction` : upload OK sans ancienne facture
(`uploader->delete()` non appelé), `fournisseur_nom` inconnu
(`fournisseurManager->save()` appelé).
- `handleDeleteAction` : `facture_document` présent
(`uploader->delete()` appelé une fois).

- Aucun changement de code prod. Iso-comportement strict :
Integration 88 inchangés.
- Unit : 70 → 75 tests (+5), 217 assertions.
- Integration : 88 tests (inchangés), 165 assertions.
- **Total : 163 tests verts** (75 Unit + 88 Integration).

## [0.17.16] — 2026-10-06

### Changed

- **AcquisitionController** : extraction de 6 factories `protected`
pour les managers et le process (Vague 8 du chantier
« injection de dépendances ») :
- `acquisitionManager()`
- `acquisitionLigneManager()`
- `fournisseurManager()`
- `categorieManager()`
- `equipementManager()`
- `acquisitionProcess()`
- Tous les `new XxxManager()` / `new AcquisitionProcess()` en dur
dans les handlers et méthodes publiques (`list`, `create`,
`update`, `show`, `valider`, `delete`,
`handleCreateAction`, `handleUpdateAction`,
`handleAddLigneAction`, `handleDeleteAction`) sont remplacés
par des appels à ces factories.
- Objectif : rendre ces dépendances **mockables** en test unitaire
et supprimer les connexions PDO déclenchées par
`AbstractManager::__construct()` lors de l'exécution des
handlers.

- Aucun changement de comportement observable : routes, templates,
flux HTTP et logique métier inchangés.

### Added

- **`TestableAcquisitionController`** accepte désormais 9 paramètres
(Session, FactureUploader, Validator, 5 managers, AcquisitionProcess)
et surcharge les 8 factories correspondantes.

- **`TestableAcquisitionControllerBuilder`** :
nouveau builder de test qui masque la complexité du constructeur
et fournit des mocks silencieux par défaut.
Utilise `MockBuilder` directement car `createMock()` est `protected`
en PHPUnit 11.

- **15 nouveaux tests Unit** sur les handlers, couvrant les scénarios
jusqu'ici bloqués par l'ouverture PDO :
- `handleCreateAction` : upload OK, BAD_MIME, TOO_LARGE,
référence dupliquée, process qui throw, process qui retourne 0.
- `handleUpdateAction` : upload OK + suppression ancienne facture,
upload KO + ancienne préservée, échec `save()`, référence
dupliquée d'une autre acquisition.
- `handleAddLigneAction` : redirect sur succès,
`DuplicateReferenceException`.
- `handleDeleteAction` : brouillon OK (lignes + acquisition),
échec `delete()` (flash erreur), refus si équipements générés.

### Tests

- Unit : 55 → 70 tests (+15), 196 assertions.
- Integration : 88 tests (inchangés), 165 assertions.
- **Total : 158 tests verts** (70 Unit + 88 Integration).

## [0.17.15] — 2026-10-04

### Changed

- **FactureUploader** : introduction de
`Epiclub\Engine\FactureUploaderInterface` (Vague 8 du chantier
« injection de dépendances »).
- `FactureUploader` implémente désormais cette interface
(la classe reste `final`).
- `AcquisitionController::factureUploader()` retourne l'interface
au lieu de la classe concrète.
- Objectif : rendre le service **mockable** en test unitaire.
Les tests peuvent simuler les cas d'erreur (`BAD_MIME`,
`TOO_LARGE`, `IO_ERROR`, `INVALID`) sans dépendre du système
de fichiers.

- **AcquisitionValidator** : introduction de
`Epiclub\Domain\AcquisitionValidatorInterface`.
- `AcquisitionValidator` implémente cette interface
(la classe reste `final`).
- `AcquisitionController::validator()` retourne l'interface.
- Objectif : découpler les handlers du validator concret, et
permettre des tests Unit **sans BDD** ni dépendance à
`AcquisitionLigneManager` / `AcquisitionManager` /
`AcquisitionProcess`.

- Aucun changement de comportement observable : routes, templates,
flux HTTP et logique métier inchangés.

### Added

- `app/Engine/FactureUploaderInterface.php` : contrat du service
d'upload (méthodes `upload()`, `delete()`).
- `app/Domain/AcquisitionValidatorInterface.php` : contrat du
validator (méthodes `validateLigne()`, `performValidation()`).
- `tests/Unit/Controller/AcquisitionControllerHandlersTest.php` :
2 nouveaux tests sur `handleAddLigneAction` avec un mock
`AcquisitionValidatorInterface` :
- `testHandleAddLigneActionReturnsValidationErrorsFromValidator`
(erreurs remontées + `ligneData` préservée)
- `testHandleAddLigneActionReturnsLigneDataOnEmptyReference`
(court-circuit avant appel validator)

### Tests

- Unit : 53 → 55 tests (+2), 125 assertions.
- Integration : 88 tests (inchangés), 164 assertions.
- **Total : 143 tests verts** (55 Unit + 88 Integration).

### Notes

- L'objectif complet de la Vague 8 (tests Unit exhaustifs des
cas d'erreur upload) est **partiellement atteint** : les
interfaces sont en place, mais les handlers appellent encore
`new AcquisitionManager()` / `new FournisseurManager()` en dur,
ce qui empêche de tester les chemins qui traversent la BDD.
- Une **Vague 9** est prévue pour introduire l'injection de
dépendances complète (factories `protected` pour
`AcquisitionManager`, `FournisseurManager`, etc.), débloquant
ainsi les tests Unit exhaustifs.

## [0.17.14] — 2026-10-04

### Changed

- **AcquisitionController** : introduction du DTO
`Epiclub\Engine\HandlerResult` (Vague 7 du chantier #34).
Les 4 handlers extraits dans les vagues 3, 4 et 6 abandonnent la
convention `?Response` + mutation par référence (`&$acquisition`,
`&$form_errors`, `&$ligneData`) au profit d'un objet immuable
(`readonly`) qui porte le contrat de manière explicite :

| Handler | Avant | Après |
|---|---|---|
| `handleCreateAction` | `?Response` + `&$acquisition`, `&$form_errors` | `HandlerResult` |
| `handleUpdateAction` | `?Response` + `&$acquisition`, `&$form_errors` | `HandlerResult` |
| `handleAddLigneAction` | `?Response` + `&$form_errors`, `&$ligneData` | `HandlerResult` |
| `handleDeleteAction` | `Response` (retour direct) | `HandlerResult` |

- Le DTO expose 4 propriétés publiques readonly :
- `response` (`?Response`) — redirection immédiate si non-null,
sinon rendu du formulaire.
- `acquisition` (`array`) — acquisition mise à jour (whitelist,
`fournisseur_id`, `facture_document`…), remontée **même en cas
d'erreur** pour que le template réaffiche la saisie.
- `formErrors` (`array`) — erreurs indexées par champ.
- `ligneData` (`array`) — données de ligne saisies (add_ligne).
- `isRedirect()` : `true` si `response` est non-null.

- `create()`, `update()` et `delete()` adaptés pour consommer le DTO
(`$result->isRedirect()`, `$result->response`, `$result->acquisition`,
`$result->formErrors`, `$result->ligneData`). Le cas `valider` de
`update()` reste hors du match DTO car `performValidation()` retourne
directement une `Response`.

- Les 4 handlers passent de `private` à `protected` pour permettre la
surcharge dans une sous-classe de test
(`TestableAcquisitionController`). Changement de visibilité
iso-comportement, motivé par la testabilité.

- Aucun changement de comportement observable : routes, templates,
managers, validators et flux HTTP inchangés.

### Added

- `app/Engine/HandlerResult.php` : DTO immuable portant le contrat
des handlers.
- `tests/Unit/Engine/HandlerResultTest.php` : 11 tests (constructeur,
valeurs par défaut, `isRedirect()` sur `RedirectResponse` et
`Response` simple, immutabilité des 4 propriétés).
- `tests/Unit/Controller/AcquisitionControllerHandlersTest.php` :
4 tests des handlers couvrant les cas qui court-circuitent avant tout
appel BDD (référence vide, whitelist, absence d'appel à
`FactureUploader::upload()`, `handleDeleteAction` sur acquisition
validée).
- `tests/Unit/Controller/Support/TestableAcquisitionController.php` :
sous-classe de test exposant les handlers protégés et injectant un
`FactureUploader` réel (classe `final`, non mockable) sur un
répertoire temporaire.

### Tests

- Unit : 38 → 53 tests (+15), 115 assertions.
- Integration : 88 tests (inchangés), 164 assertions.
- **Total : 141 tests verts** (53 Unit + 88 Integration).

### Notes

- `FactureUploader` et `AcquisitionValidator` sont `final` et ne
peuvent donc pas être mockés par PHPUnit. Les tests Unit utilisent
des instances réelles avec répertoire temporaire pour le premier,
et court-circuitent le second (jamais appelé dans les scénarios
testés).
- Les scénarios qui nécessitent la BDD (référence dupliquée, échec
`save()`) restent couverts par la suite Integration existante.

## [0.17.13] — 2026-10-03

### Changed

- **AcquisitionController** : extraction effective de `handleDeleteAction()`
depuis `delete()` (Vague 6), en symétrie avec les handlers extraits
dans les vagues 3 et 4. Le handler retourne toujours une `Response`
(pas de rendu de formulaire en cas d'erreur sur cette action).
`delete()` public ne fait plus que le pré-vol (permissions, CSRF,
existence) puis délègue. Aucun changement de comportement.

### Fixed

- **Release v0.17.12** : le refactor `handleDeleteAction` n'avait pas
été commité avant le tag. Le tag `v0.17.12` ne contient que le
CHANGELOG et `version.txt`. Le code est livré ici en v0.17.13. 

## [0.17.12] — 2026-10-03

> ⚠️ **Release incomplète** : le refactor `handleDeleteAction` annoncé
> dans cette release a été livré dans la v0.17.13. Seul le CHANGELOG et
> `version.txt` ont été taggés ici par erreur.

### Changed

- **AcquisitionController** : extraction de `handleDeleteAction()` depuis
`delete()` (Vague 6). Voir v0.17.13 pour le détail.
## [0.17.11] — 2026-10-03

### Changed

- **FactureUploader** : extraction du service d'upload de factures
(`AcquisitionController::uploadFacture()` et helpers associés) vers
`Epiclub\Engine\FactureUploader` (issue #40, Étape A).
- Le chemin d'uploads est injecté au constructeur.
- Les erreurs remontent via `FactureUploadException` (codes
`TOO_LARGE`, `BAD_MIME`, `IO_ERROR`, `INVALID`) au lieu de
`$lastUploadError` (état mutable local).
- `delete()` centralise la suppression best-effort des fichiers.
- Aucun changement de comportement observable côté utilisateur.

### Tests

- Unit : 28 → 38 tests (+10 sur `FactureUploader`), 80 assertions.
- Integration : 88 tests (inchangés).

## [0.17.10] — 2026-10-03

### Security

- **CSRF** : extraction de `AbstractController::validateCsrf()` vers
`Epiclub\Engine\CsrfValidator`, couverte par 9 tests unitaires.
Toute suppression accidentelle du `throw` (régression 0361ec6) fera
désormais échouer les tests. Aucun changement de comportement.

### Tests

- Unit : 19 → 28 tests (+9), 62 assertions.

## [0.17.9] — 2026-10-03

### Changed

- **AcquisitionController** : refactor des actions POST `create` et `update`
  (Vagues 3 et 4 du chantier #34).
  - `create()` et `update()` passent d'environ 150 lignes de `if/else`
    imbriqués à un dispatch `match($action)` de ~35 lignes chacun.
  - Extraction de trois handlers privés suivant une convention uniforme
    `?Response` (`Response` = redirection immédiate, `null` = rendu du
    formulaire avec erreurs) :
    - `handleCreateAction()` (depuis `create()`)
    - `handleUpdateAction()` (depuis `update()`)
    - `handleAddLigneAction()` (depuis `update()`)
  - `validateCsrf()` et `isPostTruncated()` restent dans les méthodes
    publiques, **avant** le dispatch, pour préserver leur sémantique
    (throw / court-circuit sur POST tronqué).
  - Comportement inchangé : 88 tests d'intégration verts, 165 assertions.
    Aucune modification des routes, templates, managers ni validators.