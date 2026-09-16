<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<main class="main-content">
<?php $pageIcon='fas fa-chart-pie'; $pageTitle='Reports & Analytics'; $pageDesc='Analyze student performance and course statistics.'; include 'topbar.php'; ?>
    <div class="page-content">

    <?php
    // =============================================
    // REAL DATA QUERIES
    // =============================================

    // 1. Average Student GPA (marks average from submissions)
    $gpa_stmt = $pdo->query("SELECT AVG(marks) as avg_gpa FROM submissions WHERE marks IS NOT NULL");
    $gpa_row = $gpa_stmt->fetch();
    $avg_gpa = $gpa_row['avg_gpa'] ? round($gpa_row['avg_gpa'] / 25, 2) : 0;
    // marks /100 scale → GPA /4 scale (divide by 25)

    // 2. Assignment Completion Rate
    $completion_stmt = $pdo->query("
        SELECT 
            COUNT(*) as total_submissions,
            (SELECT COUNT(*) FROM assignments) as total_assignments,
            (SELECT COUNT(DISTINCT student_id) FROM submissions) as students_submitted,
            (SELECT COUNT(*) FROM users WHERE role='student') as total_students
        FROM submissions
    ");
    $comp = $completion_stmt->fetch();
    $total_possible = max(1, $comp['total_assignments'] * $comp['total_students']);
    $completion_rate = round(($comp['total_submissions'] / $total_possible) * 100);
    $completion_rate = min(100, $completion_rate); // cap at 100%

    // 3. Total Material Downloads (count of materials viewed/downloaded)
    $downloads_stmt = $pdo->query("SELECT COUNT(*) as total FROM materials");
    $downloads_row = $downloads_stmt->fetch();
    $total_materials = $downloads_row['total'];

    // 4. Most Active Courses (by submissions count)
    $active_courses_stmt = $pdo->query("
        SELECT c.title, c.subject_code, COUNT(s.id) as interaction_count
        FROM courses c
        LEFT JOIN assignments a ON a.course_id = c.id
        LEFT JOIN submissions s ON s.assignment_id = a.id
        GROUP BY c.id
        ORDER BY interaction_count DESC
        LIMIT 5
    ");
    $active_courses = $active_courses_stmt->fetchAll();

    // Find max interactions for bar width scaling
    $max_interactions = 1;
    foreach ($active_courses as $ac) {
        if ($ac['interaction_count'] > $max_interactions) {
            $max_interactions = $ac['interaction_count'];
        }
    }
    ?>

    <!-- Stats Widgets -->
    <div class="card-grid resp-grid-3">
        <div class="glass-panel stat-card fade-in card-lift">
            <div>
                <p>Average Student GPA</p>
                <h3><?php echo number_format($avg_gpa, 2); ?></h3>
            </div>
            <i class="fas fa-chart-pie" style="color: #3b82f6;"></i>
        </div>
        <div class="glass-panel stat-card fade-in card-lift" style="animation-delay: 0.1s;">
            <div>
                <p>Assignment Completion</p>
                <h3><?php echo $completion_rate; ?>%</h3>
            </div>
            <i class="fas fa-check-double" style="color: #10b981;"></i>
        </div>
        <div class="glass-panel stat-card fade-in card-lift" style="animation-delay: 0.2s;">
            <div>
                <p>Total Materials</p>
                <h3><?php echo number_format($total_materials); ?></h3>
            </div>
            <i class="fas fa-cloud-download-alt" style="color: #f59e0b;"></i>
        </div>
    </div>

    <div class="resp-grid-1-1" style="margin-top:30px;">
        
        <!-- Top Performing Students -->
        <div class="glass-panel fade-in" style="padding: 20px; animation-delay: 0.3s;">
            <h3 style="margin-bottom: 20px; border-bottom: 1px solid var(--card-border); padding-bottom: 10px;">
                <i class="fas fa-trophy" style="color: #f59e0b;"></i> Top Performing Students
            </h3>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Avg Marks</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $pdo->query("
                        SELECT u.name, AVG(s.marks) as avg_marks 
                        FROM submissions s 
                        JOIN users u ON s.student_id = u.id 
                        WHERE s.marks IS NOT NULL 
                        GROUP BY u.id 
                        ORDER BY avg_marks DESC 
                        LIMIT 5
                    ");
                    $has_students = false;
                    while($row = $stmt->fetch()):
                        $has_students = true;
                    ?>
                    <tr>
                        <td style="font-weight: 500;"><?php echo htmlspecialchars($row['name']); ?></td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="height: 6px; width: 100px; background: var(--input-bg); border-radius: 3px; overflow: hidden;">
                                    <div style="height: 100%; width: <?php echo min(100, round($row['avg_marks'])); ?>%; background: #10b981;"></div>
                                </div>
                                <span style="font-weight: bold; color: #10b981;"><?php echo round($row['avg_marks'], 1); ?>%</span>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if (!$has_students): ?>
                    <tr>
                        <td colspan="2" style="text-align:center; color: var(--text-muted); padding: 20px;">
                            No graded submissions yet.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Most Active Courses (real data) -->
        <div class="glass-panel fade-in" style="padding: 20px; animation-delay: 0.4s;">
            <h3 style="margin-bottom: 20px; border-bottom: 1px solid var(--card-border); padding-bottom: 10px;">
                <i class="fas fa-fire" style="color: #ef4444;"></i> Most Active Courses
            </h3>
            <ul style="list-style: none; padding: 0;">
                <?php
                $colors = ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6'];
                if (empty($active_courses)): ?>
                    <li style="text-align:center; color: var(--text-muted); padding: 20px;">
                        No course activity yet.
                    </li>
                <?php else:
                    foreach ($active_courses as $i => $c):
                        // Scale bar width: minimum 5% if 0 interactions, max 95%
                        $width = $c['interaction_count'] > 0
                            ? max(5, round(($c['interaction_count'] / $max_interactions) * 95))
                            : 5;
                        $color = $colors[$i % count($colors)];
                        $label = $c['interaction_count'] == 1 ? '1 Submission' : $c['interaction_count'] . ' Submissions';
                ?>
                <li style="margin-bottom: 20px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 5px; font-size: 0.9rem;">
                        <span style="font-weight: 500;">
                            <?php echo htmlspecialchars($c['subject_code']); ?> - <?php echo substr(htmlspecialchars($c['title']), 0, 25); ?>...
                        </span>
                        <span><?php echo $label; ?></span>
                    </div>
                    <div style="height: 8px; background: var(--input-bg); border-radius: 4px; overflow: hidden;">
                        <div style="height: 100%; width: <?php echo $width; ?>%; background: <?php echo $color; ?>; border-radius: 4px; transition: width 0.6s ease;"></div>
                    </div>
                </li>
                <?php endforeach; endif; ?>
            </ul>
        </div>
    </div>
    </div>
</main>

<?php include 'footer.php'; ?>
