<?php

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

    /**
     * @beforeClass
     */
    public static function setUpFactories()
    {
        static::$store = new ModelStore();
        static::$fm = new FactoryMuffin(static::$store);
        static::$fm->loadFactories(__DIR__.'/factories');
        Faker::setLocale('en_GB');
    }

    /**
     * @afterClass
     */
    public static function tearDownFactories()
    {
        static::$fm->deleteSaved();
        static::$fm = new FactoryMuffin();
    }

    protected function reload()
    {
        static::tearDownFactories();
        static::setUpFactories();
    }

    protected function expectExceptionMuffin($exception, $message = null)
    {
        if (method_exists($this, 'setExpectedException')) {
            $this->setExpectedException($exception, $message);
        } else {
            $this->expectException($exception);
            if ($message !== null) {
                $this->expectExceptionMessage($message);
            }
        }
    }
}
