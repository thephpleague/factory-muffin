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

namespace League\FactoryMuffin\Exceptions;

/**
 * This is the save failed exception class.
 *
 * This is thrown when the save method of a model does not equal true in a
 * loose comparison. This class extends ModelException, so you may want to try
 * to catch that exception instead, if you want to be more general.
 *
 * @author Graham Campbell <graham@alt-three.com>
 */
class SaveFailedException extends ModelException
{
    /**
     * The validation errors.
     *
     * @var string|null
     */
    private ?string $validationErrors;

    /**
     * Create a new save failed exception instance.
     *
     * @param string            $class   The model class name.
     * @param string|array|null $errors  The validation errors.
     * @param string|null       $message The exception message.
     *
     * @return void
     */
    public function __construct(string $class, $errors = null, ?string $message = null)
    {
        $errors = self::formatErrors($errors);

        $this->validationErrors = $errors;

        if (!$message) {
            if ($errors) {
                $message = "$errors We could not save the model: '$class'.";
            } else {
                $message = "We could not save the model: '$class'.";
            }
        }

        parent::__construct($class, $message);
    }

    /**
     * Format the given errors correctly.
     *
     * We're stripping any trailing whitespace, and ensuring they end in a
     * punctuation character. If null is passed, then null is returned also.
     *
     * @param string|array|null $errors
     *
     * @return string|null
     */
    private static function formatErrors($errors): ?string
    {
        if (!$errors) {
            return null;
        }

        if (is_array($errors)) {
            $formatted = [];

            array_walk_recursive($errors, function ($error) use (&$formatted): void {
                $formatted[] = self::formatError($error);
            });

            return implode(' ', array_filter($formatted)) ?: null;
        }

        return self::formatError($errors);
    }

    /**
     * Format the given error.
     *
     * @param string|null $error
     *
     * @return string
     */
    private static function formatError($error): string
    {
        $error = trim((string) $error);

        if ($error === '' || in_array(substr($error, -1), ['.', '!', '?'], true)) {
            return $error;
        }

        return $error.'.';
    }

    /**
     * Get the validation errors.
     *
     * @return string|null
     */
    public function getValidationErrors(): ?string
    {
        return $this->validationErrors;
    }
}
