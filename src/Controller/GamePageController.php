<?php

namespace App\Controller;

use App\Entity\Game;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class GamePageController extends AbstractController
{
    #[Route('/game/page', name: 'app_game_page')]
    public function showNewlyCreatedGame(Request $request): Response
    {

        $session = $request->getSession();
        $game = $session->get("game");

        return $this->render('game_page/game_page.html.twig', ["game" => $game, "reviews" => $game->getReviews()]);
    }

    #[Route('/game/page/{id}', name: 'existing_game_page')]
    public function showGame(Game $game): Response
    {
        return $this->render('game_page/game_page.html.twig', [
            "game" => $game,
            "reviews" => $game->getReviews()
        ]);
    }

    #[Route('/game/page/delete/{id}', name: 'delete_game')]
    #[Route('/game/delete/{id}', name: 'delete_game')]
    public function deleteGame(
        Game $game,
        ManagerRegistry $doctrine,
        #[Autowire('%kernel.project_dir%/public/uploads/boxArts')] string $boxArtDirectory
    ): Response {

        if (!$this->getUser()) {
            return $this->redirectToRoute("app_home");
        }

        $entityManager = $doctrine->getManager();

        $boxArt = $game->getBoxArt();
        if ($boxArt) {
            $filePath = $boxArtDirectory . '/' . $boxArt;
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        $entityManager->remove($game);
        $entityManager->flush();

        return $this->redirectToRoute('app_game_list');
    }
}
