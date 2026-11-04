<?php

namespace SoftmediaLabs\RouteAnnotation\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS | Attribute::TARGET_METHOD)]
class Prefix
{
    public function __construct(
        public string $prefix,
        public ?string $name = null
    ) {}
}
