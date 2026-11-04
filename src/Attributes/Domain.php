<?php

namespace Softmedia\RouteAnnotation\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS | Attribute::TARGET_METHOD)]
class Domain
{
    public function __construct(
        public string $domain
    ) {}
}
