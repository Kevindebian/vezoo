<?php

namespace App\Entity;

use App\Repository\FactureSectionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FactureSectionRepository::class)]
class FactureSection
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $Titre = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\ManyToOne(inversedBy: 'factureSections')]
    private ?FactureClient $Facture = null;

    /**
     * @var Collection<int, DetailFacture>
     */
    #[ORM\OneToMany(targetEntity: DetailFacture::class, mappedBy: 'factureSection')]
    private Collection $idDetailFacture;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    public function __construct()
    {
        $this->idDetailFacture = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitre(): ?string
    {
        return $this->Titre;
    }

    public function setTitre(string $Titre): static
    {
        $this->Titre = $Titre;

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

    public function getFacture(): ?FactureClient
    {
        return $this->Facture;
    }

    public function setFacture(?FactureClient $Facture): static
    {
        $this->Facture = $Facture;

        return $this;
    }

    /**
     * @return Collection<int, DetailFacture>
     */
    public function getIdDetailFacture(): Collection
    {
        return $this->idDetailFacture;
    }

    public function addIdDetailFacture(DetailFacture $idDetailFacture): static
    {
        if (!$this->idDetailFacture->contains($idDetailFacture)) {
            $this->idDetailFacture->add($idDetailFacture);
            $idDetailFacture->setFactureSection($this);
        }

        return $this;
    }

    public function removeIdDetailFacture(DetailFacture $idDetailFacture): static
    {
        if ($this->idDetailFacture->removeElement($idDetailFacture)) {
            // set the owning side to null (unless already changed)
            if ($idDetailFacture->getFactureSection() === $this) {
                $idDetailFacture->setFactureSection(null);
            }
        }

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
}
