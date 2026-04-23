<?php

declare(strict_types=1);

namespace App\Service\Provider;

use App\Entity\Okved;
use App\Repository\OkvedRepository;
use App\Service\Mapper\DadataOkvedMapper;
use Dadata\DadataClient;
use GuzzleHttp\Exception\GuzzleException;

/**
 * Достаёт ОКВЭД по коду: сначала из БД, потом — из DaData с сохранением.
 */
readonly class OkvedProvider
{
    public function __construct(
        private OkvedRepository $okvedRepository,
        private DadataOkvedMapper $dadataOkvedMapper,
        private DadataClient $dadataClient,
    ) {
    }

    /**
     * @throws GuzzleException
     */
    public function findOrFetchByCode(string $code): ?Okved
    {
        $existing = $this->okvedRepository->findByCode($code);
        if ($existing !== null) {
            return $existing;
        }

        /** @var array<int, array<string, mixed>>|null $data */
        $data = $this->dadataClient->findById('okved2', $code);
        if (empty($data)) {
            return null;
        }

        return $this->dadataOkvedMapper->map($data[0]);
    }
}
