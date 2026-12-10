<?php

namespace App\Entity;

use App\Repository\PublicationCommentsRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints\NotBlank;

#[ORM\Entity(repositoryClass: PublicationCommentsRepository::class)]
class PublicationComments
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(["comments.show"])]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'publicationComments')]
    private ?Publication $publication = null;

    #[ORM\ManyToOne()]
    #[Groups(["comments.show"])]
    private ?Profil $profil = null;

    #[ORM\ManyToOne(targetEntity: self::class, inversedBy: 'publicationComments')]
    #[Groups(["comments.show", "comments.postable"])]
    private ?self $commentParent = null;

    /**
     * @var Collection<int, self>
     */
    #[ORM\OneToMany(targetEntity: self::class, mappedBy: 'commentParent')]
    private Collection $publicationComments;

    #[ORM\Column(type: Types::TEXT)]
    #[NotBlank()]
    #[Groups(["comments.postable","comments.show"])]
    private ?string $content = null;

    #[ORM\Column]
    private ?int $likeCount = null;

    #[ORM\Column(nullable: true)]
    private ?int $replyCount = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $deletedAt = null;

    /**
     * @var Collection<int, CommentsLikes>
     */
    #[ORM\OneToMany(targetEntity: CommentsLikes::class, mappedBy: 'comments')]
    private Collection $commentsLikes;

    public function __construct()
    {
        $this->publicationComments = new ArrayCollection();
        $this->commentsLikes = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPublication(): ?Publication
    {
        return $this->publication;
    }

    public function setPublication(?Publication $publication): static
    {
        $this->publication = $publication;

        return $this;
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

    public function getCommentParent(): ?self
    {
        return $this->commentParent;
    }

    public function setCommentParent(?self $commentParent): static
    {
        $this->commentParent = $commentParent;

        return $this;
    }

    /**
     * @return Collection<int, self>
     */
    public function getPublicationComments(): Collection
    {
        return $this->publicationComments;
    }

    public function addPublicationComment(self $publicationComment): static
    {
        if (!$this->publicationComments->contains($publicationComment)) {
            $this->publicationComments->add($publicationComment);
            $publicationComment->setCommentParent($this);
        }

        return $this;
    }

    public function removePublicationComment(self $publicationComment): static
    {
        if ($this->publicationComments->removeElement($publicationComment)) {
            // set the owning side to null (unless already changed)
            if ($publicationComment->getCommentParent() === $this) {
                $publicationComment->setCommentParent(null);
            }
        }

        return $this;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function setContent(string $content): static
    {
        $this->content = $content;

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

    public function getReplyCount(): ?int
    {
        return $this->replyCount;
    }

    public function setReplyCount(int $replyCount): static
    {
        $this->replyCount = $replyCount;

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

    public function setDeletedAt(\DateTimeImmutable $deletedAt): static
    {
        $this->deletedAt = $deletedAt;

        return $this;
    }

    /**
     * @return Collection<int, CommentsLikes>
     */
    public function getCommentsLikes(): Collection
    {
        return $this->commentsLikes;
    }

    public function addCommentsLike(CommentsLikes $commentsLike): static
    {
        if (!$this->commentsLikes->contains($commentsLike)) {
            $this->commentsLikes->add($commentsLike);
            $commentsLike->setComments($this);
        }

        return $this;
    }

    public function removeCommentsLike(CommentsLikes $commentsLike): static
    {
        if ($this->commentsLikes->removeElement($commentsLike)) {
            // set the owning side to null (unless already changed)
            if ($commentsLike->getComments() === $this) {
                $commentsLike->setComments(null);
            }
        }

        return $this;
    }
}
