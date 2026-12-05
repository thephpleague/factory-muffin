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

use League\FactoryMuffin\Exceptions\DeletingFailedException;
use League\FactoryMuffin\Exceptions\SaveFailedException;
use League\FactoryMuffin\Exceptions\SaveMethodNotFoundException;
use League\FactoryMuffin\FactoryMuffin;
use League\FactoryMuffin\Stores\ModelStore;

/**
 * This is save and delete test class.
 *
 * @author Graham Campbell <graham@alt-three.com>
 * @author Scott Robertson <scottymeuk@gmail.com>
 */
class SaveAndDeleteTest extends AbstractTestCase
{
    public function testShouldCreateAndDelete()
    {
        $obj = static::$fm->create('ModelThatWillSaveStub');
        $this->assertTrue(static::$store->isSaved($obj));
        $this->assertIsNumeric($obj->id);
        $this->assertIsArray(static::$store->saved());
        $this->assertCount(1, static::$store->saved());
        $this->assertCount(0, static::$store->pending());

        static::$fm->deleteSaved();
    }

    public function testShouldCreateAndDeleteFluentModel()
    {
        $obj = static::$fm->create('ModelThatReturnsItselfStub');
        $this->assertTrue(static::$store->isSaved($obj));

        static::$fm->deleteSaved();
        $this->assertFalse(static::$store->isSaved($obj));
    }

    public function testShouldNotSave()
    {
        $obj = static::$fm->instance('ModelThatWillSaveStub');
        $this->assertCount(0, static::$store->saved());
        $this->assertCount(0, static::$store->pending());
        $this->assertFalse(static::$store->isSaved($obj));
    }

    public function testShouldThrowExceptionAfterSaveMethodRename()
    {
        $this->expectException(SaveMethodNotFoundException::class);

        static::$fm = new FactoryMuffin(new ModelStore('foo'));
        static::$fm->loadFactories(__DIR__.'/factories');

        try {
            static::$fm->create($model = 'ModelThatWillSaveStub');
        } catch (SaveMethodNotFoundException $e) {
            $this->assertSame("The save method 'foo' was not found on the model: '$model'.", $e->getMessage());
            $this->assertSame($model, $e->getModelClass());
            $this->assertSame('foo', $e->getMethodName());
            $this->reload();

            throw $e;
        }

        $this->reload();
    }

    public function testShouldThrowExceptionAfterDeleteMethodRename()
    {
        $this->expectException(DeletingFailedException::class);

        static::$fm = new FactoryMuffin(new ModelStore(null, 'bar'));
        static::$fm->loadFactories(__DIR__.'/factories');

        static::$fm->create($model = 'ModelThatWillSaveStub');

        try {
            static::$fm->deleteSaved();
        } catch (DeletingFailedException $e) {
            $exceptions = $e->getExceptions();
            $this->assertSame('We encountered 1 problem while trying to delete the saved models.', $e->getMessage());
            $this->assertSame("The delete method 'bar' was not found on the model: '$model'.", $exceptions[0]->getMessage());
            $this->assertSame($model, $exceptions[0]->getModelClass());
            $this->assertSame('bar', $exceptions[0]->getMethodName());
            $this->reload();

            throw $e;
        }

        $this->reload();
    }

    public function testShouldThrowExceptionOnModelSaveFailure()
    {
        $this->expectException(SaveFailedException::class);

        try {
            static::$fm->create($model = 'ModelThatFailsToSaveStub');
        } catch (SaveFailedException $e) {
            $this->assertSame("We could not save the model: '$model'.", $e->getMessage());
            $this->assertSame($model, $e->getModelClass());
            $this->assertNull($e->getValidationErrors());

            throw $e;
        }
    }

    public function testShouldThrowExceptionOnModelDeleteFailure()
    {
        $this->expectException(DeletingFailedException::class);

        try {
            static::$fm->create($model = 'ModelThatFailsToDeleteStub');
            static::$fm->deleteSaved();
        } catch (DeletingFailedException $e) {
            $exceptions = $e->getExceptions();
            $this->assertSame('We encountered 1 problem while trying to delete the saved models.', $e->getMessage());
            $this->assertSame("We could not delete the model: '$model'.", $exceptions[0]->getMessage());

            throw $e;
        }
    }

    public function testShouldAlsoThrowExceptionOnModelDeleteFailure()
    {
        $this->expectException(DeletingFailedException::class);

        try {
            static::$fm->create($model = 'ModelThatAlsoFailsToDeleteStub');
            static::$fm->deleteSaved();
        } catch (DeletingFailedException $e) {
            $exceptions = $e->getExceptions();
            $this->assertSame('We encountered 1 problem while trying to delete the saved models.', $e->getMessage());
            $this->assertSame('OH NOES!', $exceptions[0]->getMessage());

            throw $e;
        }
    }

    public function testShouldThrowExceptionWithoutSaveMethod()
    {
        $this->expectException(SaveMethodNotFoundException::class);

        try {
            static::$fm->create($model = 'ModelWithNoSaveMethodStub');
        } catch (SaveMethodNotFoundException $e) {
            $this->assertSame("The save method 'save' was not found on the model: '$model'.", $e->getMessage());
            $this->assertSame($model, $e->getModelClass());
            $this->assertSame('save', $e->getMethodName());

            throw $e;
        }
    }

    public function testShouldThrowExceptionWithoutDeleteMethod()
    {
        $this->expectException(DeletingFailedException::class);

        try {
            static::$fm->create($model = 'ModelWithNoDeleteMethodStub');
            static::$fm->deleteSaved();
        } catch (DeletingFailedException $e) {
            $exceptions = $e->getExceptions();
            $this->assertSame('We encountered 1 problem while trying to delete the saved models.', $e->getMessage());
            $this->assertSame("The delete method 'delete' was not found on the model: '$model'.", $exceptions[0]->getMessage());
            $this->assertSame($model, $exceptions[0]->getModelClass());
            $this->assertSame('delete', $exceptions[0]->getMethodName());

            throw $e;
        }
    }

    public function testShouldThrowExceptionWithValidationErrors()
    {
        $this->expectException(SaveFailedException::class);

        try {
            static::$fm->create($model = 'ModelWithValidationErrorsStub');
        } catch (SaveFailedException $e) {
            $this->assertSame("Failed to save! We could not save the model: '$model'.", $e->getMessage());
            $this->assertSame($model, $e->getModelClass());
            $this->assertSame('Failed to save!', $e->getValidationErrors());

            throw $e;
        }
    }

    public function testShouldThrowExceptionWithBadValidationErrors()
    {
        $this->expectException(SaveFailedException::class);

        try {
            static::$fm->create($model = 'ModelWithBadValidationErrorsStub');
        } catch (SaveFailedException $e) {
            $this->assertSame("Oh noes. We could not save the model: '$model'.", $e->getMessage());
            $this->assertSame($model, $e->getModelClass());
            $this->assertSame('Oh noes.', $e->getValidationErrors());

            throw $e;
        }
    }

    public function testShouldThrowExceptionWithNestedValidationErrors()
    {
        $this->expectException(SaveFailedException::class);

        try {
            static::$fm->create($model = 'ModelWithNestedValidationErrorsStub');
        } catch (SaveFailedException $e) {
            $this->assertSame("Name is required. Name is too short! Email is invalid. We could not save the model: '$model'.", $e->getMessage());
            $this->assertSame($model, $e->getModelClass());
            $this->assertSame('Name is required. Name is too short! Email is invalid.', $e->getValidationErrors());

            throw $e;
        }
    }

    public function testShouldThrowMultipleDeletionExceptions()
    {
        $this->expectException(DeletingFailedException::class);

        try {
            static::$fm->create($model = 'ModelWithNoDeleteMethodStub');
            static::$fm->create('ModelThatAlsoFailsToDeleteStub');
            static::$fm->deleteSaved();
        } catch (DeletingFailedException $e) {
            $exceptions = $e->getExceptions();
            $this->assertSame('We encountered 2 problems while trying to delete the saved models.', $e->getMessage());
            $this->assertSame('OH NOES!', $exceptions[0]->getMessage());
            $this->assertSame("The delete method 'delete' was not found on the model: '$model'.", $exceptions[1]->getMessage());
            $this->assertSame($model, $exceptions[1]->getModelClass());
            $this->assertSame('delete', $exceptions[1]->getMethodName());
            $this->assertIsArray($e->getExceptions());
            $this->assertCount(2, $e->getExceptions());

            throw $e;
        }
    }

    public function testModelIsNotPersistedASecondTimeIfClosureReturnsFalse()
    {
        $obj1 = static::$fm->create('no return:ModelWithTrackedSaves');
        $obj2 = static::$fm->create('return true:ModelWithTrackedSaves');
        $obj3 = static::$fm->create('return false:ModelWithTrackedSaves');

        $this->assertEquals(2, $obj1->saveCounter);
        $this->assertEquals(2, $obj2->saveCounter);
        $this->assertEquals(1, $obj3->saveCounter);
    }
}

#[\AllowDynamicProperties]
class ModelThatWillSaveStub
{
    public function save()
    {
        $this->id = date('U');

        return true;
    }

    public function delete()
    {
        return true;
    }
}

class ModelThatReturnsItselfStub
{
    public function save()
    {
        return $this;
    }

    public function delete()
    {
        return $this;
    }
}

class ModelThatFailsToSaveStub
{
    public function save()
    {
        return false;
    }

    public function delete()
    {
        return true;
    }
}

class ModelThatFailsToDeleteStub
{
    public function save()
    {
        return true;
    }

    public function delete()
    {
        return false;
    }
}

class ModelThatAlsoFailsToDeleteStub
{
    public function save()
    {
        return true;
    }

    public function delete()
    {
        throw new Exception('OH NOES!');
    }
}

class ModelWithNoSaveMethodStub
{
    public function delete()
    {
        return true;
    }
}

class ModelWithNoDeleteMethodStub
{
    public function save()
    {
        return true;
    }
}

class ModelWithValidationErrorsStub
{
    public $validationErrors = 'Failed to save!';

    public function save()
    {
        //
    }

    public function delete()
    {
        return true;
    }
}

class ModelWithBadValidationErrorsStub
{
    public $validationErrors = 'Oh noes';

    public function save()
    {
        //
    }

    public function delete()
    {
        return true;
    }
}

class ModelWithNestedValidationErrorsStub
{
    public $validationErrors = [
        'name'  => ['Name is required', 'Name is too short!'],
        'email' => [null, 'Email is invalid'],
    ];

    public function save()
    {
        //
    }

    public function delete()
    {
        return true;
    }
}

class ModelWithTrackedSaves
{
    public $saveCounter = 0;

    public function save()
    {
        $this->saveCounter++;

        return true;
    }

    public function delete()
    {
        return true;
    }
}
