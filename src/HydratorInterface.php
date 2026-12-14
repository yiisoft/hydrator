<?php

declare(strict_types=1);

namespace Yiisoft\Hydrator;

use Yiisoft\Hydrator\Exception\EnumException;
use Yiisoft\Hydrator\Exception\NonInstantiableException;

/**
 * Creates or hydrates objects from a set of raw data.
 */
interface HydratorInterface
{
    /**
     * Hydrates an object with data.
     *
     * @param object $object Object to hydrate.
     * @param mixed[]|DataInterface $data Data to hydrate an object with.
     *
     * @throws NonInstantiableException
     */
    public function hydrate(object $object, array|DataInterface $data = []): void;

    /**
     * Creates an object and hydrates it with data.
     *
     * @param class-string<T> $class The class name to create.
     * @param mixed[]|DataInterface $data Data to hydrate an object with.
     *
     * @throws EnumException If the class is an enum.
     * @throws NonInstantiableException
     * @return object Created and hydrated object.
     *
     * @phpstan-template T of object
     * @param class-string<T> $class
     * @return T
     */
    public function create(string $class, array|DataInterface $data = []): object;
}
