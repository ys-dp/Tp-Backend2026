<?php

namespace App\Repository;

use App\Entity\Infraction;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class InfractionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Infraction::class);
    }

    public function findAvecFiltres(?int $ecurieId, ?int $piloteId, ?string $date): array
    {
        $qb = $this->createQueryBuilder('i')
            ->leftJoin('i.pilote', 'p')
            ->orderBy('i.dateInfraction', 'DESC');

        if ($ecurieId !== null) {
            $qb->andWhere('i.ecurie = :ecurie OR p.ecurie = :ecurie')
                ->setParameter('ecurie', $ecurieId);
        }

        if ($piloteId !== null) {
            $qb->andWhere('i.pilote = :pilote')
                ->setParameter('pilote', $piloteId);
        }

        if ($date !== null) {
            $qb->andWhere('i.dateInfraction = :date')
                ->setParameter('date', $date);
        }

        return $qb->getQuery()->getResult();
    }
}
