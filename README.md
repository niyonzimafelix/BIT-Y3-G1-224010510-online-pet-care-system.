# Online Pet Care System

A vanilla PHP, MySQL, HTML, CSS, and JavaScript application for pet owners to manage pets and schedule care. Owners see their overview on Home; Pets, Appointments, and Services are separate pages.
The public welcome screen uses the supplied photos in `assets/images/` and the supplied PetCare logo in the site header.
The service catalogue includes veterinary care, grooming, dental care, vaccinations, boarding/daycare, and training/behaviour appointments.

## Requirements

- PHP 8.1+ with PDO MySQL enabled
- MySQL 8.0+ or a compatible MariaDB release
- Apache (XAMPP is suitable)

No framework or front-end library is used.

## Setup

1. Copy the project folder into the web root (for XAMPP, `C:\xampp\htdocs\pet care system`).
2. Start Apache and MySQL from the XAMPP control panel.
3. In phpMyAdmin or the MySQL CLI, import `databases/schema.sql`, then `databases/seed.sql`. These scripts are for a fresh database; back up existing tables and do not import the seed twice.
   For an existing installation, back up the database and run `databases/migrations/admin_management.sql` once. It adds account deactivation and the editable service catalogue while preserving existing appointments.
4. The default local connection is host `127.0.0.1`, database `online_pet_care_db`, user `root`, and an empty password. For other credentials, set `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS` in the PHP/Apache environment before starting the server.
5. Open `http://localhost/pet%20care%20system/`.
6. Create a new account or sign in with a sample owner account (`felix@example.com` or `john@example.com`) or admin account (`admin@petcare.com`). The sample seed password is `password`.

The application redirects database errors through PHP's normal exception handling; check the Apache/PHP error log if the database cannot be reached. Do not expose development database credentials on a public server.

## Routes

| Route | Method | Purpose |
|---|---|---|
| `index.php?route=register` | GET/POST | Register a user and create their owner profile |
| `index.php?route=login` | GET/POST | Sign in with `password_verify()` |
| `index.php?route=logout` | POST | End the authenticated session (CSRF protected) |
| `index.php?route=home` | GET | Public welcome page; signed-in owners see their overview and upcoming visits |
| `index.php?route=pets` | GET | Owner-scoped pet list, search, and CRUD actions |
| `index.php?route=appointments` | GET | Owner-scoped appointment list and CRUD actions |
| `index.php?route=services` | GET | Service catalogue with booking links |
| `index.php?route=admin` | GET | View system counts (admin accounts only) |
| `index.php?route=admin/users` | GET | Manage user accounts and owner profiles |
| `index.php?route=admin/pets` | GET | Manage all pet records |
| `index.php?route=admin/appointments` | GET | Manage all appointments |
| `index.php?route=admin/services` | GET | Manage the active and inactive service catalogue |
| `index.php?route=admin/users/create` | GET/POST | Create an owner or administrator account |
| `index.php?route=admin/users/edit&id=ID` | GET/POST | Edit an account and its owner profile |
| `index.php?route=admin/users/status` | POST | Deactivate or reactivate an account without deleting its records |
| `index.php?route=admin/pets/create` | GET/POST | Create a pet for any owner |
| `index.php?route=admin/pets/edit&id=ID` | GET/POST | Edit a pet or assign it to another owner |
| `index.php?route=admin/pets/delete` | POST | Delete a pet and its appointments |
| `index.php?route=admin/appointments/create` | GET/POST | Create an appointment for any pet |
| `index.php?route=admin/appointments/edit&id=ID` | GET/POST | Edit any appointment |
| `index.php?route=admin/appointments/delete` | POST | Delete any appointment |
| `index.php?route=admin/services/create` | GET/POST | Add a service type |
| `index.php?route=admin/services/edit&service_type=TYPE` | GET/POST | Edit a service's name, description, and icon |
| `index.php?route=admin/services/status` | POST | Deactivate or reactivate a service type |
| `index.php?route=pets/create` | GET/POST | Add a pet |
| `index.php?route=pets/edit&id=ID` | GET/POST | Edit an owned pet |
| `index.php?route=pets/delete` | POST | Delete an owned pet and its appointments |
| `index.php?route=appointments/create` | GET/POST | Book any listed care service |
| `index.php?route=appointments/edit&id=ID` | GET/POST | Edit an owned appointment |
| `index.php?route=appointments/delete` | POST | Remove an owned appointment |
| `api/pets.php?q=TEXT` | GET | Authenticated JSON search for the current owner's pets |

All database queries use PDO prepared statements. Owner data is scoped to the signed-in owner; administrator routes require an active administrator account. All state-changing forms require a session CSRF token; output is escaped with `htmlspecialchars()`. Registration validates server-side and stores `password_hash()` output. Authentication opens in a modal dialog; public registration creates owner accounts only, while admins can create and manage accounts.

## Database design

`users` stores login identities and active status; `owners` stores owner contact profiles; `pets` belongs to an owner; `services` stores the editable service catalogue; and `appointments` belongs to a pet and service. Foreign keys and unique user/email constraints enforce relationships. Deactivating an account preserves its owner profile, pets, and appointments. Deactivating a service keeps existing appointments intact but prevents new bookings. Administrators can manage all records; deleting a pet also deletes its appointments.

## Test evidence

The manual test matrix is in [TEST_PLAN.md](TEST_PLAN.md). It includes expected outcomes for successful and invalid inputs, access control, JSON search, CSRF, and mobile layout. PHP syntax lint and authenticated browser checks for the Home overview, professional pet cards, and all six service bookings were run locally; complete CRUD and security test results should still be recorded before submission.

## 2–3 minute live-demo run sheet

1. Register an account (show account, owner profile, and hashed-password-backed login flow).
2. Add a pet, edit its details, and use the live search to filter pets.
3. Browse the six services, book a visit, edit its status, then delete it.
4. Show the Home overview on a narrow/mobile viewport and sign out.

This run sheet supports a live demo; record a 2–3 minute video separately if the LMS requires a video file.

## GitHub and submission

Create a public or instructor-approved private repository named `BIT-Y3-G1-<REGNO>-<ProjectShortName>`, push the project, and add GitHub user `bemmy2005` as a collaborator. Then submit the repository URL and a short summary on the LMS. Repository creation, collaborator invitations, push, and LMS submission require your GitHub/LMS account access and are not performed by this local source delivery.
