<?php
$classes = $classes ?? [];
?>
<section class="screen single-screen dashboard-screen">
    <div class="page-panel">
        <div class="panel-header">
            <div>
                <p class="eyebrow">Admin</p>
                <h2>Admin Dashboard</h2>
            </div>
            <a href="index.php" class="secondary-btn small">Switch Role</a>
        </div>

        <div class="menu-stack">
            <a href="index.php?page=schedule-regular-class" class="menu-button">Schedule Regular Class</a>
            <a href="index.php?page=check-class-cancellation" class="menu-button">Check Class Status</a>
        </div>

        <div class="content-block">
            <h3>Class Status</h3>
            <?php if (!empty($classes)): ?>
                <?php foreach ($classes as $row): ?>
                    <div class="data-row">
                        <div>
                            <strong><?= htmlspecialchars($row['COURSENAME'] ?? '') ?></strong><br>
                            <span><?= htmlspecialchars($row['TEACHERNAME'] ?? '') ?> · <?= htmlspecialchars($row['ROOMNAME'] ?? '') ?></span>
                        </div>
                        <span class="status-pill <?= strtolower($row['STATUS'] ?? 'Active') === 'cancelled' ? 'danger' : 'success' ?>"><?= htmlspecialchars($row['STATUS'] ?? 'Active') ?></span>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="empty-state">No class status records found.</p>
            <?php endif; ?>
        </div>
    </div>
</section>
