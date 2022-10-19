<?php
declare(strict_types=1);

use Illuminate\Contracts\Support\Arrayable;
use Spatie\Enum\Enum;
use Spatie\LaravelData\Transformers\ArrayableTransformer;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;
use Spatie\LaravelData\Transformers\EnumTransformer;

return [
    'transformers' => [
        DateTimeInterface::class => DateTimeInterfaceTransformer::class,
        Arrayable::class => ArrayableTransformer::class,
        Enum::class => EnumTransformer::class,
    ]
];

