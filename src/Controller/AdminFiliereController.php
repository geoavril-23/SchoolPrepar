<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/filiere')]
class AdminFiliereController extends AbstractController
{
    #[Route('/', name: 'admin_filiere_index')]
    public function index(): Response
    {
        // On crée des données fictives pour tester ton tableau Dashmin
        $filieres = [
            ['id' => 1, 'nom' => 'Génie Logiciel', 'code' => 'GL', 'description' => 'Développement d\'applications'],
            ['id' => 2, 'nom' => 'Réseaux et Systèmes', 'code' => 'RIT', 'description' => 'Administration infrastructures'],
            ['id' => 3, 'nom' => 'Intelligence Artificielle', 'code' => 'IA', 'description' => 'Data science et ML'],
        ];

        return $this->render('admin/filiere/index.html.twig', [
            'filieres' => $filieres,
        ]);
    }
}