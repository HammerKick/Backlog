<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class IndexController extends AbstractController {

    #[Route('/', name: 'index')]
    public function index(): Response {
            return new Response("<html><h2>Bonjour</h2></html>");
        }

    #[Route('/about', name: 'about')]
    public function about(): Response {
        return $this->render('home/about.html.twig');
    }
}