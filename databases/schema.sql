
CREATE DATABASE IF NOT EXISTS online_pet_care_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE online_pet_care_db;

-- 1. USERS TABLE
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('owner', 'admin') NOT NULL DEFAULT 'owner',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. OWNERS TABLE
CREATE TABLE owners (
    owner_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,

    CONSTRAINT fk_owner_user
    FOREIGN KEY (user_id)
    REFERENCES users(user_id)
    ON UPDATE CASCADE
    ON DELETE CASCADE
) ENGINE=InnoDB;

-- 3. PETS TABLE
CREATE TABLE pets (
    pet_id INT AUTO_INCREMENT PRIMARY KEY,
    owner_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    species VARCHAR(50) NOT NULL,
    breed VARCHAR(100),
    dob DATE,

    CONSTRAINT fk_pet_owner
    FOREIGN KEY (owner_id)
    REFERENCES owners(owner_id)
    ON UPDATE CASCADE
    ON DELETE CASCADE,

    INDEX idx_pet_owner (owner_id),
    INDEX idx_pet_name (name)
) ENGINE=InnoDB;

CREATE TABLE services (
    service_type VARCHAR(50) PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    icon VARCHAR(10) NOT NULL DEFAULT 'paw',
    is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

-- 4. APPOINTMENTS TABLE
CREATE TABLE appointments (
    appointment_id INT AUTO_INCREMENT PRIMARY KEY,
    pet_id INT NOT NULL,
    service_type VARCHAR(50) NOT NULL,
    appointment_date DATETIME NOT NULL,
    status ENUM(
        'pending',
        'confirmed',
        'completed',
        'cancelled'
    ) NOT NULL DEFAULT 'pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_appointment_pet
    FOREIGN KEY (pet_id)
    REFERENCES pets(pet_id)
    ON UPDATE CASCADE
    ON DELETE CASCADE,

    CONSTRAINT fk_appointment_service
    FOREIGN KEY (service_type)
    REFERENCES services(service_type)
    ON UPDATE CASCADE
    ON DELETE RESTRICT,

    INDEX idx_appointment_pet (pet_id),
    INDEX idx_appointment_date (appointment_date),
    INDEX idx_appointment_status (status)
) ENGINE=InnoDB;
