<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Core\Request;
use App\Models\Message;
use App\Models\Partnership;
use App\Models\Stats;

final class DashboardController extends Controller
{
    public function index(Request $r): void
    {
        $isAdmin = Auth::hasRole('admin');
        $this->view('admin/dashboard', [
            'isAdmin' => $isAdmin,
            'pageTitle' => 'Tableau de bord',
            'stats' => [
                'projects' => (int) Database::value('SELECT COUNT(*) FROM projects'),
                'events' => (int) Database::value('SELECT COUNT(*) FROM events'),
                'articles' => (int) Database::value('SELECT COUNT(*) FROM articles'),
                'unread' => $isAdmin ? Message::unreadCount() : 0,
                'offers' => $isAdmin ? Partnership::newCount() : 0,
            ],
            'traffic' => ['today' => Stats::totals(1), 'week' => Stats::totals(7)],
            'messages' => $isAdmin ? array_slice(Message::all(), 0, 5) : [],
            'offers' => $isAdmin ? array_slice(Partnership::all('new'), 0, 5) : [],
        ], 'layouts/admin');
    }
}
