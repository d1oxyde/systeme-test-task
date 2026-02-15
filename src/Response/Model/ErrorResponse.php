<?php

declare(strict_types=1);

namespace App\Response\Model;

use JsonSerializable;
use Webmozart\Assert\Assert;

readonly class ErrorResponse implements JsonSerializable
{
    public function __construct(
        public string $code,
        public string $message,
        /**  @var null|Violation[] */
        public ?array $violations = null,
    ) {
        if (!empty($violations)) {
            Assert::allIsInstanceOf($violations, Violation::class);
        }
    }

    public function jsonSerialize(): array
    {
        $details = [
            'code' => $this->code,
            'message' => $this->message,
        ];

        if (!empty($this->violations)) {
            $details['violations'] = array_map(
                static fn(Violation $violation): array => $violation->toArray(),
                $this->violations,
            );
        }

        return ['error' => $details];
    }
}
