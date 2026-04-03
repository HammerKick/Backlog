<?php

namespace App\Controller;

use App\Entity\GameEntity;
use App\Form\GameType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AddGameController extends AbstractController
{
    #[Route('/game/add', name: 'app_add_game')]
    public function addGame(Request $request): Response
    {

        $newGame = new GameEntity();
        $session = $request->getSession();

        $form = $this->createForm(GameType::class, $newGame);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            dump($newGame);
            $session->set("game", $newGame);
            return $this->redirectToRoute('app_game_page', ["game" => $newGame]);
        }

        return $this->render('add_game/add_game.html.twig', [
            "form" => $form->createView()
        ]);
    }
}
