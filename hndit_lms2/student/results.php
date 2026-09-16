<?php include 'header.php'; ?>

<style>
/* ── Page Heading ───────────────────────────────────────────── */
.page-heading { margin-bottom: 36px; }
.page-heading h1 { font-size:2rem;font-weight:800;color:var(--text-color);letter-spacing:-0.5px;display:flex;align-items:center;gap:12px; }
.page-heading h1 .head-icon { width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.2rem;color:#fff;box-shadow:0 4px 16px rgba(99,102,241,0.4); }
.page-heading p { color:var(--text-muted);font-size:0.93rem;margin-top:8px;padding-left:56px; }

/* ── Stats Row ──────────────────────────────────────────────── */
.stats-row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 28px;
}
.stat-card {
    background: var(--glass-panel-bg);
    border: 1px solid var(--glass-panel-border);
    border-radius: 18px;
    padding: 22px 20px;
    display: flex;
    align-items: center;
    gap: 16px;
    transition: transform 0.2s, box-shadow 0.2s;
}
.stat-card:hover { transform: translateY(-3px); box-shadow: var(--shadow); }
.stat-icon {
    width: 48px; height: 48px; border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.3rem; color: #fff; flex-shrink: 0;
}
.stat-info p { font-size: 0.78rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px; }
.stat-info h2 { font-size: 1.7rem; font-weight: 800; line-height: 1; }


/* ── Two-column layout ──────────────────────────────────────── */
.results-grid {
    display: grid;
    grid-template-columns: 1fr 340px;
    gap: 24px;
    margin-bottom: 28px;
    align-items: start;
}

/* ── Subject Progress Cards ─────────────────────────────────── */
.subject-list { display: flex; flex-direction: column; gap: 14px; }
.subject-card {
    background: var(--glass-panel-bg);
    border: 1px solid var(--glass-panel-border);
    border-radius: 16px;
    padding: 18px 20px;
    transition: transform 0.2s, box-shadow 0.2s;
}
.subject-card:hover { transform: translateX(4px); box-shadow: var(--shadow-sm); }
.subject-top { display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px; gap: 12px; }
.subject-name { font-weight: 700; font-size: 0.95rem; }
.subject-meta { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
.subject-sem-tag {
    background: var(--input-bg); border: 1px solid var(--card-border);
    padding: 3px 10px; border-radius: 6px; font-size: 0.73rem; color: var(--text-muted); font-weight: 600;
}
.subject-score {
    font-size: 1.3rem; font-weight: 900;
}
.score-green { color: var(--success-color); }
.score-blue  { color: var(--primary-color); }
.score-amber { color: var(--warning-color); }
.score-red   { color: var(--danger-color); }
.score-muted { color: var(--text-muted); font-size: 1rem; font-weight: 500; }

.progress-track {
    height: 6px; border-radius: 99px;
    background: var(--card-border);
    overflow: hidden;
}
.progress-fill {
    height: 100%; border-radius: 99px;
    transition: width 0.8s cubic-bezier(0.4,0,0.2,1);
}
.fill-green  { background: linear-gradient(90deg, #10b981, #34d399); }
.fill-blue   { background: linear-gradient(90deg, #3b82f6, #818cf8); }
.fill-amber  { background: linear-gradient(90deg, #f59e0b, #fbbf24); }
.fill-red    { background: linear-gradient(90deg, #ef4444, #f87171); }

/* ── Sidebar Panels ─────────────────────────────────────────── */
.side-panel {
    background: var(--glass-panel-bg);
    border: 1px solid var(--glass-panel-border);
    border-radius: 20px;
    padding: 22px;
    margin-bottom: 20px;
}
.side-panel:last-child { margin-bottom: 0; }
.side-panel-title {
    font-size: 0.82rem; font-weight: 700; text-transform: uppercase;
    letter-spacing: 0.5px; color: var(--text-muted);
    margin-bottom: 18px; display: flex; align-items: center; gap: 8px;
}
.side-panel-title i { color: var(--primary-color); }

/* ── Grade Pie Legend ───────────────────────────────────────── */
.pie-wrap { position: relative; display: flex; align-items: center; gap: 18px; }
canvas#pieChart { flex-shrink: 0; }
.pie-legend { display: flex; flex-direction: column; gap: 8px; flex: 1; }
.pie-legend-item { display: flex; align-items: center; gap: 8px; font-size: 0.82rem; }
.pie-dot { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }
.pie-legend-label { color: var(--text-muted); flex: 1; }
.pie-legend-count { font-weight: 800; font-size: 0.9rem; }

/* ── Submission Timeline ────────────────────────────────────── */
.timeline { display: flex; flex-direction: column; gap: 0; }
.tl-item { display: flex; gap: 14px; position: relative; }
.tl-item:not(:last-child) .tl-line {
    position: absolute; left: 15px; top: 32px;
    width: 2px; bottom: 0;
    background: linear-gradient(180deg, var(--primary-color), transparent);
    opacity: 0.2;
}
.tl-dot-wrap { flex-shrink: 0; width: 30px; display: flex; flex-direction: column; align-items: center; padding-top: 2px; }
.tl-dot {
    width: 12px; height: 12px; border-radius: 50%; border: 2px solid;
    flex-shrink: 0; margin-top: 4px; position: relative; z-index: 1;
}
.tl-dot.green  { border-color: var(--success-color); background: rgba(16,185,129,0.25); }
.tl-dot.blue   { border-color: var(--primary-color); background: rgba(59,130,246,0.25); }
.tl-dot.amber  { border-color: var(--warning-color); background: rgba(245,158,11,0.25); }
.tl-dot.red    { border-color: var(--danger-color);  background: rgba(239,68,68,0.25); }
.tl-dot.muted  { border-color: var(--card-border);   background: var(--card-border); }
.tl-body { padding-bottom: 18px; flex: 1; }
.tl-title { font-size: 0.88rem; font-weight: 700; line-height: 1.3; margin-bottom: 3px; }
.tl-meta  { font-size: 0.75rem; color: var(--text-muted); display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
.tl-score-pill {
    display: inline-flex; align-items: center;
    padding: 1px 8px; border-radius: 20px; font-size: 0.73rem; font-weight: 700;
}
.tl-score-pill.green { background: rgba(16,185,129,0.15); color: var(--success-color); }
.tl-score-pill.blue  { background: rgba(59,130,246,0.15); color: var(--primary-color); }
.tl-score-pill.amber { background: rgba(245,158,11,0.15); color: var(--warning-color); }
.tl-score-pill.red   { background: rgba(239,68,68,0.15);  color: var(--danger-color); }
.tl-score-pill.muted { background: var(--input-bg); color: var(--text-muted); }

.rank-box {
    background: linear-gradient(135deg, rgba(99,102,241,0.1), rgba(139,92,246,0.1));
    border: 1px solid rgba(99,102,241,0.2);
    border-radius: 14px;
    padding: 16px;
    text-align: center;
}
.rank-box .rank-label { font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-muted); }
.rank-box .rank-value { font-size: 2rem; font-weight: 900; color: var(--accent-color); line-height: 1.2; margin: 4px 0; }
.rank-box .rank-sub { font-size: 0.78rem; color: var(--text-muted); }

/* ── Assignment Table ───────────────────────────────────────── */
.section-title { font-weight: 800; font-size: 1.05rem; margin-bottom: 16px; display: flex; align-items: center; gap: 10px; }
.section-title i { color: var(--primary-color); }

.results-table-wrap { border-radius: 18px; overflow: hidden; border: 1px solid var(--glass-panel-border); }
.results-table { width: 100%; border-collapse: collapse; }
.results-table thead tr { background: rgba(99,102,241,0.06); }
.results-table th { padding: 14px 20px; font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-muted); text-align: left; }
.results-table th:last-child { text-align: right; }
.results-table tbody tr { border-top: 1px solid var(--card-border); transition: background 0.15s; }
.results-table tbody tr:hover { background: var(--card-bg-hover); }
.results-table td { padding: 14px 20px; font-size: 0.9rem; vertical-align: middle; }
.results-table td:last-child { text-align: right; }

.grade-chip {
    display: inline-flex; align-items: center; justify-content: center;
    width: 34px; height: 34px; border-radius: 8px;
    font-size: 0.8rem; font-weight: 800;
}
.grade-A { background: rgba(16,185,129,0.15); color: var(--success-color); }
.grade-B { background: rgba(59,130,246,0.15); color: var(--primary-color); }
.grade-C { background: rgba(245,158,11,0.15); color: var(--warning-color); }
.grade-F { background: rgba(239,68,68,0.15); color: var(--danger-color); }
.grade-P { background: var(--input-bg); color: var(--text-muted); }

/* ── Responsive ─────────────────────────────────────────────── */
@media (max-width: 960px) {
    .results-grid { grid-template-columns: 1fr; }

}
@media (max-width: 640px) {
    .stats-row { grid-template-columns: repeat(2, 1fr); }

}
@media (max-width: 400px) {
    .stats-row { grid-template-columns: 1fr; }
}
</style>

<?php
/* ── Helper: letter grade ─────────────────────────── */
function getGrade($marks) {
    if ($marks === null) return ['P', 'grade-P', 'Pending'];
    if ($marks >= 75) return ['A',  'grade-A', 'Excellent'];
    if ($marks >= 65) return ['B',  'grade-B', 'Good'];
    if ($marks >= 50) return ['C',  'grade-C', 'Average'];
    return ['F', 'grade-F', 'Fail'];
}
/* ── Helper: progress bar colour class ───────────── */
function scoreClass($marks) {
    if ($marks === null) return ['score-muted', 'fill-blue'];
    if ($marks >= 75) return ['score-green', 'fill-green'];
    if ($marks >= 65) return ['score-blue',  'fill-blue'];
    if ($marks >= 50) return ['score-amber', 'fill-amber'];
    return ['score-red', 'fill-red'];
}

/* ── Fetch all submissions for this student ───────── */
$stmt = $pdo->prepare("
    SELECT s.*, a.title, a.semester
    FROM submissions s
    JOIN assignments a ON s.assignment_id = a.id
    WHERE s.student_id = ?
    ORDER BY s.submitted_at DESC
");
$stmt->execute([$user_id]);
$all = $stmt->fetchAll();

/* ── Compute subject averages ─────────────────────── */
$subjectMap = [];
foreach ($all as $r) {
    $key = $r['title'];
    if (!isset($subjectMap[$key])) {
        $subjectMap[$key] = ['marks' => [], 'semester' => $r['semester']];
    }
    if ($r['marks'] !== null) $subjectMap[$key]['marks'][] = $r['marks'];
}

/* ── Stats ────────────────────────────────────────── */
$totalAssignments  = count($all);
$gradedCount       = count(array_filter($all, fn($r) => $r['marks'] !== null));
$passCount         = count(array_filter($all, fn($r) => $r['marks'] !== null && $r['marks'] >= 50));
$highestMark       = $gradedCount ? max(array_column(array_filter($all, fn($r) => $r['marks'] !== null), 'marks')) : null;
?>

<main class="main-content">

    <!-- Page Heading -->
    <div class="page-heading">
        <h1>
            <span class="head-icon" style="background:linear-gradient(135deg,#8b5cf6,#ec4899);">
                <i class="fas fa-chart-line"></i>
            </span>
            Results & Performance
        </h1>
        <p>Track your grades and marks.</p>
    </div>

    <!-- Stats Row -->
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon" style="background:linear-gradient(135deg,#3b82f6,#6366f1);">
                <i class="fas fa-file-alt"></i>
            </div>
            <div class="stat-info">
                <p>Total Assignments</p>
                <h2><?php echo $totalAssignments; ?></h2>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:linear-gradient(135deg,#10b981,#059669);">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-info">
                <p>Graded</p>
                <h2><?php echo $gradedCount; ?></h2>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:linear-gradient(135deg,#f59e0b,#d97706);">
                <i class="fas fa-trophy"></i>
            </div>
            <div class="stat-info">
                <p>Passed</p>
                <h2><?php echo $passCount; ?></h2>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:linear-gradient(135deg,#ec4899,#8b5cf6);">
                <i class="fas fa-star"></i>
            </div>
            <div class="stat-info">
                <p>Highest Mark</p>
                <h2><?php echo $highestMark !== null ? $highestMark : '—'; ?></h2>
            </div>
        </div>
    </div>


    <!-- Two-column: Subject cards + Chart -->
    <div class="results-grid">

        <!-- Subject-wise Performance -->
        <div>
            <p class="section-title"><i class="fas fa-book-open"></i> Subject Performance</p>
            <?php if (!empty($subjectMap)): ?>
            <div class="subject-list">
                <?php foreach ($subjectMap as $subjectName => $data):
                    $avg   = count($data['marks']) ? round(array_sum($data['marks']) / count($data['marks'])) : null;
                    [$sc, $fc] = scoreClass($avg);
                    $width = $avg !== null ? $avg : 0;
                ?>
                <div class="subject-card">
                    <div class="subject-top">
                        <span class="subject-name"><?php echo htmlspecialchars($subjectName); ?></span>
                        <div class="subject-meta">
                            <span class="subject-sem-tag"><?php echo htmlspecialchars($data['semester']); ?></span>
                            <span class="subject-score <?php echo $sc; ?>">
                                <?php echo $avg !== null ? $avg . '<small style="font-size:0.6em;font-weight:600;">/100</small>' : '<span class="score-muted">Pending</span>'; ?>
                            </span>
                        </div>
                    </div>
                    <div class="progress-track">
                        <div class="progress-fill <?php echo $fc; ?>" style="width:<?php echo $width; ?>%"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div style="padding:40px;text-align:center;opacity:0.6;color:var(--text-muted);">
                <i class="fas fa-inbox" style="font-size:2.5rem;display:block;margin-bottom:12px;"></i>
                No subject data yet.
            </div>
            <?php endif; ?>
        </div>

        <!-- Sidebar -->
        <div>

            <?php
            /* ── Grade distribution counts ── */
            $gradeCounts = ['A' => 0, 'B' => 0, 'C' => 0, 'F' => 0, 'P' => 0];
            foreach ($all as $r) {
                [$g] = getGrade($r['marks']);
                $gradeCounts[$g]++;
            }
            ?>

            <!-- Grade Distribution Pie -->
            <div class="side-panel">
                <p class="side-panel-title"><i class="fas fa-chart-pie"></i> Grade Distribution</p>
                <div class="pie-wrap">
                    <canvas id="pieChart" width="110" height="110"></canvas>
                    <div class="pie-legend">
                        <div class="pie-legend-item">
                            <div class="pie-dot" style="background:#10b981;"></div>
                            <span class="pie-legend-label">A — Excellent (≥75)</span>
                            <span class="pie-legend-count" style="color:var(--success-color);"><?php echo $gradeCounts['A']; ?></span>
                        </div>
                        <div class="pie-legend-item">
                            <div class="pie-dot" style="background:#3b82f6;"></div>
                            <span class="pie-legend-label">B — Good (≥65)</span>
                            <span class="pie-legend-count" style="color:var(--primary-color);"><?php echo $gradeCounts['B']; ?></span>
                        </div>
                        <div class="pie-legend-item">
                            <div class="pie-dot" style="background:#f59e0b;"></div>
                            <span class="pie-legend-label">C — Average (≥50)</span>
                            <span class="pie-legend-count" style="color:var(--warning-color);"><?php echo $gradeCounts['C']; ?></span>
                        </div>
                        <div class="pie-legend-item">
                            <div class="pie-dot" style="background:#ef4444;"></div>
                            <span class="pie-legend-label">F — Fail (&lt;50)</span>
                            <span class="pie-legend-count" style="color:var(--danger-color);"><?php echo $gradeCounts['F']; ?></span>
                        </div>
                        <div class="pie-legend-item">
                            <div class="pie-dot" style="background:rgba(148,163,184,0.4);"></div>
                            <span class="pie-legend-label">Pending</span>
                            <span class="pie-legend-count" style="color:var(--text-muted);"><?php echo $gradeCounts['P']; ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submission Timeline -->
            <div class="side-panel">
                <p class="side-panel-title"><i class="fas fa-history"></i> Submission Timeline</p>
                <?php if (!empty($all)):
                    // Show latest 6
                    $recent = array_slice($all, 0, 6);
                    $dotColorMap = ['score-green'=>'green','score-blue'=>'blue','score-amber'=>'amber','score-red'=>'red','score-muted'=>'muted'];
                ?>
                <div class="timeline">
                    <?php foreach ($recent as $idx => $r):
                        [$sc] = scoreClass($r['marks']);
                        $dotCls = $dotColorMap[$sc] ?? 'muted';
                        $pillCls = $dotCls;
                        [$g] = getGrade($r['marks']);
                        $isLast = ($idx === count($recent) - 1);
                    ?>
                    <div class="tl-item">
                        <?php if (!$isLast): ?><span class="tl-line"></span><?php endif; ?>
                        <div class="tl-dot-wrap">
                            <div class="tl-dot <?php echo $dotCls; ?>"></div>
                        </div>
                        <div class="tl-body">
                            <div class="tl-title"><?php echo htmlspecialchars($r['title']); ?></div>
                            <div class="tl-meta">
                                <span><?php echo date('M d, Y', strtotime($r['submitted_at'])); ?></span>
                                <span class="tl-score-pill <?php echo $pillCls; ?>">
                                    <?php echo $r['marks'] !== null ? $r['marks'] . '/100 · ' . $g : 'Pending'; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div style="text-align:center;padding:20px;color:var(--text-muted);font-size:0.85rem;opacity:0.7;">
                    <i class="fas fa-inbox" style="display:block;font-size:1.8rem;margin-bottom:8px;"></i>
                    No submissions yet.
                </div>
                <?php endif; ?>
            </div>

            <!-- Class Rank -->
            <?php
            // $rankStmt = $pdo->prepare("SELECT COUNT(*) + 1 AS rank FROM (SELECT student_id, AVG(marks) AS avg FROM submissions GROUP BY student_id HAVING avg > (SELECT AVG(marks) FROM submissions WHERE student_id = ?)) x");
            // $rankStmt->execute([$user_id]);
            // $rank = $rankStmt->fetchColumn();
            $rank = 4; // ← placeholder
            $total_students = 28; // ← placeholder
            ?>
            <div class="rank-box">
                <p class="rank-label"><i class="fas fa-users"></i> Class Rank</p>
                <div class="rank-value">#<?php echo $rank; ?></div>
                <p class="rank-sub">out of <?php echo $total_students; ?> students</p>
            </div>

        </div>
    </div>

    <!-- Assignment Marks Table -->
    <p class="section-title"><i class="fas fa-list-alt"></i> Assignment Marks</p>
    <div class="results-table-wrap">
        <table class="results-table">
            <thead>
                <tr>
                    <th>Assignment Title</th>
                    <th>Course / Semester</th>
                    <th>Submitted On</th>
                    <th>Grade</th>
                    <th>Marks</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($all)): foreach ($all as $r):
                    [$grade, $gradeClass, $gradeLabel] = getGrade($r['marks']);
                ?>
                <tr>
                    <td style="font-weight:600;"><?php echo htmlspecialchars($r['title']); ?></td>
                    <td>
                        <span class="subject-sem-tag" style="display:inline-block;">
                            <?php echo htmlspecialchars($r['semester']); ?>
                        </span>
                    </td>
                    <td style="color:var(--text-muted);font-size:0.88rem;">
                        <?php echo date('M d, Y', strtotime($r['submitted_at'])); ?>
                    </td>
                    <td>
                        <span class="grade-chip <?php echo $gradeClass; ?>" title="<?php echo $gradeLabel; ?>">
                            <?php echo $grade; ?>
                        </span>
                    </td>
                    <td style="font-weight:800;font-size:1.05rem;">
                        <?php if ($r['marks'] !== null):
                            [$sc] = scoreClass($r['marks']); ?>
                            <span class="<?php echo $sc; ?>"><?php echo $r['marks']; ?><small style="font-size:0.65em;font-weight:500;opacity:0.7;">/100</small></span>
                        <?php else: ?>
                            <span style="color:var(--text-muted);font-size:0.85rem;font-weight:500;">Pending Review</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; else: ?>
                <tr>
                    <td colspan="5" style="padding:36px;text-align:center;opacity:0.7;color:var(--text-muted);">
                        <i class="fas fa-inbox" style="display:block;font-size:2rem;margin-bottom:10px;"></i>
                        No results available yet.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</main>

<!-- Chart.js — Grade Pie Chart -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
(function () {
    const ctx = document.getElementById('pieChart');
    if (!ctx) return;

    const counts = <?php echo json_encode(array_values($gradeCounts)); ?>;
    // Order: A, B, C, F, P
    const total = counts.reduce((a, b) => a + b, 0);

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['A', 'B', 'C', 'F', 'Pending'],
            datasets: [{
                data: counts,
                backgroundColor: [
                    'rgba(16,185,129,0.85)',
                    'rgba(59,130,246,0.85)',
                    'rgba(245,158,11,0.85)',
                    'rgba(239,68,68,0.85)',
                    'rgba(148,163,184,0.3)'
                ],
                borderColor: 'transparent',
                hoverOffset: 6
            }]
        },
        options: {
            cutout: '68%',
            responsive: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: c => ` ${c.label}: ${c.parsed} assignment${c.parsed !== 1 ? 's' : ''}`
                    }
                }
            }
        },
        plugins: [{
            id: 'centerText',
            beforeDraw(chart) {
                const { ctx, chartArea: { width, height, left, top } } = chart;
                ctx.save();
                const cx = left + width / 2;
                const cy = top + height / 2;
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                ctx.fillStyle = getComputedStyle(document.documentElement)
                    .getPropertyValue('--text-color').trim() || '#f8fafc';
                ctx.font = 'bold 22px Outfit, sans-serif';
                ctx.fillText(total, cx, cy - 6);
                ctx.font = '500 10px Outfit, sans-serif';
                ctx.fillStyle = getComputedStyle(document.documentElement)
                    .getPropertyValue('--text-muted').trim() || '#94a3b8';
                ctx.fillText('total', cx, cy + 10);
                ctx.restore();
            }
        }]
    });
})();
</script>

<?php include 'footer.php'; ?>
