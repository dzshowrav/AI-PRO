<?php

namespace Tests\Feature;

use Tests\TestCase;

class AiProSiteTest extends TestCase
{
    public function test_student_offer_page_renders_all_three_cards(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('AI Plus')
            ->assertSee('AI Pro')
            ->assertSee('Video Lite')
            ->assertSee('Video Premium')
            ->assertSee('স্টুডেন্ট অফার পান')
            ->assertSee('স্টুডেন্ট বান্ডেল পান');

        $this->get('/ai-student?g1_landing_page=75')
            ->assertOk()
            ->assertSee('সাজেস্ট করা হয়েছে');
    }

    public function test_removed_design_routes_return_404(): void
    {
        $this->get('/plans')->assertNotFound()->assertSee('Page not found');
        $this->get('/verify')->assertNotFound();
        $this->get('/login')->assertNotFound();
        $this->get('/terms')->assertNotFound();
        $this->get('/privacy')->assertNotFound();
    }
}
