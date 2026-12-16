<?php

namespace App\Controller;

use App\Entity\Ecurie;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

class EcurieController
{
    #[Route('/api/ecurie', name: 'ecurie_list', methods: ['GET'])]
    public function listEcuries(
        EntityManagerInterface $entityManager,
        LoggerInterface $logger
    ): JsonResponse {
        try {
            $ecuries = $entityManager->getRepository(Ecurie::class)->findAll();

            $res = [];
            foreach ($ecuries as $ecurie) {
                $pilotes = [];
                foreach ($ecurie->getPilotes() as $pilote) {
                    $pilotes[] = [
                        'id'     => $pilote->getId(),
                        'prenom' => $pilote->getPrenom(),
                        'nom'    => $pilote->getNom(),
                        'type'   => $pilote->getType(),
                        'statut' => $pilote->getStatut(),
                    ];
                }

                $res[] = [
                    'id'      => $ecurie->getId(),
                    'nom'     => $ecurie->getNom(),
                    'moteur'  => $ecurie->getMoteur()->getMarque(),
                    'pilotes' => $pilotes,
                ];
            }

            return new JsonResponse($res, 200);
        } catch (\Throwable $exception) {
            $logger->error($exception->getMessage());

            return new JsonResponse(['error' => 'Something went wrong'], 500);
        }
    }
}
