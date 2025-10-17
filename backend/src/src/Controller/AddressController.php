<?php

namespace App\Controller;

use App\Dto\AddressCreateDto;
use App\Service\AddressServiceInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Throwable;

#[Route('/api/addresses')]
class AddressController extends AbstractController
{
    public function __construct(
        private readonly AddressServiceInterface $addressService
    ) {}

    #[Route('', name: 'get_addresses', methods: ['GET'])]
    public function getAddresses(): JsonResponse
    {
        $addresses = $this->addressService->getSortedAddresses();

        return $this->json($addresses);
    }

    #[Route('', name: 'create_address', methods: ['POST'])]
    public function createAddress(
        Request $request,
        ValidatorInterface $validator
    ): JsonResponse {
        try {
            $data = json_decode($request->getContent(), true, 512, JSON_THROW_ON_ERROR);

            $dto = AddressCreateDto::fromArray($data);
        } catch (Throwable $e) {
            return $this->json(['message' => 'Invalid JSON payload.'], JsonResponse::HTTP_BAD_REQUEST);
        }

        $validationErrors = $validator->validate($dto);

        if (count($validationErrors) > 0) {
            $errorMessages = [];
            foreach ($validationErrors as $error) {
                $errorMessages[$error->getPropertyPath()] = $error->getMessage();
            }
            return $this->json(['errors' => $errorMessages], JsonResponse::HTTP_BAD_REQUEST);
        }

        $addressResponseDto = $this->addressService->createAddress($dto);

        return $this->json($addressResponseDto, JsonResponse::HTTP_CREATED);
    }
}
