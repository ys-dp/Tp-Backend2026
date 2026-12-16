<?php

namespace App\Entity;

use App\Repository\PiloteRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: PiloteRepository::class)]
class Pilote
{
    const TYPE_TITULAIRE  = 'titulaire';
    const TYPE_RESERVISTE = 'reserviste';

    const STATUT_ACTIF    = 'actif';
    const STATUT_SUSPENDU = 'suspendu';

    const POINTS_LICENCE_DEPART = 12;
    const MAX_PILOTES_PAR_ECURIE = 3;
    const MAX_TITULAIRES_PAR_ECURIE = 2;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    #[Assert\NotBlank(message: 'Le prénom est obligatoire.')]
    #[Assert\Length(
        min: 3,
        max: 50,
        minMessage: 'Le prénom doit faire au moins {{ limit }} caractères.',
        maxMessage: 'Le prénom ne peut pas dépasser {{ limit }} caractères.',
    )]
    private ?string $prenom = null;

    #[ORM\Column(length: 150)]
    #[Assert\NotBlank(message: 'Le nom est obligatoire.')]
    #[Assert\Length(
        min: 3,
        max: 150,
        minMessage: 'Le nom doit faire au moins {{ limit }} caractères.',
        maxMessage: 'Le nom ne peut pas dépasser {{ limit }} caractères.',
    )]
    private ?string $nom = null;

    #[ORM\Column(options: ['default' => self::POINTS_LICENCE_DEPART])]
    #[Assert\Range(
        min: 0,
        max: self::POINTS_LICENCE_DEPART,
        notInRangeMessage: 'Les points de licence doivent être entre {{ min }} et {{ max }}.',
    )]
    private int $pointsLicence = self::POINTS_LICENCE_DEPART;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Assert\NotNull(message: 'La date de début en Formule 1 est obligatoire.')]
    private ?\DateTime $dateDebutF1 = null;

    #[ORM\Column(length: 20)]
    #[Assert\Choice(
        choices: [self::TYPE_TITULAIRE, self::TYPE_RESERVISTE],
        message: 'Le type doit être "titulaire" ou "reserviste".',
    )]
    private ?string $type = self::TYPE_RESERVISTE;

    #[ORM\Column(length: 20)]
    private string $statut = self::STATUT_ACTIF;

    #[ORM\ManyToOne(inversedBy: 'pilotes')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'Un pilote ne peut pas être sans écurie.')]
    private ?Ecurie $ecurie = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(?string $prenom): static
    {
        $this->prenom = $prenom;

        return $this;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(?string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getPointsLicence(): int
    {
        return $this->pointsLicence;
    }

    public function setPointsLicence(int $pointsLicence): static
    {
        $this->pointsLicence = $pointsLicence;

        return $this;
    }

    public function getDateDebutF1(): ?\DateTime
    {
        return $this->dateDebutF1;
    }

    public function setDateDebutF1(?\DateTime $dateDebutF1): static
    {
        $this->dateDebutF1 = $dateDebutF1;

        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getStatut(): string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): static
    {
        $this->statut = $statut;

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
