<?php

declare(strict_types=1);

namespace App\Tests\Service\Provider;

use App\Entity\Okved;
use App\Repository\OkvedRepository;
use App\Service\Mapper\DadataOkvedMapper;
use App\Service\Provider\OkvedProvider;
use App\Tests\Fixture\AkTechFixture;
use Dadata\DadataClient;
use GuzzleHttp\Exception\GuzzleException;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;

final class OkvedProviderTest extends TestCase
{
    /**
     * @throws GuzzleException
     * @throws Exception
     */
    public function testReturnsOkvedFromDatabaseWhenPresent(): void
    {
        $existing = new Okved(AkTechFixture::MAIN_OKVED_CODE, AkTechFixture::MAIN_OKVED_NAME);

        $repository = $this->createMock(OkvedRepository::class);
        $repository->expects(self::once())
            ->method('findByCode')
            ->with(AkTechFixture::MAIN_OKVED_CODE)
            ->willReturn($existing);

        $mapper = $this->createMock(DadataOkvedMapper::class);
        $mapper->expects(self::never())->method('map');

        $client = $this->createMock(DadataClient::class);
        $client->expects(self::never())->method('findById');

        $provider = new OkvedProvider($repository, $mapper, $client);

        self::assertSame($existing, $provider->findOrFetchByCode(AkTechFixture::MAIN_OKVED_CODE));
    }

    /**
     * @throws GuzzleException
     * @throws Exception
     */
    public function testFetchesFromDadataWhenMissingInDatabase(): void
    {
        $repository = $this->createStub(OkvedRepository::class);
        $repository->method('findByCode')->willReturn(null);

        $client = $this->createMock(DadataClient::class);
        $client->expects(self::once())
            ->method('findById')
            ->with('okved2', AkTechFixture::MAIN_OKVED_CODE)
            ->willReturn([AkTechFixture::okvedSuggestion()]);

        $expected = new Okved(AkTechFixture::MAIN_OKVED_CODE, AkTechFixture::MAIN_OKVED_NAME);
        $mapper = $this->createMock(DadataOkvedMapper::class);
        $mapper->expects(self::once())
            ->method('map')
            ->with(AkTechFixture::okvedSuggestion())
            ->willReturn($expected);

        $provider = new OkvedProvider($repository, $mapper, $client);

        self::assertSame($expected, $provider->findOrFetchByCode(AkTechFixture::MAIN_OKVED_CODE));
    }

    /**
     * @throws GuzzleException
     * @throws Exception
     */
    public function testReturnsNullWhenDadataHasNothing(): void
    {
        $repository = $this->createStub(OkvedRepository::class);
        $repository->method('findByCode')->willReturn(null);

        $client = $this->createStub(DadataClient::class);
        $client->method('findById')->willReturn([]);

        $mapper = $this->createMock(DadataOkvedMapper::class);
        $mapper->expects(self::never())->method('map');

        $provider = new OkvedProvider($repository, $mapper, $client);

        self::assertNull($provider->findOrFetchByCode('99.99'));
    }
}
