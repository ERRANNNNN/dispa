<?php

namespace App\Resource;

use App\Entity\Organization;
use DateTimeInterface;

class OrganizationResource
{
    public static function toArray(Organization $org): array
    {
        return [
            'inn' => $org->getInn(),
            'ogrn' => $org->getOgrn(),
            'name' => $org->getName(),
            'fullName' => $org->getFullName(),
            'type' => $org->getType(),
            'typeFull' => $org->getTypeFull(),
            'status' => $org->getStatus()->value,
            'isActive' => $org->isActive(),
            'registrationDate' => $org->getRegistrationDate()->format(DateTimeInterface::ATOM),
            'actualityDate' => $org->getActualityDate()->format(DateTimeInterface::ATOM),
            'mainOkved' => $org->getMainOkved() !== null
                ? OkvedResource::toArray($org->getMainOkved())
                : null,
            'createdAt' => $org->getCreatedAt()->format(DateTimeInterface::ATOM),
            'updatedAt' => $org->getUpdatedAt()->format(DateTimeInterface::ATOM),
        ];
    }
}
