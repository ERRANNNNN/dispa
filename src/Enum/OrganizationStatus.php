<?php

declare(strict_types=1);

namespace App\Enum;

/**
 * Статусы организации, как их отдаёт DaData в поле data.state.status.
 */
enum OrganizationStatus: string
{
    case Active = 'ACTIVE';
    case Liquidating = 'LIQUIDATING';
    case Liquidated = 'LIQUIDATED';
    case Bankrupt = 'BANKRUPT';
    case Reorganizing = 'REORGANIZING';

    public function isActive(): bool
    {
        return $this === self::Active;
    }
}
