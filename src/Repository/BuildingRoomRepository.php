<?php

namespace App\Repository;

use App\Entity\BuildingRoom;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @method BuildingRoom|null find($id, $lockMode = null, $lockVersion = null)
 * @method BuildingRoom|null findOneBy(array $criteria, array $orderBy = null)
 * @method BuildingRoom[]    findAll()
 * @method BuildingRoom[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class BuildingRoomRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, BuildingRoom::class);
    }

    // /**
    //  * @return BuildingRoom[] Returns an array of BuildingRoom objects
    //  */
     
    public function findByBuilding($value)
    {
        return $this->createQueryBuilder('b')
            ->andWhere('b.Building = :val')
            ->setParameter('val', $value)
            ->orderBy('b.id', 'ASC')
           // ->setMaxResults(10)
            ->getQuery()
            ->getResult()
        ;
    }
    

    
    public function findNextcodeOfBuilding($value)
    {
        return $this->createQueryBuilder('b')
            ->andWhere('b.Building = :val')
            ->setParameter('val', $value)
            ->orderBy('b.id', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }
    
     public function search($search=[]){
          
        $qb=$this->createQueryBuilder('br');
        if(isset($search['building']) && sizeof($search['building'])>0){
            //dd();
            $qb->andWhere('br.Building in (:build)')
            ->setParameter('build',$search['building']);

        }
          if(isset($search['building_room_purpose']) && sizeof($search['building_room_purpose'])>0 ){
            $qb->andWhere('br.BuildingRoomPurpose in (:building_room_purpose)')
            ->setParameter('building_room_purpose',$search['building_room_purpose']);
            
        }
        if(isset($search['name']) ){
           dd();
            $qb
            ->join('br.translations','t')
            ->andWhere("t.name  LIKE '%" . $search['name']. "%' or t.description  LIKE '%" . $search['name'] . "%'  or t.outPut  LIKE '%" . $search['name']. "%' ");
        

            
        }

        return $qb->orderBy('br.id','ASC')->getQuery();
    }
}
