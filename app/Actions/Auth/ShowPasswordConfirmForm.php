<?php

namespace App\Actions\Auth;

use Lorisleiva\Actions\Concerns\AsAction;
use Inertia\Inertia;
use Inertia\Response;

class ShowPasswordConfirmForm
{
    use AsAction;

    public function handle(): Response
    {
        return Inertia::render('Auth/ConfirmPassword');
    }

    public function asController(): Response
    {
        return $this->handle();
    }
}
