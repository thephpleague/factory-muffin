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
 * This is the closure generator class.
 *
 * The closure generator can be used if you want a more custom solution.
 * Whatever you return from the closure you write will be set as the attribute.
 */
class ClosureGenerator implements GeneratorInterface
{
    /**
     * The kind of attribute that will be generated.
     *
     * @var \Closure
     */
    protected Closure $kind;

    /**
     * The model instance.
     *
     * @var object
     */
    protected object $model;

    /**
     * The factory muffin instance.
     *
     * @var \League\FactoryMuffin\FactoryMuffin
     */
    protected FactoryMuffin $factoryMuffin;

    /**
     * Create a new closure generator instance.
     *
     * @param \Closure                            $kind          The kind of attribute.
     * @param object                              $model         The model instance.
     * @param \League\FactoryMuffin\FactoryMuffin $factoryMuffin The factory muffin instance.
     *
     * @return void
     */
    public function __construct(Closure $kind, object $model, FactoryMuffin $factoryMuffin)
    {
        $this->kind = $kind;
        $this->model = $model;
        $this->factoryMuffin = $factoryMuffin;
    }

    /**
     * Generate, and return the attribute.
     *
     * The value returned is the result of calling the closure.
     *
     * @return mixed
     */
    public function generate()
    {
        $saved = $this->factoryMuffin->isPendingOrSaved($this->model);

        return ($this->kind)($this->model, $saved);
    }
}
