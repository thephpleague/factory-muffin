<?php

declare(strict_types=1);

/*
 * This file is part of Factory Muffin.
 *
 * (c) Graham Campbell <hello@gjcampbell.co.uk>
 * (c) Scott Robertson <scottymeuk@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace League\FactoryMuffin\Generators;

use Closure;
use League\FactoryMuffin\FactoryMuffin;

/**
 * This is the generator factory class.
 */
class GeneratorFactory
{
    /**
     * Automatically generate the attribute we want.
     *
     * @param mixed                               $kind          The kind of attribute.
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
     * @param mixed                               $kind          The kind of attribute.
     * @param object                              $model         The model instance.
     * @param \League\FactoryMuffin\FactoryMuffin $factoryMuffin The factory muffin instance.
     *
     * @return \League\FactoryMuffin\Generators\GeneratorInterface|null
     */
    public function make($kind, object $model, FactoryMuffin $factoryMuffin): ?GeneratorInterface
    {
        if ($kind instanceof Closure) {
            return new ClosureGenerator($kind, $model, $factoryMuffin);
        }

        if (is_string($kind) && strpos($kind, EntityGenerator::getPrefix()) === 0) {
            return new EntityGenerator($kind, $model, $factoryMuffin);
        }

        if (is_string($kind) && strpos($kind, FactoryGenerator::getPrefix()) === 0) {
            return new FactoryGenerator($kind, $model, $factoryMuffin);
        }

        return null;
    }
}
