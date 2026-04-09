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

final class ReviewController extends AbstractController
{
    #[Route('/game/review/{id}', name: 'game_review')]
    public function reviewGame(Request $request, ManagerRegistry $doctrine, Game $game, ReviewRepository $reviewRepository): Response
    {

        if (!$this->getUser()) {
            return $this->redirectToRoute("app_home");
        }
        $newReview = new Review();
        $form = $this->createForm(ReviewType::class, $newReview, [
            'platforms' => $game->getPlatforms(), // ✅ plateformes dynamiques
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $newReview->setGame($game);
            $newReview->setPublishedAt(new \DateTime());
            $newReview->setUser($this->getUser());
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

            return $this->redirectToRoute("review_details", ["id" => $newReview->getId()]); // ✅ $newReview et non $review
        }

        return $this->render('game_review/game_review.html.twig', [
            "form" => $form->createView(),
            "game" => $game
        ]);
    }

    #[Route('/review/{id}/edit', name: 'review_edit')]
    public function editReview(Request $request, Review $review, ManagerRegistry $doctrine, ReviewRepository $reviewRepository): Response
    {
        if ($review->getUser() !== $this->getUser()) {
            return $this->redirectToRoute("app_home");
        }

        $game = $review->getGame();
        $form = $this->createForm(ReviewType::class, $review, [
            'platforms' => $game->getPlatforms()
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager = $doctrine->getManager();
            $entityManager->flush();

            $reviews = $reviewRepository->findBy(["game" => $game]);
            $ratingsTotal = 0;
            foreach ($reviews as $rev) {
                $ratingsTotal += $rev->getRating();
            }
            $game->setAverageRating($ratingsTotal / count($reviews));
            $entityManager->flush();

            return $this->redirectToRoute("review_details", ["id" => $review->getId()]);
        }

        return $this->render('game_review/game_review.html.twig', [
            "form" => $form->createView(),
            "game" => $game
        ]);
    }

    #[Route('/review/{id}/delete', name: 'review_delete')]
    public function deleteReview(Review $review, ManagerRegistry $doctrine, ReviewRepository $reviewRepository): Response
    {
        if ($review->getUser() !== $this->getUser()) {
            return $this->redirectToRoute("app_home");
        }
        $game = $review->getGame();
        $entityManager = $doctrine->getManager();
        $entityManager->remove($review);
        $entityManager->flush();

        $reviews = $reviewRepository->findBy(["game" => $game]);

        if (count($reviews) > 0) {
            $ratingsTotal = 0;

            foreach ($reviews as $review) {
                $ratingsTotal += $review->getRating();
            }
            $game->setAverageRating($ratingsTotal / count($reviews));
        } else {
            $game->setAverageRating(0);
        }

        $entityManager->flush();
        return $this->redirectToRoute("existing_game_page", ["id" => $game->getId()]);
    }
}
