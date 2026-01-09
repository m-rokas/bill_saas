<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use App\Models\SubscriptionPlan;

class SubscriptionController extends Controller
{
    public function __construct()
    {
        Stripe::setApiKey(config('services.stripe.secret'));
    }

    public function plans()
    {
        $plans = SubscriptionPlan::getActive();
        $currentPlan = auth()->check() ? auth()->user()->subscription_plan : null;

        return view('subscription.plans', compact('plans', 'currentPlan'));
    }

    public function checkout(Request $request, string $plan)
    {
        $subscriptionPlan = SubscriptionPlan::where('slug', $plan)->firstOrFail();

        if ($subscriptionPlan->price == 0) {
            return redirect()->route('subscription.plans')
                ->with('error', 'Nemokamas planas nereikalauja mokėjimo.');
        }

        // Check if Stripe is configured
        if (!config('services.stripe.secret')) {
            // Demo mode - just upgrade the plan
            auth()->user()->update(['subscription_plan' => $plan]);
            return redirect()->route('dashboard')
                ->with('message', "Planas pakeistas į {$subscriptionPlan->name}! (Demo režimas)");
        }

        try {
            $session = Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [
                    [
                        'price_data' => [
                            'currency' => 'eur',
                            'product_data' => [
                                'name' => 'BillSaaS ' . $subscriptionPlan->name,
                                'description' => $this->getPlanDescription($subscriptionPlan),
                            ],
                            'unit_amount' => $subscriptionPlan->price * 100, // cents
                            'recurring' => [
                                'interval' => 'month',
                            ],
                        ],
                        'quantity' => 1,
                    ]
                ],
                'mode' => 'subscription',
                'success_url' => route('subscription.success') . '?session_id={CHECKOUT_SESSION_ID}&plan=' . $plan,
                'cancel_url' => route('subscription.plans'),
                'customer_email' => auth()->user()->email,
                'metadata' => [
                    'user_id' => auth()->id(),
                    'plan' => $plan,
                ],
            ]);

            return redirect($session->url);
        } catch (\Exception $e) {
            return redirect()->route('subscription.plans')
                ->with('error', 'Mokėjimo klaida: ' . $e->getMessage());
        }
    }

    public function success(Request $request)
    {
        $plan = $request->get('plan');

        if ($plan) {
            auth()->user()->update([
                'subscription_plan' => $plan,
                'invoice_count' => 0, // Reset invoice count on plan change
            ]);
        }

        return redirect()->route('dashboard')
            ->with('message', 'Prenumerata sėkmingai aktyvuota! Dėkojame už pasitikėjimą.');
    }

    public function webhook(Request $request)
    {
        $payload = $request->getContent();
        $sig_header = $request->header('Stripe-Signature');
        $endpoint_secret = config('services.stripe.webhook_secret');

        try {
            $event = \Stripe\Webhook::constructEvent(
                $payload,
                $sig_header,
                $endpoint_secret
            );

            switch ($event->type) {
                case 'customer.subscription.deleted':
                    $subscription = $event->data->object;
                    // Handle subscription cancellation
                    $userId = $subscription->metadata->user_id ?? null;
                    if ($userId) {
                        \App\Models\User::find($userId)?->update(['subscription_plan' => 'free']);
                    }
                    break;
            }

            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    private function getPlanDescription(SubscriptionPlan $plan): string
    {
        $features = [];
        if ($plan->invoice_limit) {
            $features[] = "{$plan->invoice_limit} sąskaitos/mėn";
        } else {
            $features[] = 'Neribotai sąskaitų';
        }
        if ($plan->client_portal)
            $features[] = 'Kliento portalas';
        if ($plan->custom_branding)
            $features[] = 'Custom branding';
        if ($plan->api_access)
            $features[] = 'API prieiga';

        return implode(', ', $features);
    }
}
