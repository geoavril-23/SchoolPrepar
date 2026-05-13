<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class UserDashboardController extends AbstractController
{
    #[Route('/mon-espace', name: 'user_dashboard')]
    public function index(): Response
    {
        // On récupère l'utilisateur connecté
        $user = $this->getUser();

        return $this->render('user/dashboard.html.twig', [
            'user' => $user,
        ]);
    }
}
