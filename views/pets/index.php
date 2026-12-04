<?php
$pets = $pets ?? [];
require __DIR__ . '/../layout/header.php';
?>
<section class="page-heading">
    <div>
        <p class="eyebrow">YOUR PET FAMILY</p>
        <h1>My pets</h1>
        <p class="muted">Manage each pet's profile and find their details at a glance.</p>
    </div>
    <a class="button button-primary" href="index.php?route=pets/create">＋ Add a pet</a>
</section>
<section class="panel">
    <div class="section-heading">
        <div><h2>Pet profiles <span class="count"><?= count($pets) ?></span></h2></div>
        <p class="muted small">Only you can view and manage these profiles.</p>
    </div>
    <?php if ($pets): ?>
        <label class="search-label" for="pet-search">Search your pets <input id="pet-search" type="search" placeholder="Enter a pet name or species" autocomplete="off"></label>
        <p id="search-status" class="muted small" aria-live="polite"></p>
        <div id="pet-list" class="pet-profile-grid">
            <?php foreach ($pets as $pet): ?>
                <article class="pet-card" data-pet-name="<?= e(strtolower($pet['name'])) ?>" data-pet-species="<?= e(strtolower($pet['species'])) ?>">
                    <div class="pet-card-heading">
                        <span class="pet-avatar" aria-hidden="true">🐾</span>
                        <span class="pet-type"><?= e($pet['species']) ?></span>
                    </div>
                    <h3><?= e($pet['name']) ?></h3>
                    <dl class="pet-details">
                        <div><dt>Breed</dt><dd><?= e($pet['breed'] ?: 'Not specified') ?></dd></div>
                        <div><dt>Date of birth</dt><dd><?= $pet['dob'] ? e(date('M j, Y', strtotime($pet['dob']))) : 'Not specified' ?></dd></div>
                    </dl>
                    <div class="pet-card-actions">
                        <a class="button button-light" href="index.php?route=pets/edit&amp;id=<?= (int) $pet['pet_id'] ?>">Edit profile</a>
                        <form method="post" action="index.php?route=pets/delete" data-confirm="Delete this pet and all its appointments?">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="id" value="<?= (int) $pet['pet_id'] ?>">
                            <button class="text-button danger-text" type="submit">Delete</button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <p id="no-pets-match" class="empty-state" hidden>No pets match your search.</p>
    <?php else: ?>
        <div class="empty-state">
            <p>No pets in your profiles yet.</p>
            <p>Add a pet to keep their details together and book care more easily.</p>
            <a class="button button-primary" href="index.php?route=pets/create">＋ Add your first pet</a>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
