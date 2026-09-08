<?php
$stats = $stats ?? ['today_classes' => 0, 'pending_attendance' => 0, 'makeup_classes' => 0, 'cancelled_classes' => 0];
?>
<section class="screen single-screen dashboard-screen">
    <div class="page-panel">
        <div class="panel-header">
            <div>
                <p class="eyebrow">Teacher</p>
                <h2>Teacher Dashboard</h2>
            </div>
            <a href="index.php" class="secondary-btn small">Switch Role</a>
        </div>

        <div class="stats-grid">
            <div class="stat-box"><span class="stat-label">Today Classes</span><strong><?= (int)$stats['today_classes'] ?></strong></div>
            <div class="stat-box"><span class="stat-label">Pending Attendance</span><strong><?= (int)$stats['pending_attendance'] ?></strong></div>
            <div class="stat-box"><span class="stat-label">Makeup Classes</span><strong><?= (int)$stats['makeup_classes'] ?></strong></div>
            <div class="stat-box"><span class="stat-label">Cancelled Classes</span><strong><?= (int)$stats['cancelled_classes'] ?></strong></div>
        </div>

        <div class="menu-stack">
            <a href="index.php?page=conduct-makeup-class" class="menu-button">Conduct Makeup Class</a>
        </div>

        <div class="content-block">
            <h3>Assigned Classes</h3>
            <?php if (!empty($classes)): ?>
                <?php foreach ($classes as $row): ?>
                    <div class="data-row">
                        <div><strong><?= htmlspecialchars($row['COURSENAME'] ?? '') ?></strong><br><span><?= htmlspecialchars($row['ROOMNAME'] ?? '') ?></span></div>
                        <span><?= htmlspecialchars($row['CLASSDAY'] ?? '') ?><br><?= htmlspecialchars($row['STARTTIME'] ?? '') ?> - <?= htmlspecialchars($row['ENDTIME'] ?? '') ?></span>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="empty-state">No classes assigned.</p>
            <?php endif; ?>
        </div>
    </div>
</section>
