<?php

namespace App\Twig\Components;

use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent]
class LiveLimit
{
    use DefaultActionTrait;

    #[LiveProp(writable: true, url: true)]
    public int $limit = 5;
}
