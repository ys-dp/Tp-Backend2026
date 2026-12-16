<?php

namespace App\DataFixtures;

use App\Entity\Ecurie;
use App\Entity\Infraction;
use App\Entity\Pilote;
use App\Service\InfractionService;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class InfractionFixtures extends Fixture implements DependentFixtureInterface
{
    public function __construct(
        private InfractionService $infractionService
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $pilotes = $manager->getRepository(Pilote::class)->findAll();
        $ecuries = $manager->getRepository(Ecurie::class)->findAll();

        $infraction = new Infraction();
        $infraction->setNomCourse('Grand Prix de Monaco');
        $infraction->setDescription('Dépassement sous drapeau jaune');
        $infraction->setDateInfraction(new \DateTime('2026-05-24'));
        $infraction->setPenalitePoints(3);
        $infraction->setPilote($pilotes[0]);
        $this->infractionService->appliquerInfraction($infraction);
        $manager->persist($infraction);

        $infraction = new Infraction();
        $infraction->setNomCourse('Grand Prix de Monaco');
        $infraction->setDescription('Relâche dangereuse dans la voie des stands');
        $infraction->setDateInfraction(new \DateTime('2026-05-24'));
        $infraction->setAmendeEuros(10000);
        $infraction->setEcurie($ecuries[1]);
        $manager->persist($infraction);

        $infraction = new Infraction();
        $infraction->setNomCourse('Grand Prix de Belgique');
        $infraction->setDescription('Accrochage au premier virage');
        $infraction->setDateInfraction(new \DateTime('2026-07-26'));
        $infraction->setPenalitePoints(2);
        $infraction->setAmendeEuros(5000);
        $infraction->setPilote($pilotes[4]);
        $this->infractionService->appliquerInfraction($infraction);
        $manager->persist($infraction);

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            PiloteFixtures::class,
        ];
    }
}
