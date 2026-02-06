<?php

namespace App\Entity;

use App\Repository\PerformanceRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PerformanceRepository::class)]
class Performance
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 4, scale: 2)]
    private ?string $notePhysique = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 4, scale: 2)]
    private ?string $noteTechnique = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 4, scale: 2)]
    private ?string $noteTactique = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $commentaire = null;

    #[ORM\OneToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Entrainement $entrainement = null;

    #[ORM\OneToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Joueur $joueur = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNotePhysique(): ?string
    {
        return $this->notePhysique;
    }

    public function setNotePhysique(?string $notePhysique): self
    {
        $this->notePhysique = $notePhysique;
        return $this;
    }

    public function getNoteTechnique(): ?string
    {
        return $this->noteTechnique;
    }

    public function setNoteTechnique(?string $noteTechnique): self
    {
        $this->noteTechnique = $noteTechnique;
        return $this;
    }

    public function getNoteTactique(): ?string
    {
        return $this->noteTactique;
    }

    public function setNoteTactique(?string $noteTactique): self
    {
        $this->noteTactique = $noteTactique;
        return $this;
    }

    public function getCommentaire(): ?string
    {
        return $this->commentaire;
    }

    public function setCommentaire(?string $commentaire): self
    {
        $this->commentaire = $commentaire;
        return $this;
    }

    public function getEntrainement(): ?Entrainement
    {
        return $this->entrainement;
    }

    public function setEntrainement(Entrainement $entrainement): self
    {
        $this->entrainement = $entrainement;
        return $this;
    }

    public function getJoueur(): ?Joueur
    {
        return $this->joueur;
    }

    public function setJoueur(Joueur $joueur): self
    {
        $this->joueur = $joueur;
        return $this;
    }
}
