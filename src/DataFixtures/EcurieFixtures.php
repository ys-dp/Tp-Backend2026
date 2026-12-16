<?php

namespace App\DataFixtures;

use App\Entity\Ecurie;
use App\Entity\Moteur;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class EcurieFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $ecuries = [
            'Scuderia Rossa'   => 'Ferrari',
            'Silver Arrows'    => 'Mercedes',
            'Papaya Racing'    => 'Mercedes',
            'Blue Bulls'       => 'Honda',
            'Equipe Tricolore' => 'Renault',
        ];

        $moteurs = [];

        foreach ($ecuries as $nomEcurie => $marque) {
            if (!isset($moteurs[$marque])) {
                $moteur = new Moteur();
                $moteur->setMarque($marque);
                $manager->persist($moteur);

                $moteurs[$marque] = $moteur;
            }

            $ecurie = new Ecurie();
            $ecurie->setNom($nomEcurie);
            $ecurie->setMoteur($moteurs[$marque]);

            $manager->persist($ecurie);
        }

        $manager->flush();
    }
}
