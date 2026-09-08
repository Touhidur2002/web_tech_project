<section class="screen single-screen list-screen">
    <div class="page-panel">
        <div class="panel-header inline">
            <div>
                <p class="eyebrow">Student</p>
                <h2>Class Schedule</h2>
            </div>
            <a href="index.php?page=student-dashboard" class="secondary-btn small">Back</a>
        </div>

        <div class="content-block">
            <h3>Regular Classes</h3>
            <?php if (!empty($regularClasses)): ?>
                <?php foreach ($regularClasses as $row): ?>
                    <div class="data-row">
                        <div>
                            <strong><?= htmlspecialchars($row['COURSENAME'] ?? '') ?></strong><br>
                            <span><?= htmlspecialchars($row['TEACHERNAME'] ?? '') ?> · <?= htmlspecialchars($row['ROOMNAME'] ?? '') ?></span>
                        </div>
                        <span><?= htmlspecialchars($row['CLASSDAY'] ?? '') ?><br><?= htmlspecialchars($row['STARTTIME'] ?? '') ?> - <?= htmlspecialchars($row['ENDTIME'] ?? '') ?></span>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="empty-state">No regular classes available.</p>
            <?php endif; ?>
        </div>

        <div class="content-block">
            <h3>Makeup Classes</h3>
            <?php if (!empty($makeupClasses)): ?>
                <?php foreach ($makeupClasses as $row): ?>
                    <div class="data-row">
                        <div>
                            <strong><?= htmlspecialchars($row['COURSENAME'] ?? '') ?></strong><br>
                            <span><?= htmlspecialchars($row['TEACHERNAME'] ?? '') ?> · <?= htmlspecialchars($row['ROOMNAME'] ?? '') ?></span>
                        </div>
                        <span><?= htmlspecialchars($row['CLASSDATE'] ?? '') ?><br><?= htmlspecialchars($row['STARTTIME'] ?? '') ?> - <?= htmlspecialchars($row['ENDTIME'] ?? '') ?></span>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="empty-state">No makeup classes scheduled.</p>
            <?php endif; ?>
        </div>
    </div>
</section>
