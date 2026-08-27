<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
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

        return view('Frontend.home', compact('heroSlides', 'services', 'leadInstructor', 'reviews'));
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

        return view('Frontend.contact', compact('siteSetting'));
    }

    public function submitContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'interested_in' => ['nullable', 'string', 'max:255'],
            'message' => ['nullable', 'string', 'max:5000'],
        ]);

        Contact::create($validated);
        SudamSweetAlert::toast('success', 'Form Submitted Sucessfully!');
        return redirect()
            ->route('contact')
            ->with('success', 'Thanks for reaching out! We\'ll get back to you soon.');
    }

    public function submitReview(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'role' => ['nullable', 'string', 'max:255'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'review' => ['required', 'string', 'max:2000'],
        ]);

        $validated['status'] = 'pending';

        Review::create($validated);

        SudamSweetAlert::toast('success', 'Review Submitted Sucessfully!');
        return redirect()
            ->route('home')
            ->with('review_success', 'Thanks for your review! It\'ll appear on the site once approved by our team.');
    }
}
