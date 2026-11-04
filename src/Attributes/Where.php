<?php

namespace SoftmediaLabs\RouteAnnotation\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS | Attribute::TARGET_METHOD | Attribute::IS_REPEATABLE)]
class Where
{
    /**
     * @var array<string, string>
     */
    public array $where;

    /**
     * @param  array<string, string>|string  $paramOrArray
     */
    public function __construct(array|string $paramOrArray, ?string $pattern = null)
    {
        if (is_array($paramOrArray)) {
            $this->where = $paramOrArray;
        } else {
            $this->where = [$paramOrArray => (string) $pattern];
        }
    }
}
