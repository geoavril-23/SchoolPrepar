<?php

namespace App\Entity;

use App\Repository\ConseillerRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Conseiller extends Utilisateur
{


    #[ORM\Column(length: 200, nullable: true)]
    private ?string $expertise = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $bio = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $disponibilite = null;

    /** @var Collection<int, RendezVous> */
    #[ORM\OneToMany(targetEntity: RendezVous::class, mappedBy: 'conseiller')]
    private Collection $rendezVous;

    /** @var Collection<int, Resultat> */
    #[ORM\OneToMany(targetEntity: Resultat::class, mappedBy: 'conseiller')]
    private Collection $resultats;

    public function __construct()
    {
        $this->rendezVous = new ArrayCollection();
        $this->resultats = new ArrayCollection();
    }

    public function getExpertise(): ?string
    {
        return $this->expertise;
    }

    public function setExpertise(?string $expertise): static
    {
        $this->expertise = $expertise;

        return $this;
    }

    public function getBio(): ?string
    {
        return $this->bio;
    }

    public function setBio(?string $bio): static
    {
        $this->bio = $bio;

        return $this;
    }

    public function getDisponibilite(): ?string
    {
        return $this->disponibilite;
    }

    public function setDisponibilite(?string $disponibilite): static
    {
        $this->disponibilite = $disponibilite;

        return $this;
    }

    /** @return Collection<int, RendezVous> */
    public function getRendezVous(): Collection { return $this->rendezVous; }

    /** @return Collection<int, Resultat> */
    public function getResultats(): Collection { return $this->resultats; }
}
