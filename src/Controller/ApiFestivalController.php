<?php

namespace App\Controller;

use App\Entity\Artist;
use App\Entity\Performance;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/festival', name: 'api_festival_')]
final class ApiFestivalController extends AbstractController
{
    #[Route('', methods: ['GET'], name: 'list')]
    public function list(EntityManagerInterface $em, Request $request): JsonResponse
    {

        $day = $request->query->get('day', 'today');
        $filterDate = new \DateTime($day === 'tomorrow' ? 'tomorrow' : 'today');

        $artists = $em->getRepository(Artist::class)->findAll();
        $data = [];
        foreach ($artists as $artist) {
            $performances = $em->getRepository(Performance::class)->findBy(['artist' => $artist->getId()]);
            $filtered = array_filter($performances, function($performance) use ($filterDate) {
                return $performance->getDatetime()->format('Y-m-d') === $filterDate->format('Y-m-d');
            });

            if (empty($filtered)) continue;

            $d = [];
            foreach ($filtered as $performance) {
                $d[] = [
                    'datetime' => $performance->getDatetime()->format('Y-m-d H:i'),
                    'duration' => $performance->getDuration(),
                    'price' => $performance->getPrice(),
                ];
            }
            $data[] = [
                'title' => $artist->getName(),
                'genre' => $artist->getStage()->getName(),
                'session' => $d,
            ];
        }

        return new JsonResponse($data);
    }

}
