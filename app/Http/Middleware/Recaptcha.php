<?php

namespace App\Http\Middleware;

use Closure;
use ReCaptcha\ReCaptcha as GoogleReCaptcha;

class Recaptcha
{
    public function handle($request, Closure $next)
    {
        $recaptcha = new GoogleReCaptcha(config('services.recaptcha.secret'));
        $response = $recaptcha->verify($request->input('g-recaptcha-response'), $request->ip());

        if (!$response->isSuccess()) {
            return response()->json(['error' => 'reCAPTCHA verification failed.'], 422);
        }

        return $next($request);
    }
}