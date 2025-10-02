<?php

namespace App\Actions\Auth;

use Lorisleiva\Actions\Concerns\AsAction;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SendEmailVerificationNotification
{
    use AsAction;

    public function handle(Request $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(RouteServiceProvider::HOME);
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', 'verification-link-sent');
    }

    public function asController(Request $request): RedirectResponse
    {
        return $this->handle($request);
    }
}
