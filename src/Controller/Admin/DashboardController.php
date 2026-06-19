<?php

namespace App\Controller\Admin;

use App\Repository\ClientRepository;
use App\Repository\FeedbackRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DashboardController extends AbstractController
{
    #[Route('/admin', name: 'app_admin_dashboard')]
    public function index(
        ClientRepository $clientRepository,
        FeedbackRepository $feedbackRepository
    ): Response {
        $feedbacks = $feedbackRepository->findAll();

        $averageRating = null;

        if (count($feedbacks) > 0) {
            $totalRating = array_sum(
                array_map(
                    static fn($feedback): int => $feedback->getRating(),
                    $feedbacks
                )
            );

            $averageRating = round($totalRating / count($feedbacks), 1);
        }

        return $this->render('admin/dashboard/index.html.twig', [
            'pageTitle' => 'Admin dashboard',
            'totalClients' => $clientRepository->count([]),
            'activeClients' => $clientRepository->count([
                'status' => 'active',
            ]),
            'totalFeedbacks' => $feedbackRepository->count([]),
            'averageRating' => $averageRating,
            'latestClients' => $clientRepository->findBy(
                [],
                ['createdAt' => 'DESC'],
                5
            ),
            'latestFeedbacks' => $feedbackRepository->findBy(
                [],
                ['createdAt' => 'DESC'],
                5
            ),
        ]);
    }
}