<?php

namespace App\Entity;

use App\Repository\InformationRepository;
use Doctrine\DBAL\Types\Types;
use LongitudeOne\Spatial\PHP\Types\SpatialInterface;
use Symfony\Component\Serializer\Attribute\Groups;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Constraints\NotBlank;

#[ORM\Entity(repositoryClass: InformationRepository::class)]
class Information
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(["user.show"])]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Groups(["user.show", "information.post"])]
    #[Assert\NotBlank()]
    private ?string $town = null;

    #[ORM\Column(length: 255)]
    #[Groups(["user.show", "information.post"])]
    #[Assert\NotBlank()]
    private ?string $city = null;

    #[ORM\Column(length: 255)]
    #[Groups(["user.show", "information.post"])]
    private ?string $phone = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["user.show", "information.post"])]
    #[Assert\NotBlank()]
    private ?string $openday = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["user.show", "information.post"])]
    #[Assert\NotBlank()]
    private ?string $closedday = null;

    #[ORM\Column(type: Types::TIME_MUTABLE, nullable: true)]
    #[Groups(["user.show", "information.post"])]
    #[Assert\NotBlank()]
    private ?\DateTime $openhour = null;

    #[ORM\Column(type: Types::TIME_MUTABLE, nullable: true)]
    #[Groups(["user.show", "information.post"])]
    #[Assert\NotBlank()]
    private ?\DateTime $closedhour = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["user.show", "information.post"])]
    private ?string $exception = null;

    #[ORM\ManyToOne(inversedBy: 'information')]
    private ?User $user = null;

    #[ORM\Column(type: 'point', nullable: false, index: true)]
    #[Groups(["user.show"])]
    private ?SpatialInterface $coordonne = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTown(): ?string
    {
        return $this->town;
    }

    public function setTown(string $town): static
    {
        $this->town = $town;

        return $this;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(string $city): static
    {
        $this->city = $city;

        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(string $phone): static
    {
        $this->phone = $phone;

        return $this;
    }

    public function getOpenday(): ?string
    {
        return $this->openday;
    }

    public function setOpenday(?string $openday): static
    {
        $this->openday = $openday;

        return $this;
    }

    public function getClosedday(): ?string
    {
        return $this->closedday;
    }

    public function setClosedday(?string $closedday): static
    {
        $this->closedday = $closedday;

        return $this;
    }

    public function getOpenhour(): ?\DateTime
    {
        return $this->openhour;
    }

    public function setOpenhour(?\DateTime $openhour): static
    {
        $this->openhour = $openhour;

        return $this;
    }

    public function getClosedhour(): ?\DateTime
    {
        return $this->closedhour;
    }

    public function setClosedhour(?\DateTime $closedhour): static
    {
        $this->closedhour = $closedhour;

        return $this;
    }

    public function getException(): ?string
    {
        return $this->exception;
    }

    public function setException(?string $exception): static
    {
        $this->exception = $exception;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getCoordonne(): ?SpatialInterface
    {
        return $this->coordonne;
    }

    public function setCoordonne(SpatialInterface $coordonne): static
    {
        $this->coordonne = $coordonne;

        return $this;
    }
}
