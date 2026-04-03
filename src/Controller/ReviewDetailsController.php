<?php

namespace App\Controller;

use App\Entity\Review;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ReviewDetailsController extends AbstractController
{
    #[Route('/review/details/{id}', name: 'review_details')]
    public function reviewDetails(Review $review): Response
    {
        return $this->render('review_details/review_details.html.twig', [
            "review" => $review,
            "game" => $review->getGame()
        ]);
    }
}
