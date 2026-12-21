<?php

namespace Tests\Feature;

use App\Models\Plan;
use App\Models\StudentVerification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AiProSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_pages_render_successfully(): void
    {
        $this->get('/')->assertOk()->assertSee('AI Plus')->assertSee('AI Pro');
        $this->get('/ai-student?g1_landing_page=75')->assertOk()->assertSee('স্টুডেন্ট অফার পান');
        $this->get('/plans')->assertOk()->assertSee('Compare capabilities');
        $this->get('/verify?plan=pro')->assertOk()->assertSee('Verify your student status');
        $this->get('/terms')->assertOk();
        $this->get('/privacy')->assertOk();
        $this->get('/login')->assertOk();
        $this->get('/non-existent-page-check')->assertNotFound()->assertSee('Page not found');
    }

    public function test_api_endpoints_return_expected_json(): void
    {
        $this->getJson('/api/plans')
            ->assertOk()
            ->assertJsonCount(3, 'data');

        $this->getJson('/api/faqs?scope=student&q=eligible')
            ->assertOk()
            ->assertJsonStructure(['data' => [['id', 'question', 'answer']]]);

        $this->postJson('/api/verify/check-email', ['email' => 'student@mit.edu'])
            ->assertOk()
            ->assertJsonPath('data.instant_eligible', true);

        $this->postJson('/api/verify/check-email', ['email' => 'student@gmail.com'])
            ->assertOk()
            ->assertJsonPath('data.instant_eligible', false);
    }

    public function test_instant_academic_verification_passes_and_persists_utm(): void
    {
        $response = $this->post('/verify', [
            'full_name' => 'Maya Lin',
            'email' => 'maya.lin@stanford.edu',
            'university_name' => 'Stanford University',
            'date_of_birth' => '2004-05-10',
            'country_code' => 'US',
            'plan_slug' => 'pro',
            'terms_accepted' => '1',
            'utm_source' => 'google_search',
            'utm_medium' => 'web',
            'utm_campaign' => 'test_campaign',
            'landing_variant' => '75',
        ]);

        $verification = StudentVerification::query()->where('email', 'maya.lin@stanford.edu')->first();
        $this->assertNotNull($verification);
        $this->assertSame('verified', $verification->status);
        $this->assertSame('instant_domain', $verification->verification_method);
        $this->assertSame('google_search', $verification->utm_source);

        $response->assertRedirect(route('verify.show', $verification->reference_code));
        $this->get(route('verify.show', $verification->reference_code))
            ->assertOk()
            ->assertSee($verification->reference_code);
    }

    public function test_non_academic_email_requires_document_upload_and_queues_for_review(): void
    {
        Storage::fake('local');

        $this->post('/verify', [
            'full_name' => 'Tariq Ahmed',
            'email' => 'tariq@gmail.com',
            'university_name' => 'Dhaka College',
            'date_of_birth' => '2003-08-15',
            'country_code' => 'BD',
            'plan_slug' => 'pro',
            'terms_accepted' => '1',
        ])->assertSessionHasErrors('document');

        $file = UploadedFile::fake()->create('enrollment.pdf', 120, 'application/pdf');
        $this->post('/verify', [
            'full_name' => 'Tariq Ahmed',
            'email' => 'tariq@gmail.com',
            'university_name' => 'Dhaka College',
            'date_of_birth' => '2003-08-15',
            'country_code' => 'BD',
            'plan_slug' => 'pro',
            'terms_accepted' => '1',
            'document' => $file,
        ])->assertRedirect();

        $record = StudentVerification::query()->where('email', 'tariq@gmail.com')->firstOrFail();
        $this->assertSame('pending_review', $record->status);
        $this->assertSame('document_upload', $record->verification_method);
        Storage::disk('local')->assertExists($record->document_path);
    }

    public function test_newsletter_subscription_and_validation(): void
    {
        $this->post('/newsletter', ['email' => 'not-an-email'])
            ->assertSessionHasErrors('email');

        $this->postJson('/newsletter', [
            'email' => 'reader@mit.edu',
            'source_page' => 'plans',
        ])->assertCreated()->assertJsonPath('ok', true);
    }

    public function test_admin_can_filter_and_update_verification_status(): void
    {
        $this->get('/admin/verifications')->assertRedirect('/login');

        $admin = User::query()->where('email', 'admin@aipro.edu.local')->firstOrFail();
        $plan = Plan::query()->where('slug', 'pro')->firstOrFail();
        $record = StudentVerification::query()->create([
            'reference_code' => 'AIPRO-TEST-9999',
            'plan_id' => $plan->id,
            'full_name' => 'Test Applicant',
            'email' => 'applicant@example.org',
            'university_name' => 'Test University',
            'date_of_birth' => '2002-01-01',
            'country_code' => 'US',
            'verification_method' => 'document_upload',
            'status' => 'pending_review',
        ]);

        $this->actingAs($admin)
            ->get('/admin/verifications?q=AIPRO-TEST-9999&status=pending_review')
            ->assertOk()
            ->assertSee('Test Applicant');

        $this->actingAs($admin)
            ->patch(route('admin.verifications.update', $record), ['status' => 'verified'])
            ->assertRedirect();

        $this->assertSame('verified', $record->fresh()->status);
    }
}
