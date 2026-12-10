<?php

namespace App\Entity;

use App\Repository\PublicationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: PublicationRepository::class)]
class Publication
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::BIGINT)]
    #[Groups(["publication.show"])]
    private ?int $id = null;

    #[ORM\ManyToOne()]
    private ?Profil $profil = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(["publication.postable", "publication.show"])]
    #[Assert\NotBlank()]
    private ?string $content = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $type = null;

    #[ORM\Column]
    #[Groups(["publication.show"])]
    private ?int $likeCount = null;

    #[ORM\Column(index: True)]
    #[Groups(["publication.show"])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column]
    #[Groups(["publication.show"])]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $deletedAt = null;

    /**
     * @var Collection<int, PublicationMedia>
     */
    #[ORM\OneToMany(targetEntity: PublicationMedia::class, mappedBy: 'publication')]
    private Collection $publicationMedia;

    /**
     * @var Collection<int, PublicationComments>
     */
    #[ORM\OneToMany(targetEntity: PublicationComments::class, mappedBy: 'publication')]
    private Collection $publicationComments;

    /**
     * @var Collection<int, PublicationLikes>
     */
    #[ORM\OneToMany(targetEntity: PublicationLikes::class, mappedBy: 'publication')]
    private Collection $publicationLikes;

    #[ORM\Column]
    private ?bool $isValid = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $expiredAt = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $category = null;

    public function __construct()
    {
        $this->publicationMedia = new ArrayCollection();
        $this->publicationComments = new ArrayCollection();
        $this->publicationLikes = new ArrayCollection();
    }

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

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function setContent(?string $content): static
    {
        $this->content = $content;

        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getLikeCount(): ?int
    {
        return $this->likeCount;
    }

    public function setLikeCount(int $likeCount): static
    {
        $this->likeCount = $likeCount;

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

    public function getDeletedAt(): ?\DateTimeImmutable
    {
        return $this->deletedAt;
    }

    public function setDeletedAt(?\DateTimeImmutable $deletedAt): static
    {
        $this->deletedAt = $deletedAt;

        return $this;
    }

    /**
     * @return Collection<int, PublicationMedia>
     */
    public function getPublicationMedia(): Collection
    {
        return $this->publicationMedia;
    }

    public function addPublicationMedium(PublicationMedia $publicationMedium): static
    {
        if (!$this->publicationMedia->contains($publicationMedium)) {
            $this->publicationMedia->add($publicationMedium);
            $publicationMedium->setPublication($this);
        }

        return $this;
    }

    public function removePublicationMedium(PublicationMedia $publicationMedium): static
    {
        if ($this->publicationMedia->removeElement($publicationMedium)) {
            // set the owning side to null (unless already changed)
            if ($publicationMedium->getPublication() === $this) {
                $publicationMedium->setPublication(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, PublicationComments>
     */
    public function getPublicationComments(): Collection
    {
        return $this->publicationComments;
    }

    public function addPublicationComment(PublicationComments $publicationComment): static
    {
        if (!$this->publicationComments->contains($publicationComment)) {
            $this->publicationComments->add($publicationComment);
            $publicationComment->setPublication($this);
        }

        return $this;
    }

    public function removePublicationComment(PublicationComments $publicationComment): static
    {
        if ($this->publicationComments->removeElement($publicationComment)) {
            // set the owning side to null (unless already changed)
            if ($publicationComment->getPublication() === $this) {
                $publicationComment->setPublication(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, PublicationLikes>
     */
    public function getPublicationLikes(): Collection
    {
        return $this->publicationLikes;
    }

    public function addPublicationLike(PublicationLikes $publicationLike): static
    {
        if (!$this->publicationLikes->contains($publicationLike)) {
            $this->publicationLikes->add($publicationLike);
            $publicationLike->setPublication($this);
        }

        return $this;
    }

    public function removePublicationLike(PublicationLikes $publicationLike): static
    {
        if ($this->publicationLikes->removeElement($publicationLike)) {
            // set the owning side to null (unless already changed)
            if ($publicationLike->getPublication() === $this) {
                $publicationLike->setPublication(null);
            }
        }

        return $this;
    }

    public function isValid(): ?bool
    {
        return $this->isValid;
    }

    public function setIsValid(bool $isValid): static
    {
        $this->isValid = $isValid;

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

    public function getCategory(): ?string
    {
        return $this->category;
    }

    public function setCategory(string $category): static
    {
        $this->category = $category;

        return $this;
    }
}
