<?php

namespace App\Repository;

use App\Entity\Publication;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Publication>
 */
class PublicationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Publication::class);
    }

    public function listingPublication(
        ?string $category = null, 
        ?int $page = 1,
        ?int $lim = 10): Paginator {
        $query = $this->createQueryBuilder("pub")
            ->where("pub.isValid = false")
            ->andWhere("pub.deletedAt IS NULL");
        if($category) {
            $query->andWhere("pub.category = :category")
                ->setParameter("category", $category);
        }
        $query->join("pub.profil", "profil")
            ->join("profil.user", "user")
            ->leftJoin("pub.publicationMedia", "media")
            ->addSelect("user.firstname", "user.lastname", "user.id", "media")
            ->orderBy("pub.createdAt", "DESC")
            ->setFirstResult(($page - 1) * $lim)
            ->setMaxResults($lim);
            $query->setHint(Paginator::HINT_ENABLE_DISTINCT, true);
        return new Paginator($query);
    }
}
