<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\ContactMessageReceived;
use App\Models\Contact;
use App\Models\Gallery;
use App\Models\HeroSlide;
use App\Models\Instructor;
use App\Models\PricingPlan;
use App\Models\Review;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Sudam\SudamSweetAlert\Facades\SudamSweetAlert;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Http\Requests\ContactRequest;
use App\Http\Requests\ReviewRequest;
use App\Support\SpamGuard;

class PageController extends Controller
{
    public function home(): View
    {
        $heroSlides = HeroSlide::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $services = Service::where('is_active', true)
            ->orderBy('sort_order')
            ->take(4)
            ->get();

        $leadInstructor = Instructor::where('is_active', true)
            ->orderBy('sort_order')
            ->first();

        $reviews = Review::approved()
            ->latest()
            ->take(6)
            ->get();

        $formToken = SpamGuard::makeToken();

        return view('Frontend.home', compact('heroSlides', 'services', 'leadInstructor', 'reviews', 'formToken'));
    }

    public function about(): View
    {
        $services = Service::where('is_active', true)
            ->orderBy('sort_order')
            ->take(2)
            ->get();

        $leadInstructor = Instructor::where('is_active', true)
            ->orderBy('sort_order')
            ->first();

        $photos = Gallery::where('is_active', true)
            ->orderBy('sort_order')
            ->take(4)
            ->get();

        return view('Frontend.about', compact('services', 'leadInstructor', 'photos'));
    }

    public function services(): View
    {
        $services = Service::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $pricingPlans = PricingPlan::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('Frontend.services', compact('services', 'pricingPlans'));
    }

    public function instructor(): View
    {
        $instructors = Instructor::with('socials')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('Frontend.instructor', compact('instructors'));
    }

    public function gallery(): View
    {
        $photos = Gallery::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $categories = $photos->pluck('category')->filter()->unique()->values();

        return view('Frontend.gallery', compact('photos', 'categories'));
    }

    public function contact(): View
    {
        $siteSetting = SiteSetting::current();
        $formToken = SpamGuard::makeToken();

        return view('Frontend.contact', compact('siteSetting', 'formToken'));
    }

    public function submitContact(ContactRequest $request): RedirectResponse
    {
        // Honeypot + time trap: bots get a fake "success" and nothing is stored
        if (SpamGuard::isBot($request)) {
            return $this->contactSuccess();
        }

        $validated = $request->validated();

        // Blocks double-clicks / simultaneous duplicate requests (DB check runs in ContactRequest)
        $lock = 'contact:' . md5(mb_strtolower($validated['name']) . '|' . $validated['email']);
        if (! Cache::add($lock, true, now()->addSeconds(30))) {
            return $this->contactSuccess();
        }

        $contact = Contact::create($validated);

        $this->notifyAdmin($contact);

        return $this->contactSuccess();
    }

    public function submitReview(ReviewRequest $request): RedirectResponse
    {
        if (SpamGuard::isBot($request)) {
            return $this->reviewSuccess();
        }

        $validated = $request->validated();

        $lock = 'review:' . md5(mb_strtolower($validated['name']) . '|' . ($validated['email'] ?? '') . '|' . $validated['review']);
        if (! Cache::add($lock, true, now()->addSeconds(30))) {
            return $this->reviewSuccess();
        }

        $validated['status'] = 'pending';

        Review::create($validated);

        return $this->reviewSuccess();
    }

    /**
     * Email the admin about a new contact message. A mail failure must never
     * break the visitor's submission — the message is already saved in the DB.
     */
    private function notifyAdmin(Contact $contact): void
    {
        $adminEmail = "shresthasanskar95@gmail.com";

        if (! $adminEmail) {
            return;
        }

        try {
            Mail::to($adminEmail)->send(new ContactMessageReceived($contact));
        } catch (\Throwable $e) {
            Log::error('Contact mail failed: ' . $e->getMessage(), ['contact_id' => $contact->id]);
        }
    }

    private function contactSuccess(): RedirectResponse
    {
        SudamSweetAlert::toast('success', 'Form Submitted Successfully!');

        return redirect()
            ->route('contact')
            ->with('success', 'Thanks for reaching out! We\'ll get back to you soon.');
    }

    private function reviewSuccess(): RedirectResponse
    {
        SudamSweetAlert::toast('success', 'Review Submitted Successfully!');

        return redirect()
            ->route('home')
            ->with('review_success', 'Thanks for your review! It\'ll appear on the site once approved by our team.');
    }
}
