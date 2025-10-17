<?php

namespace App\Dto;

use App\Entity\Address;

final class AddressResponseDto
{
    public function __construct(
        public readonly ?string $buildingName,
        public readonly ?string $street,
        public readonly ?string $town,
        public readonly ?string $county,
        public readonly ?string $postcode
    ) {}

    public static function fromEntity(Address $address): self
    {
        return new self(
            buildingName: $address->getBuildingName(),
            street: $address->getStreet(),
            town: $address->getTown(),
            county: $address->getCounty(),
            postcode: $address->getPostcode(),
        );
    }
}
