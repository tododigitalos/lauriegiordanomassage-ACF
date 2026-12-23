# Changelog

Format : [Keep a Changelog](https://keepachangelog.com/fr/1.1.0/) · versionnage [SemVer](https://semver.org/lang/fr/).

## [Non publié]

## [0.4.1] — 2026-12-23
### Ajouté
- Workflow GitHub Actions « Déploiement production », lancé à la main (confirmation « PROD »), avec ses propres secrets (environnement `production`).

### Modifié
- Animations : les éléments apparaissent plus tôt au défilement (dès 95 % de la hauteur de l'écran au lieu de 80 %), presque sans pause (50 ms au lieu de 200 ms, 80 ms entre éléments au lieu de 120 ms) et à vitesse normale (au lieu de 0,7×).

## [0.4.0] — 2026-12-23
### Ajouté
- Réglages du site : champ « Clé API CARTO ». Avec la clé, la carte utilise le fond CARTO de l'ancien site sur tous les domaines ; sans clé, le fond Esri.

### Ajouté (suite)
- Miniature du thème (`screenshot.png`, 1200 × 900) pour Apparence › Thèmes.

### Modifié
- Carte : le choix du fond ne dépend plus du domaine (CARTO exige désormais une clé partout).

## [0.3.0] — 2026-12-23
### Ajouté
- SEO : données structurées HealthAndBeautyBusiness (adresse, position, téléphone, e-mail, tarifs) à partir des Réglages du site ; méta `theme-color`.
- Sécurité : en-têtes HSTS (HTTPS), Cross-Origin-Opener-Policy et Content-Security-Policy (frame-ancestors, object-src, base-uri, form-action) ; Permissions-Policy étendue.

### Modifié
- Performances : image principale et logo exclus du lazy-load de LiteSpeed (chargement immédiat, `fetchpriority="high"`) ; scripts du thème exclus du retard JS de LiteSpeed (animations prêtes dès l'affichage) ; police Newsreader italique préchargée ; images servies aux formats natifs avec des `sizes` exacts.
- Cartes soins : les images reprennent leur texte alternatif de la médiathèque.

### Retiré
- Schéma Article et auteur sur les pages (le nom de l'auteur était l'identifiant de connexion de l'administrateur).
- En-têtes `X-Powered-By` et `Link: shortlink`, route oEmbed de l'API REST (nom de l'auteur), flux RSS (pas de blog : /feed/ redirige vers l'accueil).
- Formats d'image propres au thème (hero, card, portrait), non utilisés par les médias existants.

## [0.2.0] — 2026-12-23
### Corrigé
- Déploiement : `ssh-keyscan` réessaie jusqu'à 5 fois (échecs ponctuels de connexion au serveur).

### Ajouté
- Champ commun « Taille du titre (px) » sur toutes les sections.
- Introduction : hauteur de l'image ; Texte et encadré : largeur de l'encadré ; Bandeau d'appel : taille et alignement du bouton (réglages par page, comme la prod).
- Coordonnées et carte : mots en italique (*…*) dans la mention.
- Introduction : champ « Texte enrichi » (paragraphes et listes sous le texte).
- Texte en deux colonnes : mise en page « Une colonne ».
- Texte et encadré : valeur optionnelle par élément (liste de repères : date en italique + libellé).
- Soins détaillés : premier numéro et position de l'image (alternance, gauche, droite), pour un soin par section.
- Coordonnées et carte : porte le h1 quand il est en première section.

### Modifié
- Alignement sur la prod : orange `#e85e26` (boutons, bandeau, surtitres), prix `#b96a43`, fond du header `#f6f4ee`, titres de section à 46 px, titres de l'Introduction toujours en grand.
- Proportions d'images alignées sur la prod : Introduction 9:8, cartes soins 4:3, soins détaillés 11:10.
- Tarifs : grille dans un encadré.
- Header et pied de page : marges, tailles du logo, du menu et du bouton de la prod.
- Typographie alignée sur les valeurs de la prod (tailles, graisses, interlignes, approches, couleurs) pour chaque élément : surtitres, titres, textes, listes, boutons, menu, pied de page.
- Conteneur à 1170 px et colonnes aux proportions de la prod.
- Carte : fond CARTO « light_all » et teinte chaude identiques à la prod sur lauriegiordanomassage.com ; fond Esri sur la démo, où CARTO affiche « API KEY REQUIRED ».

## [0.1.1] — 2026-12-12
### Corrigé
- Carte : fond Esri World Light Gray (sans clé) au lieu de CARTO, dont les fonds affichent désormais « API KEY REQUIRED ».

## [0.1.0] — 2026-12-11
### Ajouté
- Initialisation du thème à partir de la base Todo ACF (thème Samuel Moreau v0.1.0).
- Design system Laurie Giordano repris du site Elementor : Newsreader (titres), Mulish (texte), DM Sans (navigation, boutons), auto-hébergées ; fonds crème et sable, orange de marque, rayon 14 px.
- Header clair avec logo typographique et bouton « Prendre rendez-vous » ; pied de page avec coordonnées et mention des soins.
- Réglages du site : logo typographique, téléphone, e-mail, adresse, coordonnées GPS, mention des soins, bouton du header, mention de bas de page.
- Blocs : Introduction, Texte en deux colonnes, Cartes soins, Citation, Étapes numérotées, Texte et encadré, Bandeau d'appel, Coordonnées et carte (Leaflet auto-hébergé), Repères, Soins détaillés, Tarifs. Aperçus fil de fer dans la modale « Ajouter une section ».
- Désactivation des commentaires intégrée au thème (front, admin, API REST, pings).
- Duplication de contenu intégrée au thème (lien « Dupliquer » dans les listes et la barre d'admin).
- Workflow GitHub Actions de déploiement sur le staging (`demo.lauriegiordanomassage.com`).

### Modifié
- Fonds de section : Crème, Sable, Orange (au lieu de Clair, Rose pâle, Sombre).
- Styles de bouton : Orange, Crème, Contour, Lien souligné.
- Animations : apparition au défilement conservée ; crans de défilement et barre de progression retirés.
- Orange des boutons, du bandeau et des petits textes assombri pour atteindre le contraste RGAA (voir README).

### Retiré
- Blocs propres au site Samuel Moreau / ECS : hero vidéo, chiffres clés, cartes, services, média + texte, ancres, formulaire de contact.
