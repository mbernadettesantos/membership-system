# Membership Management and Transaction Processing System

Laravel 12 application source files. Includes MySQL migrations, administrator authentication, member CRUD, categories, levels, transaction processing, payments, receipts, and Bootstrap 5 pages.

## Requirements
- PHP 8.2 or newer with extensions required by Laravel
- Composer 2, MySQL (e.g. XAMPP), Node.js is **not** required for this CDN-based Bootstrap UI
- Internet for the initial Composer installation and Bootstrap CDN

## Installation in VS Code
1. Extract the ZIP into a folder and open the folder in VS Code.
2. In XAMPP start MySQL. In phpMyAdmin create a database named `membership_db` with utf8mb4 collation.
3. In the project terminal run `composer install` (downloads Laravel framework and dependencies).
4. Copy `.env.example` to `.env` (Windows: `copy .env.example .env`; Linux/macOS: `cp .env.example .env`).
5. Update DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD in `.env` if needed.
6. Run `php artisan key:generate`.
7. Run `php artisan migrate --seed`.
8. Run `php artisan serve` and open `http://127.0.0.1:8000`.
9. Demo login: `admin@example.com` / `ChangeMe123!`. **Change this seeded password before real deployment** (e.g. with `php artisan tinker` and update the user).

## Demo workflow
1. Login. Categories (Student, Regular, Senior Citizen, Corporate) and levels (Basic, Silver, Gold, Platinum) are seeded.
2. Edit a level's fee, validity months, and benefits. You can create new levels too.
3. Register a member; the membership number is generated automatically.
4. Create an Application transaction for that member. The amount due is taken from their level's current fee.
5. Open the transaction and record a payment. Partial payments are supported. The status becomes Paid when the full amount is recorded.
6. Approve the Paid transaction to activate the member and set the expiry date.
7. Later, create a Renewal transaction and repeat payment/approval. The renewal extends an unexpired membership, otherwise it starts today.
8. Open member profile for transaction history and print any payment receipt.

## Notes
- Member deletion means **deactivation**, preserving transactions and receipts.
- Categories and levels cannot be deleted while assigned to members.
- Historical transaction amounts are snapshots of the fee at creation; editing a level does not retroactively change old transactions.
- The database enforces foreign keys and unique member numbers, emails, reference numbers and receipt numbers.
- This is a student/demo application. For production, add permissions/roles, audit logging, payment reconciliation, password reset, rate limiting, tests, and hardened deployment.
- The ZIP contains application source and configuration, **not** the downloaded `vendor/` directory. `composer install` is required.

## Suggested presentation/screenshots
Login, Dashboard, Members List, Registration Form, Member Profile, Category Management, Level Fee/Validity Editor, New Transaction, Partial/Full Payment, Approval, Transaction History, Printable Receipt.
