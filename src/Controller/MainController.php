<?php

namespace App\Controller;

use App\Repository\ArtistRepository;
use App\Repository\PerformanceRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MainController extends AbstractController
{
    #[Route('/', name: 'app_main')]
    public function index(PerformanceRepository $performanceRepository, ArtistRepository $artistRepository): Response
    {
        $allPerformances = $performanceRepository->findAll();
        $allArtists = $artistRepository->findAll();
        $performanceToday = [];
        $artistPerformance = [];
        $today = new \DateTime('today');

        foreach ($allPerformances as $performance) {
            if ($performance->getDatetime()->format('Y-m-d') === $today->format('Y-m-d')) {
                $performanceToday[] = $performance;
                $artistPerformance[$performance->getArtist()->getId()][] = $performance;
            }
        }
        return $this->render('main/index.html.twig', [
            'performancesToday' => count($performanceToday),
            'artistToday' => count($artistPerformance),
            'allArtists' => count($allArtists),
            'performances' => $performanceToday,
        ]);
    }
}
