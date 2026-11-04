<?php

namespace SoftmediaLabs\RouteAnnotation\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS | Attribute::TARGET_METHOD)]
class WithTrashed
{
    public function __construct(
        public bool $withTrashed = true
    ) {}
}
