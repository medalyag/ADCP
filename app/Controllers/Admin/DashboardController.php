<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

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
        $this->view('admin/dashboard', [
            'pageTitle' => 'Tableau de bord',
            'stats' => [
                'projects' => (int) Database::value('SELECT COUNT(*) FROM projects'),
                'events' => (int) Database::value('SELECT COUNT(*) FROM events'),
                'articles' => (int) Database::value('SELECT COUNT(*) FROM articles'),
                'unread' => Message::unreadCount(),
                'offers' => Partnership::newCount(),
            ],
            'traffic' => ['today' => Stats::totals(1), 'week' => Stats::totals(7)],
            'messages' => array_slice(Message::all(), 0, 5),
            'offers' => array_slice(Partnership::all('new'), 0, 5),
        ], 'layouts/admin');
    }
}
