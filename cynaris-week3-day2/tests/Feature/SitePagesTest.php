<?php

namespace Tests\Feature;

use Tests\TestCase;

class SitePagesTest extends TestCase
{
    public function test_home_page_renders_successfully_with_layout_and_navigation(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200)
            ->assertViewIs('pages.home')
            ->assertViewHasAll(['pageTitle', 'appName', 'stats', 'features', 'lifecycle'])
            ->assertSee('Modern Laravel Basics, built with clean MVC structure.')
            ->assertSee('Dashboard')
            ->assertSee('Contact');
    }

    public function test_about_page_renders_successfully_with_mvc_overview(): void
    {
        $response = $this->get(route('about'));

        $response->assertStatus(200)
            ->assertViewIs('pages.about')
            ->assertViewHasAll(['pageTitle', 'internProfile', 'milestones', 'mvcLayers', 'securityPractices'])
            ->assertSee('MVC Layer Responsibilities')
            ->assertSee('Jerusha Pamella Felix');
    }

    public function test_dashboard_page_displays_routes_blade_checklist_and_safe_env_summary(): void
    {
        $response = $this->get(route('dashboard'));

        $response->assertStatus(200)
            ->assertViewIs('pages.dashboard')
            ->assertViewHasAll([
                'pageTitle',
                'stats',
                'routeInventory',
                'bladeChecklist',
                'environmentSummary',
                'recentSubmissions',
                'totalSubmissions',
            ])
            ->assertSee('Registered Web Routes')
            ->assertSee('@extends')
            ->assertSee('@section')
            ->assertSee('@yield')
            ->assertSee('@include')
            ->assertSee('compact()')
            ->assertDontSee('APP_KEY');
    }

    public function test_contact_page_renders_csrf_protected_form(): void
    {
        $response = $this->get(route('contact'));

        $response->assertStatus(200)
            ->assertViewIs('pages.contact')
            ->assertViewHasAll(['pageTitle', 'topics', 'submissionCount', 'contactDetails'])
            ->assertSee('name="_token"', false)
            ->assertSee('Send a Message');
    }

    public function test_valid_contact_submission_stores_inquiry_and_redirects_with_flash(): void
    {
        $payload = [
            'name' => 'Aarav Nair',
            'email' => 'aarav@example.com',
            'topic' => 'laravel',
            'subject' => 'Blade layout question',
            'message' => 'Great structure! Really like how cleanly the partials are organized.',
        ];

        $response = $this->post(route('contact.submit'), $payload);

        $response->assertRedirect(route('contact'))
            ->assertSessionHas('success')
            ->assertSessionHas('submitted_inquiry')
            ->assertSessionHas('contact_submissions');

        $followUp = $this->get(route('contact'));
        $followUp->assertStatus(200)
            ->assertSee('Thank you, Aarav Nair!')
            ->assertSee('CYN-');

        $submissionsPage = $this->get(route('contact.submissions'));
        $submissionsPage->assertStatus(200)
            ->assertSee('Blade layout question')
            ->assertSee('aarav@example.com');

        $dashboardPage = $this->get(route('dashboard'));
        $dashboardPage->assertStatus(200)
            ->assertSee('Blade layout question');
    }

    public function test_invalid_contact_submission_fails_validation_and_preserves_old_input(): void
    {
        $response = $this->from(route('contact'))->post(route('contact.submit'), [
            'name' => 'A',
            'email' => 'not-an-email',
            'topic' => 'invalid_topic',
            'subject' => 'Hi',
            'message' => 'Too short',
        ]);

        $response->assertRedirect(route('contact'))
            ->assertSessionHasErrors(['name', 'email', 'topic', 'subject', 'message']);
    }

    public function test_contact_submission_escapes_html_to_prevent_xss(): void
    {
        $xssPayload = '<script>alert("xss")</script> Hello Laravel!';

        $this->post(route('contact.submit'), [
            'name' => 'Tester <b>One</b>',
            'email' => 'tester@example.com',
            'topic' => 'general',
            'subject' => 'Security check',
            'message' => $xssPayload,
        ])->assertRedirect(route('contact'));

        $response = $this->get(route('contact.submissions'));

        $response->assertStatus(200)
            ->assertDontSee('<script>alert("xss")</script>', false)
            ->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', false);
    }

    public function test_clear_submissions_route_empties_session_inquiries(): void
    {
        $this->post(route('contact.submit'), [
            'name' => 'Riya Sen',
            'email' => 'riya@example.com',
            'topic' => 'internship',
            'subject' => 'Week 3 feedback',
            'message' => 'Testing the clear submissions endpoint thoroughly.',
        ]);

        $this->post(route('contact.clear'))
            ->assertRedirect(route('contact.submissions'))
            ->assertSessionHas('info');

        $this->get(route('contact.submissions'))
            ->assertStatus(200)
            ->assertSee('No submissions yet');
    }
}
