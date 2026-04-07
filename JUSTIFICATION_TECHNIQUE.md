# Rapport Technique - Projet SchoolPrepar (TP Symfony)
**Auteur :** Georges AWESSO (Génie Logiciel)

## 1. Modèle Initial et Objectifs
Le projet vise à développer une plateforme de présentation et de gestion centralisée d'établissements scolaires. 
L'objectif technique principal était de mettre en place une couche métier (Doctrine ORM) robuste et de créer une interface d'administration propre pour gérer les données.

Les entités ciblées dans cette itération sont :
* **Établissement** : Entité principale.
* **Filière** : Domaines d'études proposés par les établissements.
* **Événement** : Activités liées aux établissements (ex: Portes ouvertes).

## 2. Choix Techniques et Relations de Données
Afin de garantir une architecture évolutive, j'ai implémenté le modèle relationnel suivant via Doctrine ORM :

* **Filière -> Établissement (ManyToOne)** : Une filière est rattachée à un établissement physique spécifique, mais un établissement peut proposer plusieurs filières. Ce choix technique est justifié par la nécessité de lier très simplement les offres d'études à l'école parente.
* **Événement -> Établissement (ManyToOne)** : Un événement a lieu dans le contexte d'un seul établissement. L'établissement peut organiser plusieurs événements au cours d'une année scolaire.
* **Filière <-> Élève (ManyToMany)** : Bien qu'inactif dans les formulaires de l'administration courante pour éviter la sur-complexité de la saisie, ce lien a été conçu en ManyToMany, traduisant le fait qu'un élève puisse s'intéresser à plusieurs filières.

## 3. Interfaces et Intégration
* **Génération Automatique (Make:CRUD)** : J'ai utilisé le MakerBundle de Symfony (`make:crud`) pour initier le code de base des classes `AdminEtablissementCrudController`, `AdminFiliereCrudController` et `AdminEvenementCrudController`. Cela assure le respect de l'architecture MVC et des bonnes pratiques Symfony (Routing, Forms, CSRF protection).
* **Intégration du Template Dashmin** : Au lieu d'utiliser les simples vues HTML de base, j'ai complètement revu l'esthétique du Back-Office. 
  J'ai utilisé l'héritage standardisé de Twig (`{% extends 'admin/base.html.twig' %}`) pour fondre toutes les vues du CRUD dans le design moderne "Dashmin".
* **Refactoring CSS et Routing** : 
  * Tous les boutons, tableaux interactifs et alertes ont reçu les propriétés CSS adaptées au contexte utilisateur.
  * J'ai manuellement structuré le fichier `routes.yaml` et retiré les préfixes (`app_`) encombrants générés par défaut par Symfony dans les contrôleurs, afin de créer une nomenclature de flux d'URL plus propre `/admin/etablissement/crud`.

## 4. Données de Test (Fixtures)
Afin d'éprouver la robustesse de l'affichage et de livrer un produit directement testable, j'ai implémenté un système d'injection automatisé dans `AppFixtures.php`. L'exécution a permis de populer la base de données de 5 entités cohérentes par modèle (ex: IPNet, IAI, UL) validant le bon fonctionnement des relations de clés étrangères.

---
**Bilan :** L'interface "Back-Office" du projet SchoolPrepar est désormais entièrement finalisée, navigable, persistante, et respecte de très hauts standards de présentation pour un panel de contrôle.
