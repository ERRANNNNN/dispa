<?php

declare(strict_types=1);

namespace App\Tests\Service\Mapper;

use App\Service\Mapper\DadataOkvedMapper;
use App\Tests\Fixture\AkTechFixture;
use PHPUnit\Framework\TestCase;

final class DadataOkvedMapperTest extends TestCase
{
    private DadataOkvedMapper $mapper;

    protected function setUp(): void
    {
        $this->mapper = new DadataOkvedMapper();
    }

    public function testMapsAkTechOkvedFromDadataResponse(): void
    {
        $okved = $this->mapper->map(AkTechFixture::okvedSuggestion());

        self::assertNotNull($okved);
        self::assertSame(AkTechFixture::MAIN_OKVED_CODE, $okved->getCode());
        self::assertSame(AkTechFixture::MAIN_OKVED_NAME, $okved->getName());
    }

    public function testReturnsNullWhenDataIsEmpty(): void
    {
        self::assertNull($this->mapper->map([]));
        self::assertNull($this->mapper->map(['data' => []]));
    }

    public function testReturnsNullWhenCodeOrNameMissing(): void
    {
        self::assertNull($this->mapper->map(['data' => ['kod' => '62.01']]));
        self::assertNull($this->mapper->map(['data' => ['name' => 'Что-то']]));
    }
}
