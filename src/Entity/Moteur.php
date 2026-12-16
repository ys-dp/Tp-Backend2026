<?php

namespace App\Entity;

use App\Repository\MoteurRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: MoteurRepository::class)]
#[UniqueEntity(fields: ['marque'], message: 'Cette marque de moteur existe déjà.')]
class Moteur
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100, unique: true)]
    #[Assert\NotBlank(message: 'La marque du moteur est obligatoire.')]
    #[Assert\Length(
        min: 3,
        max: 100,
        minMessage: 'La marque doit faire au moins {{ limit }} caractères.',
        maxMessage: 'La marque ne peut pas dépasser {{ limit }} caractères.',
    )]
    private ?string $marque = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMarque(): ?string
    {
        return $this->marque;
    }

    public function setMarque(?string $marque): static
    {
        $this->marque = $marque;

        return $this;
    }
}
