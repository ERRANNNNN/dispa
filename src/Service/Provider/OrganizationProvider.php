<?php

declare(strict_types=1);

namespace App\Service\Provider;

use App\Entity\Organization;
use App\Repository\OrganizationRepository;
use App\Service\Mapper\DadataOrganizationMapper;
use Dadata\DadataClient;
use Doctrine\ORM\EntityManagerInterface;
use GuzzleHttp\Exception\GuzzleException;

/**
 * Достаёт организацию по ИНН: сначала из БД, потом — из DaData с сохранением.
 */
readonly class OrganizationProvider
{
    public function __construct(
        private OrganizationRepository   $organizationRepository,
        private DadataClient             $dadataClient,
        private DadataOrganizationMapper $mapper,
        private EntityManagerInterface   $em,
    ) {
    }

    /**
     * @throws GuzzleException
     */
    public function findOrFetchByInn(string $inn): ?Organization
    {
        $existing = $this->organizationRepository->findByInn($inn);
        if ($existing !== null) {
            return $existing;
        }

        /** @var array<int, array<string, mixed>>|null $data */
        $data = $this->dadataClient->findById('party', $inn);
        if (empty($data)) {
            return null;
        }

        $org = $this->mapper->map($data[0]);

        if ($org->getMainOkved() !== null) {
            $this->em->persist($org->getMainOkved());
        }
        $this->em->persist($org);
        $this->em->flush();

        return $org;
    }
}
