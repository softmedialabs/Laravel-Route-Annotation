<?php

namespace Softmedia\RouteAnnotation\Tests\Fixtures;

use Softmedia\RouteAnnotation\Attributes\Get;

abstract class AbstractController
{
    #[Get('/ignored')]
    public function ignored(): string
    {
        return 'should not be registered';
    }
}
