<?php

namespace App\Services;

/**
 * PaymentService – Placeholder for payment gateway integration.
 *
 * Integrate with Stripe or iyzico by implementing the stubs below.
 * Environment variables (see .env.example):
 *   STRIPE_KEY, STRIPE_SECRET
 */
class PaymentService
{
    /**
     * Create a checkout session / payment intent.
     *
     * @param  \App\Models\Course  $course
     * @param  \App\Models\User    $user
     * @return array               ['success' => bool, 'redirect_url' => string, 'session_id' => string]
     */
    public function createCheckout(\App\Models\Course $course, \App\Models\User $user): array
    {
        // TODO: Implement Stripe Checkout
        //
        // Example (Stripe):
        // $stripe = new \Stripe\StripeClient(config('services.stripe.secret'));
        // $session = $stripe->checkout->sessions->create([
        //     'payment_method_types' => ['card'],
        //     'line_items' => [[
        //         'price_data' => [
        //             'currency' => 'try',
        //             'unit_amount' => (int) ($course->price * 100),
        //             'product_data' => ['name' => $course->title],
        //         ],
        //         'quantity' => 1,
        //     ]],
        //     'mode' => 'payment',
        //     'success_url' => route('payment.success', $course),
        //     'cancel_url'  => route('courses.show', $course),
        //     'metadata' => ['course_id' => $course->id, 'user_id' => $user->id],
        // ]);
        // return ['success' => true, 'redirect_url' => $session->url, 'session_id' => $session->id];

        return [
            'success' => false,
            'redirect_url' => route('courses.show', $course),
            'message' => 'Ödeme entegrasyonu henüz aktif değil.',
        ];
    }

    /**
     * Verify payment completion via webhook.
     *
     * @param  string  $payload
     * @param  string  $signature
     * @return bool
     */
    public function verifyWebhook(string $payload, string $signature): bool
    {
        // TODO: Validate Stripe webhook signature
        // \Stripe\Webhook::constructEvent($payload, $signature, config('services.stripe.webhook_secret'));
        return false;
    }
}
