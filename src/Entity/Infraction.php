<?php

namespace App\Entity;

use App\Repository\InfractionRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: InfractionRepository::class)]
class Infraction
{
    const MAX_POINTS_PENALITE = 12;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    #[Assert\NotBlank(message: 'Le nom de la course est obligatoire.')]
    #[Assert\Length(max: 150, maxMessage: 'Le nom de la course ne peut pas dépasser {{ limit }} caractères.')]
    private ?string $nomCourse = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: 'La description de l\'infraction est obligatoire.')]
    private ?string $description = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Assert\NotNull(message: 'La date de l\'infraction est obligatoire.')]
    private ?\DateTime $dateInfraction = null;

    #[ORM\Column(nullable: true)]
    #[Assert\Range(
        min: 1,
        max: self::MAX_POINTS_PENALITE,
        notInRangeMessage: 'La pénalité doit être comprise entre {{ min }} et {{ max }} points.',
    )]
    private ?int $penalitePoints = null;

    #[ORM\Column(nullable: true)]
    #[Assert\Positive(message: 'Le montant de l\'amende doit être supérieur à zéro.')]
    private ?float $amendeEuros = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true)]
    private ?Pilote $pilote = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true)]
    private ?Ecurie $ecurie = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomCourse(): ?string
    {
        return $this->nomCourse;
    }

    public function setNomCourse(?string $nomCourse): static
    {
        $this->nomCourse = $nomCourse;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getDateInfraction(): ?\DateTime
    {
        return $this->dateInfraction;
    }

    public function setDateInfraction(?\DateTime $dateInfraction): static
    {
        $this->dateInfraction = $dateInfraction;

        return $this;
    }

    public function getPenalitePoints(): ?int
    {
        return $this->penalitePoints;
    }

    public function setPenalitePoints(?int $penalitePoints): static
    {
        $this->penalitePoints = $penalitePoints;

        return $this;
    }

    public function getAmendeEuros(): ?float
    {
        return $this->amendeEuros;
    }

    public function setAmendeEuros(?float $amendeEuros): static
    {
        $this->amendeEuros = $amendeEuros;

        return $this;
    }

    public function getPilote(): ?Pilote
    {
        return $this->pilote;
    }

    public function setPilote(?Pilote $pilote): static
    {
        $this->pilote = $pilote;

        return $this;
    }

    public function getEcurie(): ?Ecurie
    {
        return $this->ecurie;
    }

    public function setEcurie(?Ecurie $ecurie): static
    {
        $this->ecurie = $ecurie;

        return $this;
    }
}
