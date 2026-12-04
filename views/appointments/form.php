<?php
require __DIR__ . '/../layout/header.php';
$appointmentId = $appointmentId ?? null;
$pets = isset($pets) && is_array($pets) ? $pets : [];
$services = isset($services) && is_array($services) ? $services : [];
$values = array_merge([
    'pet_id' => '',
    'service_type' => '',
    'appointment_date' => '',
    'status' => '',
    'notes' => '',
], isset($values) && is_array($values) ? $values : []);
?>
<section class="form-card">
    <a class="back-link" href="index.php?route=appointments">← Back to appointments</a>
    <p class="eyebrow">PLAN THEIR CARE</p><h1><?= e($title) ?></h1>
    <?php if (isset($errors) && $errors): ?><div class="notice notice-error" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <form method="post" action="index.php?route=<?= $appointmentId === null ? 'appointments/create' : 'appointments/edit&amp;id=' . (int) $appointmentId ?>" class="form-stack">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label>Pet<select name="pet_id" required><?php foreach ($pets as $pet): ?><option value="<?= (int) $pet['pet_id'] ?>" <?= (string) $values['pet_id'] === (string) $pet['pet_id'] ? 'selected' : '' ?>><?= e($pet['name']) ?></option><?php endforeach; ?></select></label>
        <label>Service<select name="service_type" required><?php foreach ($services as $service): ?><option value="<?= e($service['service_type']) ?>" <?= $values['service_type'] === $service['service_type'] ? 'selected' : '' ?>><?= e($service['name']) ?><?= !(bool) $service['is_active'] ? ' (inactive)' : '' ?></option><?php endforeach; ?></select></label>
        <?php if (!$services): ?><p class="notice notice-error">No services are currently available for booking.</p><?php endif; ?>
        <?php $dateValue = str_replace(' ', 'T', substr((string) $values['appointment_date'], 0, 16)); ?>
        <label>Date and time<input name="appointment_date" type="datetime-local" value="<?= e($dateValue) ?>" required></label>
        <label>Status<select name="status"><?php foreach (Appointment::statuses() as $status): ?><option value="<?= e($status) ?>" <?= $values['status'] === $status ? 'selected' : '' ?>><?= e(ucfirst($status)) ?></option><?php endforeach; ?></select></label>
        <label>Notes <span class="muted">(optional, max 2,000 characters)</span><textarea name="notes" rows="4" maxlength="2000"><?= e($values['notes']) ?></textarea></label>
        <button class="button button-primary" type="submit"><?= $appointmentId === null ? 'Book appointment' : 'Save changes' ?></button>
    </form>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
