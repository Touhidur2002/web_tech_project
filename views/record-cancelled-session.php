<section class="screen single-screen form-screen">
    <div class="page-panel form-panel">
        <div class="panel-header inline">
            <div>
                <p class="eyebrow">Admin</p>
                <h2>Record Cancelled Session</h2>
            </div>
            <a href="index.php?page=check-class-cancellation" class="secondary-btn small">Back</a>
        </div>

        <form method="post" action="index.php?page=record-cancelled-session&class_id=<?= (int)($classId ?? 0) ?>" class="form-box">
            <input type="hidden" name="action" value="record_cancel">
            <label>Reason
                <select name="reason">
                    <option>Leave</option>
                    <option>Public Holiday</option>
                    <option>Exam Clash</option>
                </select>
            </label>
            <button type="submit" class="primary-btn">Create Makeup Class</button>
        </form>
    </div>
</section>
