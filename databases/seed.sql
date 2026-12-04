
USE online_pet_care_db;

-- 1. SAMPLE USERS
-- Password for sample accounts: password

INSERT INTO users
(username, email, password_hash, role)
VALUES
(
    'admin',
    'admin@petcare.com',
    '$2y$10$Eb/gzsHhfcxfU3qnta6lWu8RFQCnEUFNaDsROGfoSb.hy0PKGTH5y',
    'admin'
),
(
    'felix',
    'felix@example.com',
    '$2y$10$Eb/gzsHhfcxfU3qnta6lWu8RFQCnEUFNaDsROGfoSb.hy0PKGTH5y',
    'owner'
),
(
    'john',
    'john@example.com',
    '$2y$10$Eb/gzsHhfcxfU3qnta6lWu8RFQCnEUFNaDsROGfoSb.hy0PKGTH5y',
    'owner'
);

INSERT INTO services (service_type, name, description, icon) VALUES
('veterinary', 'Veterinary care', 'Routine checkups, wellness visits, vaccinations, and support when your pet is unwell.', '✚'),
('grooming', 'Grooming', 'Bathing, brushing, nail care, and coat trims to help pets look and feel their best.', '✦'),
('dental', 'Dental care', 'Oral health checks, teeth cleaning, and advice on maintaining a healthy smile.', '＋'),
('vaccination', 'Vaccinations', 'Vaccination appointments and preventive-care discussions with a veterinary professional.', '✚'),
('boarding', 'Boarding & daycare', 'Supervised care for pets while their owners are away or busy during the day.', '⌂'),
('training', 'Training & behaviour', 'Guidance on everyday skills, positive routines, and common behaviour questions.', '◎');

-- 2. SAMPLE OWNERS

INSERT INTO owners
(user_id, full_name, phone, email)
VALUES
(2, 'Felix Niyonzima', '0780000001', 'felix@example.com'),
(3, 'John Peter', '0780000002', 'john@example.com');

-- 3. SAMPLE PETS

INSERT INTO pets
(owner_id, name, species, breed, dob)
VALUES
(1, 'Bobby', 'Dog', 'German Shepherd', '2022-05-10'),
(1, 'Milo', 'Cat', 'Persian', '2023-02-15'),
(2, 'Max', 'Dog', 'Labrador', '2021-08-20');

-- 4. SAMPLE APPOINTMENTS

INSERT INTO appointments
(pet_id, service_type, appointment_date, status, notes)
VALUES
(1, 'veterinary', '2026-12-01 09:00:00',
 'pending', 'Regular health checkup'),

(1, 'grooming', '2026-12-03 10:00:00',
 'confirmed', 'Bathing and hair trimming'),

(2, 'veterinary', '2026-12-05 11:00:00',
 'pending', 'Vaccination'),

(3, 'grooming', '2026-12-07 14:00:00',
 'completed', 'Full grooming service');
