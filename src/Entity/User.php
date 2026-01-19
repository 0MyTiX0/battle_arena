<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Serializer\Attribute\Groups;
use OpenApi\Attributes as OA;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\UniqueConstraint(name: 'UNIQ_IDENTIFIER_EMAIL', fields: ['email'])]
#[OA\Schema(
    schema: 'User',
    title: 'Utilisateur',
    description: 'Entité représentant un utilisateur du système'
)]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['user:read'])]
    #[OA\Property(description: 'Identifiant unique de l\'utilisateur', example: 1)]
    private ?int $id = null;

    #[ORM\Column(length: 180)]
    #[Groups(['user:read', 'user:write'])]
    #[OA\Property(description: 'Adresse email de l\'utilisateur', example: 'user@example.com')]
    private ?string $email = null;

    /**
     * @var list<string> The user roles
     */
    #[ORM\Column]
    #[Groups(['user:read'])]
    #[OA\Property(description: 'Rôles de l\'utilisateur', type: 'array', items: new OA\Items(type: 'string'), example: ['ROLE_USER'])]
    private array $roles = [];

    /**
     * @var string The hashed password
     */
    #[ORM\Column]
    private ?string $password = null;

    /**
     * @var Collection<int, Game>
     */
    #[ORM\OneToMany(targetEntity: Game::class, mappedBy: 'player1')]
    private Collection $matchesAsPlayer1;

    /**
     * @var Collection<int, Game>
     */
    #[ORM\OneToMany(targetEntity: Game::class, mappedBy: 'winner')]
    private Collection $wonMatches;

    /**
     * @var Collection<int, Tournament>
     */
    #[ORM\ManyToMany(targetEntity: Tournament::class, mappedBy: 'participants')]
    private Collection $tournaments;

    public function __construct()
    {
        $this->matchesAsPlayer1 = new ArrayCollection();
        $this->wonMatches = new ArrayCollection();
        $this->tournaments = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    /**
     * @see UserInterface
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        // guarantee every user at least has ROLE_USER
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    /**
     * @param list<string> $roles
     */
    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    /**
     * @see PasswordAuthenticatedUserInterface
     */
    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    /**
     * Ensure the session doesn't contain actual password hashes by CRC32C-hashing them, as supported since Symfony 7.3.
     */
    public function __serialize(): array
    {
        $data = (array) $this;
        $data["\0".self::class."\0password"] = hash('crc32c', $this->password);

        return $data;
    }

    #[\Deprecated]
    public function eraseCredentials(): void
    {
        // @deprecated, to be removed when upgrading to Symfony 8
    }

    /**
     * @return Collection<int, Game>
     */
    public function getMatchesAsPlayer1(): Collection
    {
        return $this->matchesAsPlayer1;
    }

    public function addMatchesAsPlayer1(Game $matchesAsPlayer1): static
    {
        if (!$this->matchesAsPlayer1->contains($matchesAsPlayer1)) {
            $this->matchesAsPlayer1->add($matchesAsPlayer1);
            $matchesAsPlayer1->setPlayer1($this);
        }

        return $this;
    }

    public function removeMatchesAsPlayer1(Game $matchesAsPlayer1): static
    {
        if ($this->matchesAsPlayer1->removeElement($matchesAsPlayer1)) {
            // set the owning side to null (unless already changed)
            if ($matchesAsPlayer1->getPlayer1() === $this) {
                $matchesAsPlayer1->setPlayer1(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Game>
     */
    public function getWonMatches(): Collection
    {
        return $this->wonMatches;
    }

    public function addWonMatch(Game $wonMatch): static
    {
        if (!$this->wonMatches->contains($wonMatch)) {
            $this->wonMatches->add($wonMatch);
            $wonMatch->setWinner($this);
        }

        return $this;
    }

    public function removeWonMatch(Game $wonMatch): static
    {
        if ($this->wonMatches->removeElement($wonMatch)) {
            // set the owning side to null (unless already changed)
            if ($wonMatch->getWinner() === $this) {
                $wonMatch->setWinner(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Tournament>
     */
    public function getTournaments(): Collection
    {
        return $this->tournaments;
    }

    public function addTournament(Tournament $tournament): static
    {
        if (!$this->tournaments->contains($tournament)) {
            $this->tournaments->add($tournament);
            $tournament->addParticipant($this);
        }

        return $this;
    }

    public function removeTournament(Tournament $tournament): static
    {
        if ($this->tournaments->removeElement($tournament)) {
            $tournament->removeParticipant($this);
        }

        return $this;
    }
}
