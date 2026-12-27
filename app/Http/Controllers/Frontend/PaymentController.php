<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\PaymentRequest;
use App\Models\Payment;
use App\Models\PricingPlan;
use App\Models\SiteSetting;
use App\Support\SpamGuard;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function create(PricingPlan $plan): View
    {
        abort_unless($plan->is_active, 404);

        return view('Frontend.payment', [
            'plan' => $plan,
            'qr' => SiteSetting::current()->payment_qr,
            'formToken' => SpamGuard::makeToken(),
        ]);
    }

    public function store(PaymentRequest $request, PricingPlan $plan): RedirectResponse
    {
        abort_unless($plan->is_active, 404);

        if ($request->filled('website')) {
            return $this->success($plan);
        }

        // Someone who has already paid must see an error, never a fake success.
        // 24 hours, because paying by QR can take a while.
        if (SpamGuard::submittedTooFast($request->input('form_token'), 3, 86400)) {
            return back()->withInput()->with('error', 'The form expired or was sent too quickly. Attach your receipt and send it again.');
        }

        $data = $request->validated();

        // Stops two simultaneous submits from the same email
        $saved = Cache::lock('payment:' . md5($data['email']), 10)->get(function () use ($request, $plan, $data) {
            if (Payment::blocking($data['email'])->exists()) {
                return false;
            }

            Payment::create([
                'pricing_plan_id' => $plan->id,
                'plan_name' => $plan->name,
                'amount' => $plan->price, // always from the database, never from the form
                'currency' => $plan->currency ?: 'Rs',
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'receipt_path' => $request->file('receipt')->store('receipts', 'local'),
            ]);

            return true;
        });

        if (! $saved) {
            return back()->withInput()->withErrors(['email' => PaymentRequest::DUPLICATE]);
        }

        return $this->success($plan);
    }

    private function success(PricingPlan $plan): RedirectResponse
    {
        return redirect()
            ->route('payment.create', $plan)
            ->with('success', 'Receipt received. We will email you once it has been checked.');
    }
}
