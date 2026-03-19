<?php

declare(strict_types=1);

namespace Nelmio\ApiDocBundle\Model;

use Symfony\Component\PropertyInfo\Type;

interface ModelNameGeneratorInterface
{
    public function getName(Type $type): string;
}
