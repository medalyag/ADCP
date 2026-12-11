<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\RateLimiter;
use App\Core\Request;
use App\Core\Session;
use App\Core\Validator;
use App\Core\View;
use App\Models\Partnership;
use App\Models\Taxonomy;

final class PartnershipController extends Controller
{
    public function show(Request $r): void
    {
        FormGuard::arm('partnership');
        $this->view('pages/partnership', [
            'pageTitle' => 'Devenir partenaire',
            'errors' => Session::pullErrors(),
        ]);
        Session::clearOld();
    }

    public function send(Request $r): void
    {
        if (RateLimiter::tooMany('partnership', $r->ip(), 3, 3600)) {
            View::renderError(429);
            return;
        }
        if (FormGuard::looksLikeBot($r, 'partnership')) {
            RateLimiter::hit('partnership', $r->ip());
            Session::flash('success', 'Votre proposition a bien été envoyée. Nous l’étudierons et reviendrons vers vous.');
            $this->redirect('/partenariat');
        }

        [$data, $errors] = Validator::check($r->allPost(), [
            'organization' => 'required|min:2|max:160',
            'contact_name' => 'required|min:2|max:120',
            'email'        => 'required|email',
            'phone'        => 'phone',
            'website'      => 'url|max:255',
            'type'         => 'required|in:' . Taxonomy::keys(Taxonomy::PARTNER_TYPES),
            'proposal'     => 'required|min:30|max:5000',
            'consent'      => 'required|bool',
        ], [
            'organization' => "Le nom de l'organisation", 'contact_name' => 'Le nom du contact',
            'email' => "L'email", 'phone' => 'Le téléphone', 'website' => 'Le site web',
            'type' => 'Le type de partenariat', 'proposal' => 'La proposition',
            'consent' => "L'acceptation du traitement de vos données",
        ]);

        if ($errors !== []) {
            Session::flashErrors($errors);
            Session::flashOld($r->allPost());
            $this->redirect('/partenariat');
        }

        RateLimiter::hit('partnership', $r->ip());
        Partnership::create($data);
        Session::clearOld();
        FormGuard::arm('partnership');
        Session::flash('success', 'Votre proposition a bien été envoyée. Nous l’étudierons et reviendrons vers vous.');
        $this->redirect('/partenariat');
    }
}
