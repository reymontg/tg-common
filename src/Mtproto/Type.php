<?php declare(strict_types=1);

namespace Reymon\Mtproto;

interface Type extends \Reymon\Type
{
    public function toMtproto();
}
