<?php

namespace App;

use Inertia\Inertia;
use Inertia\ProvidesInertiaProperties;
use Inertia\RenderContext;

class DeferredProperties implements ProvidesInertiaProperties
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function toInertiaProperties(RenderContext $context): iterable
    {
        return [
            'deferred_in_class' => Inertia::defer(fn () => 'Hello from deferred in class'),
        ];
    }
}
