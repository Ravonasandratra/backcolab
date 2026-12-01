<?php

namespace App\Repository;

use App\Entity\PublicationComments;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<PublicationComments>
 */
class PublicationCommentsRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PublicationComments::class);
    }

    public function fetchComments(int $pub, int $page = 1, int $limit = 10): Paginator
    {
        $query = $this->createQueryBuilder("comment")
            ->where("comment.publication = :pub AND comment.deletedAt IS NULL")
            ->join("comment.profil", "profil")
            ->join("profil.user", "user")
            ->addSelect("user.firstname", "user.lastname", "user.id")
            ->orderBy("comment.id", "DESC")
            ->setMaxResults(($page - 1) * $limit)
            ->setMaxResults($limit)
            ->setParameter("pub", $pub)
            ->setHint(Paginator::HINT_ENABLE_DISTINCT, true);
        return new Paginator($query);
    }
}
