<?php

namespace App\Entity;

use App\Repository\OrdersRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: OrdersRepository::class)]
class Orders
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'orders')]
    private ?Users $UserId = null;

    /**
     * @var Collection<int, Cars>
     */
    #[ORM\OneToMany(targetEntity: Cars::class, mappedBy: 'orders')]
    private Collection $Cars;

    public function __construct()
    {
        $this->Cars = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUserId(): ?Users
    {
        return $this->UserId;
    }

    public function setUserId(?Users $UserId): static
    {
        $this->UserId = $UserId;

        return $this;
    }

    /**
     * @return Collection<int, Cars>
     */
    public function getCars(): Collection
    {
        return $this->Cars;
    }

    public function addCar(Cars $car): static
    {
        if (!$this->Cars->contains($car)) {
            $this->Cars->add($car);
            $car->setOrders($this);
        }

        return $this;
    }

    public function removeCar(Cars $car): static
    {
        if ($this->Cars->removeElement($car)) {
            // set the owning side to null (unless already changed)
            if ($car->getOrders() === $this) {
                $car->setOrders(null);
            }
        }

        return $this;
    }
}
