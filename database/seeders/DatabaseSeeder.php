<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\FeatureSlide;
use App\Models\Plan;
use App\Models\StudentVerification;
use App\Models\StudyPrompt;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@aipro.edu.local'],
            [
                'name' => 'AI Pro Reviewer',
                'role' => 'admin',
                'password' => Hash::make(env('SEED_ADMIN_PASSWORD', 'ChangeMe!2026')),
                'email_verified_at' => now(),
            ]
        );

        $plans = [
            [
                'slug' => 'plus',
                'name' => 'AI Plus',
                'model_badge' => 'Core Reasoning Model',
                'tagline' => 'Essential study tools and expanded daily AI limits to keep coursework moving.',
                'badge' => null,
                'monthly_price' => 4.99,
                'annual_price' => 49.99,
                'student_price' => 0.00,
                'currency' => 'USD',
                'storage_label' => '400 GB cloud storage',
                'is_featured' => false,
                'sort_order' => 1,
                'features' => [
                    'Higher daily limits across core study chat',
                    'Upload PDFs, slides & lecture transcripts up to 200 pages',
                    'Instant practice quizzes & smart flashcards',
                    '400 GB shared cloud storage for notes & projects',
                    'Sync notes across web and mobile browser',
                ],
                'cta_label' => 'Get AI Plus',
                'terms_note' => 'Free for 12 months with verified student email; $4.99/mo after.',
            ],
            [
                'slug' => 'pro',
                'name' => 'AI Pro',
                'model_badge' => 'Pro Reasoning Engine',
                'tagline' => 'All-in-one academic upgrade with frontier reasoning, voice tutoring, and massive storage.',
                'badge' => 'Student Offer: 1 Year Free',
                'monthly_price' => 19.99,
                'annual_price' => 199.99,
                'student_price' => 0.00,
                'currency' => 'USD',
                'storage_label' => '2 TB cloud storage',
                'is_featured' => true,
                'sort_order' => 2,
                'features' => [
                    'Everything in AI Plus, plus priority Pro reasoning',
                    'Unlimited interactive visualizations & deep research reports',
                    'Live voice study sessions with real-time follow-ups',
                    'Audio study overviews generated from uploaded textbooks',
                    '2 TB encrypted cloud storage for research & media',
                    'Inline writing assistant for essays, resumes & citations',
                    'Extended coding sandbox & project architecture helpers',
                ],
                'cta_label' => 'Claim free student plan',
                'terms_note' => 'Eligible higher-ed students 18+. Re-verification or standard billing applies after 12 months.',
            ],
            [
                'slug' => 'ultra',
                'name' => 'AI Ultra',
                'model_badge' => 'Autonomous Frontier Suite',
                'tagline' => 'Maximum compute headroom, autonomous coding agents, and team research workspaces.',
                'badge' => 'Power Users',
                'monthly_price' => 99.99,
                'annual_price' => 999.99,
                'student_price' => 24.99,
                'currency' => 'USD',
                'storage_label' => '10 TB cloud storage',
                'is_featured' => false,
                'sort_order' => 3,
                'features' => [
                    'Highest rate limits across every reasoning & media model',
                    'Autonomous multi-file code review & ship workflows',
                    'Early preview access to experimental research labs',
                    'High-definition creative image, diagram & clip studio',
                    '10 TB cloud storage with version history & snapshots',
                    'Dedicated study cohort workspace for up to 5 members',
                ],
                'cta_label' => 'Explore AI Ultra',
                'terms_note' => 'Discounted student rate requires active university verification.',
            ],
        ];

        $planModels = [];
        foreach ($plans as $planData) {
            $planModels[$planData['slug']] = Plan::query()->updateOrCreate(
                ['slug' => $planData['slug']],
                $planData
            );
        }

        FeatureSlide::query()->truncate();
        $slides = [
            // Visualize (5 slides)
            ['section' => 'visualize', 'sort_order' => 1, 'badge' => '3D Orbital Model', 'title' => 'See complex systems in motion', 'description' => 'Explore planetary orbits, physics vectors, and biological pathways as crisp interactive visual breakdowns instead of static paragraphs.', 'image_path' => '/images/feature-visualize.jpg', 'meta' => ['tag' => 'Physics & Astronomy', 'metric' => 'Interactive 360°']],
            ['section' => 'visualize', 'sort_order' => 2, 'badge' => 'Step-by-Step Solver', 'title' => 'Break down multi-step equations', 'description' => 'Watch calculus integrals, linear algebra matrices, and chemical balancing unfold line by line with plain-language reasoning beside every step.', 'image_path' => '/images/hero-showcase.jpg', 'meta' => ['tag' => 'STEM Foundations', 'metric' => 'Guided proofs']],
            ['section' => 'visualize', 'sort_order' => 3, 'badge' => 'Concept Graphs', 'title' => 'Map relationships across chapters', 'description' => 'Turn sprawling lecture notes into connected cause-and-effect timelines and visual mind maps tailored to your syllabus.', 'image_path' => '/images/feature-notebook.jpg', 'meta' => ['tag' => 'History & Econ', 'metric' => 'Auto-linked']],
            ['section' => 'visualize', 'sort_order' => 4, 'badge' => 'Data Narratives', 'title' => 'Turn raw lab tables into insights', 'description' => 'Upload CSV lab sheets to highlight outliers, verify hypotheses, and generate clean charts ready for lab reports.', 'image_path' => '/images/feature-live.jpg', 'meta' => ['tag' => 'Lab Analytics', 'metric' => 'CSV / XLSX']],
            ['section' => 'visualize', 'sort_order' => 5, 'badge' => 'Code Flowcharts', 'title' => 'Trace algorithms visually', 'description' => 'Inspect recursion trees, graph traversals, and memory stacks dynamically while preparing for technical interviews.', 'image_path' => '/images/hero-showcase.jpg', 'meta' => ['tag' => 'Computer Science', 'metric' => 'Live trace']],

            // Study Tools (4 slides)
            ['section' => 'study_tools', 'sort_order' => 1, 'badge' => 'Unified Hub', 'title' => 'Student Hub', 'description' => 'Keep every syllabus, reading packet, and deadline organized in one distraction-free study workspace backed by 2 TB of cloud storage.', 'image_path' => '/images/feature-notebook.jpg', 'meta' => ['accent' => '#E8F0FE']],
            ['section' => 'study_tools', 'sort_order' => 2, 'badge' => 'Adaptive Drills', 'title' => 'Custom Quizzes', 'description' => 'Generate timed multiple-choice and short-answer mock exams directly from your own lecture slides, complete with mastery tracking.', 'image_path' => '/images/hero-showcase.jpg', 'meta' => ['accent' => '#EEF2FF']],
            ['section' => 'study_tools', 'sort_order' => 3, 'badge' => 'Listen On The Go', 'title' => 'Audio Overviews', 'description' => 'Convert dense academic papers into clear, natural podcast-style summaries so you can review key ideas while commuting.', 'image_path' => '/images/feature-live.jpg', 'meta' => ['accent' => '#F0F9FF']],
            ['section' => 'study_tools', 'sort_order' => 4, 'badge' => 'Spaced Repetition', 'title' => 'Smart Flashcards', 'description' => 'Automatically extract definitions, formulas, and citations from uploaded PDFs into spaced-repetition decks tuned to your exam date.', 'image_path' => '/images/feature-visualize.jpg', 'meta' => ['accent' => '#F5F3FF']],

            // More Power (3 slides)
            ['section' => 'more_power', 'sort_order' => 1, 'badge' => 'Real-Time Voice', 'title' => 'Live Study Sessions', 'description' => 'Talk through tough seminar topics out loud, interrupt naturally when something feels unclear, and practice oral presentations hands-free.', 'image_path' => '/images/feature-live.jpg', 'meta' => ['accent' => '#F4F7FC']],
            ['section' => 'more_power', 'sort_order' => 2, 'badge' => 'Source-Cited Briefs', 'title' => 'Deep Research Mode', 'description' => 'Plan multi-angle literature reviews that gather peer-reviewed concepts, compare viewpoints, and assemble structured outlines with citations.', 'image_path' => '/images/feature-visualize.jpg', 'meta' => ['accent' => '#0B0D14']],
            ['section' => 'more_power', 'sort_order' => 3, 'badge' => 'Seamless Flow', 'title' => 'Document & Slide Sync', 'description' => 'Draft sharper arguments, polish citations, and turn raw bullet notes into structured slide decks without switching tabs.', 'image_path' => '/images/feature-notebook.jpg', 'meta' => ['accent' => '#EEF4FF']],
        ];
        foreach ($slides as $slide) {
            FeatureSlide::query()->create($slide);
        }

        StudyPrompt::query()->truncate();
        $prompts = [
            ['category' => 'homework', 'sort_order' => 1, 'category_title' => 'Homework Help', 'category_description' => 'Upload a problem set or reading excerpt and get guided step-by-step explanations that help you actually master the concept.', 'prompt_text' => 'Walk me through this calculus integration problem step by step', 'sample_response' => "Step 1: Identify the substitution u = x^2 + 1 so du = 2x dx.\nStep 2: Rewrite the integral in terms of u: (1/2) ∫ u^(3) du.\nStep 3: Apply the power rule to get (1/8) u^4 + C.\nStep 4: Substitute back: (1/8)(x^2 + 1)^4 + C."],
            ['category' => 'homework', 'sort_order' => 2, 'category_title' => 'Homework Help', 'category_description' => 'Upload a problem set or reading excerpt and get guided step-by-step explanations that help you actually master the concept.', 'prompt_text' => 'Explain the historical significance of this primary source excerpt', 'sample_response' => "Context: Written during rapid industrial expansion, this letter reflects shifting attitudes toward labor standards.\nKey claim: The author links municipal infrastructure directly to public literacy.\nEssay angle: Compare this rhetoric with parliamentary reports from the same decade."],
            ['category' => 'homework', 'sort_order' => 3, 'category_title' => 'Homework Help', 'category_description' => 'Upload a problem set or reading excerpt and get guided step-by-step explanations that help you actually master the concept.', 'prompt_text' => 'Run a deep research brief on solid-state battery electrolytes', 'sample_response' => "Research Plan:\n1. Compare sulfide, oxide, and polymer electrolyte conductivity.\n2. Summarize dendrite suppression mechanisms.\n3. Highlight manufacturing bottlenecks reported in recent reviews.\n4. Output a 1-page citation-ready comparison matrix."],
            ['category' => 'homework', 'sort_order' => 4, 'category_title' => 'Homework Help', 'category_description' => 'Upload a problem set or reading excerpt and get guided step-by-step explanations that help you actually master the concept.', 'prompt_text' => 'Explain DNA replication forks in plain language with an analogy', 'sample_response' => "Think of the double helix as a zipper:\n• Helicase is the slider pulling both sides apart.\n• Leading strand builds continuously in one smooth pass.\n• Lagging strand stitches short segments (Okazaki fragments) that DNA ligase seals together."],

            ['category' => 'exam_prep', 'sort_order' => 1, 'category_title' => 'Exam Prep', 'category_description' => 'Drop in lecture slides, past exams, or textbooks to generate tailored study guides, mock quizzes, and audio recaps.', 'prompt_text' => 'Create a 10-question practice quiz from my week 6 lecture notes', 'sample_response' => "Q1 [Concept]: Which condition triggers market equilibrium shift?\nQ2 [Applied]: Given elasticity -1.8, estimate revenue impact after a 5% price cut.\nTip: Toggle Answer Key mode after completing all 10 questions to review weak topics."],
            ['category' => 'exam_prep', 'sort_order' => 2, 'category_title' => 'Exam Prep', 'category_description' => 'Drop in lecture slides, past exams, or textbooks to generate tailored study guides, mock quizzes, and audio recaps.', 'prompt_text' => 'Quiz me orally on cognitive psychology theories', 'sample_response' => "Ready for rapid recall! Round 1:\nIn working memory theory, which component coordinates visual and verbal information simultaneously?\nReply with your reasoning and I will grade accuracy and depth."],
            ['category' => 'exam_prep', 'sort_order' => 3, 'category_title' => 'Exam Prep', 'category_description' => 'Drop in lecture slides, past exams, or textbooks to generate tailored study guides, mock quizzes, and audio recaps.', 'prompt_text' => 'Build a 7-day study schedule from these three exam syllabi', 'sample_response' => "Day 1–2: High-weight core theorems + active recall flashcards.\nDay 3–4: Mixed past-paper sections under 45-minute timer.\nDay 5–6: Weak-area repair sessions + peer explanation drills.\nDay 7: Light formula sheet scan & rest."],
            ['category' => 'exam_prep', 'sort_order' => 4, 'category_title' => 'Exam Prep', 'category_description' => 'Drop in lecture slides, past exams, or textbooks to generate tailored study guides, mock quizzes, and audio recaps.', 'prompt_text' => 'Turn this research report into a 5-minute audio overview script', 'sample_response' => "Host A: Today we break down why renewable microgrids cut rural outage time in half.\nHost B: The surprising metric isn't battery size—it's predictive load balancing across neighbors.\nLet's unpack the three takeaways you need for Friday's seminar."],

            ['category' => 'writing', 'sort_order' => 1, 'category_title' => 'Writing & Career', 'category_description' => 'Move from blank page to polished draft faster—refine thesis clarity, format citations, and prep standout career materials.', 'prompt_text' => 'Tighten my thesis statement and suggest stronger structure', 'sample_response' => "Current focus: Broad summary of urban transit.\nRefined thesis: 'Expanding dedicated bus lanes lowers peak-hour emissions faster than subway extensions because corridor deployment completes within two budget cycles.'"],
            ['category' => 'writing', 'sort_order' => 2, 'category_title' => 'Writing & Career', 'category_description' => 'Move from blank page to polished draft faster—refine thesis clarity, format citations, and prep standout career materials.', 'prompt_text' => 'Tailor my resume bullets for a junior backend engineer role', 'sample_response' => "Before: Worked on REST APIs for student club website.\nAfter: Built 12 authenticated REST endpoints in Laravel & Postgres serving 1,400+ campus users with sub-120ms median latency."],
            ['category' => 'writing', 'sort_order' => 3, 'category_title' => 'Writing & Career', 'category_description' => 'Move from blank page to polished draft faster—refine thesis clarity, format citations, and prep standout career materials.', 'prompt_text' => 'Make this internship cover letter sound confident and concise', 'sample_response' => "Opened with a concrete shipped project instead of generic passion statements, trimmed filler phrases by 34%, and aligned paragraph two directly to the team's reliability goals."],
            ['category' => 'writing', 'sort_order' => 4, 'category_title' => 'Writing & Career', 'category_description' => 'Move from blank page to polished draft faster—refine thesis clarity, format citations, and prep standout career materials.', 'prompt_text' => 'Outline a portfolio landing page for our student design club', 'sample_response' => "Sections: 1) Bold mission hero + upcoming showcase RSVP, 2) Filterable project grid (UI, Motion, Print), 3) Member spotlight stories, 4) Open studio contact sheet."],
        ];
        foreach ($prompts as $prompt) {
            StudyPrompt::query()->create($prompt);
        }

        Faq::query()->truncate();
        $faqs = [
            ['page_scope' => 'both', 'sort_order' => 1, 'is_published' => true, 'question' => 'Who is eligible for the AI Pro student offer?', 'answer' => 'Students aged 18 or older currently enrolled at an accredited college or university in a supported region can apply. Verification accepts an instant academic email (.edu, .ac.*, etc.) or a recent enrollment proof document.'],
            ['page_scope' => 'student', 'sort_order' => 2, 'is_published' => true, 'question' => 'What is included in the free 1-year AI Pro student plan?', 'answer' => 'You get priority Pro reasoning models, interactive visualizations, personalized study notebooks, live voice study sessions, deep research briefs, custom quizzes, audio overviews, and 2 TB of encrypted cloud storage for 12 full months at $0.'],
            ['page_scope' => 'student', 'sort_order' => 3, 'is_published' => true, 'question' => 'How does student verification work?', 'answer' => 'Submit your name, university, date of birth, and academic email on the verification page. Recognized academic domains are approved instantly. If your school uses a custom domain, upload a dated tuition receipt, schedule, or student ID for review within 24–48 hours.'],
            ['page_scope' => 'student', 'sort_order' => 4, 'is_published' => true, 'question' => 'What happens after the 12-month student trial ends?', 'answer' => 'Before your trial expires, we send clear email reminders. You can either re-verify active student enrollment, switch to a free tier, or let the plan continue at the standard monthly rate. You can cancel any time in settings.'],
            ['page_scope' => 'both', 'sort_order' => 5, 'is_published' => true, 'question' => 'Can I cancel or change my plan anytime?', 'answer' => 'Yes. Upgrades apply immediately, downgrades take effect at the next billing cycle, and cancelling turns off auto-renewal while preserving your access through the end of the active period.'],
            ['page_scope' => 'plans', 'sort_order' => 6, 'is_published' => true, 'question' => 'What is the difference between AI Plus, AI Pro, and AI Ultra?', 'answer' => 'AI Plus covers everyday coursework with 400 GB storage. AI Pro adds frontier reasoning, live voice tutoring, deep research, and 2 TB storage (free for eligible students for 1 year). AI Ultra targets heavy engineering, autonomous coding agents, and 10 TB team workspaces.'],
            ['page_scope' => 'plans', 'sort_order' => 7, 'is_published' => true, 'question' => 'Is my uploaded coursework private?', 'answer' => 'Uploaded enrollment documents are stored privately in encrypted S3-compatible object storage (Supabase Storage) and accessed only by authorized reviewers during verification.'],
            ['page_scope' => 'plans', 'sort_order' => 8, 'is_published' => true, 'question' => 'Are annual plans cheaper than monthly billing?', 'answer' => 'Yes. Annual billing saves roughly 17% compared to paying month-to-month across AI Plus, AI Pro, and AI Ultra. Use the Monthly / Annual toggle on the plans section to compare side by side.'],
            ['page_scope' => 'student', 'sort_order' => 9, 'is_published' => true, 'question' => 'What if my university is not listed or my domain is not recognized?', 'answer' => 'Choose the Document Upload path inside the verification form and attach a clear PDF, JPG, or PNG showing your name, institution name, and a current academic term date. Our review team processes manual submissions within 24–48 hours.'],
            ['page_scope' => 'both', 'sort_order' => 10, 'is_published' => true, 'question' => 'Can I share my storage or plan features with a family group?', 'answer' => 'Standard consumer AI Plus, Pro, and Ultra plans allow sharing cloud storage with up to 5 members. Promotional single-seat student trials apply solely to the verified individual student account.'],
        ];
        foreach ($faqs as $faq) {
            Faq::query()->create($faq);
        }

        if (StudentVerification::query()->count() === 0) {
            StudentVerification::query()->create([
                'reference_code' => 'AIPRO-DEMO-1001',
                'user_id' => $admin->id,
                'plan_id' => $planModels['pro']->id,
                'full_name' => 'Amina Rahman',
                'email' => 'amina.rahman@stanford.edu',
                'university_name' => 'Stanford University',
                'university_domain' => 'stanford.edu',
                'date_of_birth' => '2004-03-14',
                'country_code' => 'US',
                'verification_method' => 'instant_domain',
                'status' => 'verified',
                'verified_at' => now()->subDays(2),
                'landing_variant' => '75',
                'utm_source' => 'seed',
            ]);

            StudentVerification::query()->create([
                'reference_code' => 'AIPRO-DEMO-1002',
                'plan_id' => $planModels['pro']->id,
                'full_name' => 'Rafiul Hasan',
                'email' => 'rafiul.hasan@example-college.org',
                'university_name' => 'Northbridge Institute of Technology',
                'university_domain' => 'example-college.org',
                'date_of_birth' => '2003-11-02',
                'country_code' => 'BD',
                'verification_method' => 'document_upload',
                'status' => 'pending_review',
                'document_original_name' => 'spring-enrollment-letter.pdf',
                'landing_variant' => '75',
                'utm_source' => 'seed',
            ]);

            StudentVerification::query()->create([
                'reference_code' => 'AIPRO-DEMO-1003',
                'plan_id' => $planModels['ultra']->id,
                'full_name' => 'Clara Jensen',
                'email' => 'c.jensen@ox.ac.uk',
                'university_name' => 'University of Oxford',
                'university_domain' => 'ox.ac.uk',
                'date_of_birth' => '2002-07-22',
                'country_code' => 'GB',
                'verification_method' => 'instant_domain',
                'status' => 'verified',
                'verified_at' => now()->subDay(),
                'landing_variant' => '75',
                'utm_source' => 'seed',
            ]);
        }
    }
}
