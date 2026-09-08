<section class="screen single-screen form-screen">
    <div class="page-panel form-panel">
        <div class="panel-header inline">
            <div>
                <p class="eyebrow">Admin</p>
                <h2>Create Makeup Class</h2>
            </div>
            <a href="index.php?page=check-class-cancellation" class="secondary-btn small">Back</a>
        </div>

        <form method="post" class="form-box">
            <input type="hidden" name="action" value="create_makeup_class">
            <label>Class Date
                <input type="date" name="class_date" value="<?= date('Y-m-d') ?>">
            </label>
            <label>Start Time
                <input type="time" name="start_time" value="09:00">
            </label>
            <label>End Time
                <input type="time" name="end_time" value="10:30">
            </label>
            <button type="submit" class="primary-btn">Continue to Assign Teacher</button>
        </form>
    </div>
</section>
