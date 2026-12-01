<?php

namespace App\Repository;

use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;
use LongitudeOne\Spatial\PHP\Types\Geography\Point;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;

/**
 * @extends ServiceEntityRepository<User>
 */
class UserRepository extends ServiceEntityRepository implements PasswordUpgraderInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    /**
     * Used to upgrade (rehash) the user's password automatically over time.
     */
    public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $newHashedPassword): void
    {
        if (!$user instanceof User) {
            throw new UnsupportedUserException(sprintf('Instances of "%s" are not supported.', $user::class));
        }

        $user->setPassword($newHashedPassword);
        $this->getEntityManager()->persist($user);
        $this->getEntityManager()->flush();
    }

    
   public function listingUserWhithFilter(
    ?string $domain = null,
    ?string $category = null,
    ?string $subCategory = null,
    ?int $page = 1,
    ?int $lim = 10,
    ?int $currentUser = null,
    ?string $search = null,
    ): Paginator {

        $page = max(1, $page ?? 1);
        $lim = max(1, $lim ?? 20);

        $query = $this->createQueryBuilder('u');

        // Exclure l'utilisateur connecté
        if ($currentUser !== null) {
            $query->andWhere('u.id != :userId')
                ->setParameter('userId', $currentUser);
        }

        // Récupérer le profil et ses sous-catégories
        $query->leftJoin('u.profil', 'p')
            ->leftJoin('p.subCategories', 'sc')
            ->addSelect('p','sc');

        // Jointure category uniquement si nécessaire
        if ($domain !== null || $category !== null) {
            $query->leftJoin('sc.category', 'cat');
        }

        // Filtrer par domaine
        if ($domain !== null && $domain !== '') {
            $query->leftJoin('cat.domain', 'dom')
                ->andWhere('dom.name = :domain')
                ->setParameter('domain', $domain);
        }

        // Filtrer par catégorie
        if ($category !== null && $category !== '') {
            $query->andWhere('cat.name = :category')
                ->setParameter('category', $category);
        }

        // Filtrer par sous-catégorie
        if ($subCategory !== null && $subCategory !== '') {
            $query->andWhere('sc.name = :subCategory')
                ->setParameter('subCategory', $subCategory);
        }

        // Recherche par nom et prénom
        if ($search !== null && trim($search) !== '') {

            $search = mb_strtolower(trim($search));

            $query->andWhere(
                "(
                    LOWER(CONCAT(u.lastname, CONCAT(' ', u.firstname))) LIKE :search
                    OR
                    LOWER(CONCAT(u.firstname, CONCAT(' ', u.lastname))) LIKE :search
                )"
            )->setParameter('search', '%' . $search . '%');
        }

        $query->orderBy('u.id', 'ASC')
            ->setFirstResult(($page - 1) * $lim)
            ->setMaxResults($lim);

        $query->setHint(Paginator::HINT_ENABLE_DISTINCT, true);

        return new Paginator($query->getQuery());
    }


    public function searchAccout(String $identity)
    {
        return $this->createQueryBuilder("u")
            ->select("u.id", "u.email", "u.phone", "u.avatar", "u.firstname", "u.lastname")
            ->where("u.email = :identity")
            ->orWhere("u.phone = :identity")
            ->setParameter("identity", $identity)
            ->getQuery()
            ->getOneOrNullResult();
            ;
    }

   public function findNearByUser(
        Point $position,
        ?int $userId,
        int $radius,
        int $page = 1,
        int $limit = 10
    ): Paginator {

        $wkt = sprintf(
                "POINT(%F %F)",
                $position->getX(),
                $position->getY()
            );

        $query = $this->createQueryBuilder("u")
        ->join("u.profil", "p")
        ->innerJoin("p.information", "i")
        ->addSelect("i.coordonne coord")
        ->addSelect(
            "MIN(
                    ST_Distance_Sphere(
                        i.coordonne,
                        ST_GeomFromText(:position)
                    )
                ) AS distance"
            )
        ->groupBy("u.id","i.id", "coord")
        ->having("distance <= :radius")
        ->orderBy("distance", "ASC")
        ->setParameter("position", $wkt)
        ->setParameter("radius", $radius)
        ->setFirstResult(($page - 1) * $limit)
        ->setMaxResults($limit)
        ->setHint(Paginator::HINT_ENABLE_DISTINCT, true);
        

        return new Paginator($query, fetchJoinCollection: true)
            ->setUseOutputWalkers(true)
        ;
    }
}
