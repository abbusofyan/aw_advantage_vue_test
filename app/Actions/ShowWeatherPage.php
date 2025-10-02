<?php

namespace App\Actions;

use Lorisleiva\Actions\Concerns\AsAction;
use Inertia\Inertia;
use Inertia\Response;

class ShowWeatherPage
{
    use AsAction;

    public function handle(): Response
    {
        return Inertia::render('Weather/Index');
    }

    public function asController(): Response
    {
        return $this->handle();
    }
}
