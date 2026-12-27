<x-frontend-layout :title="'Instructors | Elite Fitness Studio'" :description="'Meet the certified Zumba and Yoga instructors at Elite Fitness Studio.'">

    <x-page-banner eyebrow="Our Team" title="Meet Your Instructors" subtitle="Certified, experienced, and genuinely invested in helping you move better every class."
        image="{{ asset('images/instructor-banner.jpg') }}" />

    <section class="py-20">
        <div class="container">
            @if ($instructors->isNotEmpty())
                <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($instructors as $person)
                        <div class="group relative overflow-hidden rounded-2xl bg-brand-slate shadow-sm ring-1 ring-black/5 transition duration-500 hover:shadow-xl" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 100 }}">
                            <div class="h-[420px] w-full">
                                <img src="{{ $person->image ? asset('storage/' . $person->image) : 'https://placehold.co/560x600/3E5868/FFFFFF?text=' . urlencode($person->name) }}"
                                     alt="{{ $person->name }}"
                                     class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            </div>

                            <div class="absolute inset-0 flex flex-col justify-end bg-gradient-to-t from-black/90 via-black/60 to-black/10 p-6 opacity-0 transition-opacity duration-500 group-hover:opacity-100">
                                <div class="translate-y-4 opacity-0 transition-all duration-500 group-hover:translate-y-0 group-hover:opacity-100">
                                    <h3 class="font-display text-lg font-bold text-white">{{ $person->name }}</h3>

                                    @if ($person->role)
                                        <span class="mt-2 inline-block rounded-full bg-brand-wine px-3 py-1 text-[11px] font-semibold uppercase tracking-wide text-white">
                                            {{ $person->role }}
                                        </span>
                                    @endif

                                    @if ($person->bio)
                                        <p class="mt-3 text-sm leading-relaxed text-white/75">{{ $person->bio }}</p>
                                    @endif

                                    @if (!empty($person->specialties))
                                        <div class="mt-4 flex flex-wrap gap-2">
                                            @foreach ($person->specialties as $tag)
                                                <span class="rounded-full bg-brand-teal-light px-3 py-1 text-[11px] font-semibold text-brand-teal">{{ $tag }}</span>
                                            @endforeach
                                        </div>
                                    @endif

                                    @if ($person->socials->isNotEmpty())
                                        <div class="mt-5 flex gap-3 border-t border-white/15 pt-4">
                                            @foreach ($person->socials as $social)
                                                <a href="{{ $social->url }}" target="_blank" rel="noopener"
                                                   class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-white/80 transition hover:bg-brand-wine hover:text-white"
                                                   aria-label="{{ ucfirst($social->platform) }}">
                                                    <x-social-icon :platform="$social->platform" class="h-3.5 w-3.5" />
                                                </a>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-center text-sm text-brand-ink/50">Add instructors in the admin panel and they'll appear here.</p>
            @endif
        </div>
    </section>

    <section class="pb-20">
        <div class="container">
            <div class="relative overflow-hidden rounded-[2rem] bg-brand-teal-dark px-8 py-14 text-center sm:px-16" data-aos="zoom-in">
                <div class="pointer-events-none absolute -left-10 -top-10 h-52 w-52 rounded-full bg-white/10"></div>
                <div class="pointer-events-none absolute -bottom-14 -right-10 h-60 w-60 rounded-full bg-white/10"></div>
                <h2 class="font-display text-3xl font-bold text-white sm:text-4xl">Train With an Instructor Who Gets You</h2>
                <p class="mx-auto mt-4 max-w-md text-sm text-white/80">
                    Book a class and meet the team in person — every instructor is happy to help you find the right fit.
                </p>
                <a href="{{ route('contact') }}" class="btn-primary mt-8">Join a Class</a>
            </div>
        </div>
    </section>

</x-frontend-layout>
