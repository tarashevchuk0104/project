<?php

namespace App\Service;

use App\Dto\AddressCreateDto;
use App\Dto\AddressResponseDto;
use App\Entity\Address;
use App\Repository\AddressRepositoryInterface;

final class AddressService implements AddressServiceInterface
{
  public function __construct(
    private readonly AddressRepositoryInterface $addressRepository
  ) {
  }

  public function getSortedAddresses(): array
  {
    $addresses = $this->addressRepository->getList();

    usort($addresses, [$this, 'compareAddresses']);

    return array_map(function (Address $addr) {
      $parts = [];
      if ($addr->getBuildingName()) {
        $parts[] = $addr->getBuildingName();
      }
      $parts[] = $addr->getStreet();
      $parts[] = $addr->getTown();
      if ($addr->getCounty()) {
        $parts[] = $addr->getCounty();
      }
      $parts[] = $addr->getPostcode();

      return implode(', ', $parts);
    }, $addresses);
  }

  public function createAddress(AddressCreateDto $dto): AddressResponseDto
  {
    $address = (new Address())
      ->setBuildingName($dto->buildingName)
      ->setStreet($dto->street)
      ->setTown($dto->town)
      ->setCounty($dto->county)
      ->setPostcode($dto->postcode);

    $this->addressRepository->save($address);

    return AddressResponseDto::fromEntity($address);
  }

  private function compareAddresses(Address $firstAddress, Address $secondAddress): int
  {
    $townComparison = $this->compareStrings($firstAddress->getTown(), $secondAddress->getTown());
    if ($townComparison !== 0) {
      return $townComparison;
    }

    [$firstStreetNumber, $firstStreetName] = $this->splitStreet($firstAddress->getStreet());
    [$secondStreetNumber, $secondStreetName] = $this->splitStreet($secondAddress->getStreet());

    $streetComparison = $this->compareStrings($firstStreetName, $secondStreetName);
    if ($streetComparison !== 0) {
      return $streetComparison;
    }

    $numberComparison = $firstStreetNumber <=> $secondStreetNumber;
    if ($numberComparison !== 0) {
      return $numberComparison;
    }

    return $this->compareStrings($firstAddress->getBuildingName(), $secondAddress->getBuildingName());
  }

  private function splitStreet(?string $street): array
  {
    if (empty($street)) {
      return [0.0, ''];
    }

    if (preg_match('/^(\d+(?:\.\d+)?)\s+(.+)$/', $street, $matches)) {
      return [(float) $matches[1], $matches[2]];
    }

    return [0.0, $street];
  }

  private function compareStrings(?string $first, ?string $second): int
  {
    return strcmp(mb_strtolower($first ?? ''), mb_strtolower($second ?? ''));
  }
}
