<section class="screen single-screen success-screen">
    <div class="page-panel success-panel">
        <h2>Notification Sent Successfully!</h2>
        <?php if (!empty($details)): ?>
            <p>Notification generated for <?= (int)$details['STUDENTCOUNT'] ?> enrolled students.</p>
            <p><?= htmlspecialchars($details['COURSENAME']) ?> · <?= htmlspecialchars($details['MAKEUPDATE']) ?> · <?= htmlspecialchars($details['STARTTIME']) ?> - <?= htmlspecialchars($details['ENDTIME']) ?></p>
            <p>Teacher: <?= htmlspecialchars($details['TEACHERNAME']) ?> · Room: <?= htmlspecialchars($details['ROOMNUMBER']) ?></p>
        <?php else: ?>
            <p>Notification details are unavailable.</p>
        <?php endif; ?>
        <a href="index.php?page=admin-dashboard" class="primary-btn">Return to Admin Dashboard</a>
    </div>
</section>
