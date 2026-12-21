<?php

declare(strict_types=1);

namespace App;

enum Genre: string
{
    case Fiction = 'fiction';
    case Programming = 'programming';
    case History = 'history';
    case Psychology = 'psychology';
    case Business = 'business';
    case Science = 'science';
    case Islamic = 'islamic';

    public function label(): string
    {
        return match ($this) {
            Genre::Fiction => 'Badiiy',
            Genre::Programming => 'Dasturlash',
            Genre::History => 'Tarix',
            Genre::Psychology => 'Psixologiya',
            Genre::Business => 'Biznes',
            Genre::Science => 'Ilmiy-ommabop',
            Genre::Islamic => 'Diniy',
        };
    }
}