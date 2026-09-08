<section class="screen single-screen form-screen">
    <div class="page-panel form-panel">
        <div class="panel-header inline">
            <div>
                <p class="eyebrow">Admin</p>
                <h2>Assign Room</h2>
            </div>
            <a href="index.php?page=assign-teacher&makeup_class_id=<?= (int)($makeupClassId ?? 0) ?>" class="secondary-btn small">Back</a>
        </div>

        <form method="post" class="form-box">
            <input type="hidden" name="action" value="assign_room">
            <input type="hidden" name="makeup_class_id" value="<?= (int)($makeupClassId ?? 1) ?>">
            <label>Room
                <select name="room_id">
                    <?php foreach ($rooms as $room): ?>
                        <option value="<?= (int)($room['ROOMID'] ?? 0) ?>"><?= htmlspecialchars($room['ROOMNAME'] ?? '') ?>, <?= htmlspecialchars($room['BUILDING'] ?? '') ?> (<?= (int)($room['CAPACITY'] ?? 0) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </label>
            <button type="submit" class="primary-btn">Confirm Room</button>
        </form>
    </div>
</section>
