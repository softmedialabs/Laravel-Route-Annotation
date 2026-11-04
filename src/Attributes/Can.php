<?php

namespace SoftmediaLabs\RouteAnnotation\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS | Attribute::TARGET_METHOD | Attribute::IS_REPEATABLE)]
class Can
{
    public string $middleware;

    /**
     * @param  array<int, string>|string  $models
     */
    public function __construct(string $ability, array|string $models = [])
    {
        $modelsList = (array) $models;
        if (empty($modelsList)) {
            $this->middleware = 'can:'.$ability;
        } else {
            $this->middleware = 'can:'.$ability.','.implode(',', $modelsList);
        }
    }
}
