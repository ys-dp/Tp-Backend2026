<?php

namespace App\Controller;

use App\Entity\Ecurie;
use App\Entity\Pilote;
use App\Repository\PiloteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class PiloteController
{
    #[Route('/api/pilote/titulaires', name: 'pilote_titulaires', methods: ['GET'])]
    public function listTitulaires(
        PiloteRepository $piloteRepository,
        LoggerInterface $logger
    ): JsonResponse {
        try {
            $pilotes = $piloteRepository->findTitulairesAvecEcurie();

            $res = [];
            foreach ($pilotes as $pilote) {
                $res[] = $this->piloteToArray($pilote);
            }

            return new JsonResponse($res, 200);
        } catch (\Throwable $exception) {
            $logger->error($exception->getMessage());

            return new JsonResponse(['error' => 'Something went wrong'], 500);
        }
    }

    #[Route(
        '/api/ecurie/{ecurieId}/pilote/{piloteId}',
        name: 'ecurie_pilote_update',
        methods: ['PATCH'],
        requirements: ['ecurieId' => '\d+', 'piloteId' => '\d+']
    )]
    public function updatePilote(
        EntityManagerInterface $entityManager,
        ValidatorInterface $validator,
        Request $request,
        LoggerInterface $logger,
        int $ecurieId,
        int $piloteId
    ): JsonResponse {
        try {
            $ecurie = $entityManager->getRepository(Ecurie::class)->find($ecurieId);

            if (!$ecurie) {
                return new JsonResponse(['error' => 'No ecurie found for id ' . $ecurieId], 404);
            }

            $pilote = $entityManager->getRepository(Pilote::class)->find($piloteId);

            if (!$pilote || $pilote->getEcurie() !== $ecurie) {
                return new JsonResponse(['error' => 'No pilote found for id ' . $piloteId . ' in this ecurie'], 404);
            }

            $body = json_decode($request->getContent(), true);

            if (!is_array($body)) {
                return new JsonResponse(['error' => 'Invalid JSON body'], 400);
            }

            if (isset($body['prenom'])) {
                $pilote->setPrenom($body['prenom']);
            }

            if (isset($body['nom'])) {
                $pilote->setNom($body['nom']);
            }

            if (isset($body['dateDebutF1'])) {
                $date = $this->creerDate($body['dateDebutF1']);

                if (!$date) {
                    return new JsonResponse(['error' => 'dateDebutF1 must use the format YYYY-MM-DD'], 400);
                }

                $pilote->setDateDebutF1($date);
            }

            if (isset($body['type'])) {
                if ($body['type'] === Pilote::TYPE_TITULAIRE && $pilote->getType() !== Pilote::TYPE_TITULAIRE) {
                    $nbTitulaires = $entityManager->getRepository(Pilote::class)->count([
                        'ecurie' => $ecurie,
                        'type'   => Pilote::TYPE_TITULAIRE,
                    ]);

                    if ($nbTitulaires >= Pilote::MAX_TITULAIRES_PAR_ECURIE) {
                        return new JsonResponse(['error' => 'This ecurie already has 2 titulaires'], 400);
                    }
                }

                $pilote->setType($body['type']);
            }

            $errors = $validator->validate($pilote);

            if (count($errors) > 0) {
                $messages = [];
                foreach ($errors as $error) {
                    $messages[] = $error->getMessage();
                }

                return new JsonResponse(['errors' => $messages], 400);
            }

            $entityManager->flush();

            return new JsonResponse($this->piloteToArray($pilote), 200);
        } catch (\Throwable $exception) {
            $logger->error($exception->getMessage());

            return new JsonResponse(['error' => 'Something went wrong'], 500);
        }
    }

    private function piloteToArray(Pilote $pilote): array
    {
        return [
            'id'            => $pilote->getId(),
            'prenom'        => $pilote->getPrenom(),
            'nom'           => $pilote->getNom(),
            'type'          => $pilote->getType(),
            'statut'        => $pilote->getStatut(),
            'pointsLicence' => $pilote->getPointsLicence(),
            'dateDebutF1'   => $pilote->getDateDebutF1()->format('Y-m-d'),
            'ecurie'        => [
                'id'  => $pilote->getEcurie()->getId(),
                'nom' => $pilote->getEcurie()->getNom(),
            ],
        ];
    }

    private function creerDate(mixed $valeur): ?\DateTime
    {
        if (!is_string($valeur)) {
            return null;
        }

        $date = \DateTime::createFromFormat('!Y-m-d', $valeur);

        if (!$date || $date->format('Y-m-d') !== $valeur) {
            return null;
        }

        return $date;
    }
}
