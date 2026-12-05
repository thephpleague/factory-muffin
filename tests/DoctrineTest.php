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

use Doctrine\DBAL\DriverManager;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\ORMSetup;
use Doctrine\ORM\Tools\SchemaTool;
use League\FactoryMuffin\FactoryMuffin;
use League\FactoryMuffin\Faker\Facade as Faker;
use League\FactoryMuffin\Stores\RepositoryStore;

/**
 * This is doctrine test class.
 */
class DoctrineTest extends AbstractTestCase
{
    public const USER_ENTITY = 'League\FactoryMuffin\Test\User';
    public const CAT_ENTITY = 'League\FactoryMuffin\Test\Cat';

    protected static $em;

    public static function setUpBeforeClass(): void
    {
        $dbParams = [
            'driver' => 'pdo_sqlite',
            'memory' => true,
        ];
        $config = ORMSetup::createXMLMetadataConfiguration([__DIR__.'/mapping'], true);

        if (PHP_VERSION_ID >= 80400) {
            $config->enableNativeLazyObjects(true);
        }

        static::$em = new EntityManager(DriverManager::getConnection($dbParams, $config), $config);
        static::$store = new RepositoryStore(static::$em);
        static::$fm = new FactoryMuffin(static::$store);
        $schemaTool = new SchemaTool(static::$em);
        $classes = [
            static::$em->getClassMetadata(self::USER_ENTITY),
            static::$em->getClassMetadata(self::CAT_ENTITY),
        ];
        $schemaTool->dropSchema($classes);
        $schemaTool->createSchema($classes);

        static::$fm->define(self::USER_ENTITY)->setDefinitions([
            'name' => Faker::firstNameMale(),
            'email' => Faker::email(),
        ]);

        static::$fm->getDefinition(self::USER_ENTITY)->setCallback(function ($model) {
            static::$em->refresh($model);
        });

        static::$fm->define(self::CAT_ENTITY)->setDefinitions([
            'name' => Faker::firstNameFemale(),
            'user' => 'entity|'.self::USER_ENTITY,
        ]);

        Faker::setLocale('en_GB');

        static::$fm->seed(5, self::USER_ENTITY);
        static::$fm->seed(50, self::CAT_ENTITY);
    }

    public static function tearDownAfterClass(): void
    {
        static::$fm->deleteSaved();
        static::$fm = new FactoryMuffin();
    }

    public function testNumberOfCats()
    {
        $cats = [];
        $users = static::$em->getRepository(self::USER_ENTITY)->findAll();

        foreach ($users as $user) {
            $userCats = $user->getCats();
            foreach ($userCats as $cat) {
                $cats[] = $cat;
            }
        }
        $this->assertCount(50, $cats);
        $this->assertInstanceOf(self::CAT_ENTITY, $cats[0]);
    }

    public function testNumberOfCatOwners()
    {
        $users = [];
        $cats = static::$em->getRepository(self::CAT_ENTITY)->findAll();
        foreach ($cats as $cat) {
            $users[] = $cat->getUser();
        }

        $this->assertCount(50, $users);
        $this->assertInstanceOf(self::USER_ENTITY, $users[0]);
    }

    public function testUserProperties()
    {
        $user = self::$em->find(self::USER_ENTITY, 1);

        $this->assertGreaterThan(1, strlen($user->getName()));
        $this->assertGreaterThan(5, strlen($user->getEmail()));
        $this->assertStringContainsString('@', $user->getEmail());
        $this->assertStringContainsString('.', $user->getEmail());
    }

    public function testCatProperties()
    {
        $cat = self::$em->find(self::CAT_ENTITY, 1);

        $this->assertGreaterThan(1, strlen($cat->getName()));
        $this->assertInstanceOf(self::USER_ENTITY, $cat->getUser());
    }

    public function testSavedObjects()
    {
        // 50 cats + 50 corresponding users + 5 users without cats
        $this->assertCount(105, static::$store->saved());
        $this->assertCount(0, static::$store->pending());
    }

    public function testDeleteSaved()
    {
        $cat = self::$fm->create(self::CAT_ENTITY);
        $user = $cat->getUser();
        $this->assertInstanceOf(self::USER_ENTITY, $user);
        static::tearDownAfterClass();
        $users = static::$em->getRepository(self::USER_ENTITY)->findAll();
        $this->assertCount(0, $users);
    }
}
