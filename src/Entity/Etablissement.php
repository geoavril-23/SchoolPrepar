<?php

namespace App\Entity;

use App\Repository\EtablissementRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: EtablissementRepository::class)]
class Etablissement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100, nullable: true)]
    #[Assert\NotBlank(message: "Le nom de l'établissement est obligatoire.")]
    #[Assert\Length(min: 3, minMessage: "Le nom doit faire au moins {{ limit }} caractères.")]
    private ?string $nom = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\NotBlank(message: "La localisation est obligatoire.")]
    private ?string $localisation = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column(length: 100, nullable: true)]
    #[Assert\NotBlank(message: "Le contact est obligatoire.")]
    private ?string $contact = null;

    // --- RELATIONS ---

    /** @var Collection<int, Evenement> */
    #[ORM\OneToMany(targetEntity: Evenement::class, mappedBy: 'etablissement', cascade: ['persist', 'remove'])]
    private Collection $evenements;

    /** @var Collection<int, Filiere> */
    #[ORM\OneToMany(targetEntity: Filiere::class, mappedBy: 'etablissement', cascade: ['persist', 'remove'])]
    private Collection $filieres;

    public function __construct()
    {
        $this->evenements = new ArrayCollection();
        $this->filieres   = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(?string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getLocalisation(): ?string
    {
        return $this->localisation;
    }

    public function setLocalisation(?string $localisation): static
    {
        $this->localisation = $localisation;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getContact(): ?string
    {
        return $this->contact;
    }

    public function setContact(?string $contact): static
    {
        $this->contact = $contact;

        return $this;
    }

    /** @return Collection<int, Evenement> */
    public function getEvenements(): Collection { return $this->evenements; }

    public function addEvenement(Evenement $e): static
    {
        if (!$this->evenements->contains($e)) {
            $this->evenements->add($e);
            $e->setEtablissement($this);
        }
        return $this;
    }

    public function removeEvenement(Evenement $e): static
    {
        if ($this->evenements->removeElement($e)) {
            if ($e->getEtablissement() === $this) {
                $e->setEtablissement(null);
            }
        }
        return $this;
    }

    /** @return Collection<int, Filiere> */
    public function getFilieres(): Collection { return $this->filieres; }

    public function addFiliere(Filiere $f): static
    {
        if (!$this->filieres->contains($f)) {
            $this->filieres->add($f);
            $f->setEtablissement($this);
        }
        return $this;
    }

    public function removeFiliere(Filiere $f): static
    {
        if ($this->filieres->removeElement($f)) {
            if ($f->getEtablissement() === $this) {
                $f->setEtablissement(null);
            }
        }
        return $this;
    }
}
