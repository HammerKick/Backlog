<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class GameListController extends AbstractController
{
    #[Route('/game/list', name: 'app_game_list')]
    public function index(): Response
    {

        $games = [
            [
                'title' => 'Super Mario Galaxy',
                'release_date' => '2007-11-01',
                'price' => 49.99,
                'genre' => 'Plateformes'
            ],
            [
                'title' => 'DOOM Eternal',
                'release_date' => '1994-03-19',
                'price' => 24.99,
                'onSale' => true,
                'genre' => 'FPS'
            ],
            [
                'title' => 'Tales of Symphonia',
                'release_date' => '2003-08-29',
                'price' => 4.99,
                'onSale' => true,
                'genre' => 'RPG'
            ],
            [
                'title' => 'Shadow of the Colossus',
                'release_date' => '2005-10-18',
                'price' => 9.99,
                'onSale' => false,
                'genre' => 'Aventure'
            ],
        ];

        return $this->render('game_list/gamelist.html.twig', [
            'gamesList' => $games
        ]);
    }
}
