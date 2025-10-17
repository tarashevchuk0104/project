<?php

namespace App\Service;

use App\Dto\AddressCreateDto;
use App\Dto\AddressResponseDto;

interface AddressServiceInterface
{
    /** @return AddressResponseDto[] */
    public function getSortedAddresses(): array;

    public function createAddress(AddressCreateDto $dto): AddressResponseDto;
}
