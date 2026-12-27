<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactRequest;
use App\Http\Requests\ReviewRequest;
use App\Mail\ContactMessageReceived;
use App\Models\Contact;
use App\Models\Gallery;
use App\Models\HeroSlide;
use App\Models\Instructor;
use App\Models\PricingPlan;
use App\Models\Review;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Support\SpamGuard;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Sudam\SudamSweetAlert\Facades\SudamSweetAlert;

class PageController extends Controller
{
    private const ADMIN_EMAIL = 'neelaam10@gmail.com';

    public function home(): View
    {
        $heroSlides = HeroSlide::visible()
            ->get();

        $services = Service::visible()
            ->take(4)
            ->get();

        $leadInstructor = Instructor::visible()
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
        $services = Service::visible()
            ->take(2)
            ->get();

        $leadInstructor = Instructor::visible()
            ->first();

        $photos = Gallery::visible()
            ->take(4)
            ->get();

        return view('Frontend.about', compact('services', 'leadInstructor', 'photos'));
    }

    public function services(): View
    {
        $services = Service::visible()
            ->get();

        $pricingPlans = PricingPlan::visible()
            ->get();

        return view('Frontend.services', compact('services', 'pricingPlans'));
    }

    public function instructor(): View
    {
        $instructors = Instructor::visible()
            ->with('socials')
            ->get();

        return view('Frontend.instructor', compact('instructors'));
    }

    public function gallery(): View
    {
        $photos = Gallery::visible()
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
        if (SpamGuard::isBot($request)) {
            return $this->contactSuccess();
        }

        $validated = $request->validated();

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

    private function notifyAdmin(Contact $contact): void
    {
        try {
            Mail::to(self::ADMIN_EMAIL)->send(new ContactMessageReceived($contact));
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
