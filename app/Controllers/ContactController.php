<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\RateLimiter;
use App\Core\Request;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;
use App\Models\Message;
use App\Models\Taxonomy;

final class ContactController extends Controller
{
    public function show(Request $r): void
    {
        FormGuard::arm('contact');
        $this->view('pages/contact', [
            'pageTitle' => 'Contact',
            'errors' => Session::pullErrors(),
        ]);
        Session::clearOld();
    }

    public function send(Request $r): void
    {
        if (RateLimiter::tooMany('contact', $r->ip(), 5, 3600)) {
            View::renderError(429);
            return;
        }
        // Un robot recoit la meme reponse qu'un humain : il ne sait pas qu'il a ete detecte
        if (FormGuard::looksLikeBot($r, 'contact')) {
            RateLimiter::hit('contact', $r->ip());
            Session::flash('success', 'Message envoyé avec succès ! Nous vous répondrons dans les plus brefs délais.');
            $this->redirect('/contact');
        }

        [$data, $errors] = Validator::check($r->allPost(), [
            'name'    => 'required|min:2|max:120',
            'email'   => 'required|email',
            'phone'   => 'phone',
            'subject' => 'required|in:' . Taxonomy::keys(Taxonomy::CONTACT_SUBJECTS),
            'region'  => 'in:' . Taxonomy::keys(Taxonomy::REGIONS),
            'message' => 'required|min:10|max:5000',
        ], [
            'name' => 'Le nom', 'email' => "L'email", 'phone' => 'Le téléphone',
            'subject' => 'Le sujet', 'region' => 'La région', 'message' => 'Le message',
        ]);

        if ($errors !== []) {
            Session::flashErrors($errors);
            Session::flashOld($r->allPost());
            $this->redirect('/contact');
        }

        RateLimiter::hit('contact', $r->ip());
        Message::create($data);
        Session::clearOld();
        FormGuard::arm('contact');
        Session::flash('success', 'Message envoyé avec succès ! Nous vous répondrons dans les plus brefs délais.');
        $this->redirect('/contact');
    }
}
