<?php

namespace App\Repository;

use App\Entity\Notifications;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\SecurityBundle\Security;

/**
 * @extends ServiceEntityRepository<Notifications>
 */
class NotificationsRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry, private readonly Security $security)
    {
        parent::__construct($registry, Notifications::class);
        
    }
    public function noRead()
    {
        /**
         * @var User|null $currentUser
         */
        $currentUser = $this->security->getUser();
        return $this->createQueryBuilder("n")
            ->select("COUNT(n.id)")
            ->where("n.recipient = :id")
            ->andWhere("n.isRead = false")
            ->setParameter("id", $currentUser->getProfil()->getId())
            ->getQuery()
            ->getResult()[0][1];
    }

    public function fetchNotification(?int $page = 1, ?int $lim = 10): Paginator 
    {
        /**
         * @var User|null $currentUser
         */
        $currentUser = $this->security->getUser();
        $query = $this->createQueryBuilder("n")
            ->where("n.recipient = :id")
            ->join("n.sender", "sender")
            ->join("sender.user", "user")
            ->orderBy("n.id", "DESC")
            ->setParameter("id", $currentUser->getProfil()->getId())
            ->setFirstResult(($page - 1) * $lim)
            ->setMaxResults($lim);
        $query->setHint(Paginator::HINT_ENABLE_DISTINCT, true);
        return new Paginator($query);
    }
}
