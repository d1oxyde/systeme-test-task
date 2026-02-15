<?php

declare(strict_types=1);

namespace App\Response\Model;

use JsonSerializable;

readonly class SuccessResponse implements JsonSerializable
{
    public function __construct(public array $data)
    {
    }

    public function jsonSerialize(): array
    {
        return ['data' => $this->data];
    }
}
