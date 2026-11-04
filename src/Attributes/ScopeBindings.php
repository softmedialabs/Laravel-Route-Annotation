<?php

namespace SoftmediaLabs\RouteAnnotation\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS | Attribute::TARGET_METHOD)]
class ScopeBindings
{
    public function __construct(
        public bool $scopeBindings = true
    ) {}
}
