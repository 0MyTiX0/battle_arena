<?php

namespace App\Entity;

use App\Repository\SportyRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Serializer\Attribute\Groups;
use App\Validator as CustomAssert;
use OpenApi\Attributes as OA;

#[ORM\Entity(repositoryClass: SportyRepository::class)]
#[OA\Schema(
    schema: 'Sporty',
    title: 'Sportif',
    description: 'Entité représentant un sportif'
)]
class Sporty
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['sporty:read', 'sporty:list'])]
    #[OA\Property(description: 'Identifiant unique du sportif', example: 1)]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(['sporty:read', 'sporty:write', 'sporty:list'])]
    #[OA\Property(description: 'Nom du sportif', example: 'Cristiano Ronaldo')]
    private ?string $name = null;

    #[ORM\Column]
    #[Groups(['sporty:read', 'sporty:write'])]
    #[OA\Property(description: 'Taille en mètres', example: 1.87)]
    private ?float $height = null;

    #[ORM\Column(type: Types::TEXT)]
    #[CustomAssert\NoLetterA]
    #[Groups(['sporty:read', 'sporty:write'])]
    #[OA\Property(description: 'Description détaillée du sportif', example: 'Un footballeur portugais exceptionnel')]
    private ?string $description = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\Length(
        min: 10,
        max: 30,
        minMessage: 'Short description must be at least {{ limit }} characters long',
        maxMessage: 'Short description cannot be longer than {{ limit }} characters',
        )]
    #[Groups(['sporty:read', 'sporty:write', 'sporty:list'])]
    #[OA\Property(description: 'Description courte (10-30 caractères)', example: 'Footballeur portugais')]
    private ?string $shortDescription = null;

    #[ORM\Column]
    #[Assert\PositiveOrZero]
    #[Groups(['sporty:read', 'sporty:write'])]
    #[OA\Property(description: 'Poids en kilogrammes', example: 84.0)]
    private ?float $weight = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Assert\NotBlank(message: 'La date de naissance est obligatoire')]
    #[CustomAssert\Major]
    #[Groups(['sporty:read', 'sporty:write'])]
    #[OA\Property(description: 'Date de naissance (format YYYY-MM-DD)', example: '1985-02-05')]
    private ?\DateTimeInterface $dateOfBirth = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[Groups(['sporty:read'])]
    #[OA\Property(description: 'Utilisateur ayant créé ce sportif')]
    private ?User $createdBy = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getHeight(): ?float
    {
        return $this->height;
    }

    public function setHeight(float $height): static
    {
        $this->height = $height;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getShortDescription(): ?string
    {
        return $this->shortDescription;
    }

    public function setShortDescription(string $shortDescription): static
    {
        $this->shortDescription = $shortDescription;

        return $this;
    }

    public function getWeight(): ?float
    {
        return $this->weight;
    }

    public function setWeight(float $weight): static
    {
        $this->weight = $weight;

        return $this;
    }

    public function getDateOfBirth(): ?\DateTimeInterface
    {
        return $this->dateOfBirth;
    }

    public function setDateOfBirth(\DateTimeInterface $dateOfBirth): static
    {
        $this->dateOfBirth = $dateOfBirth;

        return $this;
    }

    public function getCreatedBy(): ?User
    {
        return $this->createdBy;
    }

    public function setCreatedBy(?User $createdBy): static
    {
        $this->createdBy = $createdBy;
        return $this;
    }
}
