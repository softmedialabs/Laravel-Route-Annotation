<?php

namespace SoftmediaLabs\RouteAnnotation\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS | Attribute::TARGET_METHOD | Attribute::IS_REPEATABLE)]
class WhereIn
{
    /**
     * @param  array<int, string>  $values
     */
    public function __construct(
        public string $parameter,
        public array $values
    ) {}
}
