<?php

namespace App\Repository;

use App\Entity\BuildingRoomPurpose;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method BuildingRoomPurpose|null find($id, $lockMode = null, $lockVersion = null)
 * @method BuildingRoomPurpose|null findOneBy(array $criteria, array $orderBy = null)
 * @method BuildingRoomPurpose[]    findAll()
 * @method BuildingRoomPurpose[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class BuildingRoomPurposeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, BuildingRoomPurpose::class);
    }

    // /**
    //  * @return BuildingRoomPurpose[] Returns an array of BuildingRoomPurpose objects
    //  */
    
    public function findByBuilding($value)
    {
        return $this->createQueryBuilder('b')
            ->andWhere('b.building = :val')
            ->setParameter('val', $value)
            ->orderBy('b.name', 'ASC')
//            ->setMaxResults(10)
            ->getQuery()
            ->getResult()
        ;
    }
    

    /*
    public function findOneBySomeField($value): ?BuildingRoomPurpose
    {
        return $this->createQueryBuilder('b')
            ->andWhere('b.exampleField = :val')
            ->setParameter('val', $value)
            ->getQuery()
            ->getOneOrNullResult()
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
