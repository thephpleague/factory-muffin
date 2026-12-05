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

namespace League\FactoryMuffin;

/**
 * This is the model definition class.
 */
final class Definition
{
    /**
     * The model class name.
     */
    private string $class;

    /**
     * The model group.
     */
    private ?string $group = null;

    /**
     * The maker.
     *
     * @var callable|null
     */
    private $maker;

    /**
     * The setter.
     *
     * @var callable|null
     */
    private $setter;

    /**
     * The callback.
     *
     * @var callable|null
     */
    private $callback;

    /**
     * The attribute definitions.
     */
    private array $definitions = [];

    /**
     * Create a new model definition instance.
     *
     * @param string $class The model class name.
     *
     * @return void
     */
    public function __construct(string $class)
    {
        $this->class = $class;
    }

    /**
     * Returns the real model class without the group prefix.
     */
    public function getClass(): string
    {
        return $this->class;
    }

    /**
     * Set the model group.
     *
     * @param string|null $group The model group.
     */
    public function setGroup(?string $group): self
    {
        $this->group = $group;

        return $this;
    }

    /**
     * Get the model group.
     */
    public function getGroup(): ?string
    {
        return $this->group;
    }

    /**
     * Set the maker.
     *
     * @param callable $maker The maker.
     */
    public function setMaker(callable $maker): self
    {
        $this->maker = $maker;

        return $this;
    }

    /**
     * Clear the maker.
     */
    public function clearMaker(): self
    {
        $this->maker = null;

        return $this;
    }

    /**
     * Get the maker.
     */
    public function getMaker(): ?callable
    {
        return $this->maker;
    }

    /**
     * Set the setter.
     *
     * @param callable $setter The setter.
     */
    public function setSetter(callable $setter): self
    {
        $this->setter = $setter;

        return $this;
    }

    /**
     * Clear the setter.
     */
    public function clearSetter(): self
    {
        $this->setter = null;

        return $this;
    }

    /**
     * Get the setter.
     */
    public function getSetter(): ?callable
    {
        return $this->setter;
    }

    /**
     * Set the callback.
     *
     * @param callable $callback The callback.
     */
    public function setCallback(callable $callback): self
    {
        $this->callback = $callback;

        return $this;
    }

    /**
     * Clear the callback.
     */
    public function clearCallback(): self
    {
        $this->callback = null;

        return $this;
    }

    /**
     * Get the callback.
     */
    public function getCallback(): ?callable
    {
        return $this->callback;
    }

    /**
     * Add an attribute definitions.
     *
     * Note that we're appending to the original attribute definitions here.
     *
     * @param string $attribute  The attribute name.
     * @param mixed  $definition The attribute definition.
     */
    public function addDefinition(string $attribute, $definition): self
    {
        $this->definitions[$attribute] = $definition;

        return $this;
    }

    /**
     * Set the attribute definitions.
     *
     * Note that we're appending to the original attribute definitions here
     * instead of switching them out for the new ones.
     *
     * @param array $definitions The attribute definitions.
     */
    public function setDefinitions(array $definitions = []): self
    {
        $this->definitions = array_merge($this->definitions, $definitions);

        return $this;
    }

    /**
     * Clear the attribute definitions.
     */
    public function clearDefinitions(): self
    {
        $this->definitions = [];

        return $this;
    }

    /**
     * Get the attribute definitions.
     */
    public function getDefinitions(): array
    {
        return $this->definitions;
    }
}
