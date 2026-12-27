<p>Hi {{ $payment->name }},</p>

@if ($payment->status === 'approved')
    <p>Your payment of {{ $payment->currency }} {{ $payment->amount }} for {{ $payment->plan_name }} is approved.</p>
    <p>Your membership runs from {{ $payment->start_date->format('j M Y') }} to {{ $payment->end_date->format('j M Y') }}.</p>
@else
    <p>We couldn't verify your payment for {{ $payment->plan_name }}.</p>
    <p>Reason: {{ $payment->reject_reason }}</p>
    <p>You can send a corrected receipt here:
        <a href="{{ $payment->pricing_plan_id ? route('payment.create', $payment->pricing_plan_id) : route('services') }}">Submit again</a>
    </p>
@endif

<p>Elite Fitness Studio</p>
