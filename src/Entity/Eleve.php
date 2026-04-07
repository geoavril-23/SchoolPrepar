<?php

namespace App\Entity;

use App\Repository\EleveRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Eleve extends Utilisateur
{
    #[ORM\Column(length: 50, nullable: true)]
    private ?string $niveau = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $centres_interet = null;

    /** @var Collection<int, Filiere> */
    #[ORM\ManyToMany(targetEntity: Filiere::class, inversedBy: 'eleves')]
    private Collection $filieres;

    /** @var Collection<int, RendezVous> */
    #[ORM\OneToMany(targetEntity: RendezVous::class, mappedBy: 'eleve')]
    private Collection $rendezVous;

    public function __construct()
    {
        $this->filieres = new ArrayCollection();
        $this->rendezVous = new ArrayCollection();
    }

    public function getNiveau(): ?string
    {
        return $this->niveau;
    }

    public function setNiveau(?string $niveau): static
    {
        $this->niveau = $niveau;

        return $this;
    }

    public function getCentresInteret(): ?string
    {
        return $this->centres_interet;
    }

    public function setCentresInteret(?string $centres_interet): static
    {
        $this->centres_interet = $centres_interet;

        return $this;
    }

    /** @return Collection<int, Filiere> */
    public function getFilieres(): Collection { return $this->filieres; }
    public function addFiliere(Filiere $filiere): static
    {
        if (!$this->filieres->contains($filiere)) {
            $this->filieres->add($filiere);
        }
        return $this;
    }
    public function removeFiliere(Filiere $filiere): static
    {
        $this->filieres->removeElement($filiere);
        return $this;
    }

    /** @return Collection<int, RendezVous> */
    public function getRendezVous(): Collection { return $this->rendezVous; }
}
