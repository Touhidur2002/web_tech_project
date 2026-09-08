<section class="screen single-screen list-screen">
    <div class="page-panel">
        <div class="panel-header inline">
            <div>
                <p class="eyebrow">Teacher</p>
                <h2>Conduct Makeup Class</h2>
            </div>
            <a href="index.php?page=teacher-dashboard" class="secondary-btn small">Back</a>
        </div>

        <?php if (!empty($makeupClasses)): ?>
            <?php foreach ($makeupClasses as $row): ?>
                <div class="data-row">
                    <div>
                        <strong><?= htmlspecialchars($row['COURSENAME'] ?? '') ?></strong><br>
                        <span><?= htmlspecialchars($row['ROOMNAME'] ?? '') ?></span>
                    </div>
                    <div class="inline-actions">
                        <span><?= htmlspecialchars($row['CLASSDATE'] ?? '') ?><br><?= htmlspecialchars($row['STARTTIME'] ?? '') ?> - <?= htmlspecialchars($row['ENDTIME'] ?? '') ?></span>
                        <a href="index.php?page=makeup-attendance&makeupClassId=<?= (int)($row['MAKEUPCLASSID'] ?? 0) ?>" class="primary-btn tiny">Start Attendance</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="empty-state">No makeup classes available to conduct.</p>
        <?php endif; ?>
    </div>
</section>
