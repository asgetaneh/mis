<?php
declare(strict_types=1); 

namespace App\Entity;

use App\Repository\BuildingRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use App\Entity\BuildingRoom; 

use Knp\DoctrineBehaviors\Model\Translatable\TranslatableTrait;
use Knp\DoctrineBehaviors\Contract\Entity\TranslatableInterface;
 

/**
 * @ORM\Entity(repositoryClass=BuildingRepository::class)
 */
class Building  implements TranslatableInterface
{
     use TranslatableTrait;

    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;
 
    /**
     * @ORM\Column(type="datetime", nullable=true)
     */
    private $created_at;

    /**
     * @ORM\Column(type="datetime", nullable=true)
     */
    private $updated_at;
    
     /**
     * @ORM\Column(type="integer")
     */
    private $number_of_floor;
    

    /**
     * @ORM\Column(type="float", nullable=true)
     */
    private $latitude;

    /**
     * @ORM\Column(type="float", nullable=true)
     */
    private $longitude;

    /**
     * @ORM\Column(type="date", nullable=true)
     */
    private $completed_date;

    /**
     * @ORM\Column(type="float", nullable=true)
     */
    private $cost_to_complete;

    /**
     * @ORM\Column(type="float", nullable=true)
     */
    private $current_cost;

    
    /**
     * @ORM\OneToMany(targetEntity=BuildingRoom::class, mappedBy="Building")
     */
     private $BuildingRoom;
     
     
      private $locale="en";

     public function __construct()
     {
         $this->buildingRooms = new ArrayCollection();
         $this->BuildingRoom = new ArrayCollection();
     }

     public function getId(): ?int
     {
         return $this->id;
     }
      public function __call($method, $arguments)
    {
        return $this->proxyCurrentLocaleTranslation($method, $arguments);
    }

      
     public function __toString()
    {
        return $this->getName();
    }

     public function getCreatedAt(): ?\DateTimeInterface
     {
         return $this->created_at;
     }

     public function setCreatedAt(?\DateTimeInterface $created_at): self
     {
         $this->created_at = $created_at;

         return $this;
     }

     public function getUpdatedAt(): ?\DateTimeInterface
     {
         return $this->updated_at;
     }

     public function setUpdatedAt(?\DateTimeInterface $updated_at): self
     {
         $this->updated_at = $updated_at;

         return $this;
     }

     public function getNumberOfFloor(): ?int
     {
         return $this->number_of_floor;
     }

     public function setNumberOfFloor(int $number_of_floor): self
     {
         $this->number_of_floor = $number_of_floor;

         return $this;
     }

     public function getLatitude(): ?float
     {
         return $this->latitude;
     }

     public function setLatitude(?float $latitude): self
     {
         $this->latitude = $latitude;

         return $this;
     }

     public function getLongitude(): ?float
     {
         return $this->longitude;
     }

     public function setLongitude(?float $longitude): self
     {
         $this->longitude = $longitude;

         return $this;
     }

     public function getCompletedDate(): ?\DateTimeInterface
     {
         return $this->completed_date;
     }

     public function setCompletedDate(?\DateTimeInterface $completed_date): self
     {
         $this->completed_date = $completed_date;

         return $this;
     }

     public function getCostToComplete(): ?float
     {
         return $this->cost_to_complete;
     }

     public function setCostToComplete(?float $cost_to_complete): self
     {
         $this->cost_to_complete = $cost_to_complete;

         return $this;
     }

     public function getCurrentCost(): ?float
     {
         return $this->current_cost;
     }

     public function setCurrentCost(?float $current_cost): self
     {
         $this->current_cost = $current_cost;

         return $this;
     }

     /**
      * @return Collection|BuildingRoom[]
      */
     public function getBuildingRoom(): Collection
     {
         return $this->BuildingRoom;
     }

     public function addBuildingRoom(BuildingRoom $buildingRoom): self
     {
         if (!$this->BuildingRoom->contains($buildingRoom)) {
             $this->BuildingRoom[] = $buildingRoom;
             $buildingRoom->setBuilding($this);
         }

         return $this;
     }

     public function removeBuildingRoom(BuildingRoom $buildingRoom): self
     {
         if ($this->BuildingRoom->removeElement($buildingRoom)) {
             // set the owning side to null (unless already changed)
             if ($buildingRoom->getBuilding() === $this) {
                 $buildingRoom->setBuilding(null);
             }
         }

         return $this;
     }

      
}
