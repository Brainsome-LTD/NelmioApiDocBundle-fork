<?php

declare(strict_types=1);

namespace Nelmio\ApiDocBundle\Model;

use Symfony\Component\TypeInfo\Type\ObjectType;

interface ModelNameGeneratorInterface
{
    /**
     * @param ObjectType<class-string> $type
     */
    public function getName(ObjectType $type): string;
}
