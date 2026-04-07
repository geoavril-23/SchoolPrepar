<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;

class EtablissementController extends AbstractController
{
    public function index(): Response
    {
        // Renvoie vers templates/etablissement/index.html.twig
        return $this->render('front/etablissement/index.html.twig', [
            'etablissements' => []
        ]);
    }
}