<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;

final class SupportController extends Controller
{
    public function index(Request $r): void
    {
        $this->view('pages/support', ['pageTitle' => 'Soutenir l\'ADCP']);
    }
}
