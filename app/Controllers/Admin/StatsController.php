<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Models\Stats;

final class StatsController extends Controller
{
    public function index(Request $r): void
    {
        $days = (int) $r->query('jours', 30);
        if (!in_array($days, Stats::PERIODS, true)) {
            $days = 30;
        }
        $this->view('admin/stats', [
            'pageTitle' => 'Statistiques',
            'days' => $days,
            'periods' => Stats::PERIODS,
            'now' => Stats::totals($days),
            'before' => Stats::previousTotals($days),
            'today' => Stats::totals(1),
            'daily' => Stats::daily($days),
            'pages' => Stats::topPages($days),
            'referrers' => Stats::referrers($days),
            'devices' => Stats::breakdown('device', $days),
            'browsers' => Stats::breakdown('browser', $days),
        ], 'layouts/admin');
    }
}
