<?php require __DIR__ . '/../layout/header.php'; ?>
<section class="page-heading">
    <div><p class="eyebrow">ADMINISTRATION</p><h1>Services</h1><p class="muted">Update the public catalogue and control which services can be booked.</p></div>
    <a class="button button-primary" href="index.php?route=admin/services/create">＋ Create service</a>
</section>
<?php require __DIR__ . '/_nav.php'; ?>
<section class="panel">
    <?php if (!empty($services)): ?>
        <div class="table-wrap"><table>
            <thead><tr><th>Service</th><th>ID</th><th>Description</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody><?php foreach ($services as $service): ?>
                <tr>
                    <td data-label="Service"><?= e($service['icon']) ?> <?= e($service['name']) ?></td>
                    <td data-label="ID"><?= e($service['service_type']) ?></td>
                    <td data-label="Description"><?= e($service['description']) ?></td>
                    <td data-label="Status"><?= (bool) $service['is_active'] ? 'Active' : 'Inactive' ?></td>
                    <td data-label="Actions"><div class="row-actions">
                        <a href="index.php?route=admin/services/edit&amp;service_type=<?= rawurlencode($service['service_type']) ?>">Edit</a>
                        <form method="post" action="index.php?route=admin/services/status" data-confirm="<?= (bool) $service['is_active'] ? 'Deactivate this service? Existing appointments will be retained.' : 'Reactivate this service?' ?>">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="service_type" value="<?= e($service['service_type']) ?>">
                            <input type="hidden" name="is_active" value="<?= (bool) $service['is_active'] ? '0' : '1' ?>">
                            <button class="text-button <?= (bool) $service['is_active'] ? 'danger-text' : '' ?>" type="submit"><?= (bool) $service['is_active'] ? 'Deactivate' : 'Reactivate' ?></button>
                        </form>
                    </div></td>
                </tr>
            <?php endforeach; ?></tbody>
        </table></div>
    <?php else: ?>
        <div class="empty-state"><p>No service types are configured. Create one to enable bookings.</p></div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
