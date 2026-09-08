<section class="screen single-screen list-screen">
    <div class="page-panel">
        <div class="panel-header inline">
            <div>
                <p class="eyebrow">Student</p>
                <h2>Notifications</h2>
            </div>
            <a href="index.php?page=student-dashboard" class="secondary-btn small">Back</a>
        </div>

        <?php if (!empty($notifications)): ?>
            <?php foreach ($notifications as $item): ?>
                <div class="notice-box">
                    <strong><?= htmlspecialchars($item['NOTIFICATIONTEXT'] ?? '') ?></strong>
                    <p><?= htmlspecialchars($item['CREATEDAT'] ?? '') ?></p>
                    <span class="status-pill <?= (!empty($item['ISREAD']) && $item['ISREAD'] != 0) ? 'success' : 'neutral' ?>"><?= (!empty($item['ISREAD']) && $item['ISREAD'] != 0) ? 'Read' : 'New' ?></span>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="empty-state">No notifications available.</p>
        <?php endif; ?>
    </div>
</section>
