<?php

namespace App\Actions\Auth;

use Lorisleiva\Actions\Concerns\AsAction;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ShowPasswordResetForm
{
    use AsAction;

    public function handle(Request $request): Response
    {
        return Inertia::render('Auth/ResetPassword', [
            'email' => $request->email,
            'token' => $request->route('token'),
        ]);
    }

    public function asController(Request $request): Response
    {
        return $this->handle($request);
    }
}
