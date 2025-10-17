<?php

namespace App\Entity;

use App\Repository\AddressRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: AddressRepository::class)]
class Address
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['address:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['address:read'])]
    private ?string $buildingName = null;

    #[ORM\Column(length: 255)]
    #[Groups(['address:read'])]
    #[Assert\NotBlank(message: "Street is required.")]
    #[Assert\Regex(
        pattern: '/^(?:(?:\d+\.?\d*\s[\w\s]+,?\s)?\d+\s[\w\s]+)$/',
        message: "Street must match the required format."
    )]
    private ?string $street = null;

    #[ORM\Column(length: 255)]
    #[Groups(['address:read'])]
    #[Assert\NotBlank(message: "Town is required.")]
    private ?string $town = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['address:read'])]
    #[Assert\Regex(
        pattern: '/^(Co\.|County)\s[\w\s]+$/',
        message: "County must start with 'Co.' or 'County'."
    )]
    private ?string $county = null;

    #[ORM\Column(length: 10)]
    #[Groups(['address:read'])]
    #[Assert\NotBlank(message: "Postcode is required.")]
    #[Assert\Regex(
        pattern: '/^BT\d{1,2} \d[a-zA-Z]{2}$/',
        message: "Postcode must be valid Northern Ireland format (e.g. BT1 2AB)."
    )]
    private ?string $postcode = null;


    public function getId(): ?int { return $this->id; }

    public function getBuildingName(): ?string { return $this->buildingName; }
    public function setBuildingName(?string $buildingName): self { $this->buildingName = $buildingName; return $this; }

    public function getStreet(): ?string { return $this->street; }
    public function setStreet(string $street): self { $this->street = $street; return $this; }

    public function getTown(): ?string { return $this->town; }
    public function setTown(string $town): self { $this->town = $town; return $this; }

    public function getCounty(): ?string { return $this->county; }
    public function setCounty(?string $county): self { $this->county = $county; return $this; }

    public function getPostcode(): ?string { return $this->postcode; }
    public function setPostcode(string $postcode): self { $this->postcode = $postcode; return $this; }
}
