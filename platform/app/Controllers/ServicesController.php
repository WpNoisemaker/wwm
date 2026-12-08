<?php
declare(strict_types=1);

/** Our professional wedding services. */
final class ServicesController
{
    public function index(): void
    {
        View::render('site/services', [
            'title'    => 'Services',
            'tab'      => 'services',
            'appTitle' => 'Services',
            'desc'     => 'Premium wedding services: complete wedding branding, printing, media and PR, car hire, shortlets, honeymoon packages, home organisation and marriage counselling.',
        ]);
    }

    public function show(string $slug): void
    {
        header('Location: ' . App::url('/services'));
        exit;
    }
}
