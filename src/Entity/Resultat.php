<?php

namespace App\Entity;

use App\Repository\ResultatRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ResultatRepository::class)]
class Resultat
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?float $score = null;

    #[ORM\ManyToOne(targetEntity: Conseiller::class, inversedBy: 'resultats')]
    #[ORM\JoinColumn(nullable: true)]
    private ?Conseiller $conseiller = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getScore(): ?float
    {
        return $this->score;
    }

    public function setScore(float $score): static
    {
        $this->score = $score;

        return $this;
    }

    public function getConseiller(): ?Conseiller { return $this->conseiller; }
    public function setConseiller(?Conseiller $conseiller): static
    {
        $this->conseiller = $conseiller;
        return $this;
    }
}
