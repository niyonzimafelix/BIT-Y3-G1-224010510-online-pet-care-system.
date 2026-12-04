<?php require __DIR__ . '/../layout/header.php'; ?>
<section class="page-heading">
    <div><p class="eyebrow">ADMINISTRATION</p><h1>Accounts</h1><p class="muted">Manage owner profiles, administrator accounts, and access.</p></div>
    <a class="button button-primary" href="index.php?route=admin/users/create">＋ Create account</a>
</section>
<?php require __DIR__ . '/_nav.php'; ?>
<section class="panel">
    <?php if (!empty($users)): ?>
        <div class="table-wrap"><table>
            <thead><tr><th>Account</th><th>Owner profile</th><th>Role</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody><?php foreach ($users as $user): ?>
                <tr>
                    <td data-label="Account"><?= e($user['username']) ?><br><span class="muted"><?= e($user['email']) ?></span></td>
                    <td data-label="Owner profile"><?= e($user['full_name'] ?? '—') ?><?php if ($user['phone']): ?><br><span class="muted"><?= e($user['phone']) ?></span><?php endif; ?></td>
                    <td data-label="Role"><?= e(ucfirst($user['role'])) ?></td>
                    <td data-label="Status"><?= (bool) $user['is_active'] ? 'Active' : 'Inactive' ?></td>
                    <td data-label="Actions"><div class="row-actions">
                        <a href="index.php?route=admin/users/edit&amp;id=<?= (int) $user['user_id'] ?>">Edit</a>
                        <?php if ((int) $user['user_id'] === current_user_id()): ?>
                            <span class="muted">Current account</span>
                        <?php else: ?>
                            <form method="post" action="index.php?route=admin/users/status" data-confirm="<?= (bool) $user['is_active'] ? 'Deactivate this account? Its data will be retained.' : 'Reactivate this account?' ?>">
                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                <input type="hidden" name="id" value="<?= (int) $user['user_id'] ?>">
                                <input type="hidden" name="is_active" value="<?= (bool) $user['is_active'] ? '0' : '1' ?>">
                                <button class="text-button <?= (bool) $user['is_active'] ? 'danger-text' : '' ?>" type="submit"><?= (bool) $user['is_active'] ? 'Deactivate' : 'Reactivate' ?></button>
                            </form>
                        <?php endif; ?>
                    </div></td>
                </tr>
            <?php endforeach; ?></tbody>
        </table></div>
    <?php else: ?>
        <div class="empty-state"><p>No accounts are available.</p></div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>