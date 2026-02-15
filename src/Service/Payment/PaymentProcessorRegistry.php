<?php

declare(strict_types=1);

namespace App\Service\Payment;

use LogicException;
use Symfony\Component\DependencyInjection\Attribute\AutowireIterator;

readonly class PaymentProcessorRegistry implements PaymentTypeSupportsInterface
{
    /**
     * @var array<string, PaymentProcessorInterface>
     */
    private array $map;

    /**
     * @param iterable<PaymentProcessorInterface> $processors
     */
    public function __construct(
        #[AutowireIterator('app.payment_processor')] iterable $processors,
    ) {
        $this->map = $this->createMap($processors);
    }

    public function get(string $type): PaymentProcessorInterface
    {
        return $this->map[$type]
            ?? throw new LogicException("Unsupported payment type: $type");
    }

    public function supports(string $type): bool
    {
        return isset($this->map[$type]);
    }

    /**
     * @param iterable<PaymentProcessorInterface> $processors
     */
    private function createMap(iterable $processors): array
    {
        $map = [];

        foreach ($processors as $processor) {
            $map[$processor->getType()] = $processor;
        }

        return $map;
    }
}
