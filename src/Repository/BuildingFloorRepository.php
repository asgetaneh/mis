<?php

namespace App\Repository;

use App\Entity\BuildingFloor;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method BuildingFloor|null find($id, $lockMode = null, $lockVersion = null)
 * @method BuildingFloor|null findOneBy(array $criteria, array $orderBy = null)
 * @method BuildingFloor[]    findAll()
 * @method BuildingFloor[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class BuildingFloorRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, BuildingFloor::class);
    }

    // /**
    //  * @return BuildingFloor[] Returns an array of BuildingFloor objects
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

     
    public function findOneBySomeField($value) 
    {
        return $this->createQueryBuilder('b')
            ->andWhere('b.id = :val')
            ->setParameter('val', $value)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }
    
}
