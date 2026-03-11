<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;

class VerifyEmailController extends Controller
{
    /**
     * Mark the authenticated user's email address as verified.
     */
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
    {
        // 1. If already verified, move on immediately
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard', absolute: false).'?verified=1');
        }

        // 2. Perform the update and trigger the event if successful
        if ($request->user()->markEmailAsVerified()) {
            event(new Verified($request->user()));
            Log::info('User email verified successfully', ['user_id' => $request->user()->id]);
        }

        return redirect()->intended(route('dashboard', absolute: false).'?verified=1');
    }
}
