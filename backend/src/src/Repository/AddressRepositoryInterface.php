<?php

namespace App\Repository;

use App\Entity\Address;

interface AddressRepositoryInterface
{
  public function save(Address $address): void;

  public function getList(): array;
}