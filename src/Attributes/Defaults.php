<?php

namespace SoftmediaLabs\RouteAnnotation\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS | Attribute::TARGET_METHOD | Attribute::IS_REPEATABLE)]
class Defaults
{
    /**
     * @var array<string, mixed>
     */
    public array $defaults;

    /**
     * @param  array<string, mixed>|string  $keyOrArray
     */
    public function __construct(array|string $keyOrArray, mixed $value = null)
    {
        if (is_array($keyOrArray)) {
            $this->defaults = $keyOrArray;
        } else {
            $this->defaults = [$keyOrArray => $value];
        }
    }
}
