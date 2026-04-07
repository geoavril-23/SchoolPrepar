<?php

namespace App\Entity;

use App\Repository\AncienEleveRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class AncienEleve extends Utilisateur
{
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $parcours = null;

    public function getParcours(): ?string
    {
        return $this->parcours;
    }

    public function setParcours(?string $parcours): static
    {
        $this->parcours = $parcours;

        return $this;
    }
}
