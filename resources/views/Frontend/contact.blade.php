<x-frontend-layout :title="'Contact Us | Elite Fitness Studio'" :description="'Get in touch with Elite Fitness Studio to book a Zumba or Yoga class, ask about membership, or plan your visit.'">

    <x-page-banner eyebrow="Get In Touch" title="We'd Love to Hear From You"
        subtitle="Questions about classes, pricing, or your first visit? Reach out — we usually reply within a day."
        image="{{ asset('images/contact-banner.jpg') }}" />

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

        $infoCards = array_filter([
            [
                'title' => 'Visit the Studio',
                'icon' => 'M12 21c-4.97-3.29-8-6.6-8-10.2A5.8 5.8 0 0 1 12 6a5.8 5.8 0 0 1 8 4.8c0 3.6-3.03 6.91-8 10.2z',
                'lines' => $siteSetting->address ? [['text' => $siteSetting->address, 'href' => null]] : [],
            ],
            [
                'title' => 'Call Us',
                'icon' => 'M2.25 6.75c0 8.284 6.716 15 15 15h1.5a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106a1.125 1.125 0 0 0-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97a1.125 1.125 0 0 0 .417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z',
                'lines' => $siteSetting->phones->map(fn ($phone) => [
                    'text' => $phone->phone_number,
                    'href' => 'tel:' . preg_replace('/[^0-9+]/', '', $phone->phone_number),
                ])->all(),
            ],
            [
                'title' => 'Email Us',
                'icon' => 'M3 6h18v12H3zM3 7l9 6 9-6',
                'lines' => $siteSetting->emails->map(fn ($email) => [
                    'text' => $email->email,
                    'href' => 'mailto:' . $email->email,
                ])->all(),
            ],
            [
                'title' => 'Studio Hours',
                'icon' => 'M12 6v6l4 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
                'lines' => array_map(fn ($line) => ['text' => $line, 'href' => null], $hoursLines),
            ],
        ], fn ($card) => !empty($card['lines']));

        $inputClass = 'w-full rounded-xl border border-black/10 px-4 py-3 text-sm text-brand-ink placeholder:text-brand-ink/35 focus:border-brand-teal focus:outline-none focus:ring-2 focus:ring-brand-teal/20';
        $labelClass = 'mb-1.5 block text-xs font-semibold text-brand-ink/70';
    @endphp

    <section class="py-20">
        <div class="container">
            <div class="grid gap-8 {{ $infoCards ? 'lg:grid-cols-3' : 'lg:max-w-3xl' }}">

                {{-- Form (submits to the contacts table) --}}
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-black/5 sm:p-10 {{ $infoCards ? 'lg:col-span-2' : '' }}"
                    data-aos="fade-up">
                    <h3 class="font-display text-2xl font-bold text-brand-ink">Send Us a Message</h3>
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
                                <label for="name" class="{{ $labelClass }}">Full Name</label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Your name"
                                    required minlength="2" maxlength="100" pattern="^[\p{L}\p{M}][\p{L}\p{M}\s.'’\-]*$"
                                    title="Letters only — no numbers" autocomplete="name" class="{{ $inputClass }}">
                                @error('name')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="phone" class="{{ $labelClass }}">Phone</label>
                                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required maxlength="20"
                                    inputmode="tel" pattern="^\+?[0-9\s\-\(\)]+$" title="Digits only (7–15 digits)"
                                    autocomplete="tel" placeholder="Your phone number" class="{{ $inputClass }}">
                                @error('phone')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="email" class="{{ $labelClass }}">Email</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" required maxlength="255"
                                    autocomplete="email" placeholder="you@example.com" class="{{ $inputClass }}">
                                @error('email')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="interested_in" class="{{ $labelClass }}">Interested In</label>
                                <select id="interested_in" name="interested_in" required class="{{ $inputClass }}">
                                    <option value="" disabled {{ old('interested_in') ? '' : 'selected' }}>Select an option</option>
                                    @foreach (['Zumba Classes', 'Yoga Classes', 'Membership Pricing', 'General Inquiry'] as $option)
                                        <option value="{{ $option }}" {{ old('interested_in') === $option ? 'selected' : '' }}>
                                            {{ $option }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('interested_in')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div>
                            <label for="message" class="{{ $labelClass }}">Message</label>
                            <textarea id="message" name="message" rows="5" required minlength="10" maxlength="2000"
                                placeholder="Tell us a bit about what you're looking for" class="{{ $inputClass }}">{{ old('message') }}</textarea>
                            @error('message')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="submit" class="btn-primary w-full">Send Message</button>
                    </form>
                </div>

                {{-- Contact details, stacked beside the form --}}
                @if ($infoCards)
                    <aside class="flex flex-col gap-6" data-aos="fade-up" data-aos-delay="100">
                        @foreach ($infoCards as $card)
                            <div class="flex flex-1 items-start gap-4 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-black/5">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-wine/10 text-brand-wine">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $card['icon'] }}" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="font-display text-base font-bold text-brand-ink">{{ $card['title'] }}</h3>
                                    @foreach ($card['lines'] as $line)
                                        @if ($line['href'])
                                            <a href="{{ $line['href'] }}" class="mt-1 block break-words text-sm text-brand-ink/65 transition hover:text-brand-wine">{{ $line['text'] }}</a>
                                        @else
                                            <p class="mt-1 break-words text-sm text-brand-ink/65">{{ $line['text'] }}</p>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endforeach

                        @if ($siteSetting->socials->isNotEmpty())
                            <div class="flex-1 rounded-2xl bg-brand-teal-dark p-6 text-white">
                                <h3 class="font-display text-base font-bold">Follow Us</h3>
                                <div class="mt-4 flex flex-wrap gap-3">
                                    @foreach ($siteSetting->socials as $social)
                                        <a href="{{ $social->url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ ucfirst($social->platform) }}"
                                            class="flex h-10 w-10 items-center justify-center rounded-full bg-white/10 transition hover:bg-brand-wine">
                                            <x-social-icon :platform="$social->platform" />
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </aside>
                @endif

            </div>
        </div>
    </section>

</x-frontend-layout>
