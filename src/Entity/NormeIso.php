<?php

namespace App\Entity;

use App\Repository\NormeIsoRepository;
use DH\Auditor\Attribute as Audit;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: NormeIsoRepository::class)]
#[Audit\Auditable()]
class NormeIso
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(["iso.show"])]
    private ?int $id = null;

    #[ORM\ManyToOne]
    private ?Profil $profil = null;

    #[ORM\Column(length: 255)]
    #[Groups(["iso.show", "iso.postable"])]
    private ?string $reference = null;

    #[ORM\Column(length: 255)]
    #[Groups(["iso.show", "iso.postable"])]
    private ?string $intitule = null;

    #[ORM\Column(length: 255)]
    #[Groups(["iso.show", "iso.postable"])]
    private ?string $status = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["iso.show", "iso.postable"])]
    private ?\DateTimeImmutable $formedAt = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["iso.show", "iso.postable"])]
    private ?\DateTimeImmutable $initAuditAt = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["iso.show", "iso.postable"])]
    private ?\DateTimeImmutable $expiredAt = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["iso.show", "iso.postable"])]
    private ?\DateTimeImmutable $plannedCertificationAt = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["iso.show", "iso.postable"])]
    private ?string $organisme = null;

    #[ORM\Column]
    #[Audit\Ignore]
    #[Groups(["iso.show"])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column]
    #[Audit\Ignore]
    #[Groups(["iso.show"])]
    private ?\DateTimeImmutable $updatedAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getProfil(): ?Profil
    {
        return $this->profil;
    }

    public function setProfil(?Profil $profil): static
    {
        $this->profil = $profil;

        return $this;
    }

    public function getReference(): ?string
    {
        return $this->reference;
    }

    public function setReference(string $reference): static
    {
        $this->reference = $reference;

        return $this;
    }

    public function getIntitule(): ?string
    {
        return $this->intitule;
    }

    public function setIntitule(string $intitule): static
    {
        $this->intitule = $intitule;

        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(string $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getFormedAt(): ?\DateTimeImmutable
    {
        return $this->formedAt;
    }

    public function setFormedAt(?\DateTimeImmutable $formedAt): static
    {
        $this->formedAt = $formedAt;

        return $this;
    }

    public function getInitAuditAt(): ?\DateTimeImmutable
    {
        return $this->initAuditAt;
    }

    public function setInitAuditAt(?\DateTimeImmutable $initAuditAt): static
    {
        $this->initAuditAt = $initAuditAt;

        return $this;
    }

    public function getExpiredAt(): ?\DateTimeImmutable
    {
        return $this->expiredAt;
    }

    public function setExpiredAt(?\DateTimeImmutable $expiredAt): static
    {
        $this->expiredAt = $expiredAt;

        return $this;
    }

    public function getPlannedCertificationAt(): ?\DateTimeImmutable
    {
        return $this->plannedCertificationAt;
    }

    public function setPlannedCertificationAt(?\DateTimeImmutable $plannedCertificationAt): static
    {
        $this->plannedCertificationAt = $plannedCertificationAt;

        return $this;
    }

    public function getOrganisme(): ?string
    {
        return $this->organisme;
    }

    public function setOrganisme(?string $organisme): static
    {
        $this->organisme = $organisme;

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

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(\DateTimeImmutable $updatedAt): static
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }
}
