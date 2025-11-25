<?php

namespace App\Entity;

use App\Repository\PharmacieRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PharmacieRepository::class)]
class Pharmacie
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $Nom_phar = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $Adresse_phar = null;

    #[ORM\Column(nullable: true)]
    private ?int $Telephone = null;



    #[ORM\Column(length: 255, nullable: true)]
    private ?string $Quartier = null;

    #[ORM\Column(length: 255)]
    private ?string $Ville = null;

  

    #[ORM\Column]
    private ?bool $Garde = null;

    /**
     * @var Collection<int, Produit>
     */
    #[ORM\OneToMany(targetEntity: Produit::class, mappedBy: 'pharmacie')]
    private Collection $produits;

    public function __construct()
    {
        $this->produits = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomPhar(): ?string
    {
        return $this->Nom_phar;
    }

    public function setNomPhar(string $Nom_phar): static
    {
        $this->Nom_phar = $Nom_phar;

        return $this;
    }

    public function getAdressePhar(): ?string
    {
        return $this->Adresse_phar;
    }

    public function setAdressePhar(?string $Adresse_phar): static
    {
        $this->Adresse_phar = $Adresse_phar;

        return $this;
    }

    public function getTelephone(): ?int
    {
        return $this->Telephone;
    }

    public function setTelephone(?int $Telephone): static
    {
        $this->Telephone = $Telephone;

        return $this;
    }

    public function getQuartier(): ?string
    {
        return $this->Quartier;
    }

    public function setQuartier(?string $Quartier): static
    {
        $this->Quartier = $Quartier;

        return $this;
    }

    public function getVille(): ?string
    {
        return $this->Ville;
    }

    public function setVille(string $Ville): static
    {
        $this->Ville = $Ville;

        return $this;
    }

    

    public function isGarde(): ?bool
    {
        return $this->Garde;
    }

    public function setGarde(bool $Garde): static
    {
        $this->Garde = $Garde;

        return $this;
    }

    /**
     * @return Collection<int, Produit>
     */
    public function getProduits(): Collection
    {
        return $this->produits;
    }

    public function addProduit(Produit $produit): static
    {
        if (!$this->produits->contains($produit)) {
            $this->produits->add($produit);
            $produit->setPharmacie($this);
        }

        return $this;
    }

    public function removeProduit(Produit $produit): static
    {
        if ($this->produits->removeElement($produit)) {
            // set the owning side to null (unless already changed)
            if ($produit->getPharmacie() === $this) {
                $produit->setPharmacie(null);
            }
        }

        return $this;
    }

    public function __toString(): string
    {
        return $this->Nom_phar ?? '';
    }
}
