<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\Plan;
use App\Services\AcademicDomainChecker;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CatalogApiController extends Controller
{
    public function plans(): JsonResponse
    {
        return response()->json([
            'data' => Plan::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function faqs(Request $request): JsonResponse
    {
        $scope = (string) $request->query('scope', 'both');
        $query = trim((string) $request->query('q', ''));

        $items = Faq::query()
            ->where('is_published', true)
            ->when(in_array($scope, ['student', 'plans'], true), function ($builder) use ($scope): void {
                $builder->whereIn('page_scope', [$scope, 'both']);
            })
            ->when($query !== '', function ($builder) use ($query): void {
                $like = '%'.strtolower($query).'%';
                $builder->where(function ($sub) use ($like): void {
                    $sub->whereRaw('LOWER(question) LIKE ?', [$like])
                        ->orWhereRaw('LOWER(answer) LIKE ?', [$like]);
                });
            })
            ->orderBy('sort_order')
            ->get();

        return response()->json(['data' => $items]);
    }

    public function checkEmail(Request $request, AcademicDomainChecker $checker): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email:rfc', 'max:160'],
        ]);

        return response()->json([
            'data' => $checker->classifyEmail($validated['email']),
        ]);
    }
}
