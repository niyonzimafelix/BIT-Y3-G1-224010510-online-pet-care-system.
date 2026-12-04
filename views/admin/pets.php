<?php require __DIR__ . '/../layout/header.php'; ?>
<section class="page-heading">
    <div><p class="eyebrow">ADMINISTRATION</p><h1>Pets</h1><p class="muted">Manage pet records across all owner accounts.</p></div>
    <a class="button button-primary" href="index.php?route=admin/pets/create">＋ Create pet</a>
</section>
<?php require __DIR__ . '/_nav.php'; ?>
<section class="panel">
    <?php if (!empty($pets)): ?>
        <div class="table-wrap"><table>
            <thead><tr><th>Pet</th><th>Species</th><th>Breed</th><th>Date of birth</th><th>Owner</th><th>Actions</th></tr></thead>
            <tbody><?php foreach ($pets as $pet): ?>
                <tr>
                    <td data-label="Pet"><?= e($pet['name']) ?></td>
                    <td data-label="Species"><?= e($pet['species']) ?></td>
                    <td data-label="Breed"><?= e($pet['breed'] ?: '—') ?></td>
                    <td data-label="Date of birth"><?= e($pet['dob'] ?: '—') ?></td>
                    <td data-label="Owner"><?= e($pet['owner_name']) ?><br><span class="muted"><?= e($pet['owner_email']) ?><?= !(bool) $pet['owner_is_active'] ? ' · inactive' : '' ?></span></td>
                    <td data-label="Actions"><div class="row-actions">
                        <a href="index.php?route=admin/pets/edit&amp;id=<?= (int) $pet['pet_id'] ?>">Edit</a>
                        <form method="post" action="index.php?route=admin/pets/delete" data-confirm="Delete this pet and all of its appointments?">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="id" value="<?= (int) $pet['pet_id'] ?>">
                            <button class="text-button danger-text" type="submit">Delete</button>
                        </form>
                    </div></td>
                </tr>
            <?php endforeach; ?></tbody>
        </table></div>
    <?php else: ?>
        <div class="empty-state"><p>No pet records are available.</p></div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>