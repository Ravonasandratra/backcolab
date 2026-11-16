<?php

namespace App\Security\Voter;

use App\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

final class WorkVoter extends Voter
{
    public const VIEW = 'POST_VIEW';
    public const ACTION = 'POST_DELETE';
    public const REFUSED = 'POST_REFUSED';


    protected function supports(string $attribute, mixed $subject): bool
    {
        // replace with your own logic
        // https://symfony.com/doc/current/security/voters.html
        return in_array($attribute, [self::VIEW, self::ACTION, self::REFUSED])
            && $subject instanceof \App\Entity\Work;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
    {
        $user = $token->getUser();

        // if the user is anonymous, do not grant access
        if (!$user instanceof User) {
            $vote?->addReason('The user must be logged in to access this resource.');

            return false;
        }

        $profil = $user->getProfil();

        // ... (check conditions and return true to grant permission) ...
        switch ($attribute) {
            case self::VIEW:
                return $profil === $subject->getClient() || $profil === $subject->getProvider();
                break;

            case self::ACTION:
                return $profil === $subject->getClient();
                break;

            case self::REFUSED:
                return $profil == $subject->getProvider() && $subject->getStatus() != "loaded";
                break;
        }

        return false;
    }
}
