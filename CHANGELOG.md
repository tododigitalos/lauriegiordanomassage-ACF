# Changelog

Format : [Keep a Changelog](https://keepachangelog.com/fr/1.1.0/) · versionnage [SemVer](https://semver.org/lang/fr/).

## [Non publié]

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
