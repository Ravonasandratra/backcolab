<?php

namespace App\Entity;

use App\Repository\ProfilRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: ProfilRepository::class)]
class Profil
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(["work.show"])]
    private ?int $id = null;

    #[ORM\OneToOne(cascade: ['persist', 'remove'])]
    #[Groups(["work.show"])]
    private ?User $user = null;

    /**
     * @var Collection<int, VerificationOtp>
     */
    #[ORM\OneToMany(targetEntity: VerificationOtp::class, mappedBy: 'profil')]
    private Collection $verificationOtp;

    /**
     * @var Collection<int, Work>
     */
    #[ORM\OneToMany(targetEntity: Work::class, mappedBy: 'client')]
    private Collection $works;


    public function __construct()
    {
        $this->verificationOtp = new ArrayCollection();
        $this->works = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    /**
     * @return Collection<int, VerificationOtp>
     */
    public function getVerificationOtp(): Collection
    {
        return $this->verificationOtp;
    }

    public function addVerificationOtp(VerificationOtp $verificationOtp): static
    {
        if (!$this->verificationOtp->contains($verificationOtp)) {
            $this->verificationOtp->add($verificationOtp);
            $verificationOtp->setProfil($this);
        }

        return $this;
    }

    public function removeVerificationOtp(VerificationOtp $verificationOtp): static
    {
        if ($this->verificationOtp->removeElement($verificationOtp)) {
            // set the owning side to null (unless already changed)
            if ($verificationOtp->getProfil() === $this) {
                $verificationOtp->setProfil(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Work>
     */
    public function getWorks(): Collection
    {
        return $this->works;
    }

    public function addWork(Work $work): static
    {
        if (!$this->works->contains($work)) {
            $this->works->add($work);
            $work->setClient($this);
        }

        return $this;
    }

    public function removeWork(Work $work): static
    {
        if ($this->works->removeElement($work)) {
            // set the owning side to null (unless already changed)
            if ($work->getClient() === $this) {
                $work->setClient(null);
            }
        }

        return $this;
    }

}
