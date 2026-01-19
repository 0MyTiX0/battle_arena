<?php

namespace App\Entity;

use App\Enum\GameStatus;
use App\Repository\GameRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: GameRepository::class)]
class Game
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'matchesAsPlayer1')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $player1 = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $player2 = null;

    #[ORM\ManyToOne(inversedBy: 'wonMatches')]
    private ?User $winner = null;

    #[ORM\Column(enumType: GameStatus::class)]
    private ?GameStatus $status = null;

    #[ORM\Column]
    private ?int $round = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $scheduledAt = null;

    #[ORM\ManyToOne(inversedBy: 'games')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Tournament $tournament = null;

    #[ORM\ManyToOne]
    private ?User $declaredWinnerByPlayer1 = null;

    #[ORM\ManyToOne]
    private ?User $declaredWinnerByPlayer2 = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPlayer1(): ?User
    {
        return $this->player1;
    }

    public function setPlayer1(?User $player1): static
    {
        $this->player1 = $player1;

        return $this;
    }

    public function getPlayer2(): ?User
    {
        return $this->player2;
    }

    public function setPlayer2(?User $player2): static
    {
        $this->player2 = $player2;

        return $this;
    }

    public function getWinner(): ?User
    {
        return $this->winner;
    }

    public function setWinner(?User $winner): static
    {
        $this->winner = $winner;

        return $this;
    }

    public function getStatus(): ?GameStatus
    {
        return $this->status;
    }

    public function setStatus(GameStatus $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getRound(): ?int
    {
        return $this->round;
    }

    public function setRound(int $round): static
    {
        $this->round = $round;

        return $this;
    }

    public function getScheduledAt(): ?\DateTimeImmutable
    {
        return $this->scheduledAt;
    }

    public function setScheduledAt(\DateTimeImmutable $scheduledAt): static
    {
        $this->scheduledAt = $scheduledAt;

        return $this;
    }

    public function getTournament(): ?Tournament
    {
        return $this->tournament;
    }

    public function setTournament(?Tournament $tournament): static
    {
        $this->tournament = $tournament;

        return $this;
    }

    public function getDeclaredWinnerByPlayer1(): ?User
    {
        return $this->declaredWinnerByPlayer1;
    }

    public function setDeclaredWinnerByPlayer1(?User $declaredWinnerByPlayer1): static
    {
        $this->declaredWinnerByPlayer1 = $declaredWinnerByPlayer1;

        return $this;
    }

    public function getDeclaredWinnerByPlayer2(): ?User
    {
        return $this->declaredWinnerByPlayer2;
    }

    public function setDeclaredWinnerByPlayer2(?User $declaredWinnerByPlayer2): static
    {
        $this->declaredWinnerByPlayer2 = $declaredWinnerByPlayer2;

        return $this;
    }

    public function validateGame(ExecutionContextInterface $context, $payload): void
    {
        // 1. Un joueur ne peut pas jouer contre lui-même
        if ($this->player1 === $this->player2) {
            $context->buildViolation('Les deux joueurs doivent être différents.')
                ->atPath('player2')
                ->addViolation();
        }

        // 2. Le gagnant doit être l'un des participants
        if ($this->winner && $this->winner !== $this->player1 && $this->winner !== $this->player2) {
            $context->buildViolation('Le vainqueur doit participer au match.')
                ->atPath('winner')
                ->addViolation();
        }
    }
}
