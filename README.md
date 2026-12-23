# Laurie Giordano — thème WordPress + ACF Pro

Thème sur mesure de **lauriegiordanomassage.com** (praticienne en massage bien-être, Nantes — Chantenay), qui remplace Hello Elementor + Elementor Pro + JetEngine/JetElements/JetBlocks.
Construit sur la base Todo ACF de Todo Digital (reprise du thème Samuel Moreau). Staging : https://demo.lauriegiordanomassage.com/

> Objectifs : SEO, performances (Lighthouse ≥ 95), accessibilité RGAA 4.1.2 / WCAG 2.2 AA, sécurité.

---

## Base Todo ACF

Stack « WORDPRESS+ACF » de Todo Digital : pas d'Elementor, pas de Gutenberg. Les pages sont composées dans le backoffice à partir d'un **catalogue de blocs** (ACF Flexible Content). Le client remplit des champs ; la mise en page vit dans le code.

## Prérequis
- WordPress ≥ 6.4, PHP ≥ 8.1
- **ACF Pro** (obligatoire : Flexible Content, Options Page, Repeater)
- Rank Math (recommandé) + son module ACF pour l'analyse SEO des champs

## Principe
1. Maquette HTML/CSS validée avec le client (ou Figma → intégration HTML).
2. Chaque section de la maquette devient un dossier `blocks/<slug>/`.
3. Le client ajoute, ordonne et remplit les sections dans *Pages › Modifier › Sections de la page*.

## Anatomie d'un bloc
```
blocks/mon-bloc/
├── fields.php      # return [ 'label' => …, 'description' => …, 'provides_h1' => false, 'fields' => [ …champs ACF sans clé… ] ];
├── template.php    # HTML ; variables disponibles : $fields (array), $index (int, 0 = première section), $slug
├── style.css       # optionnel, chargé seulement si le bloc est sur la page
├── script.js       # optionnel, idem, chargé en defer
└── thumbnail.svg   # aperçu dans la modale « Ajouter une section » (svg, png, jpg ou webp, ≈ 600×400)
```
Les clés ACF sont générées automatiquement (`field_<slug>_<name>`). Les champs `theme` (fond clair/sombre), `anchor` (id HTML) et `overlap` (passer par-dessus la section précédente au défilement) sont ajoutés à chaque bloc. Un bloc ne doit pas mettre `overflow: hidden` sur un parent de section, sinon l'épinglage (`sticky`) ne fonctionne plus.

## Modale « Ajouter une section »
Le bouton *Ajouter une section* ouvre une modale en grille : aperçu, nom et description de chaque bloc, champ de recherche. Les blocs ayant atteint leur nombre maximum sont grisés. Le « + » d'une section existante insère la nouvelle section juste avant elle.
- Intégrée au thème (`inc/admin.php`, `assets/admin/`), **aucune dépendance à ACF Extended**.
- Aperçu : `blocks/<slug>/thumbnail.(svg|png|jpg|webp)`, ratio 3:2 (≈ 600 × 400). Les blocs du thème ont un aperçu fil de fer en SVG ; pour un projet, le remplacer par une capture du bloc réel (même nom de fichier, `webp` ou `png`, priorité au `webp`). Sans fichier, la modale affiche un cadre barré avec le nom du bloc.
- Filtre `todo_acf_sections_modal` : modifier les libellés, les blocs ou ajouter d'autres champs Flexible Content (`fieldKeys`).

## Règles de rendu (RGAA / SEO)
- **Un seul h1** : rendu par `page.php` depuis le titre de la page, sauf si le premier bloc a `provides_h1 => true` (ex. `hero`). Les blocs utilisent `todo_acf_heading( $text, 2 )` et descendent en h3/h4 à l'intérieur.
- **Tout est échappé** via les helpers (`todo_acf_image`, `todo_acf_link`, `todo_acf_heading`, `todo_acf_rich`). Jamais de `echo $fields['x']` brut.
- **Images** : alt géré dans la médiathèque ; une image décorative passe `$decorative = true` → `alt=""`.
- **Liens** : libellé explicite ; `target="_blank"` ajoute automatiquement `rel="noopener"` + « (nouvelle fenêtre) » pour les lecteurs d'écran.
- **Landmarks** : `header`, `nav[aria-label]`, `main#main`, `footer` ; lien d'évitement en premier élément.
- **Mouvement** : toute animation doit respecter `prefers-reduced-motion` (déjà géré dans `base.css` pour CSS ; à gérer dans le JS du bloc).
- **Cibles** : boutons et liens de navigation ≥ 44 px de hauteur.

## Animations (`inc/motion.php`)

- GSAP 3 + ScrollTrigger auto-hébergés dans `assets/vendor/`.
- Apparition au défilement appliquée automatiquement aux sections (surtitre, titre mot à mot, chapô, boutons, listes,
  cartes, images, chiffres clés) par `assets/js/motion.js` ; styles dans `assets/css/motion.css`.
- Réglage par section « Animation » (champ commun) : « Sans animation » ajoute `data-motion="off"` à la section.
- Effet imposé dans un template : `data-m="fade|up|words|rows|stagger|image"`.
- Désactivé sans JS et avec `prefers-reduced-motion: reduce`.

## Thème enfant (par projet)
```
mon-client/
├── style.css           # Template: todo-acf
├── functions.php       # vide ou hooks projet
├── assets/css/child.css  # surcharge des tokens (:root { --color-primary: … }) et styles projet
├── blocks/             # blocs spécifiques, ou surcharge d'un bloc parent (même slug)
└── acf-json/           # CPT, taxonomies, groupes créés dans l'UI ACF
```

## Blocs disponibles
| Bloc | Usage sur le site |
|---|---|
| `hero` — Introduction | Première section de chaque page (porte le h1). Avec image : accueil ; sans image : pages intérieures. Bouton(s), téléphone et mention en option. |
| `split-text` — Texte en deux colonnes | L'approche, Le mouvement d'abord, Vers le massage, Le fil rouge, Pourquoi proposer des massages… |
| `soins-cards` — Cartes soins | Les soins (accueil) : image, numéro, nom, texte, prix, mention. |
| `quote` — Citation | Citations en grand italique. |
| `steps` — Étapes numérotées | Le déroulé d'une séance, Mes besoins pour intervenir. |
| `highlight` — Texte et encadré | Massage en entreprise + encadré « Les bienfaits observés ». |
| `cta-banner` — Bandeau d'appel | Bon cadeau (fond orange, décor en option). |
| `contact` — Coordonnées et carte | Téléphone, e-mail, adresse (Réglages du site) et carte Leaflet. |
| `milestones` — Repères | Liste de repères pleine largeur (non utilisée : les Repères de la page À propos sont dans l'encadré du bloc Texte et encadré). |
| `soins-detail` — Soins détaillés | Massage Suédois, Massage Californien (page Les soins). |
| `pricing` — Tarifs | Durées et prix. |
| `text` — Texte | Mentions légales, pages de texte. |

Dans les titres, `*mot*` met le mot en italique orange ; un retour à la ligne force un saut de ligne.
Fonds de section (champ commun) : Crème, Sable, Orange.

## Réglages du site
*Réglages du site* (page d'options ACF) : logo typographique (nom + mention), téléphone, e-mail, adresse, coordonnées GPS de la carte, mention « non thérapeutique et non sexuel », bouton du header, mention de bas de page. Ces informations alimentent le header, le pied de page, le bloc Coordonnées et le téléphone du bloc Introduction.

## Intégré au thème (pas d'extension)
- **Gutenberg désactivé** partout (`inc/editor.php`), y compris les styles de blocs en front (`inc/performance.php`).
- **Commentaires désactivés** partout : front, admin, barre d'admin, API REST, pings (`inc/comments.php`).
- **Duplication de contenu** : lien « Dupliquer » dans les listes et la barre d'admin ; la copie (brouillon) reprend sections ACF, taxonomies et métadonnées (`inc/duplicate.php`).
- **Carte** : Leaflet auto-hébergé, chargé seulement avec le bloc Coordonnées ; tuiles CARTO light_all sur le domaine de prod (comme l'ancien site), Esri World Light Gray ailleurs (CARTO refuse les domaines inconnus) (`inc/map.php`).

## Couleurs et contraste
Les couleurs sont identiques à la prod (Elementor) : orange `#e85e26` pour les boutons, le bandeau, les surtitres et les numéros, terracotta `#b96a43` pour les prix.
Écart RGAA connu (critère 3.2) : texte blanc sur orange 3,5:1 et orange sur crème 3,3:1, sous le seuil de 4,5:1 pour le texte courant. Pour corriger, il suffit de changer `--color-orange-strong` et `--color-orange-text` dans `assets/css/tokens.css` (ex. `#c24a18` et `#b8461a`).

## Menus
- **Navigation principale** : un seul niveau (le bouton « Prendre rendez-vous » vient des Réglages du site).
- **Pied de page** : un seul niveau, liens en ligne.
- **Liens légaux** : bas de page.

## Hooks utiles
- `todo_acf_blocks` : filtrer le catalogue (retirer un bloc pour un projet).
- `todo_acf_sections_locations` : ajouter les sections à un CPT.
- `todo_acf_common_fields` : modifier les champs communs.
- `todo_acf_used_blocks` : déclarer des blocs rendus hors Flexible Content (ex. depuis une page d'options).
- `todo_acf_sections_modal` : réglages de la modale « Ajouter une section ».

## Vérifications avant livraison
- Lighthouse (perf, a11y, SEO) ≥ 95 sur les gabarits.
- Test clavier complet (Tab, Échap sur le menu), zoom 200 %, axe DevTools sans erreur.
- `wp-launch-checklist` du projet STACK.
- Staging non indexable (`robots.txt` + « Demander aux moteurs de ne pas indexer ») ; production indexable.

## Versionnage
Semver + `CHANGELOG.md` à chaque release.

## Déploiement (GitHub Actions)
Chaque push sur `main` déploie le thème sur le staging via rsync/SSH (`.github/workflows/deploy-staging.yml`, environnement GitHub `staging`). Lancement manuel possible depuis l'onglet *Actions*.

Secrets à définir dans *Settings › Secrets and variables › Actions* :
| Secret | Exemple |
|---|---|
| `SSH_HOST` | hôte SSH de l'hébergeur du staging |
| `SSH_PORT` | `22` |
| `SSH_USER` | utilisateur SSH |
| `SSH_PRIVATE_KEY` | clé privée dont la clé publique est dans `~/.ssh/authorized_keys` du serveur |
| `DEPLOY_PATH` | chemin absolu vers `wp-content/themes/lauriegiordanomassage-acf` |

`rsync --delete` rend le dossier du serveur identique au dépôt : toute modification faite directement sur le serveur est écrasée.

## Flux de travail Git
- `main` = ce qui est sur le staging (déployé automatiquement).
- Travail sur des branches `feat/…`, `fix/…`, fusionnées dans `main` par pull request.
- Une release = tag `vX.Y.Z` + entrée dans `CHANGELOG.md` + `Version` dans `style.css`.
