<?php

namespace App\Repository;

use App\Entity\Building;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method Building|null find($id, $lockMode = null, $lockVersion = null)
 * @method Building|null findOneBy(array $criteria, array $orderBy = null)
 * @method Building[]    findAll()
 * @method Building[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class BuildingRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Building::class);
    }
    public function findAlls()
    {
        return $this->createQueryBuilder('g')
             
            ->getQuery();
        
    }

    // /**
    //  * @return Building[] Returns an array of Building objects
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
    public function findOneBySomeField($value): ?Building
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
    public function search($search=[]){
          
        $qb=$this->createQueryBuilder('br');
        if(isset($search['building']) && sizeof($search['building'])>0){
            dd();
            $qb->andWhere('br.Building in (:build)')
            ->setParameter('build',$search['building']);

        }
          if(isset($search['building_room_purpose']) && sizeof($search['building_room_purpose'])>0 ){
            $qb->andWhere('br.building_room_purpose in (:building_room_purpose)')
            ->setParameter('building_room_purpose',$search['building_room_purpose']);
            
        }
        if(isset($search['name']) ){//dd($search['name']);
             $qb
            ->join('br.translations','t')
            ->andWhere("t.name  LIKE '%" . $search['name']. "%' ");
        

            
        }

        return $qb->orderBy('br.id','ASC')->getQuery();
    }
}
