<?php

namespace App\Entity;

use App\Repository\DevisRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DevisRepository::class)]
class Devis
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 20)]
    private ?string $Numero = null;

    #[ORM\ManyToOne(inversedBy: 'devis')]
    private ?Client $client = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $date_emission = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $date_expiration = null;

    #[ORM\Column(length: 255)]
    private ?string $montant_ht = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $montant_ttc = null;

    #[ORM\Column(length: 50)]
    private ?string $statut = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    /**
     * @var Collection<int, DevisSection>
     */
    #[ORM\OneToMany(targetEntity: DevisSection::class, mappedBy: 'facture_id')]
    private Collection $devisSections;

    public function __construct()
    {
        $this->devisSections = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNumero(): ?string
    {
        return $this->Numero;
    }

    public function setNumero(string $Numero): static
    {
        $this->Numero = $Numero;

        return $this;
    }

    public function getClient(): ?Client
    {
        return $this->client;
    }

    public function setClient(?Client $client): static
    {
        $this->client = $client;

        return $this;
    }

    public function getDateEmission(): ?\DateTime
    {
        return $this->date_emission;
    }

    public function setDateEmission(\DateTime $date_emission): static
    {
        $this->date_emission = $date_emission;

        return $this;
    }

    public function getDateExpiration(): ?\DateTime
    {
        return $this->date_expiration;
    }

    public function setDateExpiration(\DateTime $date_expiration): static
    {
        $this->date_expiration = $date_expiration;

        return $this;
    }

    public function getMontantHt(): ?string
    {
        return $this->montant_ht;
    }

    public function setMontantHt(string $montant_ht): static
    {
        $this->montant_ht = $montant_ht;

        return $this;
    }

    public function getMontantTtc(): ?string
    {
        return $this->montant_ttc;
    }

    public function setMontantTtc(string $montant_ttc): static
    {
        $this->montant_ttc = $montant_ttc;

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

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    /**
     * @return Collection<int, DevisSection>
     */
    public function getDevisSections(): Collection
    {
        return $this->devisSections;
    }

    public function addDevisSection(DevisSection $devisSection): static
    {
        if (!$this->devisSections->contains($devisSection)) {
            $this->devisSections->add($devisSection);
            $devisSection->setFactureId($this);
        }

        return $this;
    }

    public function removeDevisSection(DevisSection $devisSection): static
    {
        if ($this->devisSections->removeElement($devisSection)) {
            // set the owning side to null (unless already changed)
            if ($devisSection->getFactureId() === $this) {
                $devisSection->setFactureId(null);
            }
        }

        return $this;
    }
}
