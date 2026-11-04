<?php

namespace Softmedia\RouteAnnotation\Tests\Fixtures;

use Softmedia\RouteAnnotation\Attributes\Fallback;
use Softmedia\RouteAnnotation\Attributes\Get;
use Softmedia\RouteAnnotation\Attributes\Post;
use Softmedia\RouteAnnotation\Attributes\ScopeBindings;
use Softmedia\RouteAnnotation\Attributes\WhereAlpha;
use Softmedia\RouteAnnotation\Attributes\WhereAlphaNumeric;
use Softmedia\RouteAnnotation\Attributes\WhereUlid;
use Softmedia\RouteAnnotation\Attributes\WhereUuid;

class SpecialRoutesController
{
    #[Get('/wizard/step-1', name: 'wizard.step1')]
    #[Post('/wizard/step-1')]
    public function wizardStep1(): string
    {
        return 'step 1';
    }

    #[Get('/items/{uuid}')]
    #[WhereUuid('uuid')]
    public function byUuid(string $uuid): string
    {
        return $uuid;
    }

    #[Get('/tokens/{ulid}')]
    #[WhereUlid('ulid')]
    public function byUlid(string $ulid): string
    {
        return $ulid;
    }

    #[Get('/slugs/{slug}')]
    #[WhereAlpha('slug')]
    public function byAlpha(string $slug): string
    {
        return $slug;
    }

    #[Get('/codes/{code}')]
    #[WhereAlphaNumeric('code')]
    #[ScopeBindings]
    public function byAlphaNumeric(string $code): string
    {
        return $code;
    }

    #[Fallback]
    public function missing(): string
    {
        return '404 not found';
    }
}
