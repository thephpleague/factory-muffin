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

use League\FactoryMuffin\FactoryMuffin;
use League\FactoryMuffin\Faker\Facade as Faker;
use League\FactoryMuffin\Stores\ModelStore;
use PHPUnit\Framework\TestCase;

/**
 * This is abstract test case class.
 *
 * @author Graham Campbell <graham@alt-three.com>
 * @author Scott Robertson <scottymeuk@gmail.com>
 */
abstract class AbstractTestCase extends TestCase
{
    protected static $fm;

    protected static $store;

    public static function setUpBeforeClass(): void
    {
        static::$store = new ModelStore();
        static::$fm = new FactoryMuffin(static::$store);
        static::$fm->loadFactories(__DIR__.'/factories');
        Faker::setLocale('en_GB');
    }

    public static function tearDownAfterClass(): void
    {
        static::$fm->deleteSaved();
        static::$fm = new FactoryMuffin();
    }

    protected function reload()
    {
        static::tearDownAfterClass();
        static::setUpBeforeClass();
    }
}
