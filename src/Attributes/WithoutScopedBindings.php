<?php

namespace SoftmediaLabs\RouteAnnotation\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS | Attribute::TARGET_METHOD)]
class WithoutScopedBindings
{
    public function __construct(
        public bool $withoutScopedBindings = true
    ) {}
}
