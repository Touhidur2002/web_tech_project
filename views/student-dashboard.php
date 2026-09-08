<?php
$dashboard = $dashboard ?? ['course_count' => 0, 'makeup_count' => 0, 'attendance_rate' => 0, 'notification_count' => 0];
$studentName = $studentName ?? 'Student User';
?>
<section class="screen single-screen dashboard-screen">
    <div class="page-panel">
        <div class="panel-header">
            <div>
                <p class="eyebrow">Student</p>
                <h2><?= htmlspecialchars($studentName) ?></h2>
            </div>
            <a href="index.php" class="secondary-btn small">Switch Role</a>
        </div>

        <div class="stats-grid">
            <div class="stat-box">
                <span class="stat-label">Enrolled Courses</span>
                <strong><?= (int)$dashboard['course_count'] ?></strong>
            </div>
            <div class="stat-box">
                <span class="stat-label">Upcoming Makeup</span>
                <strong><?= (int)$dashboard['makeup_count'] ?></strong>
            </div>
            <div class="stat-box accent">
                <span class="stat-label">Attendance</span>
                <strong><?= number_format((float)$dashboard['attendance_rate'], 2) ?>%</strong>
            </div>
            <div class="stat-box">
                <span class="stat-label">Notifications</span>
                <strong><?= (int)$dashboard['notification_count'] ?></strong>
            </div>
        </div>

        <div class="menu-stack">
            <a href="index.php?page=student-schedule" class="menu-button">Student Class Schedule</a>
            <a href="index.php?page=student-attendance" class="menu-button">View Attendance</a>
            <a href="index.php?page=student-notifications" class="menu-button">View Notifications</a>
        </div>
    </div>
</section>
