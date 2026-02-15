<?php

declare(strict_types=1);

namespace App\Response\ErrorHandler\Debug;

use Throwable;

readonly class DebugInfoBuilder
{
    public function __construct(private TraceFormatter $traceFormatter)
    {
    }

    public function build(Throwable $exception): array
    {
        return [
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
            'exception' => $exception::class,
            'message' => $exception->getMessage(),
            'trace' => $this->traceFormatter->format($exception->getTrace()),
        ];
    }
}
