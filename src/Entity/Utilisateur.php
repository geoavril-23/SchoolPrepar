<?php

namespace App\Entity;

use App\Repository\UtilisateurRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UtilisateurRepository::class)]
#[ORM\InheritanceType('JOINED')]
#[ORM\DiscriminatorColumn(name: 'type', type: 'string')]
#[ORM\DiscriminatorMap([
    'utilisateur'    => Utilisateur::class,
    'eleve'          => Eleve::class,
    'administrateur' => Administrateur::class,
    'professionnel'  => Professionnel::class,
    'ancien_eleve'   => AncienEleve::class,
    'conseiller'     => Conseiller::class,
])]
class Utilisateur
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $nom = null;

    #[ORM\Column(length: 100)]
    private ?string $prenom = null;

    #[ORM\Column(length: 180, unique: true)]
    private ?string $email = null;

    #[ORM\Column(length: 255)]
    private ?string $motDePasse = null;

    /** @var Collection<int, Message> */
    #[ORM\OneToMany(targetEntity: Message::class, mappedBy: 'expediteur')]
    private Collection $messagesEnvoyes;

    /** @var Collection<int, Message> */
    #[ORM\OneToMany(targetEntity: Message::class, mappedBy: 'destinataire')]
    private Collection $messagesRecus;

    /** @var Collection<int, Avis> */
    #[ORM\OneToMany(targetEntity: Avis::class, mappedBy: 'utilisateur')]
    private Collection $avis;

    /** @var Collection<int, Quiz> */
    #[ORM\ManyToMany(targetEntity: Quiz::class, inversedBy: 'utilisateurs')]
    #[ORM\JoinTable(name: 'utilisateur_quiz')]
    private Collection $quizPasses;

    public function __construct()
    {
        $this->messagesEnvoyes = new ArrayCollection();
        $this->messagesRecus   = new ArrayCollection();
        $this->avis            = new ArrayCollection();
        $this->quizPasses      = new ArrayCollection();
    }

    // --- GETTERS ET SETTERS ---

    public function getId(): ?int
    {
        return $this->id;
    }

    // Note: On ne met généralement pas de setId pour un ID auto-incrémenté, 
    // mais je le laisse si tu en as spécifiquement besoin.
    public function setId(int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): self
    {
        $this->nom = $nom;
        return $this;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): self
    {
        $this->prenom = $prenom;
        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): self
    {
        $this->email = $email;
        return $this;
    }

    public function getMotDePasse(): ?string
    {
        return $this->motDePasse;
    }

    public function setMotDePasse(string $motDePasse): self
    {
        $this->motDePasse = $motDePasse;
        return $this;
    }

    public function getMessagesEnvoyes(): Collection { return $this->messagesEnvoyes; }
    public function getMessagesRecus(): Collection { return $this->messagesRecus; }
    public function getAvis(): Collection { return $this->avis; }
    public function getQuizPasses(): Collection { return $this->quizPasses; }

    public function addQuizPasse(Quiz $quiz): static
    {
        if (!$this->quizPasses->contains($quiz)) {
            $this->quizPasses->add($quiz);
        }
        return $this;
    }

    public function removeQuizPasse(Quiz $quiz): static
    {
        $this->quizPasses->removeElement($quiz);
        return $this;
    }
}