<?php

declare(strict_types=1);

namespace App\Tests\Service\Mapper;

use App\Entity\Okved;
use App\Enum\OrganizationStatus;
use App\Service\Mapper\DadataOrganizationMapper;
use App\Service\Provider\OkvedProvider;
use App\Tests\Fixture\AkTechFixture;
use GuzzleHttp\Exception\GuzzleException;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;

final class DadataOrganizationMapperTest extends TestCase
{
    /**
     * @throws GuzzleException
     * @throws Exception
     */
    public function testMapsAkTechSuggestionToOrganization(): void
    {
        $expectedOkved = new Okved(
            AkTechFixture::MAIN_OKVED_CODE,
            AkTechFixture::MAIN_OKVED_NAME,
        );

        $okvedProvider = $this->createMock(OkvedProvider::class);
        $okvedProvider->expects(self::once())
            ->method('findOrFetchByCode')
            ->with(AkTechFixture::MAIN_OKVED_CODE)
            ->willReturn($expectedOkved);

        $mapper = new DadataOrganizationMapper($okvedProvider);

        $org = $mapper->map(AkTechFixture::suggestion());

        // Идентификаторы
        self::assertSame(AkTechFixture::INN, $org->getInn());
        self::assertSame(AkTechFixture::OGRN, $org->getOgrn());

        // Наименования
        self::assertSame('ООО "АК ТЕХ"', $org->getName());
        self::assertSame(
            'ОБЩЕСТВО С ОГРАНИЧЕННОЙ ОТВЕТСТВЕННОСТЬЮ "АК ТЕХ"',
            $org->getFullName(),
        );

        // ОПФ
        self::assertSame('ООО', $org->getType());
        self::assertSame('Общество с ограниченной ответственностью', $org->getTypeFull());

        // Статус
        self::assertSame(OrganizationStatus::Active, $org->getStatus());
        self::assertTrue($org->isActive());

        // Даты: actuality_date = 1751500800000 → 2025-07-03 00:00 UTC
        self::assertSame(
            '2025-07-03',
            $org->getActualityDate()->format('Y-m-d'),
        );
        // registration_date = 1652659200000 → 2022-05-16 00:00 UTC
        self::assertSame(
            '2022-05-16',
            $org->getRegistrationDate()->format('Y-m-d'),
        );

        // ОКВЭД пришёл от замоканного провайдера
        self::assertSame($expectedOkved, $org->getMainOkved());

        // Системные timestamps проставились в конструкторе
        self::assertNotNull($org->getCreatedAt());
        self::assertNotNull($org->getUpdatedAt());
    }

    /**
     * @throws GuzzleException
     * @throws Exception
     */
    public function testPassesOkvedCodeToProvider(): void
    {
        $okvedProvider = $this->createMock(OkvedProvider::class);
        $okvedProvider->expects(self::once())
            ->method('findOrFetchByCode')
            ->with('62.01')
            ->willReturn(null);

        $mapper = new DadataOrganizationMapper($okvedProvider);

        $org = $mapper->map(AkTechFixture::suggestion());

        self::assertNull($org->getMainOkved());
    }

    public function testMapsLiquidatedStatus(): void
    {
        $suggestion = AkTechFixture::suggestion();
        $suggestion['data']['state']['status'] = 'LIQUIDATED';

        $okvedProvider = $this->createStub(OkvedProvider::class);
        $okvedProvider->method('findOrFetchByCode')->willReturn(null);

        $mapper = new DadataOrganizationMapper($okvedProvider);
        $org = $mapper->map($suggestion);

        self::assertSame(OrganizationStatus::Liquidated, $org->getStatus());
        self::assertFalse($org->isActive());
    }
}
