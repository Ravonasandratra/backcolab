<?php

namespace App\Entity;

use App\Repository\WorkTasksRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: WorkTasksRepository::class)]
class WorkTasks
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::BIGINT)]
    #[Groups(["work.show"])]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'task', cascade: ['persist', 'remove'])]
    #[Assert\NotBlank()]
    private ?Work $work = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank()]
    #[Groups(["task.postable", "work.show"])]
    private ?string $title = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["task.postable","work.show"])]
    private ?\DateTimeImmutable $estimatedAt = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["work.show"])]
    private ?\DateTimeImmutable $finishedAt = null;

    #[ORM\Column]
    #[Groups(["work.show"])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(length: 255)]
    #[Groups(["work.show"])]
    private ?string $status = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["work.show"])]
    private ?\DateTimeImmutable $beginAt = null;

    #[ORM\ManyToOne]
    private ?Profil $checkFor = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getWork(): ?Work
    {
        return $this->work;
    }

    public function setWork(?Work $work): static
    {
        $this->work = $work;

        return $this;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function getEstimatedAt(): ?\DateTimeImmutable
    {
        return $this->estimatedAt;
    }

    public function setEstimatedAt(\DateTimeImmutable $estimatedAt): static
    {
        $this->estimatedAt = $estimatedAt;

        return $this;
    }

    public function getFinishedAt(): ?\DateTimeImmutable
    {
        return $this->finishedAt;
    }

    public function setFinishedAt(?\DateTimeImmutable $finishedAt): static
    {
        $this->finishedAt = $finishedAt;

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

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(string $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getBeginAt(): ?\DateTimeImmutable
    {
        return $this->beginAt;
    }

    public function setBeginAt(?\DateTimeImmutable $beginAt): static
    {
        $this->beginAt = $beginAt;

        return $this;
    }

    public function getCheckFor(): ?Profil
    {
        return $this->checkFor;
    }

    public function setCheckFor(?Profil $checkFor): static
    {
        $this->checkFor = $checkFor;

        return $this;
    }

}
