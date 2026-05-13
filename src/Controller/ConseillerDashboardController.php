<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/conseiller')]
class ConseillerDashboardController extends AbstractController
{
    #[Route('/', name: 'conseiller_dashboard')]
    public function index(): Response
    {
        return $this->render('conseiller/dashboard.html.twig', [
            'controller_name' => 'ConseillerDashboardController',
        ]);
    }
}
