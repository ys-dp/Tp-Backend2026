<?php

namespace App\Service;

use App\Entity\Infraction;
use App\Entity\Pilote;

class InfractionService
{
    public function appliquerInfraction(Infraction $infraction): void
    {
        $pilote = $infraction->getPilote();

        if ($pilote === null || $infraction->getPenalitePoints() === null) {
            return;
        }

        $pointsRestants = $pilote->getPointsLicence() - $infraction->getPenalitePoints();

        if ($pointsRestants < 0) {
            $pointsRestants = 0;
        }

        $pilote->setPointsLicence($pointsRestants);

        if ($pointsRestants < 1) {
            $pilote->setStatut(Pilote::STATUT_SUSPENDU);
        }
    }
}
