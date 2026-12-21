<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Plan;
use Illuminate\Contracts\View\View;

class PlanController extends Controller
{
    public function index(): View
    {
        $plans = Plan::query()->orderBy('sort_order')->get();

        $faqs = Faq::query()
            ->where('is_published', true)
            ->whereIn('page_scope', ['plans', 'both'])
            ->orderBy('sort_order')
            ->get();

        $matrix = [
            ['feature' => 'Core reasoning chat', 'plus' => 'Expanded', 'pro' => 'Priority', 'ultra' => 'Maximum'],
            ['feature' => 'Interactive visualizations', 'plus' => 'Standard', 'pro' => 'Unlimited', 'ultra' => 'Unlimited'],
            ['feature' => 'Deep research reports', 'plus' => '10 / mo', 'pro' => 'Unlimited', 'ultra' => 'Unlimited + API'],
            ['feature' => 'Live voice study sessions', 'plus' => 'Limited', 'pro' => 'Included', 'ultra' => 'Priority lane'],
            ['feature' => 'Audio study overviews', 'plus' => '20 / mo', 'pro' => 'Unlimited', 'ultra' => 'Unlimited HD'],
            ['feature' => 'Autonomous coding agents', 'plus' => '—', 'pro' => 'Starter', 'ultra' => 'Full suite'],
            ['feature' => 'Cloud storage', 'plus' => '400 GB', 'pro' => '2 TB', 'ultra' => '10 TB'],
            ['feature' => 'Student 1-year promo', 'plus' => '$0 / yr', 'pro' => '$0 / yr', 'ultra' => '$24.99 / mo'],
        ];

        return view('plans', [
            'plans' => $plans,
            'faqs' => $faqs,
            'matrix' => $matrix,
        ]);
    }
}
