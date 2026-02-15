<?php

declare(strict_types=1);

namespace App\Response\Factory;

use App\Response\Model\ErrorResponse;
use App\Response\Model\SuccessResponse;
use App\Response\Model\Violation;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Validator\ConstraintViolationInterface;
use Symfony\Component\Validator\ConstraintViolationListInterface;

use function array_map;
use function iterator_to_array;

readonly class ResponseFactory
{
    public function createSuccessResponse(array $data, int $statusCode): JsonResponse
    {
        $response = $this->createJsonResponse(new SuccessResponse($data));
        $response->setStatusCode($statusCode);

        return $response;
    }

    public function createErrorResponse(
        string $code,
        string $message,
        int $statusCode,
    ): JsonResponse {
        $response = $this->createJsonResponse(new ErrorResponse($code, $message));
        $response->setStatusCode($statusCode);

        return $response;
    }

    public function createValidationErrorResponse(ConstraintViolationListInterface $violations): JsonResponse
    {
        $violations = array_map(
            static fn(ConstraintViolationInterface $violation): Violation => new Violation(
                field: $violation->getPropertyPath(),
                message: $violation->getMessage(),
            ),
            iterator_to_array($violations),
        );

        $response = $this->createJsonResponse(
            new ErrorResponse(
                code: 'INVALID_INPUT_DATA',
                message: 'Data validation failed',
                violations: $violations,
            ),
        );

        $response->setStatusCode(Response::HTTP_UNPROCESSABLE_ENTITY);

        return $response;
    }

    private function createJsonResponse(array|object $data): JsonResponse
    {
        return new JsonResponse($data);
    }
}
