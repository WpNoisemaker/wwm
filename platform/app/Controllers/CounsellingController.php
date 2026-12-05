<?php
declare(strict_types=1);

/** Marriage counselling and therapy: public listing, booking and counsellor dashboard. */
final class CounsellingController
{
    private static function go(string $p): never
    {
        header('Location: ' . App::url($p));
        exit;
    }

    public function index(): void
    {
        $all = Counsellor::available();
        View::render('counselling/index', [
            'title'       => 'Marriage Counselling & Therapy',
            'tab'         => 'counselling',
            'appTitle'    => 'Counselling',
            'desc'        => 'Talk to a certified marriage counsellor or therapist, anonymously and by the hour.',
            'counsellors' => array_values(array_filter($all, static fn ($c) => $c['type'] === 'counsellor')),
            'therapists'  => array_values(array_filter($all, static fn ($c) => $c['type'] === 'therapist')),
        ]);
    }

    public function show(string $slug): void
    {
        $c = Counsellor::bySlug($slug);
        if (!$c) {
            http_response_code(404);
            View::render('errors/404', ['title' => 'Not here']);
            return;
        }
        View::render('counselling/show', [
            'title'    => $c['name'] . ' — ' . $c['title'],
            'tab'      => 'counselling',
            'appTitle' => $c['name'],
            'back'     => App::url('/counselling'),
            'c'        => $c,
        ]);
    }

    public function book(string $slug): void
    {
        Guard::must();
        $c = Counsellor::bySlug($slug);
        if (!$c || !$c['available']) {
            self::go('/counselling');
        }
        if (Guard::tooMany('counsel-book', 5, 60)) {
            Guard::flash('bad', 'That is a lot of booking requests from one place. Try again in an hour, or message us on WhatsApp.');
            self::go('/counselling/' . $slug);
        }
        $name  = mb_substr(trim((string) ($_POST['name'] ?? '')), 0, 160);
        $email = mb_substr(trim((string) ($_POST['email'] ?? '')), 0, 190);
        $phone = mb_substr(trim((string) ($_POST['phone'] ?? '')), 0, 30);
        $when  = mb_substr(trim((string) ($_POST['preferred_time'] ?? '')), 0, 100);
        $notes = mb_substr(trim((string) ($_POST['notes'] ?? '')), 0, 1000);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Guard::flash('bad', 'Please enter a valid email address so we can confirm your session.');
            self::go('/counselling/' . $slug);
        }
        $anon = !empty($_POST['anonymous']) || $name === '';
        Counsellor::book((int) $c['id'], [
            'client_name'     => $anon ? 'Anonymous' : $name,
            'client_email'    => $email,
            'client_phone'    => $phone,
            'preferred_time'  => $when,
            'notes'           => $notes,
        ]);
        $cEmail = Counsellor::email($c);
        if ($cEmail !== '') {
            Mailer::send($cEmail, 'New booking request — ' . ($anon ? 'Anonymous' : $name),
                ($anon ? 'An anonymous client' : $name) . " has requested a session with you.\n\nPreferred time: " . ($when ?: 'Not specified') . "\nNotes: " . ($notes ?: '—') . "\n\nLog in to see your bookings:\n" . App::url('/my/counsellor'),
                ['button' => ['See your bookings', App::url('/my/counsellor')], 'title' => 'New booking request']);
        }
        Mailer::send($email, 'Your booking request to ' . $c['name'],
            "Thank you" . ($anon ? '' : ', ' . $name) . ".\n\nYour request to book a session with " . $c['name'] . " (" . $c['title'] . ") has been received.\n\nPreferred time: " . ($when ?: 'Not specified') . "\n\nWe will confirm the session details with you shortly.\n",
            ['button' => ['Meet our counsellors', App::url('/counselling')], 'title' => 'Booking request received']);
        Guard::flash('ok', 'Your request has been sent to ' . $c['name'] . '. We will be in touch to confirm the time.');
        self::go('/counselling/' . $slug);
    }

    /** A counsellor or therapist's own dashboard: their incoming bookings. */
    public function dashboard(): void
    {
        Auth::wall();
        Guard::boot();
        $c = Counsellor::forUser((int) Auth::id());
        if (!$c) {
            Guard::flash('bad', 'You do not have a counsellor account linked to this login.');
            self::go('/');
        }
        View::render('counselling/dashboard', [
            'title'    => 'My bookings',
            'tab'      => 'account',
            'appTitle' => 'Bookings',
            'back'     => App::url('/'),
            'c'        => $c,
            'rows'     => Counsellor::bookings((int) $c['id']),
        ]);
    }
}
