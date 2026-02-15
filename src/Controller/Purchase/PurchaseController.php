<?php

declare(strict_types=1);

namespace App\Controller\Purchase;

use App\Response\Factory\ResponseFactory;
use App\Service\Payment\Exception\PaymentFailedException;
use App\UseCase\Purchase\Exception\CouponNotFoundException;
use App\UseCase\Purchase\Exception\ProductNotFoundException;
use App\UseCase\Purchase\PurchaseUseCase;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/purchase', methods: ['POST'])]
readonly class PurchaseController
{
    public function __construct(
        private ResponseFactory $responseFactory,
        private PurchaseUseCase $purchaseUseCase,
    ) {
    }

    public function __invoke(#[MapRequestPayload] PurchaseRequest $request): Response
    {
        try {
            $this->purchaseUseCase->handle(
                productId: $request->productId,
                taxNumber: $request->taxNumber,
                paymentType: $request->paymentProcessor,
                couponCode: $request->couponCode,
            );
        } catch (PaymentFailedException $e) {
            return $this->responseFactory->createErrorResponse(
                code: 'PAYMENT_FAILED',
                message: $e->getMessage(),
                statusCode: Response::HTTP_CONFLICT,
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
            [],
            Response::HTTP_OK,
        );
    }
}
