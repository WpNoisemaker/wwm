<?php
declare(strict_types=1);

/**
 * Per-plan landing pages at /get-started/{plan}.
 * Stores the chosen plan in session so AccountController::create() can redirect to payment.
 */
final class GetStartedController
{
    private const PLANS = ['free', 'pro', 'premium', 'society'];

    private const LABELS = [
        'free'    => 'Free',
        'pro'     => 'Pro',
        'premium' => 'Premium',
        'society' => 'High Society',
    ];

    private const PRICES = [
        'free'    => 0,
        'society' => 0,
    ];

    private static function priceOf(string $plan): int
    {
        return match ($plan) {
            'pro'     => (int) Site::setting('pro_price', '198000'),
            'premium' => (int) Site::setting('premium_price', '448000'),
            default   => self::PRICES[$plan],
        };
    }

    private const FEATURES = [
        'free' => [
            'Your own wedding page at a unique link',
            'Couple profiles with photos',
            'Programme and event timeline',
            'Guest RSVP and check-in',
            'Squad profiles for bridesmaids and groomsmen',
            'Gift registry',
            'Anonymous Community access',
        ],
        'pro' => [
            'Everything in Free',
            'Custom wedding colours and fonts',
            'Background music',
            'Guest voice notes and wall messages',
            'Live countdown timer',
            'Livestream reminder emails',
            'Vendor reviews from guests',
            'Who-Knows-Them-Best quiz with cash rewards and a live leaderboard',
            'Basic photo gallery (up to 100 photos)',
        ],
        'premium' => [
            'Everything in Pro',
            'Fully customisable page design',
            'Unlimited photo gallery',
            'Video gallery',
            'Guest photo uploads',
            'Spray and gifting via bank transfer',
            'Private page with access codes',
            'Direct WhatsApp and email to our team for changes',
        ],
        'society' => [
            'Everything in Premium',
            'Fully managed service — we handle the whole page',
            'Dedicated account manager',
            'Priority response within 2 hours',
            'Custom domain option',
            'Premium page templates',
            'VIP guest experience with personalised access codes',
            'Post-wedding memory archive',
        ],
    ];

    private const STEPS = [
        'free' => [
            ['Create your account', 'Enter your names and wedding date.'],
            ['Build your page', 'Add photos, your programme, your registry and more.'],
            ['Share with guests', 'Send your unique link to everyone you have invited.'],
        ],
        'pro' => [
            ['Create your account', 'Enter your names and wedding date.'],
            ['Complete payment', 'Pay by bank transfer — your page activates within minutes.'],
            ['Personalise everything', 'Set your colours, music and all the details.'],
            ['Share with guests', 'Send your unique link to everyone you have invited.'],
        ],
        'premium' => [
            ['Create your account', 'Enter your names and wedding date.'],
            ['Complete payment', 'Pay by bank transfer — your page activates within minutes.'],
            ['Design your page', 'Customise every element to match your day.'],
            ['Invite your team', 'Give planners and your squad access to help.'],
            ['Share with guests', 'Send your link with an optional access code for a private page.'],
        ],
        'society' => [
            ['Create your account', 'Enter your names and wedding date.'],
            ['Complete payment', 'Pay by bank transfer and your account manager gets in touch.'],
            ['We build it for you', 'Your dedicated manager handles the design and content.'],
            ['Review and approve', 'You see the page before it goes live.'],
            ['Enjoy your day', 'We stay available throughout — before, during and after.'],
        ],
    ];

    public function show(string $plan): void
    {
        if (!in_array($plan, self::PLANS, true)) {
            header('Location: ' . App::url('/pricing'));
            exit;
        }

        // If the visitor is already signed in and has a wedding, skip to payment.
        if (Auth::check() && $plan !== 'free') {
            $w = Db::one('SELECT id FROM weddings WHERE owner_id = ? LIMIT 1', [Auth::id()]);
            if ($w) {
                header('Location: ' . App::url('/account/pay/' . $plan));
                exit;
            }
        }

        // Store intent so create() knows where to send them.
        if ($plan !== 'free') {
            $_SESSION['intended_plan'] = $plan;
        }

        View::render('site/get-started', [
            'title'    => 'Get started with the ' . self::LABELS[$plan] . ' plan',
            'plan'     => $plan,
            'label'    => self::LABELS[$plan],
            'price'    => $plan === 'society' ? null : self::priceOf($plan),
            'features' => self::FEATURES[$plan],
            'steps'    => self::STEPS[$plan],
        ]);
    }
}
