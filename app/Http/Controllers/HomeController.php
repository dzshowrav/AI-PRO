<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\FeatureSlide;
use App\Models\Plan;
use App\Models\StudyPrompt;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $plans = Plan::query()->orderBy('sort_order')->get();

        $slidesBySection = FeatureSlide::query()
            ->orderBy('sort_order')
            ->get()
            ->groupBy('section');

        $promptsByCategory = StudyPrompt::query()
            ->orderBy('sort_order')
            ->get()
            ->groupBy('category');

        $faqs = Faq::query()
            ->where('is_published', true)
            ->whereIn('page_scope', ['student', 'both'])
            ->orderBy('sort_order')
            ->get();

        return view('home', [
            'plans' => $plans,
            'visualizeSlides' => $slidesBySection->get('visualize', collect()),
            'studyToolSlides' => $slidesBySection->get('study_tools', collect()),
            'morePowerSlides' => $slidesBySection->get('more_power', collect()),
            'promptsByCategory' => $promptsByCategory,
            'faqs' => $faqs,
            'utm' => [
                'utm_source' => (string) $request->query('utm_source', ''),
                'utm_medium' => (string) $request->query('utm_medium', ''),
                'utm_campaign' => (string) $request->query('utm_campaign', ''),
                'landing_variant' => (string) $request->query('g1_landing_page', '75'),
            ],
        ]);
    }
}
