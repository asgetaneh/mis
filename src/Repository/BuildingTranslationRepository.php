<?php

namespace App\Repository;

use App\Entity\BuildingTranslation;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method BuildingTranslation|null find($id, $lockMode = null, $lockVersion = null)
 * @method BuildingTranslation|null findOneBy(array $criteria, array $orderBy = null)
 * @method BuildingTranslation[]    findAll()
 * @method BuildingTranslation[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class BuildingTranslationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, BuildingTranslation::class);
    }

    // /**
    //  * @return BuildingTranslation[] Returns an array of BuildingTranslation objects
    //  */
    /*
    public function findByExampleField($value)
    {
        return $this->createQueryBuilder('b')
            ->andWhere('b.exampleField = :val')
            ->setParameter('val', $value)
            ->orderBy('b.id', 'ASC')
            ->setMaxResults(10)
            ->getQuery()
            ->getResult()
        ;
    }
    */

    /*
    public function findOneBySomeField($value): ?BuildingTranslation
    {
        return $this->createQueryBuilder('b')
            ->andWhere('b.exampleField = :val')
            ->setParameter('val', $value)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }
    */
}
