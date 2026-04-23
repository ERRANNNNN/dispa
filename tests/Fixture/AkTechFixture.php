<?php

declare(strict_types=1);

namespace App\Tests\Fixture;

/**
 * Реальный ответ DaData для ООО "АК ТЕХ" (ИНН 9701205838).
 */
final class AkTechFixture
{
    public const INN = '9701205838';
    public const OGRN = '1227700278134';
    public const MAIN_OKVED_CODE = '62.01';
    public const MAIN_OKVED_NAME = 'Разработка компьютерного программного обеспечения';

    /**
     * @return array<string, mixed> Одна suggestion из массива, который возвращает DaData.
     */
    public static function suggestion(): array
    {
        return [
            'value' => 'ООО "АК ТЕХ"',
            'unrestricted_value' => 'ООО "АК ТЕХ"',
            'data' => [
                'inn' => self::INN,
                'ogrn' => self::OGRN,
                'kpp' => '771001001',
                'name' => [
                    'full_with_opf' => 'ОБЩЕСТВО С ОГРАНИЧЕННОЙ ОТВЕТСТВЕННОСТЬЮ "АК ТЕХ"',
                    'short_with_opf' => 'ООО "АК ТЕХ"',
                    'full' => 'АК ТЕХ',
                    'short' => 'АК ТЕХ',
                    'latin' => 'AK TECH LIMITED LIABILITY COMPANY',
                ],
                'opf' => [
                    'type' => '2014',
                    'code' => '12300',
                    'full' => 'Общество с ограниченной ответственностью',
                    'short' => 'ООО',
                ],
                'state' => [
                    'status' => 'ACTIVE',
                    'actuality_date' => 1751500800000,   // 2025-07-03
                    'registration_date' => 1652659200000, // 2022-05-16
                    'liquidation_date' => null,
                ],
                'okved' => self::MAIN_OKVED_CODE,
                'okved_type' => '2014',
            ],
        ];
    }

    /**
     * Ответ от findById('okved2', '62.01') — как отдаёт DaData на самом деле.
     *
     * @return array<string, mixed>
     */
    public static function okvedSuggestion(): array
    {
        return [
            'value' => self::MAIN_OKVED_NAME,
            'unrestricted_value' => self::MAIN_OKVED_NAME,
            'data' => [
                'idx' => 'J62.01',
                'razdel' => 'J',
                'kod' => self::MAIN_OKVED_CODE,
                'name' => self::MAIN_OKVED_NAME,
            ],
        ];
    }
}
