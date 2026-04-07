<?php

namespace App\DataFixtures;
use App\Entity\Etablissement;
use App\Entity\Filiere;
use App\Entity\Evenement;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // $product = new Product();
        // $manager->persist($product);

        // ==========================================
        // 1. CRÉATION DES ÉTABLISSEMENTS (Faites-en 5)
        // ==========================================
        $ecole1 = new Etablissement();
        $ecole1->setNom("IPNet Institute of Technology");
        $ecole1->setLocalisation("Lomé, Togo");
        $ecole1->setDescription("Université spécialisée en informatique.");
        $ecole1->setContact("+228 90 44 35 04");
        $manager->persist($ecole1); // persist = "Prépare l'enregistrement"

        $ecole2 = new Etablissement();
        $ecole2->setNom("Ecole Polytechnique de lomé");
        $ecole2->setLocalisation("Lomé, Togo");
        $ecole2->setDescription("Ecole d'ingénierie");
        $ecole2->setContact("+228 90 07 61 51");
        $manager->persist($ecole2);

        $ecole3 = new Etablissement();
        $ecole3->setNom("IAI");
        $ecole3->setLocalisation("Palais des congrès de Lomé");
        $ecole3->setDescription("Institut africain d'informatique");
        $ecole3->setContact("+228 90 88 76 09");
        $manager->persist($ecole3);

        $ecole4 = new Etablissement();
        $ecole4->setNom("ESGIS");
        $ecole4->setLocalisation("Adidogomè");
        $ecole4->setDescription("Ecole supérieure de gestion et d'informatique");
        $ecole4->setContact("+228 90 10 38 33");
        $manager->persist($ecole4);

        $ecole5 = new Etablissement();
        $ecole5->setNom("UCAO");
        $ecole5->setLocalisation("Zanguéra");
        $ecole5->setDescription("Université catholique de l'afrique de l'ouest");
        $ecole5->setContact("+228 90 80 40 52");
        $manager->persist($ecole5);

        // TODO: Créez $ecole2, $ecole3, $ecole4, $ecole5 sur le même modèle...


        // ==========================================
        // 2. CRÉATION DES FILIÈRES (Faites-en 5)
        // ==========================================
        $filiere1 = new Filiere();
        $filiere1->setNom("Génie Logiciel");
        $filiere1->setDescription("Formation en ingenieurie logiciel.");
        $filiere1->setConditionsAdmission("BAC Scientifique ou technique");
        $filiere1->setDebouches("Développeur, Ingénieur logiciel");
        $filiere1->setEtablissement($ecole1); // On la lie à IPNet !
        $manager->persist($filiere1);

        $filiere2 = new Filiere();
        $filiere2->setNom("Génie Mécanique");
        $filiere2->setDescription("Formation en génie mécanique.");
        $filiere2->setConditionsAdmission("BAC Scientifique ou technique");
        $filiere2->setDebouches("Ingénieur mécanicien, Technicien supérieur");
        $filiere2->setEtablissement($ecole2); // On la lie à Epl !
        $manager->persist($filiere2);

        $filiere3 = new Filiere();
        $filiere3->setNom("Réseaux et Télécommunications");
        $filiere3->setDescription("Formation en réseaux et télécommunications.");
        $filiere3->setConditionsAdmission("BAC Scientifique ou technique");
        $filiere3->setDebouches("Ingénieur réseaux, Technicien supérieur");
        $filiere3->setEtablissement($ecole3); // On la lie à IAI !
        $manager->persist($filiere3);

        $filiere4 = new Filiere();
        $filiere4->setNom("Marketing Digital");
        $filiere4->setDescription("Formation en marketing digital.");
        $filiere4->setConditionsAdmission("BAC Scientifique litteraire ou technique");
        $filiere4->setDebouches("Marketing digital, Community manager");
        $filiere4->setEtablissement($ecole4); // On la lie à ESGIS !
        $manager->persist($filiere4);

        $filiere5 = new Filiere();
        $filiere5->setNom("Web Design");
        $filiere5->setDescription("Formation en web design.");
        $filiere5->setConditionsAdmission("BAC Scientifique ou technique");
        $filiere5->setDebouches("Web designer, Graphiste");
        $filiere5->setEtablissement($ecole5); // On la lie à UCAO !
        $manager->persist($filiere5);

        // TODO: Créez $filiere2, $filiere3, $filiere4, $filiere5...


        // ==========================================
        // 3. CRÉATION DES ÉVÉNEMENTS (Faites-en 5)
        // ==========================================
        $event1 = new Evenement();
        $event1->setTitre("Journée Portes Ouvertes IPNET");
        $event1->setDescription("Découverte des projets Etudiants");
        $event1->setDateEvenement(new \DateTimeImmutable('2026-06-13 08:30:00'));
        $event1->setEtablissement($ecole1);
        $manager->persist($event1);

        $event2 = new Evenement();
        $event2->setTitre("Journée Portes Ouvertes IAI");
        $event2->setDescription("Découverte des locaux et des filières.");
        $event2->setDateEvenement(new \DateTimeImmutable('2026-05-20 09:00:00'));
        $event2->setEtablissement($ecole3);
        $manager->persist($event2);

        $event3 = new Evenement();
        $event3->setTitre("Semaine de l'etudiant au COUL");
        $event3->setDescription("Découverte des locaux et de la culture universitaire.");
        $event3->setDateEvenement(new \DateTimeImmutable('2026-05-23 10:30:00'));
        $event3->setEtablissement($ecole2);
        $manager->persist($event3);

        $event4 = new Evenement();
        $event4->setTitre("Journée Portes Ouvertes ESGIS");
        $event4->setDescription("Fetes et decouverte culture");
        $event4->setDateEvenement(new \DateTimeImmutable('2026-06-13 10:00:00'));
        $event4->setEtablissement($ecole4);
        $manager->persist($event4);

        $event5 = new Evenement();
        $event5->setTitre("Semaine de l'etudiant a UCAO");
        $event5->setDescription("Découverte des talents en Technologie.");
        $event5->setDateEvenement(new \DateTimeImmutable('2026-04-25 10:00:00'));
        $event5->setEtablissement($ecole5);
        $manager->persist($event5);

        // TODO: Créez $event2, $event3, $event4, $event5...


        // ==========================================
        // 4. SAUVEGARDE EN BASE DE DONNÉES
        // ==========================================
        $manager->flush(); // flush = "Exécute tous les persist dans la base SQL"
    }
}
