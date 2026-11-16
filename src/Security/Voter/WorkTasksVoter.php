<?php

namespace App\Security\Voter;

use App\Entity\User;
use App\Entity\Work;
use App\Entity\WorkTasks;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

final class WorkTasksVoter extends Voter
{
    public const EDIT_TASK = 'POST_EDIT';
    public const DELETE_TASK = 'POST_DELETE';
    public const CREATE_TASK = 'POST_CREATE';
    public const VALIDATION_TASK = "POST_VALIDATION";

    protected function supports(string $attribute, mixed $subject): bool
    {
        // replace with your own logic
        // https://symfony.com/doc/current/security/voters.html
        return in_array($attribute, [self::EDIT_TASK, self::DELETE_TASK, self::CREATE_TASK, self::VALIDATION_TASK])
            && ($subject instanceof WorkTasks || $subject instanceof Work);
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

        switch ($attribute) {
            case self::EDIT_TASK:
                return $profil === $subject->getWork()->getClient() || $subject->getStatus() == "loaded";
                break;

            case self::DELETE_TASK:
                return $profil == $subject->getWork()->getClient();
                break;

            case self::CREATE_TASK:
                return $profil === $subject->getClient();
                break;

            case self::VALIDATION_TASK:
                return ($profil == $subject->getWork()->getClient() || in_array($user->getRoles(), ["ROLE_ADMIN", "ROLE_PROPERTY"]))
                && !in_array($subject->getWork()->getStatus(), ["pending", "refused"]);
                break;

        }

        return false;
    }
}
