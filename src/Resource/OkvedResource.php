<?php

namespace App\Resource;

use App\Entity\Okved;

class OkvedResource
{
    public static function toArray(Okved $okved): array
    {
        return [
            'code' => $okved->getCode(),
            'name' => $okved->getName(),
        ];
    }
}
