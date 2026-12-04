USE online_pet_care_db;

ALTER TABLE users
ADD COLUMN is_active TINYINT(1) NOT NULL DEFAULT 1 AFTER role;

CREATE TABLE services (
    service_type VARCHAR(50) PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    icon VARCHAR(10) NOT NULL DEFAULT 'paw',
    is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

INSERT INTO services (service_type, name, description, icon) VALUES
('veterinary', 'Veterinary care', 'Routine checkups, wellness visits, vaccinations, and support when your pet is unwell.', '✚'),
('grooming', 'Grooming', 'Bathing, brushing, nail care, and coat trims to help pets look and feel their best.', '✦'),
('dental', 'Dental care', 'Oral health checks, teeth cleaning, and advice on maintaining a healthy smile.', '＋'),
('vaccination', 'Vaccinations', 'Vaccination appointments and preventive-care discussions with a veterinary professional.', '✚'),
('boarding', 'Boarding & daycare', 'Supervised care for pets while their owners are away or busy during the day.', '⌂'),
('training', 'Training & behaviour', 'Guidance on everyday skills, positive routines, and common behaviour questions.', '◎');

ALTER TABLE appointments
MODIFY service_type VARCHAR(50) NOT NULL;

ALTER TABLE appointments
ADD CONSTRAINT fk_appointment_service
FOREIGN KEY (service_type)
REFERENCES services(service_type)
ON UPDATE CASCADE
ON DELETE RESTRICT;
