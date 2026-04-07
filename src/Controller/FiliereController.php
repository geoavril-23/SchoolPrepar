<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route; // Ne pas oublier cet import !
use Symfony\Component\Routing\Requirement\Requirement;

class FiliereController extends AbstractController
{
    #[Route('/filiere', name: 'app_filiere_index')]
    public function index(): Response
    {
        // On ajoute 'front/' car c'est là que tu as rangé tes fichiers
        return $this->render('front/filiere/index.html.twig');
    }

    #[Route('/filiere/{id}', name: 'app_filiere_show', requirements :['id' => '\d+'] )]
    public function show(int $id): Response
    {
        // On ajoute aussi 'front/' ici
        return $this->render('front/filiere/show.html.twig', [
            'id' => $id
        ]);
    }
}