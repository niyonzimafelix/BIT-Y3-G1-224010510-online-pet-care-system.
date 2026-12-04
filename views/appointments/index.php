<?php require __DIR__ . '/../layout/header.php'; ?>
<section class="page-heading">
    <div>
        <p class="eyebrow">CARE CALENDAR</p>
        <h1>My appointments</h1>
        <p class="muted">View and manage scheduled care for your pets.</p>
    </div>
    <a class="button button-primary" href="index.php?route=appointments/create">＋ Book a visit</a>
</section>
<section class="panel">
    <?php if (!empty($appointments)): ?>
        <div class="table-wrap"><table>
            <thead><tr><th>Pet</th><th>Service</th><th>Date &amp; time</th><th>Status</th><th>Notes</th><th>Actions</th></tr></thead>
            <tbody><?php foreach ($appointments as $appointment): ?>
                <tr>
                    <td data-label="Pet"><?= e($appointment['pet_name']) ?></td>
                    <td data-label="Service"><?= e($appointment['service_name']) ?></td>
                    <td data-label="Date &amp; time"><?= e(date('M j, Y · g:i A', strtotime($appointment['appointment_date']))) ?></td>
                    <td data-label="Status"><span class="status status-<?= e($appointment['status']) ?>"><?= e(ucfirst($appointment['status'])) ?></span></td>
                    <td data-label="Notes"><?= e($appointment['notes'] ?: '—') ?></td>
                    <td data-label="Actions"><div class="row-actions">
                        <a href="index.php?route=appointments/edit&amp;id=<?= (int) $appointment['appointment_id'] ?>">Edit</a>
                        <form method="post" action="index.php?route=appointments/delete" data-confirm="Remove this appointment?">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="id" value="<?= (int) $appointment['appointment_id'] ?>">
                            <button class="text-button danger-text" type="submit">Delete</button>
                        </form>
                    </div></td>
                </tr>
            <?php endforeach; ?></tbody>
        </table></div>
    <?php else: ?>
        <div class="empty-state">
            <p>No appointments yet. Choose a service and book a visit when your pet needs care.</p>
            <a href="index.php?route=services">Explore services →</a>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
