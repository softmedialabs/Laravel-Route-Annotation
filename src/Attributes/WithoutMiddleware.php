<?php

namespace SoftmediaLabs\RouteAnnotation\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS | Attribute::TARGET_METHOD | Attribute::IS_REPEATABLE)]
class WithoutMiddleware
{
    /**
     * @var array<int, string>
     */
    public array $middleware;

    /**
     * @param  array<int, string>|string  ...$middleware
     */
    public function __construct(array|string ...$middleware)
    {
        $flattened = [];
        foreach ($middleware as $item) {
            if (is_array($item)) {
                $flattened = array_merge($flattened, $item);
            } else {
                $flattened[] = $item;
            }
        }
        $this->middleware = $flattened;
    }
}
