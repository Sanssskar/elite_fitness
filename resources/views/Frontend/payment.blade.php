<x-frontend-layout :title="'Pay for ' . $plan->name . ' | Elite Fitness Studio'">
    @php
        $price = $plan->currency . ' ' . number_format((float) $plan->price, 2);
        $input = 'w-full rounded-xl border border-black/10 bg-white px-4 py-3 text-base focus:border-brand-teal focus:outline-none focus:ring-2 focus:ring-brand-teal/30';
        $label = 'mb-1.5 block text-sm font-semibold text-brand-ink/80';
        $number = 'absolute left-0 top-0 flex h-10 w-10 items-center justify-center rounded-full bg-brand-wine font-semibold text-white';
        $line = 'absolute bottom-0 left-5 top-10 w-px bg-brand-wine/25';
        $heading = 'font-display text-xl font-bold leading-10';
        $text = 'text-sm leading-relaxed text-brand-ink/70';
    @endphp

    <section class="py-14 sm:py-20">
        <div class="container max-w-2xl">
            <header>
                <h1 class="font-display text-3xl font-bold sm:text-4xl">Pay for {{ $plan->name }}</h1>
                <p class="mt-3 text-brand-ink/70">
                    {{ $price }}@if ($plan->period) per {{ $plan->period }}@endif
                </p>
            </header>

            @if (session('success'))
                <div class="mt-8 rounded-2xl bg-brand-teal-light p-6 sm:p-8" role="status">
                    <h2 class="font-display text-2xl font-bold text-brand-teal-dark">Receipt received</h2>
                    <p class="mt-3 {{ $text }}">Your membership is not active yet. The studio will check your receipt first.</p>
                    <p class="mt-2 {{ $text }}">You will get an email with your start and end dates once it is approved. If we can't verify it, the email will say why and how to send it again.</p>
                    <a href="{{ route('home') }}" class="btn-primary mt-6">Back to home</a>
                </div>
            @elseif (! $qr)
                <div class="mt-8 rounded-2xl bg-white p-6 ring-1 ring-black/5">
                    <p class="{{ $text }}">Online payment isn't available yet.</p>
                    <a href="{{ route('contact') }}" class="btn-primary mt-4">Contact the studio to pay</a>
                </div>
            @else
                <div class="mt-6 rounded-2xl bg-brand-teal-light p-5">
                    <h2 class="font-semibold text-brand-teal-dark">Why you need to fill in this form</h2>
                    <p class="mt-1 {{ $text }}">Scanning the QR sends the money, but it doesn't tell this website who paid or for which plan. Your receipt and details let the studio match the payment to you and start your membership.</p>
                </div>

                @if ($errors->any() || session('error'))
                    <div class="mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700" role="alert">
                        {{ session('error') ?? 'Your receipt was not sent. Fix the fields marked in step 3 and attach the file again.' }}
                        <a href="#receipt-form" class="font-semibold underline">Go to the form</a>
                    </div>
                @endif

                <ol class="mt-10">
                    <li class="relative pb-12 pl-14">
                        <span class="{{ $line }}" aria-hidden="true"></span>
                        <span class="{{ $number }}" aria-hidden="true">1</span>
                        <h2 class="{{ $heading }}">Scan and pay {{ $price }}</h2>
                        <p class="{{ $text }}">Open your banking or wallet app, scan this code and pay the exact amount.</p>

                        <div class="mt-5 rounded-2xl bg-brand-teal-dark p-6 text-center">
                            <img src="{{ asset('storage/' . $qr) }}" alt="Studio payment QR code" class="mx-auto w-full max-w-64 rounded-xl bg-white p-3">
                            <a href="{{ asset('storage/' . $qr) }}" download class="mt-4 inline-block text-sm font-semibold text-white underline underline-offset-4">Save QR image</a>
                            <p class="mt-2 text-xs text-white/75">Paying from this phone? Save the image, then open it from your app's QR scanner.</p>
                        </div>
                    </li>

                    <li class="relative pb-12 pl-14">
                        <span class="{{ $line }}" aria-hidden="true"></span>
                        <span class="{{ $number }}" aria-hidden="true">2</span>
                        <h2 class="{{ $heading }}">Keep your receipt</h2>
                        <p class="{{ $text }}">Take a screenshot of the success screen or download the receipt. The amount, date and transaction ID should be readable.</p>
                    </li>

                    <li id="receipt-form" class="relative scroll-mt-28 pb-12 pl-14">
                        <span class="{{ $line }}" aria-hidden="true"></span>
                        <span class="{{ $number }}" aria-hidden="true">3</span>
                        <h2 class="{{ $heading }}">Send us your receipt</h2>
                        <p class="{{ $text }}">All fields are required. Use an email you can open, because our reply goes there.</p>

                        <form method="POST" action="{{ route('payment.store', $plan) }}" enctype="multipart/form-data"
                            class="mt-5 space-y-5 rounded-2xl bg-white p-5 shadow-sm ring-1 ring-black/5 sm:p-7"
                            onsubmit="const b = this.querySelector('button'); b.disabled = true; b.textContent = 'Sending…';">
                            @csrf
                            <div style="position:absolute; left:-9999px;" aria-hidden="true">
                                <input type="text" name="website" tabindex="-1" autocomplete="off">
                            </div>
                            <input type="hidden" name="form_token" value="{{ $formToken }}">

                            @foreach (['name' => ['Full name', 'text', 'name'], 'email' => ['Email', 'email', 'email'], 'phone' => ['Phone number', 'tel', 'tel']] as $field => [$title, $type, $auto])
                                <div>
                                    <label for="{{ $field }}" class="{{ $label }}">{{ $title }}</label>
                                    <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" autocomplete="{{ $auto }}" value="{{ old($field) }}" required class="{{ $input }}">
                                    @error($field) <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                </div>
                            @endforeach

                            <div>
                                <label for="receipt" class="{{ $label }}">Payment receipt</label>
                                <input id="receipt" name="receipt" type="file" accept=".jpg,.jpeg,.png,.webp,.pdf" required
                                    class="w-full rounded-xl border-2 border-dashed border-brand-teal/40 bg-brand-teal-light/50 p-4 text-sm file:mr-3 file:rounded-full file:border-0 file:bg-brand-teal file:px-4 file:py-2 file:font-semibold file:text-white">
                                <p class="mt-1 text-xs text-brand-ink/60">JPG, PNG, WEBP or PDF, up to 4 MB.</p>
                                @error('receipt') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <button type="submit" class="btn-primary w-full disabled:opacity-60">Send receipt</button>
                        </form>
                    </li>

                    <li class="relative pl-14">
                        <span class="{{ $number }}" aria-hidden="true">4</span>
                        <h2 class="{{ $heading }}">Wait for approval</h2>
                        <p class="{{ $text }}">The studio checks your receipt and emails you the result. Your membership starts only after approval, so there is no need to send it twice.</p>
                    </li>
                </ol>

                <p class="mt-10 {{ $text }}">Paid but stuck? <a href="{{ route('contact') }}" class="font-semibold text-brand-wine underline">Contact the studio</a> and keep your receipt handy.</p>
            @endif
        </div>
    </section>
</x-frontend-layout>
