<?php
declare(strict_types=1); 
namespace App\Entity;

use App\Repository\BuildingRoomPurposeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use App\Entity\BuildingRoom;
use Knp\DoctrineBehaviors\Model\Translatable\TranslatableTrait;
use Symfony\Contracts\Translation\TranslatableInterface;
use Knp\DoctrineBehaviors\Contract\Entity\TranslationInterface;
use Knp\DoctrineBehaviors\Model\Translatable\TranslationTrait;


/**
 * @ORM\Entity(repositoryClass=BuildingRoomPurposeRepository::class)
 */
class BuildingRoomPurposeTranslation  implements TranslationInterface
{
    use TranslationTrait;
     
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
     * @ORM\Column(type="text", nullable=true)
     */
    private $description;

    
     public function __toString()

    {
       
        return $this->getName();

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

     public function getDescription(): ?string
     {
         return $this->description;
     }

     public function setDescription(?string $description): self
     {
         $this->description = $description;

         return $this;
     }
}
