<?php

namespace App\Entity;

use App\Repository\RDVRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RDVRepository::class)]
class RDV
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?\DateTime $date_demande = null;

    #[ORM\ManyToOne(inversedBy: 'rdv')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Patient $patient = null;

    #[ORM\OneToOne(cascade: ['persist', 'remove'])]
    private ?EtatDemande $etatDemande = null;

    #[ORM\OneToOne(cascade: ['persist', 'remove'])]
    private ?TypeDemande $typeDemande = null;

    #[ORM\OneToOne(cascade: ['persist', 'remove'])]
    private ?TypePrestation $typePrestation = null;

    #[ORM\OneToOne(cascade: ['persist', 'remove'])]
    private ?TypeSpecialite $TypeSpecialite = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getDateDemande(): ?\DateTime
    {
        return $this->date_demande;
    }

    public function setDateDemande(\DateTime $date_demande): static
    {
        $this->date_demande = $date_demande;

        return $this;
    }

    public function getPatient(): ?Patient
    {
        return $this->patient;
    }

    public function setPatient(?Patient $patient): static
    {
        $this->patient = $patient;

        return $this;
    }

    public function getEtatDemande(): ?EtatDemande
    {
        return $this->etatDemande;
    }

    public function setEtatDemande(?EtatDemande $etatDemande): static
    {
        $this->etatDemande = $etatDemande;

        return $this;
    }

    public function getTypeDemande(): ?TypeDemande
    {
        return $this->typeDemande;
    }

    public function setTypeDemande(?TypeDemande $typeDemande): static
    {
        $this->typeDemande = $typeDemande;

        return $this;
    }

    public function getTypePrestation(): ?TypePrestation
    {
        return $this->typePrestation;
    }

    public function setTypePrestation(?TypePrestation $typePrestation): static
    {
        $this->typePrestation = $typePrestation;

        return $this;
    }

    public function getTypeSpecialite(): ?TypeSpecialite
    {
        return $this->TypeSpecialite;
    }

    public function setTypeSpecialite(?TypeSpecialite $TypeSpecialite): static
    {
        $this->TypeSpecialite = $TypeSpecialite;

        return $this;
    }
}
