<?php

namespace App\Entity;

use App\Repository\BuildingFloorRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=BuildingFloorRepository::class)
 */
class BuildingFloor
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $name;
    
    /**
     * @ORM\OneToMany(targetEntity=BuildingRoom::class, mappedBy="BuildingFloor")
     */
     private $buildingFloor;

     /**
      * @ORM\Column(type="integer")
      */
     private $code;

     public function __construct()
     {
         $this->buildingFloor = new ArrayCollection();
     }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    /**
     * @return Collection|BuildingRoom[]
     */
    public function getBuildingFloor(): Collection
    {
        return $this->buildingFloor;
    }

    public function addBuildingFloor(BuildingRoom $buildingFloor): self
    {
        if (!$this->buildingFloor->contains($buildingFloor)) {
            $this->buildingFloor[] = $buildingFloor;
            $buildingFloor->setBuildingFloor($this);
        }

        return $this;
    }

    public function removeBuildingFloor(BuildingRoom $buildingFloor): self
    {
        if ($this->buildingFloor->removeElement($buildingFloor)) {
            // set the owning side to null (unless already changed)
            if ($buildingFloor->getBuildingFloor() === $this) {
                $buildingFloor->setBuildingFloor(null);
            }
        }

        return $this;
    }
      public function __toString()
    {
        return $this->getName();
    }

      public function getCode(): ?int
      {
          return $this->code;
      }

      public function setCode(int $code): self
      {
          $this->code = $code;

          return $this;
      }
}
