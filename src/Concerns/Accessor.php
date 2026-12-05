<?php declare(strict_types=1);

namespace Reymon\Concerns;

trait Accessor
{
    protected function resolve(string $property, mixed $value): mixed
    {
        if ($value === null) {
            return $this->{$property};
        }

        $this->{$property} = $value;

        return $this;
    }
}
