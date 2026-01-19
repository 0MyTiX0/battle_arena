<?php

namespace App\Security\Voter;

use App\Entity\User;
use App\Entity\Sporty;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

final class SportyVoter extends Voter
{
    public const EDIT = 'SPORTY_EDIT';
    public const DELETE = 'SPORTY_DELETE';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return in_array($attribute, [self::EDIT, self::DELETE])
            && $subject instanceof Sporty;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        /** @var User|null $user */
        $user = $token->getUser();

        if (!$user instanceof User) {
            return false;
        }

        /** @var Sporty $sporty */
        $sporty = $subject;

        return match ($attribute) {
            self::EDIT => $this->canEdit($sporty, $user),

            self::DELETE => $this->canDelete($sporty, $user),

            default => false,
        };
    }

    private function canEdit(Sporty $sporty, User $user): bool
    {
        return $sporty->getCreatedBy() === $user;
    }

    private function canDelete(Sporty $sporty, User $user): bool
    {
        if (in_array('ROLE_ADMIN', $user->getRoles(), true)) {
            return true;
        }

        return $sporty->getCreatedBy() === $user;
    }
}
