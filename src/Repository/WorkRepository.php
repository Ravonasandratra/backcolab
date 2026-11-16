<?php

namespace App\Repository;

use App\Entity\Work;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Work>
 */
class WorkRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Work::class);
    }

    public function fetchMyWorks(int $id): array 
    {
        return $this->createQueryBuilder("w")
        ->select("w.id", "w.title", "w.status", "w.validForClientAt")
        ->join("w.client", "pc")
        ->join("w.provider", "pp")
        ->join("pc.user", "uc")
        ->join("pp.user", "up")
        ->addSelect(
            "uc.id as clientId",
            "uc.lastname as clientLastname", 
            "uc.firstname as clientFirstname", 
            "up.id as providerId",
            "up.lastname as providerLastname", 
            "up.firstname as providerFirstname"
            )
        ->where("pc.id = :id")
        ->orWhere("pp.id = :id")
        ->setParameter("id", $id)
        ->getQuery()
        ->getResult();
    }

//    public function findOneBySomeField($value): ?Work
//    {
//        return $this->createQueryBuilder('w')
//            ->andWhere('w.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
