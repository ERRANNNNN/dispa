<?php

declare(strict_types=1);

namespace App\Tests\Service\Provider;

use App\Entity\Okved;
use App\Entity\Organization;
use App\Enum\OrganizationStatus;
use App\Repository\OrganizationRepository;
use App\Service\Mapper\DadataOrganizationMapper;
use App\Service\Provider\OrganizationProvider;
use App\Tests\Fixture\AkTechFixture;
use Dadata\DadataClient;
use Doctrine\ORM\EntityManagerInterface;
use GuzzleHttp\Exception\GuzzleException;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;

final class OrganizationProviderTest extends TestCase
{
    /**
     * @throws Exception
     * @throws GuzzleException
     */
    public function testReturnsOrganizationFromDatabaseWhenPresent(): void
    {
        $existing = (new Organization())->setInn(AkTechFixture::INN);

        $repository = $this->createMock(OrganizationRepository::class);
        $repository->expects(self::once())
            ->method('findByInn')
            ->with(AkTechFixture::INN)
            ->willReturn($existing);

        $dadataClient = $this->createMock(DadataClient::class);
        $dadataClient->expects(self::never())->method('findById');

        $mapper = $this->createMock(DadataOrganizationMapper::class);
        $mapper->expects(self::never())->method('map');

        $em = $this->createMock(EntityManagerInterface::class);
        $em->expects(self::never())->method('persist');
        $em->expects(self::never())->method('flush');

        $provider = new OrganizationProvider($repository, $dadataClient, $mapper, $em);

        self::assertSame($existing, $provider->findOrFetchByInn(AkTechFixture::INN));
    }

    public function testFetchesFromDadataAndPersistsWhenNotInDatabase(): void
    {
        $repository = $this->createStub(OrganizationRepository::class);
        $repository->method('findByInn')->willReturn(null);

        $dadataClient = $this->createMock(DadataClient::class);
        $dadataClient->expects(self::once())
            ->method('findById')
            ->with('party', AkTechFixture::INN)
            ->willReturn([AkTechFixture::suggestion()]);

        $okved = new Okved(AkTechFixture::MAIN_OKVED_CODE, AkTechFixture::MAIN_OKVED_NAME);
        $mapped = (new Organization())
            ->setInn(AkTechFixture::INN)
            ->setName('ООО "АК ТЕХ"')
            ->setType('ООО')
            ->setStatus(OrganizationStatus::Active)
            ->setRegistrationDate(new \DateTimeImmutable('2022-05-16'))
            ->setActualityDate(new \DateTimeImmutable('2025-07-03'))
            ->setMainOkved($okved);

        $mapper = $this->createMock(DadataOrganizationMapper::class);
        $mapper->expects(self::once())
            ->method('map')
            ->with(AkTechFixture::suggestion())
            ->willReturn($mapped);

        $persisted = [];
        $em = $this->createMock(EntityManagerInterface::class);
        $em->expects(self::exactly(2))
            ->method('persist')
            ->willReturnCallback(function (object $entity) use (&$persisted): void {
                $persisted[] = $entity;
            });
        $em->expects(self::once())->method('flush');

        $provider = new OrganizationProvider($repository, $dadataClient, $mapper, $em);

        $result = $provider->findOrFetchByInn(AkTechFixture::INN);

        self::assertSame($mapped, $result);
        self::assertSame([$okved, $mapped], $persisted, 'Okved должен быть persist-нут до Organization');
    }

    public function testReturnsNullWhenDadataHasNothing(): void
    {
        $repository = $this->createStub(OrganizationRepository::class);
        $repository->method('findByInn')->willReturn(null);

        $dadataClient = $this->createStub(DadataClient::class);
        $dadataClient->method('findById')->willReturn([]);

        $mapper = $this->createMock(DadataOrganizationMapper::class);
        $mapper->expects(self::never())->method('map');

        $em = $this->createMock(EntityManagerInterface::class);
        $em->expects(self::never())->method('persist');
        $em->expects(self::never())->method('flush');

        $provider = new OrganizationProvider($repository, $dadataClient, $mapper, $em);

        self::assertNull($provider->findOrFetchByInn('0000000000'));
    }

    public function testDoesNotPersistNullMainOkved(): void
    {
        $repository = $this->createStub(OrganizationRepository::class);
        $repository->method('findByInn')->willReturn(null);

        $dadataClient = $this->createStub(DadataClient::class);
        $dadataClient->method('findById')->willReturn([AkTechFixture::suggestion()]);

        $mapped = (new Organization())
            ->setInn(AkTechFixture::INN)
            ->setName('ООО "АК ТЕХ"')
            ->setType('ООО')
            ->setStatus(OrganizationStatus::Active)
            ->setRegistrationDate(new \DateTimeImmutable('2022-05-16'))
            ->setActualityDate(new \DateTimeImmutable('2025-07-03'))
            ->setMainOkved(null);

        $mapper = $this->createStub(DadataOrganizationMapper::class);
        $mapper->method('map')->willReturn($mapped);

        $em = $this->createMock(EntityManagerInterface::class);
        $em->expects(self::once())
            ->method('persist')
            ->with($mapped);
        $em->expects(self::once())->method('flush');

        $provider = new OrganizationProvider($repository, $dadataClient, $mapper, $em);

        self::assertSame($mapped, $provider->findOrFetchByInn(AkTechFixture::INN));
    }
}
