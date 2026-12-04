<?php require __DIR__ . '/../layout/header.php'; ?>
<?php $appointments = $appointments ?? []; ?>
<section class="page-heading">
    <div><p class="eyebrow">ADMINISTRATION</p><h1>Appointments</h1><p class="muted">Manage appointments across all pets and owners.</p></div>
    <a class="button button-primary" href="index.php?route=admin/appointments/create">＋ Create appointment</a>
</section>
<?php require __DIR__ . '/_nav.php'; ?>
<section class="panel">
    <?php if ($appointments): ?>
        <div class="table-wrap"><table>
            <thead><tr><th>Pet / owner</th><th>Service</th><th>Date &amp; time</th><th>Status</th><th>Notes</th><th>Actions</th></tr></thead>
            <tbody><?php foreach ($appointments as $appointment): ?>
                <tr>
                    <td data-label="Pet / owner"><?= e($appointment['pet_name']) ?><br><span class="muted"><?= e($appointment['owner_name']) ?> · <?= e($appointment['owner_email']) ?></span></td>
                    <td data-label="Service"><?= e($appointment['service_name']) ?></td>
                    <td data-label="Date &amp; time"><?= e(date('M j, Y · g:i A', strtotime($appointment['appointment_date']))) ?></td>
                    <td data-label="Status"><span class="status status-<?= e($appointment['status']) ?>"><?= e(ucfirst($appointment['status'])) ?></span></td>
                    <td data-label="Notes"><?= e($appointment['notes'] ?: '—') ?></td>
                    <td data-label="Actions"><div class="row-actions">
                        <a href="index.php?route=admin/appointments/edit&amp;id=<?= (int) $appointment['appointment_id'] ?>">Edit</a>
                        <form method="post" action="index.php?route=admin/appointments/delete" data-confirm="Permanently delete this appointment?">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="id" value="<?= (int) $appointment['appointment_id'] ?>">
                            <button class="text-button danger-text" type="submit">Delete</button>
                        </form>
                    </div></td>
                </tr>
            <?php endforeach; ?></tbody>
        </table></div>
    <?php else: ?>
        <div class="empty-state"><p>No appointment records are available.</p></div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>