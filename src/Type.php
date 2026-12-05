<?php declare(strict_types=1);

namespace Reymon;

interface Type extends \JsonSerializable
{
    public function toApi(): array|int|string;
}
