<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ContactController extends Controller
{
    /**
     * Allowed inquiry topics used for both form options and server-side validation.
     *
     * @var array<string, string>
     */
    private const TOPICS = [
        'general' => 'General Inquiry',
        'internship' => 'Internship Feedback',
        'laravel' => 'Laravel & Blade Help',
        'bug_report' => 'Bug Report',
        'collaboration' => 'Collaboration',
    ];

    /**
     * Display the contact page and form.
     */
    public function show(): View
    {
        $pageTitle = 'Contact';
        $topics = self::TOPICS;
        $submissionCount = count(session('contact_submissions', []));

        $contactDetails = [
            [
                'label' => 'Intern',
                'value' => 'Jerusha Pamella Felix',
                'hint' => 'Full Stack Development Intern',
            ],
            [
                'label' => 'Email',
                'value' => 'intern@cynaris-demo.local',
                'hint' => 'Placeholder demo address (no external mail sent)',
            ],
            [
                'label' => 'Module',
                'value' => 'Week 3 · Day 2 — Laravel Basics',
                'hint' => 'Routing, Controllers, Blade & Form Validation',
            ],
            [
                'label' => 'Storage Mode',
                'value' => 'Session (Demo)',
                'hint' => 'Submissions appear on Dashboard & Submissions page',
            ],
        ];

        return view('pages.contact', compact(
            'pageTitle',
            'topics',
            'submissionCount',
            'contactDetails'
        ));
    }

    /**
     * Validate and process a submitted contact form using PRG.
     */
    public function submit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email:rfc', 'max:150'],
            'topic' => ['required', 'string', Rule::in(array_keys(self::TOPICS))],
            'subject' => ['required', 'string', 'min:3', 'max:120'],
            'message' => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'name.required' => 'Please enter your full name.',
            'name.min' => 'Your name must be at least 2 characters long.',
            'email.required' => 'Please provide a valid email address.',
            'email.email' => 'That does not look like a valid email address.',
            'topic.in' => 'Please choose one of the available inquiry topics.',
            'subject.required' => 'Please add a short subject line.',
            'subject.min' => 'Subject must be at least 3 characters.',
            'message.required' => 'Please enter your message before submitting.',
            'message.min' => 'Your message should be at least 10 characters long.',
            'message.max' => 'Your message may not exceed 1,000 characters.',
        ]);

        $inquiry = [
            'reference' => 'CYN-' . strtoupper(Str::random(6)),
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'topic_key' => $validated['topic'],
            'topic_label' => self::TOPICS[$validated['topic']],
            'subject' => trim($validated['subject']),
            'message' => trim($validated['message']),
            'submitted_at' => now()->format('d M Y, h:i A'),
        ];

        $existing = $request->session()->get('contact_submissions', []);
        array_unshift($existing, $inquiry);
        $request->session()->put('contact_submissions', array_slice($existing, 0, 20));

        Log::info('Contact inquiry submitted (demo mode).', [
            'reference' => $inquiry['reference'],
            'topic' => $inquiry['topic_key'],
        ]);

        return redirect()
            ->route('contact')
            ->with('success', 'Thank you, ' . $inquiry['name'] . '! Your message has been received.')
            ->with('submitted_inquiry', $inquiry);
    }

    /**
     * Display all contact inquiries recorded in the current session.
     */
    public function submissions(): View
    {
        $pageTitle = 'Submissions';
        $submissions = session('contact_submissions', []);
        $totalSubmissions = count($submissions);

        return view('pages.submissions', compact(
            'pageTitle',
            'submissions',
            'totalSubmissions'
        ));
    }

    /**
     * Clear demo contact inquiries from the current session.
     */
    public function clear(Request $request): RedirectResponse
    {
        $request->session()->forget('contact_submissions');

        return redirect()
            ->route('contact.submissions')
            ->with('info', 'All demo contact submissions in your current session have been cleared.');
    }
}
