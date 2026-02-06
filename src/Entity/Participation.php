<?php

namespace App\Entity;

use App\Repository\ParticipationRepository;
use BcMath\Number;
use Doctrine\ORM\Mapping as ORM;
use Symfony\UX\Turbo\Attribute\Broadcast;

#[ORM\Entity(repositoryClass: ParticipationRepository::class)]
#[Broadcast]
class Participation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $presence = null;

    #[ORM\Column(length: 255)]
    private ?string $justification_absence = null;
#[ORM\ManyToOne]
#[ORM\JoinColumn(nullable: false)]
private ?Entrainement $entrainement = null;

#[ORM\OneToOne(cascade: ['persist', 'remove'])]
private ?Joueur $joueur = null;


    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(Number $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getPresence(): ?string
    {
        return $this->presence;
    }

    public function setPresence(string $presence): static
    {
        $this->presence = $presence;

        return $this;
    }

    public function getJustificationAbsence(): ?string
    {
        return $this->justification_absence;
    }

    public function setJustificationAbsence(string $justification_absence): static
    {
        $this->justification_absence = $justification_absence;

        return $this;
    }

    public function getEntrainement(): ?Entrainement
{
    return $this->entrainement;
}

public function setEntrainement(?Entrainement $entrainement): static
{
    $this->entrainement = $entrainement;
    return $this;
}


   public function getJoueur(): ?Joueur
{
    return $this->joueur;
}

public function setJoueur(?Joueur $joueur): static
{
    $this->joueur = $joueur;
    return $this;
}
}