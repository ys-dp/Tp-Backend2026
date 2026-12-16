<?php

namespace App\Repository;

use App\Entity\Pilote;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class PiloteRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Pilote::class);
    }

    public function findTitulairesAvecEcurie(): array
    {
        $query = $this->getEntityManager()->createQuery(
            'SELECT p, e
            FROM App\Entity\Pilote p
            INNER JOIN p.ecurie e
            WHERE p.type = :type
            ORDER BY e.nom ASC, p.nom ASC'
        )->setParameter('type', Pilote::TYPE_TITULAIRE);

        return $query->getResult();
    }
}
