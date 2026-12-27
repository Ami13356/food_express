<?php

namespace App\Entity;

use App\Enum\StatutCommande;
use App\Repository\Impl\CommandeRepositoryImpl;
use App\Trait\DateTimeTrait;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Une commande : un client, un seul restaurant, des lignes (RG-01, RG-02).
 * Les montants sont calculés par le service, pas par l'entité.
 */
#[ORM\Entity(repositoryClass: CommandeRepositoryImpl::class)]
#[ORM\HasLifecycleCallbacks]
class Commande
{
    use DateTimeTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /** Adresse et repère (« en face de la boulangerie »). Remplacée par l'entité Adresse à l'étape suivante. */
    #[ORM\Column(length: 255)]
    private ?string $adresseLivraison = null;

    /** Montants en FCFA. */
    #[ORM\Column(options: ['default' => 0])]
    private int $sousTotal = 0;

    #[ORM\Column(options: ['default' => 0])]
    private int $fraisLivraison = 0;

    #[ORM\Column(options: ['default' => 0])]
    private int $total = 0;

    #[ORM\Column(enumType: StatutCommande::class)]
    private StatutCommande $statutCommande = StatutCommande::EN_ATTENTE;

    /** Code à 4 chiffres donné au livreur à la remise (RG-09). */
    #[ORM\Column(length: 4)]
    private ?string $codeRemise = null;

    #[ORM\ManyToOne(inversedBy: 'commandes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $client = null;

    #[ORM\ManyToOne(inversedBy: 'commandes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Restaurant $restaurant = null;

    /**
     * @var Collection<int, LigneCommande>
     */
    #[ORM\OneToMany(targetEntity: LigneCommande::class, mappedBy: 'commande', cascade: ['persist'], orphanRemoval: true)]
    private Collection $ligneCommandes;

    public function __construct()
    {
        $this->ligneCommandes = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAdresseLivraison(): ?string
    {
        return $this->adresseLivraison;
    }

    public function setAdresseLivraison(string $adresseLivraison): static
    {
        $this->adresseLivraison = $adresseLivraison;

        return $this;
    }

    public function getSousTotal(): int
    {
        return $this->sousTotal;
    }

    public function setSousTotal(int $sousTotal): static
    {
        $this->sousTotal = $sousTotal;

        return $this;
    }

    public function getFraisLivraison(): int
    {
        return $this->fraisLivraison;
    }

    public function setFraisLivraison(int $fraisLivraison): static
    {
        $this->fraisLivraison = $fraisLivraison;

        return $this;
    }

    public function getTotal(): int
    {
        return $this->total;
    }

    public function setTotal(int $total): static
    {
        $this->total = $total;

        return $this;
    }

    public function getStatutCommande(): StatutCommande
    {
        return $this->statutCommande;
    }

    public function setStatutCommande(StatutCommande $statutCommande): static
    {
        $this->statutCommande = $statutCommande;

        return $this;
    }

    public function getCodeRemise(): ?string
    {
        return $this->codeRemise;
    }

    public function setCodeRemise(string $codeRemise): static
    {
        $this->codeRemise = $codeRemise;

        return $this;
    }

    public function getClient(): ?User
    {
        return $this->client;
    }

    public function setClient(?User $client): static
    {
        $this->client = $client;

        return $this;
    }

    public function getRestaurant(): ?Restaurant
    {
        return $this->restaurant;
    }

    public function setRestaurant(?Restaurant $restaurant): static
    {
        $this->restaurant = $restaurant;

        return $this;
    }

    /**
     * @return Collection<int, LigneCommande>
     */
    public function getLigneCommandes(): Collection
    {
        return $this->ligneCommandes;
    }

    public function addLigneCommande(LigneCommande $ligneCommande): static
    {
        if (!$this->ligneCommandes->contains($ligneCommande)) {
            $this->ligneCommandes->add($ligneCommande);
            $ligneCommande->setCommande($this);
        }

        return $this;
    }

    public function removeLigneCommande(LigneCommande $ligneCommande): static
    {
        $this->ligneCommandes->removeElement($ligneCommande);

        return $this;
    }
}
