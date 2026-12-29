<label class="form-label" for="court_id">Court</label>
<select class="form-select mb-3" id="court_id" name="court_id" required>
    <option value="">Choose a court</option>
    <?php foreach ($courts as $court): ?>
        <option value="<?= htmlspecialchars($court['id']) ?>" <?= $booking['court_id'] == $court['id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($court['name']) ?>
        </option>
    <?php endforeach; ?>
</select>

<label class="form-label" for="customer_name">Name</label>
<input class="form-control mb-3" id="customer_name" name="customer_name" maxlength="100" required value="<?= htmlspecialchars($booking['customer_name']) ?>">

<label class="form-label" for="phone">Phone (10 digits)</label>
<input class="form-control" type="tel" id="phone" name="phone" pattern="[0-9]{10}" required value="<?= htmlspecialchars($booking['phone']) ?>">
<div class="form-text mb-3" id="phone-message"></div>

<label class="form-label" for="booking_date">Date</label>
<input class="form-control mb-3" type="date" id="booking_date" name="booking_date" min="<?= $min_date ?? "" ?>" required value="<?= htmlspecialchars($booking['booking_date']) ?>">

<label class="form-label" for="start_time">Start time</label>
<select class="form-select mb-3" id="start_time" name="start_time" required>
    <option value="">Choose a time</option>
    <?php foreach ($slots as $slot): ?>
        <option <?= $booking['start_time'] === $slot ? 'selected' : '' ?>><?= $slot ?></option>
    <?php endforeach; ?>
</select>
