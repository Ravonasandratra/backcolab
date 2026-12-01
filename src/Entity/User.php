<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`user`')]
#[ORM\UniqueConstraint(name: 'UNIQ_IDENTIFIER_EMAIL', fields: ['email'])]
#[UniqueEntity("email")]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::BIGINT)]
    #[Groups(["user.show", "user.listing", "user.profil", "work.show"])]
    private ?int $id = null;

    #[ORM\Column(length: 180)]
    #[Assert\Email]
    #[Groups(["user.show", "user.postable"])]
    private string $email;

    /**
     * @var list<string> The user roles
     */
    #[ORM\Column]
    #[Groups(["user.profil"])]
    private array $roles = [];

    /**
     * @var string The hashed password
     */
    #[ORM\Column]
    #[Groups(["user.postable"])]
    #[Assert\Length(min: 8)]
    private ?string $password = null;

    #[ORM\Column(length: 255)]
    #[Assert\Length(min: 2)]
    #[Groups(["user.listing", "user.profil", "work.show"])]
    private ?string $firstname = null;

    #[ORM\Column(length: 255)]
    #[Assert\Length(min: 2)]
    #[Groups(["user.listing","user.profil", "work.show"])]
    private ?string $lastname = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["user.listing","user.profil"])]
    private ?string $avatar = null;

    #[ORM\Column(length: 255, unique: true)]
    #[Groups(["user.listing"])]
    private ?string $phone = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Groups(["user.show"])]
    #[Assert\Length(min: 5)]
    private ?string $description = null;

    #[ORM\Column]
    #[Assert\Type('integer')]
    #[Assert\Range(min: 1, max: 5)]
    #[Groups(["user.show"])]
    private ?int $level = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(["user.listing"])]
    private ?string $category = null;

     #[ORM\Column(nullable: true)]
     #[Groups(["user.profil"])]
    private ?bool $isVerified = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["user.postable"])]
    private ?bool $isDemanded = null;

    #[ORM\OneToOne(targetEntity: Profil::class, mappedBy: "user")]
    #[Groups(["user.show", "user.listing", "user.profil"])]
    private ?Profil $profil = null;

    #[ORM\Column(nullable: true)]
    #[Groups(["user.show"])]
    private ?bool $isClient = null;



    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    /**
     * @see UserInterface
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        // guarantee every user at least has ROLE_USER
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    /**
     * @param list<string> $roles
     */
    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    /**
     * @see PasswordAuthenticatedUserInterface
     */
    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    /**
     * Ensure the session doesn't contain actual password hashes by CRC32C-hashing them, as supported since Symfony 7.3.
     */
    public function __serialize(): array
    {
        $data = (array) $this;
        $data["\0".self::class."\0password"] = hash('crc32c', $this->password);

        return $data;
    }

    public function getFirstname(): ?string
    {
        return $this->firstname;
    }

    public function setFirstname(string $firstname): static
    {
        $this->firstname = $firstname;

        return $this;
    }

    public function getLastname(): ?string
    {
        return $this->lastname;
    }

    public function setLastname(string $lastname): static
    {
        $this->lastname = $lastname;

        return $this;
    }

    public function getAvatar(): ?string
    {
        return $this->avatar;
    }

    public function setAvatar(?string $avatar): static
    {
        $this->avatar = $avatar;

        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): static
    {
        $this->phone = $phone;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getLevel(): ?int
    {
        return $this->level;
    }

    public function setLevel(int $level): static
    {
        $this->level = $level;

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

    public function isVerified(): ?bool
    {
        return $this->isVerified;
    }

    public function setIsVerified(?bool $isVerified): static
    {
        $this->isVerified = $isVerified;

        return $this;
    }

    public function isClient(): ?bool
    {
        return $this->isClient;
    }

    public function setIsClient(?bool $isClient): static
    {
        $this->isClient = $isClient;

        return $this;
    }

    public function isDemanded(): ?bool
    {
        return $this->isDemanded;
    }

    public function setIsDemanded(?bool $isDemanded): static
    {
        $this->isDemanded = $isDemanded;

        return $this;
    }

    public function getProfil(): ?Profil {
        return $this->profil;
    }

}
