<section class="screen single-screen form-screen">
    <div class="page-panel form-panel">
        <div class="panel-header inline">
            <div>
                <p class="eyebrow">Admin</p>
                <h2>Assign Teacher</h2>
            </div>
            <a href="index.php?page=admin-dashboard" class="secondary-btn small">Back</a>
        </div>

        <form method="post" class="form-box">
            <input type="hidden" name="action" value="assign_teacher">
            <input type="hidden" name="makeup_class_id" value="<?= (int)($makeupClassId ?? 1) ?>">
            <label>Teacher
                <select name="teacher_id">
                    <?php foreach ($teachers as $teacher): ?>
                        <option value="<?= (int)($teacher['TEACHERID'] ?? 0) ?>"><?= htmlspecialchars($teacher['TEACHERNAME'] ?? '') ?> (<?= htmlspecialchars($teacher['TEACHERTYPE'] ?? '') ?>)</option>
                    <?php endforeach; ?>
                </select>
            </label>
            <button type="submit" class="primary-btn">Confirm Teacher</button>
        </form>
    </div>
</section>
