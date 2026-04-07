<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;

class HomeController extends AbstractController
{
    public function index(): Response
    {
        // Renvoie vers templates/front/home.html.twig
        return $this->render('front/home.html.twig');
    }
}