<section class="screen single-screen form-screen">
    <div class="page-panel form-panel">
        <div class="panel-header inline">
            <div>
                <p class="eyebrow">Admin</p>
                <h2>Notify Students</h2>
            </div>
            <a href="index.php?page=assign-room&makeup_class_id=<?= (int)($makeupClassId ?? 0) ?>" class="secondary-btn small">Back</a>
        </div>

        <form method="post" class="form-box">
            <input type="hidden" name="action" value="notify_students">
            <div class="notice-box">
                <?php if (!empty($details)): ?>
                    <p><?= htmlspecialchars($details['COURSENAME']) ?> · <?= htmlspecialchars($details['MAKEUPDATE']) ?> · <?= htmlspecialchars($details['STARTTIME']) ?> - <?= htmlspecialchars($details['ENDTIME']) ?></p>
                    <p>Teacher: <?= htmlspecialchars($details['TEACHERNAME']) ?> · Room: <?= htmlspecialchars($details['ROOMNUMBER']) ?>, <?= htmlspecialchars($details['BUILDING']) ?></p>
                    <p>Enrolled students: <?= (int)$details['STUDENTCOUNT'] ?></p>
                <?php else: ?>
                    <p>The makeup class must have an assigned teacher and room before notification can be generated.</p>
                <?php endif; ?>
            </div>
            <?php if (!empty($details)): ?>
                <button type="submit" class="primary-btn">Generate Notification</button>
            <?php endif; ?>
        </form>
    </div>
</section>
