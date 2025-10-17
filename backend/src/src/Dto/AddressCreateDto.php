<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

final class AddressCreateDto
{
  public function __construct(
    public ?string $buildingName = null,

    #[Assert\NotBlank(message: "Street is required.")]
    #[Assert\Regex(
        pattern: '/^(?:(?:\d+\.?\d*\s[\w\s]+,?\s)?\d+\s[\w\s]+)$/',
        message: "Street must match the required format."
    )]
    public string $street,

    #[Assert\NotBlank(message: "Town is required.")]
    public string $town,

    #[Assert\Regex(
        pattern: '/^(Co\.|County)\s[\w\s]+$/',
        message: "County must start with 'Co.' or 'County'."
    )]
    public ?string $county = null,

    #[Assert\NotBlank(message: "Postcode is required.")]
    #[Assert\Regex(
        pattern: '/^BT\d{1,2} \d[a-zA-Z]{2}$/',
        message: "Postcode must be valid Northern Ireland format (e.g. BT1 2AB)."
    )]
    public string $postcode
  ) {
  }

  public static function fromArray(array $data): self
  {
    return new self(
      buildingName: $data['buildingName'] ?? null,
      street: $data['street'] ?? null,
      town: $data['town'] ?? null,
      county: $data['county'] ?? null,
      postcode: $data['postcode'] ?? null,
    );
  }
}
