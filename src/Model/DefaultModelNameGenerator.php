<?php

declare(strict_types=1);

namespace Nelmio\ApiDocBundle\Model;

use Symfony\Component\TypeInfo\Type\ObjectType;

final class DefaultModelNameGenerator implements ModelNameGeneratorInterface
{
    public function getName(ObjectType $type): string
    {
        $parts = explode('\\', $type->getClassName());

        return end($parts);
    }
}
