=== Albums Photos pour Elementor ===
Version: 1.0.1
Requires PHP: 7.4
Requires at least: WordPress 5.8, Elementor 3.5 (Elementor optionnel)

== Description ==

Ce plugin ajoute un type de contenu "Album Photo" à votre site WordPress.

Fonctionnalités :
* Créer/gérer des albums photos depuis l'administration (menu "Albums Photos")
* Ajout des photos via la médiathèque WordPress classique, avec réorganisation par glisser-déposer
* Deux widgets Elementor :
  - "Derniers Albums Photos" : à placer sur la page d'accueil, affiche les X derniers albums (4 par défaut)
  - "Grille Albums Photos (tous)" : à placer sur une page "Photos" pour lister tous les albums, avec filtre par catégorie
* Une page d'archive automatique à l'URL /photos/ qui liste tous les albums, même sans Elementor
* Une fiche album automatique par album, avec galerie et lightbox
* Deux shortcodes de secours : [pae_recent_albums] et [pae_albums_grid]

== Installation ==

1. Copier le dossier "photo-albums-elementor" dans /wp-content/plugins/
2. Activer le plugin depuis "Extensions" dans l'administration
3. Un nouveau menu "Albums Photos" apparaît : cliquer sur "Ajouter un album"
4. Renseigner le titre, une description (optionnelle), une image mise en avant (couverture)
   et ajouter les photos via le bouton "Ajouter des photos"
5. Publier l'album

== Utilisation avec Elementor ==

* Page d'accueil : éditer avec Elementor, glisser le widget "Derniers Albums Photos" (catégorie "Albums Photos")
* Page Photos : éditer avec Elementor, glisser le widget "Grille Albums Photos (tous)"
  (ou ne rien faire : la page d'archive automatique à /photos/ existe déjà par défaut)

Ajouter un nouvel album n'oblige jamais à modifier une page : il apparaît
automatiquement dans les widgets et dans la page d'archive /photos/.

== Sans Elementor ==

Utiliser les shortcodes dans n'importe quelle page/article :
[pae_recent_albums number="4" columns="4"]
[pae_albums_grid number="0" columns="4"]

== Changelog ==

= 1.0.1 =
* La visionneuse (lightbox) affiche les photos en taille originale au lieu de la taille "large" (1024 px).

= 1.0.0 =
* Version initiale.
