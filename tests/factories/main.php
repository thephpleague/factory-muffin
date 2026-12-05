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

use League\FactoryMuffin\Faker\Facade as Faker;

$fm->define('IdTestModelGetKeyStub');
$fm->define('IdTestModelPkStub');
$fm->define('IdTestModelIdStub');
$fm->define('IdTestModelNullStub');

$fm->define('IdTestModelStub')->setDefinitions([
    'modelGetKey' => 'factory|IdTestModelGetKeyStub',
    'modelPk'     => 'factory|IdTestModelPkStub',
    'model_id'    => 'factory|IdTestModelIdStub',
    'model_null'  => 'factory|IdTestModelNullStub',
]);

$fm->define('FakerDefaultingModelStub')->setDefinitions([
    'title'         => Faker::word(),
    'email'         => Faker::email(),
    'content'       => Faker::text(),
    'card'          => Faker::creditCardDetails(),
    'url'           => Faker::url(),
    'unique_text'   => Faker::unique()->text(),
    'optional_text' => Faker::optional()->text(),
]);

$fm->define('MainModelStub')->setDefinitions([
    'modelb_id'    => 'factory|FakerDefaultingModelStub',
    'name'         => Faker::word(),
    'email'        => Faker::email(),
    'message'      => Faker::text(),
    'number'       => Faker::randomNumber(9),
    'created'      => Faker::date('Y-m-d'),
    'full_name'    => Faker::name(),
    'string_4'     => Faker::word(4),
    'text_4'       => Faker::text(5),
    'text_100'     => Faker::text(),
    'text'         => Faker::text(),
    'text_actual'  => 'sneakyString',
    'text_static'  => 'static::text',
    'array_static' => ['static', 'text'],
    'text_func'    => 'date',
    'text_method'  => 'ComplexModelStub::fortyDaysFromNow',
    'array_method' => ['ComplexModelStub', 'fortyDaysFromNow'],
    'boolean'      => Faker::boolean(),
    'lat'          => Faker::latitude(),
    'lon'          => Faker::longitude(),
    'text_closure' => function () {
        return 'just a string';
    },
    'static_func'  => static function () {
        return 'just a string';
    },
    'this_closure' => function () {
        return $this;
    },
]);

$fm->define('ComplexModelStub');

$fm->define('CounterModelStub')->addDefinition('count', function () {
    static $count = 0;

    return ++$count;
});

$fm->define('ModelWithStaticMethodFactory')->setDefinitions([
    'string' => 'just a string',
    'data'   => function ($object, $saved) {
        return compact('object', 'saved');
    },
]);

$fm->define('SetterTestModelWithSetter')->setDefinitions([
    'name' => 'Jack Sparrow',
]);

$fm->define('SetterTestModelWithNonPublicSetter')->setDefinitions([
    'name' => 'Jack Sparrow',
]);
