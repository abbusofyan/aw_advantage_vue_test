<?php

namespace App\Actions;

use Lorisleiva\Actions\Concerns\AsAction;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Inertia\Inertia;
use Inertia\Response;

class EditProfile
{
    use AsAction;

    public function handle(): Response
    {
        return Inertia::render('Profile/Edit', [
            'mustVerifyEmail' => request()->user() instanceof MustVerifyEmail,
            'status' => session('status'),
        ]);
    }

    public function asController(): Response
    {
        return $this->handle();
    }
}
