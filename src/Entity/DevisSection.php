<?php

namespace App\Entity;

use App\Repository\DevisSectionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DevisSectionRepository::class)]
class DevisSection
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $titre = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\ManyToOne(inversedBy: 'devisSections')]
    private ?Devis $devis_id = null;

    /**
     * @var Collection<int, DetailDevis>
     */
    #[ORM\OneToMany(targetEntity: DetailDevis::class, mappedBy: 'devisSection')]
    private Collection $detail_devis_id;

    public function __construct()
    {
        $this->detail_devis_id = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitre(): ?string
    {
        return $this->titre;
    }

    public function setTitre(string $titre): static
    {
        $this->titre = $titre;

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

    public function getDevis_Id(): ?Devis
    {
        return $this->devis_id;
    }

    public function setDevis_Id(?Devis $devis_id): static
    {
        $this->devis_id = $devis_id;

        return $this;
    }

    /**
     * @return Collection<int, DetailDevis>
     */
    public function getDetailDevisId(): Collection
    {
        return $this->detail_devis_id;
    }

    public function addDetailDevisId(DetailDevis $detailDevisId): static
    {
        if (!$this->detail_devis_id->contains($detailDevisId)) {
            $this->detail_devis_id->add($detailDevisId);
            $detailDevisId->setDevisSection($this);
        }

        return $this;
    }

    public function removeDetailDevisId(DetailDevis $detailDevisId): static
    {
        if ($this->detail_devis_id->removeElement($detailDevisId)) {
            // set the owning side to null (unless already changed)
            if ($detailDevisId->getDevisSection() === $this) {
                $detailDevisId->setDevisSection(null);
            }
        }

        return $this;
    }

    public function getDevisId(): ?Devis
    {
        return $this->devis_id;
    }

    public function setDevisId(?Devis $devis_id): static
    {
        $this->devis_id = $devis_id;

        return $this;
    }
}
