<x-frontend-layout :title="'Contact Us | Elite Fitness Studio'" :description="'Get in touch with Elite Fitness Studio to book a Zumba or Yoga class, ask about membership, or plan your visit.'">

    <x-page-banner eyebrow="Get In Touch" title="We'd Love to Hear From You"
        subtitle="Questions about classes, pricing, or your first visit? Reach out — we usually reply within a day."
        image="{{ asset('images/contact-banner.jpg') }}" />

    <section class="py-20">
        <div class="container">

            {{-- FORM + MAP --}}
            <div class="grid gap-10 lg:grid-cols-2">
                {{-- Form (submits to the contacts table) --}}
                <div class="rounded-2xl bg-white p-8 shadow-sm ring-1 ring-black/5" data-aos="fade-right">
                    <h3 class="font-display text-xl font-bold text-brand-ink">Send Us a Message</h3>
                    <p class="mt-2 text-sm text-brand-ink/60">We'll get back to you as soon as we can.</p>

                    @if (session('success'))
                        <div class="mt-5 rounded-xl bg-brand-teal-light px-4 py-3 text-sm font-medium text-brand-teal">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.submit') }}" class="mt-6 space-y-5">
                        @csrf

                        {{-- Spam protection: honeypot (hidden from real users) --}}
                        <div style="position:absolute; left:-9999px;" aria-hidden="true">
                            <label for="website">Website</label>
                            <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
                        </div>

                        {{-- Spam protection: time-trap token --}}
                        <input type="hidden" name="form_token" value="{{ $formToken }}">

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-xs font-semibold text-brand-ink/70">Full Name</label>
                                <input type="text" name="name" value="{{ old('name') }}" placeholder="Your name" required minlength="2" maxlength="100"
                                    pattern="^[\p{L}\p{M}][\p{L}\p{M}\s.'’\-]*$" title="Letters only — no numbers" autocomplete="name"
                                    class="w-full rounded-xl border border-black/10 px-4 py-3 text-sm text-brand-ink placeholder:text-brand-ink/35 focus:border-brand-teal focus:outline-none focus:ring-2 focus:ring-brand-teal/20">
                                @error('name')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="mb-1.5 block text-xs font-semibold text-brand-ink/70">Phone</label>
                                <input type="tel" name="phone" value="{{ old('phone') }}" required maxlength="20" inputmode="tel"
                                    pattern="^\+?[0-9\s\-\(\)]+$" title="Digits only (7–15 digits)" autocomplete="tel"
                                    placeholder="Your phone number"
                                    class="w-full rounded-xl border border-black/10 px-4 py-3 text-sm text-brand-ink placeholder:text-brand-ink/35 focus:border-brand-teal focus:outline-none focus:ring-2 focus:ring-brand-teal/20">
                                @error('phone')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold text-brand-ink/70">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email"
                                placeholder="you@example.com"
                                class="w-full rounded-xl border border-black/10 px-4 py-3 text-sm text-brand-ink placeholder:text-brand-ink/35 focus:border-brand-teal focus:outline-none focus:ring-2 focus:ring-brand-teal/20">
                            @error('email')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold text-brand-ink/70">Interested In</label>
                            <select name="interested_in" required
                                class="w-full rounded-xl border border-black/10 px-4 py-3 text-sm text-brand-ink focus:border-brand-teal focus:outline-none focus:ring-2 focus:ring-brand-teal/20">
                                <option value="" disabled {{ old('interested_in') ? '' : 'selected' }}>Select an
                                    option</option>
                                @foreach (['Zumba Classes', 'Yoga Classes', 'Membership Pricing', 'General Inquiry'] as $option)
                                    <option value="{{ $option }}"
                                        {{ old('interested_in') === $option ? 'selected' : '' }}>{{ $option }}
                                    </option>
                                @endforeach
                            </select>
                            @error('interested_in')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold text-brand-ink/70">Message</label>
                            <textarea name="message" rows="4" required minlength="10" maxlength="2000" placeholder="Tell us a bit about what you're looking for"
                                class="w-full rounded-xl border border-black/10 px-4 py-3 text-sm text-brand-ink placeholder:text-brand-ink/35 focus:border-brand-teal focus:outline-none focus:ring-2 focus:ring-brand-teal/20">{{ old('message') }}</textarea>
                            @error('message')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="submit" class="btn-primary w-full">Send Message</button>
                    </form>
                </div>

                {{-- Map (responsive — fills the card, no fixed pixel size) --}}
                <div class="h-full min-h-[420px] overflow-hidden rounded-2xl shadow-sm ring-1 ring-black/5" data-aos="fade-left">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d222.56279015630642!2d87.28227637556975!3d26.807980805490452!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39ef41e0470c810f%3A0xa786999eae87f16d!2sBartang%20Khim!5e0!3m2!1sen!2sus!4v1787225914567!5m2!1sen!2sus"
                        class="h-full w-full min-h-[420px]" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="strict-origin-when-cross-origin"></iframe>
                </div>
            </div>

            {{-- CONTACT INFO CARDS --}}
            <div class="mt-14 grid gap-6 sm:grid-cols-3">
                @php
                    $hoursLines = [];
                    if ($siteSetting->days_label || ($siteSetting->opening_time && $siteSetting->closing_time)) {
                        $hoursLines[] = trim(
                            ($siteSetting->days_label ? $siteSetting->days_label . ': ' : '') .
                            ($siteSetting->opening_time && $siteSetting->closing_time
                                ? $siteSetting->opening_time->format('g:i A') . ' – ' . $siteSetting->closing_time->format('g:i A')
                                : '')
                        );
                    }
                    if ($siteSetting->closed_note) {
                        $hoursLines[] = $siteSetting->closed_note;
                    }

                    $infoCards = [
                        [
                            'title' => 'Visit the Studio',
                            'icon' => 'M12 21c-4.97-3.29-8-6.6-8-10.2A5.8 5.8 0 0 1 12 6a5.8 5.8 0 0 1 8 4.8c0 3.6-3.03 6.91-8 10.2z',
                            'lines' => array_filter([$siteSetting->address]),
                        ],
                        [
                            'title' => 'Call or Email',
                            'icon' => 'M2.25 6.75c0 8.284 6.716 15 15 15h1.5a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106a1.125 1.125 0 0 0-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97a1.125 1.125 0 0 0 .417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z',
                            'lines' => array_merge(
                                $siteSetting->phones->pluck('phone_number')->all(),
                                $siteSetting->emails->pluck('email')->all(),
                            ),
                        ],
                        [
                            'title' => 'Studio Hours',
                            'icon' => 'M12 6v6l4 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
                            'lines' => $hoursLines,
                        ],
                    ];
                @endphp
                @foreach ($infoCards as $card)
                    @if (!empty($card['lines']))
                        <div class="rounded-2xl bg-white p-7 shadow-sm ring-1 ring-black/5" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                            <div
                                class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-wine/10 text-brand-wine">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $card['icon'] }}" />
                                </svg>
                            </div>
                            <h3 class="mt-4 font-display text-base font-bold text-brand-ink">{{ $card['title'] }}</h3>
                            @foreach ($card['lines'] as $line)
                                <p class="mt-1 text-sm text-brand-ink/65">{{ trim($line) }}</p>
                            @endforeach
                        </div>
                    @endif
                @endforeach
            </div>

        </div>
    </section>

</x-frontend-layout>
