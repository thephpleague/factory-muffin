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

use League\FactoryMuffin\FactoryMuffin;

/**
 * This is the entity generator class.
 *
 * The entity generator can be useful for setting up relationships between
 * models. The entity generator will create and return the generated model.
 */
class EntityGenerator implements GeneratorInterface, PrefixInterface
{
    /**
     * The kind of attribute that will be generated.
     */
    private string $kind;

    /**
     * The model instance.
     */
    private object $model;

    /**
     * The factory muffin instance.
     */
    private FactoryMuffin $factoryMuffin;

    /**
     * Create a new factory generator instance.
     *
     * @param string        $kind          The kind of attribute.
     * @param object        $model         The model instance.
     * @param FactoryMuffin $factoryMuffin The factory muffin instance.
     *
     * @return void
     */
    public function __construct(string $kind, object $model, FactoryMuffin $factoryMuffin)
    {
        $this->kind = $kind;
        $this->model = $model;
        $this->factoryMuffin = $factoryMuffin;
    }

    /**
     * Generate, and return the attribute.
     *
     * The value returned is the id of the generated model, if applicable.
     *
     * @return object
     */
    public function generate()
    {
        $name = substr($this->kind, strlen(static::getPrefix()));

        return $this->factory($name);
    }

    /**
     * Create an instance of the model.
     *
     * This model will be automatically saved to the database if the model we
     * are generating it for has been saved (the create function was used).
     *
     * @param string $name The model definition name.
     */
    private function factory(string $name): object
    {
        if ($this->factoryMuffin->isPendingOrSaved($this->model)) {
            return $this->factoryMuffin->create($name);
        }

        return $this->factoryMuffin->instance($name);
    }

    /**
     * Get the generator prefix.
     */
    public static function getPrefix(): string
    {
        return 'entity|';
    }
}
