<?php

declare(strict_types=1);

namespace Nelmio\ApiDocBundle\Model;

use Symfony\Component\PropertyInfo\Type;

final class DefaultModelNameGenerator implements ModelNameGeneratorInterface
{
    public function getName(Type $type): string
    {
        $parts = explode('\\', $type->getClassName());

        return end($parts);
    }
}
