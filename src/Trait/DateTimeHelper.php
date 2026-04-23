<?php

declare(strict_types=1);

namespace App\Trait;

use DateTimeImmutable;
use DateTimeZone;

trait DateTimeHelper
{
    public function getDateTimeFromMilliseconds(mixed $milliseconds): DateTimeImmutable
    {
        if (!is_numeric($milliseconds) || (int) $milliseconds <= 0) {
            return new DateTimeImmutable('1970-01-01T00:00:00+00:00');
        }

        $seconds = intdiv((int) $milliseconds, 1000);

        return (new DateTimeImmutable("@$seconds"))->setTimezone(new DateTimeZone('UTC'));
    }
}
