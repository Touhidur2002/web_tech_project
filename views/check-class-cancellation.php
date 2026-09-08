<section class="screen single-screen list-screen">
    <div class="page-panel">
        <div class="panel-header inline">
            <div>
                <p class="eyebrow">Admin</p>
                <h2>Check Class Cancellation</h2>
            </div>
            <a href="index.php?page=admin-dashboard" class="secondary-btn small">Back</a>
        </div>

        <?php if (!empty($classes)): ?>
            <?php foreach ($classes as $row): ?>
                <div class="data-row">
                    <div>
                        <strong><?= htmlspecialchars($row['COURSENAME'] ?? '') ?></strong><br>
                        <span><?= htmlspecialchars($row['CLASSDAY'] ?? '') ?> · <?= htmlspecialchars($row['STARTTIME'] ?? '') ?></span>
                    </div>
                    <div class="inline-actions">
                        <span class="status-pill <?= strtolower($row['STATUS'] ?? 'Active') === 'cancelled' ? 'danger' : 'success' ?>"><?= htmlspecialchars($row['STATUS'] ?? 'Active') ?></span>
                        <?php if (strtolower($row['STATUS'] ?? 'Active') !== 'cancelled'): ?>
                            <a href="index.php?page=select-cancellation-reason&class_id=<?= (int)($row['REGULARCLASSID'] ?? 0) ?>" class="primary-btn tiny">Mark Cancelled</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="empty-state">No class records found.</p>
        <?php endif; ?>
    </div>
</section>
