<?php
declare(strict_types=1);

use Illuminate\Contracts\Support\Arrayable;
use Spatie\Enum\Enum;
use Spatie\LaravelData\Casts\DateTimeInterfaceCast;
use Spatie\LaravelData\Casts\EnumCast;
use Spatie\LaravelData\Transformers\ArrayableTransformer;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;
use Spatie\LaravelData\Transformers\EnumTransformer;

return [
    'date_format' => 'Y-m-d H:i:s.u',
    'casts' => [
        DateTimeInterface::class => DateTimeInterfaceCast::class,
        Enum::class => EnumCast::class,
    ],
    'transformers' => [
        DateTimeInterface::class => DateTimeInterfaceTransformer::class,
        Arrayable::class => ArrayableTransformer::class,
        Enum::class => EnumTransformer::class,
    ]
];

