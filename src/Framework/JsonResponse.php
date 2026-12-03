<?php

namespace App\Framework;

use Symfony\Component\HttpFoundation\JsonResponse as JsonResponseBase;

class JsonResponse extends JsonResponseBase
{
    protected function update(): static
    {
        parent::update();
        return $this->setContent($this->getContent() . "\n");
    }
}
