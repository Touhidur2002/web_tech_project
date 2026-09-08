<section class="screen single-screen list-screen">
    <div class="page-panel">
        <div class="panel-header inline">
            <div>
                <p class="eyebrow">Teacher</p>
                <h2>Makeup Attendance</h2>
            </div>
            <a href="index.php?page=conduct-makeup-class" class="secondary-btn small">Back</a>
        </div>

        <?php if (!empty($attendanceRows)): ?>
            <?php foreach ($attendanceRows as $row): ?>
                <form method="post" class="attendance-form">
                    <input type="hidden" name="student_id" value="<?= (int)($row['STUDENTID'] ?? 0) ?>">
                    <div class="data-row attendance-row">
                        <div>
                            <strong><?= htmlspecialchars($row['STUDENTNAME'] ?? '') ?></strong>
                        </div>
                        <div class="attendance-actions">
                            <button type="submit" name="status" value="Present" class="success-btn small">Present</button>
                            <button type="submit" name="status" value="Absent" class="danger-btn small">Absent</button>
                        </div>
                    </div>
                </form>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="empty-state">No students found for this makeup class.</p>
        <?php endif; ?>
    </div>
</section>
