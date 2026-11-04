<?php

namespace Softmedia\RouteAnnotation\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS | Attribute::TARGET_METHOD)]
class RouteName
{
    public function __construct(
        public string $name
    ) {}
}
