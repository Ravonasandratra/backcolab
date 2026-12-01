<?php

namespace App\Entity;

use App\Repository\WorkRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: WorkRepository::class)]
class Work
{

    public function __construct()
    {
        $this->task = new ArrayCollection();
    }

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::BIGINT)]
    #[Groups(["work.show"])]
    private ?int $id = null;


    #[ORM\Column(length: 255)]
    #[Groups(["work.show"])]
    private ?string $title = null;

    #[ORM\Column]
    #[Groups(["work.show"])]
    private ?string $status = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["work.show"])]
    private ?\DateTimeImmutable $estimatedAt = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["work.show"])]
    private ?\DateTimeImmutable $finishedAt = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["work.show"])]
    private ?\DateTimeImmutable $beginAt = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["work.show"])]
    private ?\DateTimeImmutable $validForClientAt = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["work.show"])]
    private ?\DateTimeImmutable $validForProviderAt = null;

    #[ORM\Column]
    #[Groups(["work.show"])]
    private ?\DateTimeImmutable $createdAt = null;

    /**
     * @var Collection<int, WorkTasks>
     */
    #[ORM\OneToMany(targetEntity: WorkTasks::class, mappedBy: 'work')]
    #[Groups(["work.show"])]
    private Collection $task;

    #[ORM\ManyToOne(inversedBy: 'works')]
    #[Groups(["work.show"])]
    private ?Profil $client = null;

    #[ORM\ManyToOne(inversedBy: 'works')]
    #[Groups(["work.show"])]
    private ?Profil $provider = null;


    public function getId(): ?int
    {
        return $this->id;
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

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(string $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getEstimatedAt(): ?\DateTimeImmutable
    {
        return $this->estimatedAt;
    }

    public function setEstimatedAt(?\DateTimeImmutable $estimatedAt): static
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

    public function getBeginAt(): ?\DateTimeImmutable
    {
        return $this->beginAt;
    }

    public function setBeginAt(?\DateTimeImmutable $beginAt): static
    {
        $this->beginAt = $beginAt;

        return $this;
    }

    public function getValidForClientAt(): ?\DateTimeImmutable
    {
        return $this->validForClientAt;
    }

    public function setValidForClientAt(\DateTimeImmutable $validForClientAt): static
    {
        $this->validForClientAt = $validForClientAt;

        return $this;
    }

    public function getValidForProviderAt(): ?bool
    {
        return $this->validForProviderAt;
    }

    public function setValidForProviderAt(\DateTimeImmutable $validForProviderAt): static
    {
        $this->validForProviderAt = $validForProviderAt;

        return $this;
    }

    /**
     * @return Collection<int, WorkTasks>
     */
    public function getTask(): Collection
    {
        return $this->task;
    }

    public function addTask(WorkTasks $task): static
    {
        if (!$this->task->contains($task)) {
            $this->task->add($task);
            $task->setWork($this);
        }

        return $this;
    }

    public function removeTask(WorkTasks $task): static
    {
        if ($this->task->removeElement($task)) {
            // set the owning side to null (unless already changed)
            if ($task->getWork() === $this) {
                $task->setWork(null);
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

    public function getClient(): ?Profil
    {
        return $this->client;
    }

    public function setClient(?Profil $client): static
    {
        $this->client = $client;

        return $this;
    }

    public function getProvider(): ?Profil
    {
        return $this->provider;
    }

    public function setProvider(?Profil $provider): static
    {
        $this->provider = $provider;

        return $this;
    }

}
