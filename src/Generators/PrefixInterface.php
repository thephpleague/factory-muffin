<?php

declare(strict_types=1);

namespace League\FactoryMuffin\Generators;

/**
 * Interface for generator that require prefix to be declared.
 */
interface PrefixInterface
{
    /**
     * Get the generator prefix.
     */
    public static function getPrefix(): string;
}
