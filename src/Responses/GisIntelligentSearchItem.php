<?php

/*
 * xint0/wialon-php
 *
 * Wialon API client
 *
 * Copyright (c) 2023. Rogelio Jacinto
 */

declare(strict_types=1);

namespace Xint0\WialonPhp\Responses;

use Symfony\Component\OptionsResolver\OptionsResolver;

class GisIntelligentSearchItem
{
    private static ?OptionsResolver $resolver = null;
    private function __construct(
        public readonly float $latitude,
        public readonly float $longitude,
        public readonly string $house,
        public readonly string $street,
        public readonly string $city,
        public readonly string $region,
        public readonly string $country,
        public readonly string $formattedPath,
        public readonly string $map,
        public readonly ?float $probability = null,
    ) {
    }

    /**
     * @param  array{city:string,country:string,formatted_path:string,house:string,map:string,region:string,street:string,latitude:float,longitude:float,probability?:float}  $data
     */
    public static function fromArray(array $data): self
    {
        if (null === self::$resolver) {
            self::$resolver = new OptionsResolver();
            self::configureOptions(self::$resolver);
        }
        $options = self::$resolver->resolve($data);
        return new self(
            $options['latitude'],
            $options['longitude'],
            $options['house'],
            $options['street'],
            $options['city'],
            $options['region'],
            $options['country'],
            $options['formatted_path'],
            $options['map'],
            $options['probability'],
        );
    }

    public static function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->define('city')
            ->required()
            ->allowedTypes('string');
        $resolver->define('country')
            ->required()
            ->allowedTypes('string');
        $resolver->define('formatted_path')
            ->required()
            ->allowedTypes('string');
        $resolver->define('house')
            ->required()
            ->allowedTypes('string');
        $resolver->define('map')
            ->required()
            ->allowedTypes('string');
        $resolver->define('region')
            ->required()
            ->allowedTypes('string');
        $resolver->define('street')
            ->required()
            ->allowedTypes('string');
        $resolver->define('longitude')
            ->required()
            ->allowedTypes('float')
            ->allowedValues(fn (float $v) => $v >= -180.00000000 && $v <= 180.00000000);
        $resolver->define('latitude')
            ->required()
            ->allowedTypes('float')
            ->allowedValues(fn (float $v) => $v >= -90.00000000 && $v <= 90.00000000);
        $resolver->define('probability')
            ->default(null)
            ->allowedTypes('null', 'float');
        $resolver->setIgnoreUndefined();
    }
}
