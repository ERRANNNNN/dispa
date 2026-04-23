<?php

declare(strict_types=1);

namespace App\Service\Mapper;

use App\Entity\Okved;

class DadataOkvedMapper
{
    /**
     * @param array<string, mixed> $suggestion
     */
    public function map(array $suggestion): ?Okved
    {
        $data = $suggestion['data'] ?? [];

        $code = isset($data['kod']) ? (string) $data['kod'] : null;
        $name = isset($data['name']) ? (string) $data['name'] : null;

        if ($code === null || $code === '' || $name === null || $name === '') {
            return null;
        }

        return new Okved($code, $name);
    }
}
