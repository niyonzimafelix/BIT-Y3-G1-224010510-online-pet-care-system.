# Manual test plan

Run these checks using the local setup in [README.md](README.md). Record the outcome and evidence (for example a screenshot or observed status) for each row before submission.

| # | Test case | Steps / input | Expected result | Result / evidence |
|---:|---|---|---|---|
| 1 | Owner registration | Submit valid username, profile details, unique email, and matching password of 8+ characters | User and owner profile are created; Home opens with the owner overview | |
| 2 | Duplicate registration | Register again with an existing email | Registration is rejected with a clear message; no partial owner/user record | |
| 3 | Invalid email | Submit a malformed email at registration | Server-side validation rejects the request | |
| 4 | Weak password or mismatch | Submit a password under 8 characters or mismatched confirmation | Server-side validation rejects the request | |
| 5 | Successful login | Sign in using a registered email and correct password | Home opens with the owner overview and session ID is regenerated | |
| 6 | Failed login | Use a valid email with an incorrect password | Generic authentication error; no session is created | |
| 7 | Pet create/read | Add a pet with required name/species; view Pets page | Pet appears in the current owner's profile list and Home overview count updates | |
| 8 | Pet update/delete | Edit the pet, then delete it after confirmation | Updated details are visible; deletion removes the pet and its appointments | |
| 9 | Pet field validation | Submit a pet with blank name or invalid/future date of birth | Submission is rejected with field-level feedback | |
| 10 | Appointment create/read | Book a service visit for an owned pet; view Appointments page | Appointment appears with pending status and Home overview count updates | |
| 11 | Appointment update/delete | Change appointment date/status, then delete it | Changes appear; deletion removes the appointment | |
| 12 | Appointment validation | Submit unsupported service/status, an unowned pet ID, or invalid date-time | Server rejects invalid values and does not change records | |
| 13 | JSON live search | Search by a pet name/species, then clear the query | `api/pets.php` returns only current owner's matching pets and UI filters results | |
| 14 | Owner isolation | Sign in as a second owner; try a pet/appointment ID belonging to the first owner | Data is not displayed, changed, or deleted | |
| 15 | CSRF protection | Remove/change a form's CSRF token and submit a state-changing form | Request returns HTTP 403 and makes no change | |
| 16 | XSS output escaping | Add a pet/notes value containing `<script>alert(1)</script>` where accepted | Value is displayed as text; no script executes | |
| 17 | Responsive layout | Open Home, Pets, and forms at a narrow/mobile viewport | Navigation, forms, pet cards, and appointment table remain usable without horizontal page overflow | |
| 18 | Sign out | Submit Sign out and revisit Pets | Session ends; protected route redirects to sign in | |
| 19 | Authentication modal | Open the sign-in and create-account routes; close with the X, Escape, and backdrop; submit invalid form data | Dialog opens accessibly; close controls work; invalid submission returns to the matching open dialog with validation errors | |
| 20 | Admin sign-in | Sign in using the seeded admin account and visit the owner pages | Admin reaches the admin overview; owner-only Pets and Appointments pages are inaccessible | |
| 24 | Admin account management | Create/edit owner and administrator accounts; deactivate and reactivate an account | Owner profile fields stay linked; deactivated users cannot sign in; existing records remain | |
| 25 | Admin pet and appointment CRUD | Create, edit, reassign, and delete records belonging to multiple owners | Admin can manage all owners' records; deleting a pet removes its appointments | |
| 26 | Admin service management | Add/edit services, deactivate/reactivate one, and review existing appointments | Active services appear publicly and are bookable; inactive services are hidden from new bookings but retained in history | |
| 27 | Admin access safeguards | Attempt to deactivate the signed-in administrator or the last active administrator | Self-deactivation and removal of the final active administrator are rejected | |
| 28 | Inactive account access | Deactivate an owner, then try to sign in and revisit a page with their existing session | Login is rejected; an existing session is signed out; owner data remains available to administrators | |
| 21 | Page navigation | Visit Home, Pets, Appointments, and Services from the navigation | Each route displays its own page and owner data stays scoped to the signed-in account | |
| 22 | Service booking shortcut | Choose a service from Services | Appointment form opens with the selected service preselected; normal validation and booking still apply | |
| 23 | Expanded service types | Book dental, vaccination, boarding, and training appointments | Each new service is accepted and displayed correctly on the Appointments page | |

## Checks run during implementation

- PHP 8.2 syntax lint: passed for all PHP files.
- Apache home, services, login, and registration routes: HTTP 200; protected pets and appointments routes: HTTP 302 when signed out.
- Authenticated browser check: registered a temporary owner, verified the Home overview and styled Pets page, then booked/listed all six service types successfully.
- Mobile Home check at 375px: no horizontal overflow; both Home photos loaded.
- Temporary browser-test account and its appointments were removed after the check.
- Service enum migration applied to the existing database; all five pre-existing appointments were preserved.
- Unauthenticated JSON endpoint: HTTP 401; protected Pets and Appointments pages: HTTP 302 redirect to sign in.
- Authentication dialogs and role-specific admin landing page: implemented; manual interaction checks remain.
- Local MySQL connection and four expected tables: confirmed.
- Pet/appointment edit-delete, CSRF rejection, and remaining admin/modal interaction cases should be run and recorded above.
