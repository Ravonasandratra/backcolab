<?php

namespace App\Entity;

use App\Repository\ProfilRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: ProfilRepository::class)]
class Profil
{


    public function __construct()
    {
        // $this->verificationOtp = new ArrayCollection();
        $this->works = new ArrayCollection();
        $this->products = new ArrayCollection();
        $this->experiences = new ArrayCollection();
        $this->formations = new ArrayCollection();
        $this->information = new ArrayCollection();
        $this->skill = new ArrayCollection();
    }


    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::BIGINT)]
    #[Groups(["work.show","user.listing", "user.profil"])]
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

    /**
     * @var Collection<int, Products>
     */
    #[ORM\OneToMany(targetEntity: Products::class, mappedBy: 'profil')]
    private Collection $products;

    /**
     * @var Collection<int, Experiences>
     */
    #[ORM\OneToMany(targetEntity: Experiences::class, mappedBy: 'profil', cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[Groups(["user.show"])]
    private Collection $experiences;

    /**
     * @var Collection<int, Formations>
     */
    #[ORM\OneToMany(targetEntity: Formations::class, mappedBy: 'profil', cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[Groups(["user.show"])]
    private Collection $formations;

    /**
     * @var Collection<int, Information>
     */
    #[ORM\OneToMany(targetEntity: Information::class, mappedBy: 'profil', cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[Groups(["user.show"])]
    private Collection $information;

    /**
     * @var Collection<int, Skill>
     */
    #[ORM\OneToMany(targetEntity: Skill::class, mappedBy: 'profil', cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[Groups(["user.show"])]
    private Collection $skill;

    /**
     * @var Collection<int, SubCategory>
     */
    #[ORM\ManyToMany(targetEntity: SubCategory::class, mappedBy: 'profils')]
    #[Groups(["user.listing"])]
    private Collection $subCategories;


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

    /**
     * @return Collection<int, Products>
     */
    public function getProducts(): Collection
    {
        return $this->products;
    }

    public function addProduct(Products $product): static
    {
        if (!$this->products->contains($product)) {
            $this->products->add($product);
            $product->setProfil($this);
        }

        return $this;
    }

    public function removeProduct(Products $product): static
    {
        if ($this->products->removeElement($product)) {
            // set the owning side to null (unless already changed)
            if ($product->getProfil() === $this) {
                $product->setProfil(null);
            }
        }

        return $this;
    }


    /**
     * @return Collection<int, Experiences>
     */
    public function getExperiences(): Collection
    {
        return $this->experiences;
    }

    public function addExperience(Experiences $experience): static
    {
        if (!$this->experiences->contains($experience)) {
            $this->experiences->add($experience);
            $experience->setProfil($this);
        }

        return $this;
    }

    public function removeExperience(Experiences $experience): static
    {
        $this->experiences->removeElement($experience);

        return $this;
    }

    /**
     * @return Collection<int, Formations>
     */
    public function getFormations(): Collection
    {
        return $this->formations;
    }

    public function addFormation(Formations $formation): static
    {
        if (!$this->formations->contains($formation)) {
            $this->formations->add($formation);
            $formation->setProfil($this);
        }

        return $this;
    }

    public function removeFormation(Formations $formation): static
    {
        $this->formations->removeElement($formation);

        return $this;
    }

    /**
     * @return Collection<int, Skill>
     */
    public function getSkill(): Collection
    {
        return $this->skill;
    }

    public function addSkill(Skill $skill): static
    {
        if (!$this->skill->contains($skill)) {
            $this->skill->add($skill);
            $skill->setProfil($this);
        }

        return $this;
    }

    public function removeSkill(Skill $skill): static
    {
        $this->skill->removeElement($skill);

        return $this;
    }


    /**
     * @return Collection<int, Information>
     */
    public function getInformation(): Collection
    {
        return $this->information;
    }

    public function addInformation(Information $information): static
    {
        if (!$this->information->contains($information)) {
            $this->information->add($information);
            $information->setProfil($this);
        }

        return $this;
    }

    public function removeInformation(Information $information): static
    {
        $this->information->removeElement($information);

        return $this;
    }

    /**
     * @return Collection<int, SubCategory>
     */
    public function getSubCategories(): Collection
    {
        return $this->subCategories;
    }

    public function addSubCategory(SubCategory $subCategory): static
    {
        if (!$this->subCategories->contains($subCategory)) {
            $this->subCategories->add($subCategory);
            $subCategory->addProfil($this);
        }

        return $this;
    }

    public function removeSubCategory(SubCategory $subCategory): static
    {
        if ($this->subCategories->removeElement($subCategory)) {
            $subCategory->removeProfil($this);
        }

        return $this;
    }

}
