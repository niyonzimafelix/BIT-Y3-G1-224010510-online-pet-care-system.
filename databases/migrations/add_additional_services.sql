USE online_pet_care_db;

ALTER TABLE appointments
MODIFY service_type ENUM(
    'veterinary',
    'grooming',
    'dental',
    'vaccination',
    'boarding',
    'training'
) NOT NULL;
