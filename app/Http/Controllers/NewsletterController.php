<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNewsletterRequest;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class NewsletterController extends Controller
{
    public function store(StoreNewsletterRequest $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validated();

        $subscriber = NewsletterSubscriber::query()->updateOrCreate(
            ['email' => Str::lower($validated['email'])],
            [
                'source_page' => $validated['source_page'] ?? 'plans',
                'region' => Str::upper($validated['region'] ?? 'US'),
                'subscribed_at' => now(),
            ]
        );

        $message = 'You are subscribed to AI Pro updates.';

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => $message,
                'email' => $subscriber->email,
            ], 201);
        }

        return back()->with('newsletter_status', $message);
    }
}
