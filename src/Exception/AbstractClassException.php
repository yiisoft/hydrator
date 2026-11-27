<?php

declare(strict_types=1);

namespace Yiisoft\Hydrator\Exception;

use ReflectionClass;

use function sprintf;

/**
 * Thrown when an abstract class is attempted to be instantiated.
 */
final class AbstractClassException extends NonInstantiableException
{
    /**
     * @param ReflectionClass<object> $reflectionClass
     */
    public function __construct(ReflectionClass $reflectionClass)
    {
        parent::__construct(
            sprintf(
                '"%s" is not instantiable because it is abstract.',
                $reflectionClass->getName(),
            ),
        );
    }
}
