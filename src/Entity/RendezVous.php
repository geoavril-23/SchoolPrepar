<?php

namespace App\Entity;

use App\Repository\RendezVousRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RendezVousRepository::class)]
class RendezVous
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $date_rdv = null;

    #[ORM\Column(length: 30)]
    private ?string $statut = null;

    #[ORM\ManyToOne(targetEntity: Eleve::class, inversedBy: 'rendezVous')]
    #[ORM\JoinColumn(nullable: true)]
    private ?Eleve $eleve = null;

    #[ORM\ManyToOne(targetEntity: Conseiller::class, inversedBy: 'rendezVous')]
    #[ORM\JoinColumn(nullable: true)]
    private ?Conseiller $conseiller = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDateRdv(): ?\DateTimeImmutable
    {
        return $this->date_rdv;
    }

    public function setDateRdv(\DateTimeImmutable $date_rdv): static
    {
        $this->date_rdv = $date_rdv;

        return $this;
    }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): static
    {
        $this->statut = $statut;

        return $this;
    }

    public function getEleve(): ?Eleve { return $this->eleve; }
    public function setEleve(?Eleve $eleve): static
    {
        $this->eleve = $eleve;
        return $this;
    }

    public function getConseiller(): ?Conseiller { return $this->conseiller; }
    public function setConseiller(?Conseiller $conseiller): static
    {
        $this->conseiller = $conseiller;
        return $this;
    }
}
