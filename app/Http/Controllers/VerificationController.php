<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVerificationRequest;
use App\Models\Plan;
use App\Models\StudentVerification;
use App\Services\AcademicDomainChecker;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class VerificationController extends Controller
{
    public function __construct(private readonly AcademicDomainChecker $domainChecker) {}

    public function create(Request $request): View
    {
        $plans = Plan::query()->orderBy('sort_order')->get();
        $selectedSlug = (string) $request->query('plan', 'pro');
        if (! $plans->contains('slug', $selectedSlug)) {
            $selectedSlug = 'pro';
        }

        return view('verify', [
            'plans' => $plans,
            'selectedSlug' => $selectedSlug,
            'utm' => [
                'utm_source' => (string) $request->query('utm_source', ''),
                'utm_medium' => (string) $request->query('utm_medium', ''),
                'utm_campaign' => (string) $request->query('utm_campaign', ''),
                'landing_variant' => (string) $request->query('g1_landing_page', '75'),
            ],
        ]);
    }

    public function store(StoreVerificationRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $plan = Plan::query()->where('slug', $validated['plan_slug'])->firstOrFail();

        $check = $this->domainChecker->classifyEmail($validated['email']);
        $isInstant = $check['instant_eligible'];

        if (! $isInstant && ! $request->hasFile('document')) {
            return back()
                ->withInput()
                ->withErrors([
                    'document' => 'Please attach a PDF, JPG, or PNG enrollment document because your email domain is not auto-recognized.',
                ]);
        }

        $documentDisk = null;
        $documentPath = null;
        $documentOriginalName = null;

        if ($request->hasFile('document')) {
            $file = $request->file('document');
            $documentOriginalName = $file->getClientOriginalName();
            $useS3 = filled(config('filesystems.disks.s3.bucket'))
                && filled(config('filesystems.disks.s3.key'))
                && filled(config('filesystems.disks.s3.secret'));

            $documentDisk = $useS3 ? 's3' : 'local';
            $documentPath = Storage::disk($documentDisk)->putFile('verifications', $file);
        }

        $referenceCode = 'AIPRO-'.Str::upper(Str::random(4)).'-'.random_int(1000, 9999);

        $verification = StudentVerification::query()->create([
            'reference_code' => $referenceCode,
            'user_id' => $request->user()?->id,
            'plan_id' => $plan->id,
            'full_name' => $validated['full_name'],
            'email' => Str::lower($validated['email']),
            'university_name' => $validated['university_name'],
            'university_domain' => $check['domain'],
            'date_of_birth' => $validated['date_of_birth'],
            'country_code' => Str::upper($validated['country_code']),
            'verification_method' => $isInstant ? 'instant_domain' : 'document_upload',
            'status' => $isInstant ? 'verified' : 'pending_review',
            'document_disk' => $documentDisk,
            'document_path' => $documentPath,
            'document_original_name' => $documentOriginalName,
            'ip_address' => $request->ip(),
            'utm_source' => $validated['utm_source'] ?? null,
            'utm_medium' => $validated['utm_medium'] ?? null,
            'utm_campaign' => $validated['utm_campaign'] ?? null,
            'landing_variant' => $validated['landing_variant'] ?? '75',
            'verified_at' => $isInstant ? now() : null,
        ]);

        return redirect()
            ->route('verify.show', $verification->reference_code)
            ->with('status_message', $isInstant
                ? 'Your student status was verified instantly!'
                : 'Your enrollment proof was received and queued for review.');
    }

    public function show(string $reference): View
    {
        $verification = StudentVerification::query()
            ->with('plan')
            ->where('reference_code', Str::upper($reference))
            ->firstOrFail();

        return view('verify-status', [
            'verification' => $verification,
        ]);
    }
}
