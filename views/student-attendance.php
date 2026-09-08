<section class="screen single-screen list-screen">
    <div class="page-panel">
        <div class="panel-header inline">
            <div>
                <p class="eyebrow">Student</p>
                <h2>Attendance</h2>
            </div>
            <a href="index.php?page=student-dashboard" class="secondary-btn small">Back</a>
        </div>

        <?php if (!empty($attendance)): ?>
            <?php foreach ($attendance as $item): ?>
                <div class="data-row">
                    <div>
                        <strong><?= htmlspecialchars($item['COURSENAME'] ?? '') ?></strong><br>
                        <span><?= htmlspecialchars($item['ATTENDANCEDATE'] ?? '') ?></span>
                    </div>
                    <span class="status-pill <?= strtolower($item['STATUS'] ?? 'Pending') === 'present' ? 'success' : (strtolower($item['STATUS'] ?? 'Pending') === 'absent' ? 'danger' : 'neutral') ?>"><?= htmlspecialchars(strtoupper($item['STATUS'] ?? 'Pending')) ?></span>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="empty-state">No attendance records available.</p>
        <?php endif; ?>
    </div>
</section>
