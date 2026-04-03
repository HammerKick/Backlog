<?php

namespace App\Controller;

use App\Entity\Game;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class GameListController extends AbstractController
{
    #[Route('/game/list', name: 'app_game_list')]
    public function getGameList(ManagerRegistry $doctrine): Response
    {

        $games = $doctrine->getRepository(Game::class)->findAll();

        return $this->render('game_list/gamelist.html.twig', [
            'gamesList' => $games
        ]);
    }
}
