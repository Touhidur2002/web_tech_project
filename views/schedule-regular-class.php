<section class="screen single-screen form-screen">
    <div class="page-panel form-panel">
        <div class="panel-header inline">
            <div>
                <p class="eyebrow">Admin</p>
                <h2>Schedule Regular Class</h2>
            </div>
            <a href="index.php?page=admin-dashboard" class="secondary-btn small">Back</a>
        </div>

        <form method="post" class="form-box">
            <input type="hidden" name="action" value="create_regular_class">
            <label>Course
                <select name="course_id">
                    <?php foreach ($courses as $course): ?>
                        <option value="<?= (int)($course['COURSEID'] ?? 0) ?>"><?= htmlspecialchars($course['COURSENAME'] ?? '') ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Teacher
                <select name="teacher_id">
                    <?php foreach ($teachers as $teacher): ?>
                        <option value="<?= (int)($teacher['TEACHERID'] ?? 0) ?>"><?= htmlspecialchars($teacher['TEACHERNAME'] ?? '') ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Room
                <select name="room_id">
                    <?php foreach ($rooms as $room): ?>
                        <option value="<?= (int)($room['ROOMID'] ?? 0) ?>"><?= htmlspecialchars($room['ROOMNAME'] ?? '') ?> (<?= (int)($room['CAPACITY'] ?? 0) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Day
                <select name="class_day">
                    <option>Monday</option>
                    <option>Tuesday</option>
                    <option>Wednesday</option>
                    <option>Thursday</option>
                    <option>Friday</option>
                    <option>Saturday</option>
                </select>
            </label>
            <label>Start Time
                <input type="time" name="start_time" value="09:00">
            </label>
            <label>End Time
                <input type="time" name="end_time" value="10:30">
            </label>
            <button type="submit" class="primary-btn">Save Regular Class</button>
        </form>
    </div>
</section>
