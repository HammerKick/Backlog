<?php

namespace App\Controller;

use App\Entity\GameEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class GamePageController extends AbstractController
{
    #[Route('/game/page', name: 'app_game_page')]
    public function index(Request $request): Response
    {

        $session = $request->getSession();
        $game = $session->get("game");

        return $this->render('game_page/game_page.html.twig', ["game" => $game]);
    }
}
