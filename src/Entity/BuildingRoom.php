<?php
declare(strict_types=1);
namespace App\Entity;

use App\Entity\Building;
use App\Repository\BuildingRoomRepository;
use Doctrine\ORM\Mapping as ORM;
use Knp\DoctrineBehaviors\Model\Translatable\TranslationTrait;
use Knp\DoctrineBehaviors\Model\Translatable\TranslatableTrait;
use Knp\DoctrineBehaviors\Contract\Entity\TranslatableInterface;

/**
 * @ORM\Entity(repositoryClass=BuildingRoomRepository::class)
 */
class BuildingRoom implements TranslatableInterface
{
     use TranslatableTrait;
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    
    /**
     * @ORM\Column(type="float", nullable=true)
     */
    private $area;
    /**
     * @ORM\Column(type="string", length=255)
     */
    private $code;
    /**
     * @ORM\Column(type="integer", nullable=true)
     */
    private $number_of_sit;

    /**
     * @ORM\Column(type="boolean", nullable=true)
     */
    private $is_usable;
    
    /**
     * @ORM\ManyToOne(targetEntity=Building::class, inversedBy="buildingRooms")
     * @ORM\JoinColumn(name="building_id", referencedColumnName="id")
     */
    private $Building;
    
    /**
     * @ORM\ManyToOne(targetEntity=BuildingFloor::class, inversedBy="buildingRooms")
     */
    private $buildingFloor;

    /**
     * @ORM\ManyToOne(targetEntity=BuildingRoomPurpose::class, inversedBy="BuildingRooms")
     */
    private $BuildingRoomPurpose;

    /**
     * @ORM\Column(type="integer", nullable=true)
     */
    private $duplicate_same_room;

   public function __call($method, $arguments)
    {
        return $this->proxyCurrentLocaleTranslation($method, $arguments);
    }

   public function getId(): ?int
   {
       return $this->id;
   }

   public function getArea(): ?float
   {
       return $this->area;
   }

   public function setArea(?float $area): self
   {
       $this->area = $area;

       return $this;
   }

   public function getNumberOfSit(): ?int
   {
       return $this->number_of_sit;
   }

   public function setNumberOfSit(?int $number_of_sit): self
   {
       $this->number_of_sit = $number_of_sit;

       return $this;
   }

   public function getIsUsable(): ?bool
   {
       return $this->is_usable;
   }

   public function setIsUsable(?bool $is_usable): self
   {
       $this->is_usable = $is_usable;

       return $this;
   }

   public function getBuilding(): ?Building
   {
       return $this->Building;
   }

   public function setBuilding(?Building $Building): self
   {
       $this->Building = $Building;

       return $this;
   }

   public function getBuildingFloor(): ?BuildingFloor
   {
       return $this->buildingFloor;
   }

   public function setBuildingFloor(?BuildingFloor $buildingFloor): self
   {
       $this->buildingFloor = $buildingFloor;

       return $this;
   }

   public function getBuildingRoomPurpose(): ?BuildingRoomPurpose
   {
       return $this->BuildingRoomPurpose;
   }

   public function setBuildingRoomPurpose(?BuildingRoomPurpose $BuildingRoomPurpose): self
   {
       $this->BuildingRoomPurpose = $BuildingRoomPurpose;

       return $this;
   }

   public function getDuplicateSameRoom(): ?int
   {
       return $this->duplicate_same_room;
   }

   public function setDuplicateSameRoom(?int $duplicate_same_room): self
   {
       $this->duplicate_same_room = $duplicate_same_room;

       return $this;
   }

   public function getCode(): ?string
   {
       return $this->code;
   }

   public function setCode(string $code): self
   {
       $this->code = $code;

       return $this;
   }

    
}
