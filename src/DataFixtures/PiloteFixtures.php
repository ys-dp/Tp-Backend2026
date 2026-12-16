<?php

namespace App\DataFixtures;

use App\Entity\Ecurie;
use App\Entity\Pilote;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class PiloteFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $ecuries = $manager->getRepository(Ecurie::class)->findAll();

        $pilotes = [
            ['Lucas', 'Martin', 2015], ['Hugo', 'Bernard', 2019], ['Nathan', 'Dubois', 2024],
            ['Carlos', 'Moreno', 2012], ['Liam', 'Walker', 2021], ['Oscar', 'Nilsson', 2025],
            ['Mateo', 'Rossi', 2017], ['Felix', 'Weber', 2020], ['Yuki', 'Tanaka', 2023],
            ['Jules', 'Lambert', 2010], ['Daniel', 'Silva', 2018], ['Arthur', 'Leroy', 2025],
            ['Pierre', 'Garnier', 2016], ['Esteban', 'Fontaine', 2022], ['Victor', 'Marchand', 2024],
        ];

        $i = 0;
        foreach ($ecuries as $ecurie) {
            for ($place = 1; $place <= Pilote::MAX_PILOTES_PAR_ECURIE; $place++) {
                $pilote = new Pilote();
                $pilote->setPrenom($pilotes[$i][0]);
                $pilote->setNom($pilotes[$i][1]);
                $pilote->setDateDebutF1(new \DateTime($pilotes[$i][2] . '-03-15'));
                $pilote->setType($place <= Pilote::MAX_TITULAIRES_PAR_ECURIE ? Pilote::TYPE_TITULAIRE : Pilote::TYPE_RESERVISTE);
                $pilote->setEcurie($ecurie);

                $manager->persist($pilote);
                $i++;
            }
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            EcurieFixtures::class,
        ];
    }
}
