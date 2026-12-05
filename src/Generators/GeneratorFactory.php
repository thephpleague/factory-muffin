<?php

declare(strict_types=1);

/*
 * This file is part of Factory Muffin.
 *
 * (c) Graham Campbell <graham@alt-three.com>
 * (c) Scott Robertson <scottymeuk@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace League\FactoryMuffin\Generators;

use League\FactoryMuffin\FactoryMuffin;

/**
 * This is the generator factory class.
 *
 * @author Graham Campbell <graham@alt-three.com>
 * @author Scott Robertson <scottymeuk@gmail.com>
 * @author Michael Bodnarchuk <davert@codeception.com>
 */
class GeneratorFactory
{
    /**
     * Automatically generate the attribute we want.
     *
     * @param string|callable                     $kind          The kind of attribute.
     * @param object                              $model         The model instance.
     * @param \League\FactoryMuffin\FactoryMuffin $factoryMuffin The factory muffin instance.
     *
     * @return mixed
     */
    public function generate($kind, object $model, FactoryMuffin $factoryMuffin)
    {
        $generator = $this->make($kind, $model, $factoryMuffin);

        if ($generator) {
            return $generator->generate();
        }

        return $kind;
    }

    /**
     * Automatically make the generator class we need.
     *
     * @param string|callable                     $kind          The kind of attribute.
     * @param object                              $model         The model instance.
     * @param \League\FactoryMuffin\FactoryMuffin $factoryMuffin The factory muffin instance.
     *
     * @return \League\FactoryMuffin\Generators\GeneratorInterface|null
     */
    public function make($kind, object $model, FactoryMuffin $factoryMuffin): ?GeneratorInterface
    {
        if (!self::isRelative($kind) && is_callable($kind)) {
            return new CallableGenerator($kind, $model, $factoryMuffin);
        }

        if (is_string($kind) && strpos($kind, EntityGenerator::getPrefix()) === 0) {
            return new EntityGenerator($kind, $model, $factoryMuffin);
        }

        if (is_string($kind) && strpos($kind, FactoryGenerator::getPrefix()) === 0) {
            return new FactoryGenerator($kind, $model, $factoryMuffin);
        }

        return null;
    }

    /**
     * Is the given kind relative to the calling class?
     *
     * Checking if such a kind is callable is deprecated as of PHP 8.2.
     *
     * @param mixed $kind The kind of attribute.
     *
     * @return bool
     */
    private static function isRelative($kind): bool
    {
        if (is_array($kind)) {
            $kind = reset($kind);
        } elseif (is_string($kind)) {
            $kind = strstr($kind, '::', true);
        }

        return is_string($kind) && in_array(strtolower($kind), ['self', 'static', 'parent'], true);
    }
}
