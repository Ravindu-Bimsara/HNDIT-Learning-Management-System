<?php include 'header.php'; ?>

<style>
.page-heading { margin-bottom: 36px; }
.page-heading h1 { font-size:2rem;font-weight:800;color:var(--text-color);letter-spacing:-0.5px;display:flex;align-items:center;gap:12px; }
.page-heading h1 .head-icon { width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.2rem;color:#fff;box-shadow:0 4px 16px rgba(99,102,241,0.4); }
.page-heading p { color:var(--text-muted);font-size:0.93rem;margin-top:8px;padding-left:56px; }
</style>

<main class="main-content">
    <div class="page-heading reveal">
        <h1><span class="head-icon" style="background:linear-gradient(135deg,#f59e0b,#ef4444);"><i class="fas fa-book-open"></i></span>My Courses</h1>
        <p>View and track your enrolled courses by semester.</p>
    </div>


    <!-- Filter by Semester -->
    <div class="reveal reveal-delay-1" style="margin-bottom: 25px; display: flex; gap: 10px;">
        <a href="?semester=all" class="glass-btn <?php echo (!isset($_GET['semester']) || $_GET['semester'] == 'all') ? 'active-filter' : ''; ?>" style="background: <?php echo (!isset($_GET['semester']) || $_GET['semester'] == 'all') ? 'var(--primary-color)' : 'var(--card-bg)'; ?>; color: <?php echo (!isset($_GET['semester']) || $_GET['semester'] == 'all') ? 'white' : 'var(--text-color)'; ?>;">All</a>
        <a href="?semester=1st" class="glass-btn" style="background: <?php echo (isset($_GET['semester']) && $_GET['semester'] == '1st') ? 'var(--primary-color)' : 'var(--card-bg)'; ?>; color: <?php echo (isset($_GET['semester']) && $_GET['semester'] == '1st') ? 'white' : 'var(--text-color)'; ?>;">1st Semester</a>
        <a href="?semester=2nd" class="glass-btn" style="background: <?php echo (isset($_GET['semester']) && $_GET['semester'] == '2nd') ? 'var(--primary-color)' : 'var(--card-bg)'; ?>; color: <?php echo (isset($_GET['semester']) && $_GET['semester'] == '2nd') ? 'white' : 'var(--text-color)'; ?>;">2nd Semester</a>
        <a href="?semester=3rd" class="glass-btn" style="background: <?php echo (isset($_GET['semester']) && $_GET['semester'] == '3rd') ? 'var(--primary-color)' : 'var(--card-bg)'; ?>; color: <?php echo (isset($_GET['semester']) && $_GET['semester'] == '3rd') ? 'white' : 'var(--text-color)'; ?>;">3rd Semester</a>
        <a href="?semester=4th" class="glass-btn" style="background: <?php echo (isset($_GET['semester']) && $_GET['semester'] == '4th') ? 'var(--primary-color)' : 'var(--card-bg)'; ?>; color: <?php echo (isset($_GET['semester']) && $_GET['semester'] == '4th') ? 'white' : 'var(--text-color)'; ?>;">4th Semester</a>
    </div>

    <div class="card-grid" style="grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));">
        <?php
        $semesterFilter = $_GET['semester'] ?? 'all';
        if ($semesterFilter !== 'all') {
            $stmt = $pdo->prepare("SELECT * FROM courses WHERE semester = ? ORDER BY title ASC");
            $stmt->execute([$semesterFilter]);
        } else {
            $stmt = $pdo->query("SELECT * FROM courses ORDER BY semester ASC, title ASC");
        }
        
        $delayClasses = ['', ' reveal-delay-1', ' reveal-delay-2', ' reveal-delay-3', ' reveal-delay-4'];
        $cardIndex = 0;
        while ($row = $stmt->fetch()):
            $delay = $delayClasses[$cardIndex % 5];
            $cardIndex++;
        ?>
        <div class="glass-panel reveal<?= $delay ?>" style="display: flex; flex-direction: column; overflow: hidden; transition: transform 0.3s;">
            <div style="height: 120px; background: linear-gradient(135deg, var(--primary-color), #8b5cf6); padding: 20px; color: white; display: flex; flex-direction: column; justify-content: space-between;">
                <span style="background: rgba(255,255,255,0.2); padding: 4px 8px; border-radius: 4px; font-size: 0.8rem; align-self: flex-start; backdrop-filter: blur(5px);">
                    <?php echo htmlspecialchars($row['subject_code']); ?>
                </span>
                <h3 style="margin: 0; font-size: 1.2rem; text-shadow: 0 2px 4px rgba(0,0,0,0.2);"><?php echo htmlspecialchars($row['title']); ?></h3>
            </div>
            <div style="padding: 20px; flex: 1; display: flex; flex-direction: column;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 0.9rem; opacity: 0.8;">
                    <span><i class="fas fa-layer-group"></i> <?php echo htmlspecialchars($row['semester']); ?> Sem</span>
                    <span><i class="fas fa-tag"></i> <?php echo htmlspecialchars($row['category']); ?></span>
                </div>
                
                <!-- Progress Bar -->
                <div style="margin-bottom: 20px;">
                    <div style="display: flex; justify-content: space-between; font-size: 0.8rem; margin-bottom: 5px;">
                        <span>Course Progress</span>
                        <span>45%</span>
                    </div>
                    <div style="height: 6px; background: var(--input-bg); border-radius: 3px; overflow: hidden;">
                        <div style="height: 100%; width: 45%; background: var(--primary-color); border-radius: 3px;"></div>
                    </div>
                </div>

                <div style="margin-top: auto; display: flex; gap: 10px;">
                    <a href="materials.php?course=<?php echo $row['id']; ?>" class="glass-btn" style="flex: 1; text-align: center; text-decoration: none; font-size: 0.9rem;">
                        <i class="fas fa-folder-open"></i> Materials
                    </a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</main>

<?php include 'footer.php'; ?>
