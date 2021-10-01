<?php
declare(strict_types=1); 

namespace App\Entity;

use App\Repository\BuildingRoomPurposeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use App\Entity\BuildingRoom;

use Knp\DoctrineBehaviors\Model\Translatable\TranslatableTrait;
use Knp\DoctrineBehaviors\Contract\Entity\TranslatableInterface;

/**
 * @ORM\Entity(repositoryClass=BuildingRoomPurposeRepository::class)
 */
class BuildingRoomPurpose implements TranslatableInterface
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
     * @ORM\OneToMany(targetEntity=BuildingRoom::class, mappedBy="BuildingRoomPurpose")
     */
     private $BuildingRoom;

     public function __construct()
     {
         $this->BuildingRoom = new ArrayCollection();
     }
    public function __call($method, $arguments)
    {
        return $this->proxyCurrentLocaleTranslation($method, $arguments);
    }

     public function getId(): ?int
     {
         return $this->id;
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
             $buildingRoom->setBuildingRoomPurpose($this);
         }

         return $this;
     }

     public function removeBuildingRoom(BuildingRoom $buildingRoom): self
     {
         if ($this->BuildingRoom->removeElement($buildingRoom)) {
             // set the owning side to null (unless already changed)
             if ($buildingRoom->getBuildingRoomPurpose() === $this) {
                 $buildingRoom->setBuildingRoomPurpose(null);
             }
         }

         return $this;
     }
     public function __toString()
    {
        return $this->getName();
    }
     
}
