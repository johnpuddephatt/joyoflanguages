<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class NewsletterController extends Controller
{
    /**
     * Proxy a ConvertKit form subscription server-side so the request is
     * first-party and isn't blocked by tracker blockers (DuckDuckGo, uBlock,
     * Brave, Firefox ETP). Also keeps the API key off the front end.
     */
    public function subscribe(Request $request)
    {
        $validated = $request->validate([
            'form_id' => ['required', 'regex:/^[A-Za-z0-9-]+$/'],
            'email' => ['required', 'email'],
            'first_name' => ['nullable', 'string', 'max:255'],
            'tags' => ['array'],
            'tags.*' => ['integer'],
            'turnstile_token' => ['nullable', 'string'],
        ]);

        if (! $this->passesTurnstile($request->input('turnstile_token'), $request->ip())) {
            // Same shape as a ConvertKit error so the front end shows it.
            return response()->json([
                'error' => 'Verification failed',
                'message' => 'We couldn’t verify you’re human. Please try again.',
            ], 422);
        }

        $response = Http::acceptJson()->asJson()->post(
            "https://api.convertkit.com/v3/forms/{$validated['form_id']}/subscribe",
            array_merge(
                [
                    'api_key' => config('services.convertkit.api_key'),
                    'email' => $validated['email'],
                    'tags' => $validated['tags'] ?? [],
                ],
                // Only sent when given, so a blank field can't affect a name
                // ConvertKit already holds for this subscriber.
                filled($validated['first_name'] ?? null)
                    ? ['first_name' => $validated['first_name']]
                    : []
            )
        );

        // Relay ConvertKit's JSON/status so the existing front-end logic
        // (json.error, json.subscription.state) keeps working unchanged.
        return response()->json($response->json(), $response->status());
    }

    /**
     * Verify a Cloudflare Turnstile token. Tokens are single-use and expire
     * after 5 minutes. If no secret is configured (e.g. local dev) the check
     * is skipped.
     */
    protected function passesTurnstile(?string $token, ?string $ip): bool
    {
        $secret = config('services.turnstile.secret_key');

        if (! $secret) {
            return true;
        }

        if (! $token) {
            return false;
        }

        try {
            $response = Http::asForm()
                ->timeout(10)
                ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                    'secret' => $secret,
                    'response' => $token,
                    'remoteip' => $ip,
                ]);
        } catch (\Throwable $e) {
            report($e);

            return false;
        }

        return (bool) $response->json('success');
    }

    /**
     * Proxy ConvertKit's form-visit tracking ping (analytics only).
     */
    public function visit(Request $request)
    {
        $validated = $request->validate([
            'form_id' => ['required', 'regex:/^[A-Za-z0-9-]+$/'],
        ]);

        Http::acceptJson()->asJson()->post(
            "https://app.convertkit.com/forms/{$validated['form_id']}/visit"
        );

        return response()->json(['ok' => true]);
    }
}
