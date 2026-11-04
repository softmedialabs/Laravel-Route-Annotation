<?php

namespace SoftmediaLabs\RouteAnnotation\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS | Attribute::TARGET_METHOD | Attribute::IS_REPEATABLE)]
class WhereAlphaNumeric
{
    /**
     * @var array<int, string>
     */
    public array $parameters;

    /**
     * @param  array<int, string>|string  ...$parameters
     */
    public function __construct(array|string ...$parameters)
    {
        $flattened = [];
        foreach ($parameters as $param) {
            if (is_array($param)) {
                $flattened = array_merge($flattened, $param);
            } else {
                $flattened[] = $param;
            }
        }
        $this->parameters = $flattened;
    }
}
