<?php

declare(strict_types=1);

namespace App\EventListener;

use App\Response\ErrorHandler\Debug\DebugInfoBuilder;
use App\Response\Factory\ResponseFactory;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\Validator\Exception\ValidationFailedException;
use Throwable;
use Webmozart\Assert\InvalidArgumentException as WebmozartInvalidArgumentException;

use function json_decode;
use function str_replace;
use function strtoupper;
use function trim;

readonly class ExceptionEventListener
{
    public function __construct(
        private ResponseFactory $responseFactory,
        private DebugInfoBuilder $debugInfoBuilder,
        private string $environment,
        private bool $isDebug,
    ) {
    }

    #[AsEventListener(event: ExceptionEvent::class, priority: 250)]
    public function on(ExceptionEvent $event): void
    {
        $e = $event->getThrowable();

        $response = match (true) {
            $e instanceof HttpExceptionInterface => $this->handleHttpException($e),
            $e instanceof WebmozartInvalidArgumentException => $this->handleWebmozartException($e),
            default => $this->handleOtherException($e),
        };

        $event->setResponse($response);
    }

    private function handleHttpException(HttpExceptionInterface $e): JsonResponse
    {
        $previous = $e->getPrevious();

        if ($previous instanceof ValidationFailedException) {
            return $this->responseFactory->createValidationErrorResponse($previous->getViolations());
        }

        $statusCode = $e->getStatusCode();

        return $this->responseFactory->createErrorResponse(
            code: $this->symbolStatusFor($statusCode),
            message: $e->getMessage(),
            statusCode: $statusCode,
        );
    }

    private function handleWebmozartException(WebmozartInvalidArgumentException $e): JsonResponse
    {
        $statusCode = Response::HTTP_BAD_REQUEST;

        $response = $this->responseFactory->createErrorResponse(
            code: $this->symbolStatusFor($statusCode),
            message: $e->getMessage(),
            statusCode: $statusCode,
        );

        $this->injectDebugInformation($response, $e);

        return $response;
    }

    private function handleOtherException(Throwable $e): JsonResponse
    {
        $response = $this->responseFactory->createErrorResponse(
            code: 'UNKNOWN_ERROR',
            message: 'Unknown error',
            statusCode: Response::HTTP_INTERNAL_SERVER_ERROR,
        );

        $this->injectDebugInformation($response, $e);

        return $response;
    }

    private function symbolStatusFor(int $statusCode): string
    {
        $text = trim(Response::$statusTexts[$statusCode] ?? 'error');
        $text = str_replace([' ', "'"], ['_', ''], $text);

        return strtoupper($text);
    }

    private function injectDebugInformation(JsonResponse $response, Throwable $e): void
    {
        if (!$this->isDebug || 'prod' === $this->environment) {
            return;
        }

        $content = json_decode($response->getContent(), true);
        $content['debug'] = $this->debugInfoBuilder->build($e);

        $response->setData($content);
    }
}
