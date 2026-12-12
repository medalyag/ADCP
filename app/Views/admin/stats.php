<?php
use App\Models\Stats;

$deviceNames = ['desktop' => 'Ordinateur', 'mobile' => 'Téléphone', 'tablet' => 'Tablette'];

/** Tendance par rapport a la periode precedente. */
$trend = static function (int $now, int $before): string {
    if ($before === 0) {
        return $now > 0 ? 'Nouveau' : '—';
    }
    $pct = (int) round(($now - $before) / $before * 100);
    return ($pct > 0 ? '+' : '') . $pct . ' %';
};
$trendClass = static fn (int $now, int $before): string => $before === 0 ? 'flat' : ($now >= $before ? 'up' : 'down');

// --- Graphique SVG (genere cote serveur : la politique de securite interdit les scripts en ligne) ---
$W = 720; $H = 240; $padL = 38; $padR = 10; $padT = 14; $padB = 28;
$innerW = $W - $padL - $padR; $innerH = $H - $padT - $padB;
$n = count($daily);
$max = max(1, ...array_map(static fn ($d) => $d['views'], $daily));
$nice = max(4, (int) (ceil($max / 4) * 4)); // axe divisible par 4
$slot = $innerW / max(1, $n);
$barW = max(2, min(22, $slot * 0.62));
$y = static fn (int $v): float => $padT + $innerH - ($v / $nice) * $innerH;
$linePts = [];
?>
<div class="page-head">
    <h1>Statistiques de fréquentation</h1>
    <nav class="seg" aria-label="Période">
        <?php foreach ($periods as $p): ?>
        <a href="<?= e(url('/admin/statistiques?jours=' . $p)) ?>" class="<?= $p === $days ? 'on' : '' ?>" <?= $p === $days ? 'aria-current="true"' : '' ?>><?= (int) $p ?> jours</a>
        <?php endforeach; ?>
    </nav>
</div>

<div class="kpis">
    <div class="kpi">
        <span class="kpi-label">Visites aujourd'hui</span>
        <strong><?= (int) $today['visits'] ?></strong>
        <span class="kpi-sub"><?= (int) $today['views'] ?> page(s) vue(s)</span>
    </div>
    <div class="kpi">
        <span class="kpi-label">Visites · <?= (int) $days ?> jours</span>
        <strong><?= number_format($now['visits'], 0, ',', ' ') ?></strong>
        <span class="kpi-sub trend <?= e($trendClass($now['visits'], $before['visits'])) ?>"><?= e($trend($now['visits'], $before['visits'])) ?> vs période précédente</span>
    </div>
    <div class="kpi">
        <span class="kpi-label">Pages vues · <?= (int) $days ?> jours</span>
        <strong><?= number_format($now['views'], 0, ',', ' ') ?></strong>
        <span class="kpi-sub trend <?= e($trendClass($now['views'], $before['views'])) ?>"><?= e($trend($now['views'], $before['views'])) ?> vs période précédente</span>
    </div>
    <div class="kpi">
        <span class="kpi-label">Pages par visite</span>
        <strong><?= $now['visits'] > 0 ? e(number_format($now['views'] / $now['visits'], 1, ',', '')) : '—' ?></strong>
        <span class="kpi-sub">en moyenne</span>
    </div>
</div>

<section class="card" aria-labelledby="chart-title">
    <h2 id="chart-title">Évolution sur <?= (int) $days ?> jours</h2>
    <div class="legend"><span class="lg lg-views">Pages vues</span><span class="lg lg-visits">Visites</span></div>
    <?php if ($now['views'] === 0): ?>
        <p class="muted empty">Aucune visite enregistrée sur cette période. Les visites apparaissent ici dès que des visiteurs consultent le site.</p>
    <?php else: ?>
    <svg class="chart" viewBox="0 0 <?= $W ?> <?= $H ?>" role="img" aria-labelledby="chart-t chart-d" preserveAspectRatio="xMidYMid meet">
        <title id="chart-t">Pages vues et visites par jour</title>
        <desc id="chart-d"><?= (int) $now['views'] ?> pages vues et <?= (int) $now['visits'] ?> visites sur <?= (int) $days ?> jours. Le détail est dans le tableau sous le graphique.</desc>
        <?php for ($i = 0; $i <= 4; $i++): $val = (int) ($nice / 4 * $i); $yy = $y($val); ?>
        <line class="grid" x1="<?= $padL ?>" x2="<?= $W - $padR ?>" y1="<?= round($yy, 1) ?>" y2="<?= round($yy, 1) ?>"/>
        <text class="axis" x="<?= $padL - 6 ?>" y="<?= round($yy + 4, 1) ?>" text-anchor="end"><?= $val ?></text>
        <?php endfor; ?>
        <?php foreach ($daily as $i => $d):
            $x = $padL + $slot * $i + $slot / 2;
            $h = $d['views'] / $nice * $innerH;
            $linePts[] = round($x, 1) . ',' . round($y($d['visits']), 1); ?>
        <rect class="bar" x="<?= round($x - $barW / 2, 1) ?>" y="<?= round($y($d['views']), 1) ?>" width="<?= round($barW, 1) ?>" height="<?= round($h, 1) ?>" rx="2"><title><?= e(fr_date($d['day'])) ?> : <?= (int) $d['views'] ?> pages vues, <?= (int) $d['visits'] ?> visites</title></rect>
        <?php $every = max(1, (int) ceil($n / 8)); if (($i % $every === 0 && $i <= $n - 1 - (int) ceil($every / 2)) || $i === $n - 1): ?>
        <text class="axis" x="<?= round($x, 1) ?>" y="<?= $H - 8 ?>" text-anchor="middle"><?= e(date('d', strtotime($d['day'])) . ' ' . fr_month_short($d['day'])) ?></text>
        <?php endif; endforeach; ?>
        <polyline class="line" points="<?= e(implode(' ', $linePts)) ?>"/>
        <?php if ($n <= 31): foreach ($daily as $i => $d): ?>
        <circle class="dot" cx="<?= round($padL + $slot * $i + $slot / 2, 1) ?>" cy="<?= round($y($d['visits']), 1) ?>" r="3"/>
        <?php endforeach; endif; ?>
    </svg>
    <details class="data-table">
        <summary>Voir les chiffres jour par jour</summary>
        <div class="table-wrap"><table>
            <thead><tr><th>Jour</th><th>Visites</th><th>Pages vues</th></tr></thead>
            <tbody>
            <?php foreach (array_reverse($daily) as $d): ?>
            <tr><td><?= e(fr_date($d['day'])) ?></td><td><?= (int) $d['visits'] ?></td><td><?= (int) $d['views'] ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    </details>
    <?php endif; ?>
</section>

<div class="two-col">
    <section class="card">
        <h2>Pages les plus consultées</h2>
        <?php if ($pages === []): ?><p class="muted">Pas encore de données.</p><?php endif; ?>
        <ol class="bars">
            <?php $top = $pages[0]['views'] ?? 1; foreach ($pages as $p): ?>
            <li><span class="bars-label" title="<?= e($p['path']) ?>"><?= e(Stats::pageLabel($p['path'])) ?></span>
                <span class="bars-track"><span class="bars-fill" style="width:<?= max(2, (int) round($p['views'] / $top * 100)) ?>%"></span></span>
                <span class="bars-n"><?= (int) $p['views'] ?></span></li>
            <?php endforeach; ?>
        </ol>
    </section>
    <section class="card">
        <h2>D'où viennent les visiteurs</h2>
        <?php if ($referrers === []): ?><p class="muted">Aucun site référent : les visiteurs arrivent surtout directement (lien partagé, favori, saisie de l'adresse).</p><?php endif; ?>
        <ol class="bars">
            <?php $top = $referrers[0]['views'] ?? 1; foreach ($referrers as $p): ?>
            <li><span class="bars-label"><?= e($p['referrer']) ?></span>
                <span class="bars-track"><span class="bars-fill" style="width:<?= max(2, (int) round($p['views'] / $top * 100)) ?>%"></span></span>
                <span class="bars-n"><?= (int) $p['views'] ?></span></li>
            <?php endforeach; ?>
        </ol>
    </section>
</div>

<div class="two-col">
    <section class="card">
        <h2>Appareils</h2>
        <?php if ($devices === []): ?><p class="muted">Pas encore de données.</p><?php endif; ?>
        <ol class="bars">
            <?php $tot = max(1, array_sum(array_column($devices, 'views'))); foreach ($devices as $p): ?>
            <li><span class="bars-label"><?= e($deviceNames[$p['label']] ?? $p['label']) ?></span>
                <span class="bars-track"><span class="bars-fill" style="width:<?= max(2, (int) round($p['views'] / $tot * 100)) ?>%"></span></span>
                <span class="bars-n"><?= (int) round($p['views'] / $tot * 100) ?> %</span></li>
            <?php endforeach; ?>
        </ol>
    </section>
    <section class="card">
        <h2>Navigateurs</h2>
        <?php if ($browsers === []): ?><p class="muted">Pas encore de données.</p><?php endif; ?>
        <ol class="bars">
            <?php $tot = max(1, array_sum(array_column($browsers, 'views'))); foreach ($browsers as $p): ?>
            <li><span class="bars-label"><?= e($p['label']) ?></span>
                <span class="bars-track"><span class="bars-fill" style="width:<?= max(2, (int) round($p['views'] / $tot * 100)) ?>%"></span></span>
                <span class="bars-n"><?= (int) round($p['views'] / $tot * 100) ?> %</span></li>
            <?php endforeach; ?>
        </ol>
    </section>
</div>

<p class="muted note">
    <strong>Respect de la vie privée :</strong> aucun cookie, aucune adresse IP conservée. Une « visite » est un visiteur compté une fois par jour.
    Les robots, l'équipe connectée et les navigateurs qui demandent de ne pas être suivis (« Ne pas suivre ») ne sont pas comptés, donc les chiffres sont des ordres de grandeur fiables, légèrement sous-estimés.
    Les données sont effacées automatiquement après 13 mois.
</p>
