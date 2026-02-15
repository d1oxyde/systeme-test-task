<?php

declare(strict_types=1);

namespace App\Response\ErrorHandler\Debug;

use function array_keys;
use function array_map;
use function get_class;
use function implode;
use function is_array;
use function is_bool;
use function is_null;
use function is_object;
use function sprintf;

readonly class TraceFormatter
{
    /**
     * @param array<int, array<string, mixed>> $trace
     *
     * @return array<int, string>
     */
    public function format(array $trace): array
    {
        return array_map(
            fn(array $frame, int $index): string => sprintf(
                "#%d %s(%s): %s%s%s(%s)",
                $index,
                $frame['file'] ?? '[internal function]',
                $frame['line'] ?? 'n/a',
                $frame['class'] ?? '',
                $frame['type'] ?? '',
                $frame['function'] ?? 'n/a',
                $this->formatArgs($frame['args'] ?? []),
            ),
            $trace,
            array_keys($trace),
        );
    }

    /**
     * @param array<int, mixed> $args
     */
    private function formatArgs(array $args): string
    {
        return implode(
            ', ',
            array_map(
                fn(mixed $arg): string => match (true) {
                    is_object($arg) => get_class($arg),
                    is_array($arg) => 'Array',
                    is_null($arg) => 'null',
                    is_bool($arg) => $arg ? 'true' : 'false',
                    is_string($arg) => '"' . $arg . '"',
                    default => (string) $arg,
                },
                $args,
            ),
        );
    }
}
