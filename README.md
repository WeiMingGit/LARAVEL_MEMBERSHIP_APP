## Stack

- PHP: ^8.1
- Laravel: 10.50.2
- Database: MySQL / MariaDB (or any supported Laravel driver)

## Database Tables and Purpose

- `members` — stores users, login credentials, referral codes, and referral relationships.
- `promotions` — stores active referral promotions and their dates.
- `reward_achievers` — stores processed member reward records earned from referrals.
- `reward_tiers` — defines reward thresholds and amounts for promotions.
- `referral_histories` — stores referral history entries when a member is referred by another member.
- `address_types`, `addresses`, `documents` — support member address and document management.

## Web Features

- Login page with member authentication.
- Signup / member creation flow.
- Members listing and management.
- Reward report listing, filtering, and export.
- Welcome page after login.

## Setup and Build Steps

1. Clone the repository.
2. Copy `.env.example` to `.env` and configure the database connection.
3. Install dependencies:

```bash
composer install
```

4. Generate application key:

```bash
php artisan key:generate
```

5. Run migrations:

```bash
php artisan migrate
```

6. Seed the database if seeders are available:

```bash
php artisan db:seed
```

7. Serve the application locally:

```bash
php artisan serve
```

## Common Artisan Commands

- `php artisan migrate` — apply database migrations.
- `php artisan db:seed` — run database seeders.
- `php artisan serve` — start local development server.
- `php artisan rewards:process` — process active promotion referral rewards and record them in `reward_achievers`.
- `php artisan dummy_data:process {count=10} {referral_code=jWJUm27ZYs}` — create dummy member records using the specified referral code.

Example:

```bash
php artisan dummy_data:process 50 md26HHzvU6
```

## Notes

- Dummy members are created with random unique emails, usernames, and referral codes to avoid unique constraint conflicts.
- The reward report page no longer includes a "Back to Members" button.
- Passwords are stored and validated as plain text in this app, per the current implementation.
