<?php

namespace App\Controller;

use App\Entity\Game;
use App\Entity\Review;
use App\Form\ReviewType;
use App\Repository\GameRepository;
use App\Repository\ReviewRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Constraints\Date;

final class ReviewController extends AbstractController
{
    #[Route('/game/review/{id}', name: 'game_review')]
    public function reviewGame(Request $request, ManagerRegistry $doctrine, Game $game, ReviewRepository $reviewRepository): Response
    {

        $newReview = new Review();
        $form = $this->createForm(ReviewType::class, $newReview);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $newReview->setGame($game);
            $newReview->setPublishedAt(new \DateTime());
            $entityManager = $doctrine->getManager();
            $entityManager->persist($newReview);
            $entityManager->flush();

            $reviews = $reviewRepository->findBy(["game" => $game]);

            $ratingsTotal = 0;

            foreach ($reviews as $review) {
                $ratingsTotal += $review->getRating();
            }

            $game->setAverageRating($ratingsTotal / count($reviews));
            $entityManager->flush();
            return $this->redirectToRoute("app_game_list");
        }

        return $this->render('game_review/game_review.html.twig', [
            "form" => $form->createView(),
            "game" => $game
        ]);
    }
}
