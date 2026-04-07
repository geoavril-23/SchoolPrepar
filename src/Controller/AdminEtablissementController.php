<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/etablissement')]
class AdminEtablissementController extends AbstractController
{
    #[Route('/', name: 'admin_etablissement_index')]
    public function index(): Response
    {
        $etablissements = [
            [
                'id' => 1,
                'nom' => 'IPNet Institute of Technology',
                'adresse' => 'Tokoin Gbadago',
                'telephone' => '+228 90 00 00 00',
                'nbFilieres' => 12
            ],
            [
                'id' => 2,
                'nom' => 'Université de Lomé',
                'adresse' => 'Adidogomé',
                'telephone' => '+228 22 21 35 24',
                'nbFilieres' => 45
            ],
        ];

        return $this->render('admin/etablissement/index.html.twig', [
            'etablissements' => $etablissements,
        ]);
    }
}