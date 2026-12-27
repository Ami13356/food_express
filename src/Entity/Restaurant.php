<?php

namespace App\Entity;

use App\Enum\TypeRestaurant;
use App\Repository\Impl\RestaurantRepositoryImpl;
use App\Trait\DateTimeTrait;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RestaurantRepositoryImpl::class)]
#[ORM\HasLifecycleCallbacks]
class Restaurant
{
    use DateTimeTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]
    private ?string $adresse = null;

    #[ORM\Column(length: 20)]
    private ?string $telephone = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $description = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $image = null;

    #[ORM\Column(enumType: TypeRestaurant::class)]
    private TypeRestaurant $type = TypeRestaurant::RESTAURANT;

    /** Le restaurant accepte-t-il des commandes en ce moment ? */
    #[ORM\Column(options: ['default' => true])]
    private bool $isOuvert = true;

    /** Badge « Vérifiée » donné par l'administrateur (hygiène, photos réelles). */
    #[ORM\Column(options: ['default' => false])]
    private bool $isVerifie = false;

    #[ORM\ManyToOne(inversedBy: 'restaurants')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $restaurateur = null;

    /**
     * @var Collection<int, Plat>
     */
    #[ORM\OneToMany(targetEntity: Plat::class, mappedBy: 'restaurant', orphanRemoval: true)]
    private Collection $plats;

    /**
     * @var Collection<int, Commande>
     */
    #[ORM\OneToMany(targetEntity: Commande::class, mappedBy: 'restaurant')]
    private Collection $commandes;

    public function __construct()
    {
        $this->plats = new ArrayCollection();
        $this->commandes = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    public function setAdresse(string $adresse): static
    {
        $this->adresse = $adresse;

        return $this;
    }

    public function getTelephone(): ?string
    {
        return $this->telephone;
    }

    public function setTelephone(string $telephone): static
    {
        $this->telephone = $telephone;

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

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage(?string $image): static
    {
        $this->image = $image;

        return $this;
    }

    public function getType(): TypeRestaurant
    {
        return $this->type;
    }

    public function setType(TypeRestaurant $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function isOuvert(): bool
    {
        return $this->isOuvert;
    }

    public function setIsOuvert(bool $isOuvert): static
    {
        $this->isOuvert = $isOuvert;

        return $this;
    }

    public function isVerifie(): bool
    {
        return $this->isVerifie;
    }

    public function setIsVerifie(bool $isVerifie): static
    {
        $this->isVerifie = $isVerifie;

        return $this;
    }

    public function getRestaurateur(): ?User
    {
        return $this->restaurateur;
    }

    public function setRestaurateur(?User $restaurateur): static
    {
        $this->restaurateur = $restaurateur;

        return $this;
    }

    /**
     * @return Collection<int, Plat>
     */
    public function getPlats(): Collection
    {
        return $this->plats;
    }

    public function addPlat(Plat $plat): static
    {
        if (!$this->plats->contains($plat)) {
            $this->plats->add($plat);
            $plat->setRestaurant($this);
        }

        return $this;
    }

    public function removePlat(Plat $plat): static
    {
        $this->plats->removeElement($plat);

        return $this;
    }

    /**
     * @return Collection<int, Commande>
     */
    public function getCommandes(): Collection
    {
        return $this->commandes;
    }
}
