<?php

declare(strict_types=1);

namespace App\Controller\CalculatePrice;

use App\Response\Factory\ResponseFactory;
use App\UseCase\CalculatePrice\CalculatePriceUseCase;
use App\UseCase\CalculatePrice\Exception\CouponNotFoundException;
use App\UseCase\CalculatePrice\Exception\ProductNotFoundException;
use Money\Formatter\DecimalMoneyFormatter;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/calculate-price', methods: ['POST'])]
readonly class CalculatePriceController
{
    public function __construct(
        private ResponseFactory $responseFactory,
        private CalculatePriceUseCase $calculatePriceUseCase,
        private DecimalMoneyFormatter $decimalMoneyFormatter,
    ) {
    }

    public function __invoke(#[MapRequestPayload] CalculatePriceRequest $request): Response
    {
        try {
            $price = $this->calculatePriceUseCase->handle(
                $request->productId,
                $request->taxNumber,
                $request->couponCode,
            );
        } catch (CouponNotFoundException $e) {
            return $this->responseFactory->createErrorResponse(
                code: 'COUPON_NOT_FOUND',
                message: $e->getMessage(),
                statusCode: Response::HTTP_NOT_FOUND,
            );
        } catch (ProductNotFoundException $e) {
            return $this->responseFactory->createErrorResponse(
                code: 'PRODUCT_NOT_FOUND',
                message: $e->getMessage(),
                statusCode: Response::HTTP_NOT_FOUND,
            );
        }

        return $this->responseFactory->createSuccessResponse(
            [
                'amount' => (float) $this->decimalMoneyFormatter->format($price),
                'currency' => $price->getCurrency()->getCode(),
            ],
            Response::HTTP_OK,
        );
    }
}
