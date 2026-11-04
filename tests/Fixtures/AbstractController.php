<?php

namespace SoftmediaLabs\RouteAnnotation\Tests\Fixtures;

use SoftmediaLabs\RouteAnnotation\Attributes\Get;

abstract class AbstractController
{
    #[Get('/ignored')]
    public function ignored(): string
    {
        return 'should not be registered';
    }
}
