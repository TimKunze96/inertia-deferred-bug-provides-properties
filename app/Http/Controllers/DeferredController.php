<?php

namespace App\Http\Controllers;

use App\DeferredProperties;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DeferredController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        return Inertia::render('DeferredTest', [
            'deferred_in_props' => Inertia::defer(fn () => 'Hello from deferred in props'),
            new DeferredProperties,
        ]);
    }
}
