<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use App\Models\StudentVerification;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class VerificationAdminController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', 'all');

        $verifications = StudentVerification::query()
            ->with('plan')
            ->when($search !== '', function ($query) use ($search): void {
                $like = '%'.strtolower($search).'%';
                $query->where(function ($sub) use ($like): void {
                    $sub->whereRaw('LOWER(full_name) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(email) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(university_name) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(reference_code) LIKE ?', [$like]);
                });
            })
            ->when(in_array($status, ['verified', 'pending_review', 'rejected'], true), function ($query) use ($status): void {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $counts = [
            'total' => StudentVerification::query()->count(),
            'verified' => StudentVerification::query()->where('status', 'verified')->count(),
            'pending_review' => StudentVerification::query()->where('status', 'pending_review')->count(),
            'subscribers' => NewsletterSubscriber::query()->count(),
        ];

        return view('admin.verifications', [
            'verifications' => $verifications,
            'counts' => $counts,
            'search' => $search,
            'statusFilter' => $status,
        ]);
    }

    public function update(Request $request, StudentVerification $verification): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:verified,pending_review,rejected'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $verification->update([
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? $verification->notes,
            'verified_at' => $validated['status'] === 'verified' ? ($verification->verified_at ?? now()) : null,
        ]);

        return back()->with('admin_status', "Updated {$verification->reference_code} to {$validated['status']}.");
    }
}
