<?php

declare(strict_types=1);

namespace App\Service\Mapper;

use App\Entity\Organization;
use App\Enum\OrganizationStatus;
use App\Service\Provider\OkvedProvider;
use App\Trait\DateTimeHelper;
use Exception;
use GuzzleHttp\Exception\GuzzleException;

/**
 * Превращает ответ DaData (одну suggestion) в сущность Organization.
 */
readonly class DadataOrganizationMapper
{
    use DateTimeHelper;

    public function __construct(private OkvedProvider $okvedProvider)
    {
    }

    /**
     * @param array<string, mixed> $suggestion
     * @throws Exception
     * @throws GuzzleException
     */
    public function map(array $suggestion): Organization
    {
        $data = $suggestion['data'] ?? [];

        $org = new Organization();

        $org->setInn((string) ($data['inn'] ?? ''));
        $org->setOgrn(isset($data['ogrn']) ? (string) $data['ogrn'] : null);
        $org->setName((string) ($data['name']['short_with_opf'] ?? $suggestion['value'] ?? ''));
        $org->setFullName($data['name']['full_with_opf'] ?? null);
        $org->setType((string) ($data['opf']['short'] ?? ''));
        $org->setTypeFull($data['opf']['full'] ?? null);

        $status = $data['state']['status'] ?? OrganizationStatus::Active->value;
        $org->setStatus(OrganizationStatus::from($status));

        $registrationDateMilliseconds = $data['state']['registration_date'] ?? null;
        $actualityDateMilliseconds = $data['state']['actuality_date'] ?? null;
        $org->setRegistrationDate($this->getDateTimeFromMilliseconds($registrationDateMilliseconds));
        $org->setActualityDate($this->getDateTimeFromMilliseconds($actualityDateMilliseconds));

        $org->setMainOkved($this->okvedProvider->findOrFetchByCode($data['okved']));

        return $org;
    }
}
