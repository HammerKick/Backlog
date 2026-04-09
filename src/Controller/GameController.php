<?php

namespace App\Controller;

use App\Entity\Game;
use App\Form\GameType;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\SluggerInterface;

final class GameController extends AbstractController
{
    #[Route('/game/add', name: 'app_add_game')]
    public function addGame(
        Request $request,
        ManagerRegistry $doctrine,
        SluggerInterface $slugger,
        #[Autowire('%kernel.project_dir%/public/uploads/boxArts')] string $boxArtDirectory
    ): Response {

        if (!$this->getUser()) {
            return $this->redirectToRoute("app_home");
        }

        $newGame = new Game();
        $session = $request->getSession();

        $form = $this->createForm(GameType::class, $newGame);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $boxArt = $form->get('boxArt')->getData();

            if ($boxArt) {
                $boxArtFileName = pathinfo($boxArt->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFileName = $slugger->slug($boxArtFileName);
                $newFilename = $safeFileName . '-' . uniqid() . '.' . $boxArt->guessExtension();

                try {
                    $boxArt->move($boxArtDirectory, $newFilename);
                } catch (FileException $e) {
                }

                $newGame->setBoxArt($newFilename);
            }

            $entityManager = $doctrine->getManager();
            $entityManager->persist($newGame);
            $entityManager->flush();

            $session->set("game", $newGame);
            return $this->redirectToRoute('app_game_page', ["game" => $newGame, "reviews" => $newGame->getReviews()]);
        }

        return $this->render('add_game/add_game.html.twig', [
            "form" => $form->createView()
        ]);
    }
    #[Route('/game/update/{id}', name: 'update_game')]
    public function updateGame(
        Request $request,
        ManagerRegistry $doctrine,
        Game $game,
        SluggerInterface $slugger,
        #[Autowire('%kernel.project_dir%/public/uploads/boxArts')] string $boxArtDirectory
    ): Response {

        if (!$this->getUser()) {
            return $this->redirectToRoute("app_home");
        }

        $session = $request->getSession();
        $form = $this->createForm(GameType::class, $game);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $boxArt = $form->get('boxArt')->getData();

            if ($boxArt) {
                // Supprimer l'ancienne image si elle existe
                $oldBoxArt = $game->getBoxArt();
                if ($oldBoxArt) {
                    $oldFilePath = $boxArtDirectory . '/' . $oldBoxArt;
                    if (file_exists($oldFilePath)) {
                        unlink($oldFilePath);
                    }
                }

                $boxArtFileName = pathinfo($boxArt->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFileName = $slugger->slug($boxArtFileName);
                $newFilename = $safeFileName . '-' . uniqid() . '.' . $boxArt->guessExtension();

                try {
                    $boxArt->move($boxArtDirectory, $newFilename);
                } catch (FileException $e) {
                }

                $game->setBoxArt($newFilename);
            }

            $entityManager = $doctrine->getManager();
            $entityManager->persist($game);
            $entityManager->flush();

            $session->set("game", $game);
            return $this->redirectToRoute('app_game_page', ["game" => $game, "reviews" => $game->getReviews()]);
        }

        return $this->render('add_game/add_game.html.twig', [
            "form" => $form->createView()
        ]);
    }
}
