<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\View;
use App\Models\Event;

final class EventController extends Controller
{
    public function index(Request $r): void
    {
        $this->view('pages/events', [
            'pageTitle' => 'Événements',
            'upcoming' => Event::upcoming(30),
            'past' => Event::past(12),
        ]);
    }

    public function show(Request $r, string $slug): void
    {
        $event = Event::findPublished($slug);
        if ($event === null) {
            View::renderError(404);
            return;
        }
        $this->view('pages/event', ['pageTitle' => $event['title'], 'event' => $event, 'metaDescription' => mb_substr((string) $event['summary'], 0, 200), 'ogImage' => og_image($event['image'] ?? null)]);
    }
}
