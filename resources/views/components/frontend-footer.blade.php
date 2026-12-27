<footer class="bg-brand-teal-dark text-white">
    <div class="container py-16">
        <div class="grid gap-12 lg:grid-cols-[1.3fr_1fr_1fr_1.2fr]" data-aos="fade-up">

            {{-- Brand --}}
            <div>
                <div class="mb-5">
                    <span class="inline-flex items-center rounded-xl bg-white px-4 py-2.5 shadow-sm">
                        <img class="w-36" src="{{ asset('images/logo.png') }}" alt="Elite Fitness Studio">
                    </span>
                </div>
                <p class="text-sm text-white/70 leading-relaxed max-w-xs">
                    A calm, welcoming studio where Zumba and Yoga come together to help you build strength, flexibility, and a healthier daily rhythm.
                </p>
                @if ($siteSetting->socials->isNotEmpty())
                    <div class="flex gap-3 mt-6">
                        @foreach ($siteSetting->socials as $social)
                            <a href="{{ $social->url }}" target="_blank" rel="noopener noreferrer"
                                class="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 hover:bg-brand-wine transition"
                                aria-label="{{ ucfirst($social->platform) }}">
                                <x-social-icon :platform="$social->platform" />
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Quick links --}}
            <div>
                <h3 class="font-display text-lg font-semibold mb-5">Quick Links</h3>
                <ul class="space-y-3 text-sm text-white/75">
                    <li><a href="{{ route('home') }}" class="hover:text-white transition">Home</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-white transition">About Us</a></li>
                    <li><a href="{{ route('services') }}" class="hover:text-white transition">Services</a></li>
                    <li><a href="{{ route('instructor') }}" class="hover:text-white transition">Instructor</a></li>
                    <li><a href="{{ route('gallery') }}" class="hover:text-white transition">Gallery</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-white transition">Contact</a></li>
                </ul>
            </div>

            {{-- Classes --}}
            <div>
                <h3 class="font-display text-lg font-semibold mb-5">Our Classes</h3>
                <ul class="space-y-3 text-sm text-white/75">
                    <li>Zumba Fitness</li>
                    <li>Zumba for Beginners</li>
                    <li>Hatha Yoga</li>
                    <li>Vinyasa Flow</li>
                    <li>Restorative Yoga</li>
                </ul>
            </div>

            {{-- Contact --}}
            <div>
                <h3 class="font-display text-lg font-semibold mb-5">Visit the Studio</h3>
                <ul class="space-y-3 text-sm text-white/75">
                    @if ($siteSetting->address)
                        <li>{{ $siteSetting->address }}</li>
                    @endif

                    @foreach ($siteSetting->phones as $phone)
                        <li><a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone->phone_number) }}" class="hover:text-white transition">{{ $phone->phone_number }}</a></li>
                    @endforeach

                    @foreach ($siteSetting->emails as $email)
                        <li><a href="mailto:{{ $email->email }}" class="hover:text-white transition">{{ $email->email }}</a></li>
                    @endforeach

                    @if ($siteSetting->days_label || ($siteSetting->opening_time && $siteSetting->closing_time))
                        <li>
                            @if ($siteSetting->days_label)
                                {{ $siteSetting->days_label }}@if($siteSetting->opening_time && $siteSetting->closing_time): @endif
                            @endif
                            @if ($siteSetting->opening_time && $siteSetting->closing_time)
                                {{ $siteSetting->opening_time->format('g:i A') }} – {{ $siteSetting->closing_time->format('g:i A') }}
                            @endif
                        </li>
                    @endif

                    @if ($siteSetting->closed_note)
                        <li>{{ $siteSetting->closed_note }}</li>
                    @endif
                </ul>
            </div>
        </div>

        <div class="mt-14 flex flex-col-reverse gap-4 border-t border-white/10 pt-6 text-xs text-white/50 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} Elite Fitness Studio. All rights reserved.</p>
        </div>
    </div>
</footer>

{{-- Floating WhatsApp button: uses the WhatsApp social link, else the first phone number --}}
@php
    $whatsappUrl = $siteSetting->socials->first(fn ($social) => strtolower($social->platform) === 'whatsapp')?->url;

    if (! $whatsappUrl && ($firstPhone = $siteSetting->phones->first())) {
        $number = preg_replace('/\D/', '', $firstPhone->phone_number);
        // wa.me needs the country code; 10-digit Nepali mobiles start with 9
        if (strlen($number) === 10 && str_starts_with($number, '9')) {
            $number = '977' . $number;
        }
        $whatsappUrl = 'https://wa.me/' . $number;
    }
@endphp

@if ($whatsappUrl)
    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Chat with us on WhatsApp"
        class="fixed bottom-5 right-5 z-50 flex h-14 w-14 items-center justify-center rounded-full bg-[#25D366] text-white shadow-lg transition hover:scale-105 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-teal [&>svg]:h-7 [&>svg]:w-7">
        <x-social-icon platform="whatsapp" />
    </a>
@endif
