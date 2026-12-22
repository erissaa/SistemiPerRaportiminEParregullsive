<?php

namespace Domain\Entities;

use InvalidArgumentException;

class ReportLocation
{
    private string $value;

    public function __construct(string $value)
    {
        $value = trim($value);

        if ($value === '') {
            throw new InvalidArgumentException(
                "Lokacioni nuk mund te jete i zbrazet."
            );
        }

        $this->value = $value;
    }

    public function getValue(): string
    {
        return $this->value;
    }
}