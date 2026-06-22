# Symfony Mini CRM Demo

A Symfony-based mini CRM/admin demo application for managing clients and feedback records.

The project demonstrates a small but complete admin workflow with authentication, CRUD operations, Doctrine ORM relationships, validation, Bootstrap styling and functional tests.

## Features

* Admin authentication
* Role-based admin access
* Client CRUD
* Client search
* Feedback CRUD
* Client–Feedback relationship
* Dashboard statistics
* Bootstrap admin UI
* CSRF-protected delete actions
* Functional tests with PHPUnit
* Demo SQL import for quick local setup
* Frontend vendor assets included for reproducible setup

## Tech stack

* PHP 8.2+
* Symfony
* Doctrine ORM
* MariaDB / MySQL
* Twig
* Bootstrap 5
* Symfony AssetMapper / Importmap
* PHPUnit

## Requirements

Before running the project, make sure the following tools are available:

* PHP 8.2+
* Composer
* MariaDB / MySQL
* Symfony CLI, optional but recommended
* PHP extensions:

  * `pdo_mysql`
  * `zip`

On a Windows/XAMPP setup, PHP is usually located at:

```text
C:\xampp\php\php.exe
```

Check PHP and Composer:

```powershell
php -v
composer --version
```

If Composer is not recognized, install Composer for Windows and select the XAMPP PHP executable during setup:

```text
C:\xampp\php\php.exe
```

## Optional Symfony CLI setup on Windows

Symfony CLI is recommended for running the local development server.

If Symfony CLI is already installed, this should work:

```powershell
symfony version
```

If `symfony` is not recognized, install it with Scoop.

Install Scoop from a regular non-admin PowerShell terminal:

```powershell
Set-ExecutionPolicy -ExecutionPolicy RemoteSigned -Scope CurrentUser
Invoke-RestMethod -Uri https://get.scoop.sh | Invoke-Expression
```

Open a new PowerShell terminal, then install Symfony CLI:

```powershell
scoop install symfony-cli
symfony version
```

If Symfony CLI is not installed, the project can still be started with PHP's built-in server.

## Application scope

This is a small admin-focused CRM demo application.

The app is intentionally designed around an internal admin workflow:

* admins manage clients;
* admins record feedback for a selected client;
* regular users exist only to demonstrate role-based access control;
* regular users do not submit feedback through a public-facing form.

In this demo, a Client represents a CRM contact. The `name` field stores the contact person's name, while `companyName` stores the optional company or organization connected to that contact.

Example:

```text
Name: Anna Smith
Company name: Acme Ltd.
Email: anna.smith@acme.test
```

## Main entities

### Client

Represents a CRM contact managed by an admin user.

Fields:

* name — contact person's name
* email — contact email address
* company name — optional company or organization
* status — CRM lifecycle status
* created at
* updated at

A Client can have multiple Feedback records.

### Feedback

Represents an admin-recorded rating and message for a selected Client.

Fields:

* client
* rating
* message
* created at

Each Feedback belongs to one Client. In this demo, feedback is entered by an admin user from the admin interface, not submitted publicly by the regular user.

## Admin routes

```text
/admin
/admin/login
/admin/logout
/admin/clients
/admin/clients/new
/admin/clients/{id}
/admin/clients/{id}/edit
/admin/feedbacks
/admin/feedbacks/new
/admin/feedbacks/{id}
/admin/feedbacks/{id}/edit
```

## Quick start on Windows with XAMPP

These steps assume the project is located at:

```text
C:\Users\<user>\symfony-mini-crm-demo
```

If you downloaded the project as a ZIP from GitHub, the folder may be named:

```text
C:\Users\<user>\symfony-mini-crm-demo-main
```

Adjust the path if needed.

### 1. Start MySQL / MariaDB

Start XAMPP Control Panel and start:

```text
MySQL
```

Apache is not required if the app is started with Symfony CLI or PHP's built-in server.

### 2. Install PHP dependencies

From the project root:

```powershell
cd C:\Users\<user>\symfony-mini-crm-demo
composer install
```

If your folder is named `symfony-mini-crm-demo-main`, use that path instead:

```powershell
cd C:\Users\<user>\symfony-mini-crm-demo-main
composer install
```

This creates the `vendor/` directory.

If you see an error about the missing ZIP extension:

```text
The zip extension and unzip/7z commands are both missing
```

open:

```powershell
notepad C:\xampp\php\php.ini
```

Find:

```ini
;extension=zip
```

Change it to:

```ini
extension=zip
```

Save the file, open a new PowerShell window, then verify:

```powershell
php -m | findstr zip
```

Then run again:

```powershell
composer install
```

### 3. Frontend vendor assets

This project uses Symfony AssetMapper / Importmap.

The required frontend vendor assets are included in the repository under:

```text
assets/vendor/
```

This is intentional, so the demo can run from a fresh clone without requiring `importmap:install` to download files from a CDN.

For normal setup, you do not need to run:

```powershell
php bin/console importmap:install
```

You can verify that the frontend vendor assets exist:

```powershell
Test-Path assets\vendor
```

Expected result:

```text
True
```

Only run `importmap:install` if you intentionally want to refresh or update frontend vendor assets during development.

### 4. Create `.env.local`

The `.env.local` file is intentionally not committed because it contains local machine configuration.

Create it from the project root with a BOM-free UTF-8 encoding:

```powershell
$envContent = @'
APP_ENV=dev
APP_SECRET=dev-mini-crm-demo-secret
DATABASE_URL="mysql://root:@127.0.0.1:3306/mini_crm_demo?serverVersion=10.4.32-MariaDB&charset=utf8mb4"
'@

[System.IO.File]::WriteAllText(
    "$PWD\.env.local",
    $envContent,
    [System.Text.UTF8Encoding]::new($false)
)
```

Verify that the file exists:

```powershell
Get-ChildItem -Force .env*
Get-Content .env.local
```

The file must be named exactly:

```text
.env.local
```

not:

```text
.env.local.txt
```

### 5. Import the demo database

A prepared demo database export is included at:

```text
database/mini_crm_demo.sql
```

PowerShell does not support MySQL input redirection with `<` in the same way as Command Prompt. Use this PowerShell-compatible import command:

```powershell
$sql = (Resolve-Path .\database\mini_crm_demo.sql).Path.Replace('\', '/')
& "C:\xampp\mysql\bin\mysql.exe" -u root --default-character-set=utf8mb4 -e "source $sql"
```

Verify the database:

```powershell
& "C:\xampp\mysql\bin\mysql.exe" -u root -e "SHOW DATABASES LIKE 'mini_crm_demo';"
& "C:\xampp\mysql\bin\mysql.exe" -u root -e "USE mini_crm_demo; SHOW TABLES;"
```

Expected tables include:

```text
client
feedback
user
```

### 6. Clear Symfony cache

```powershell
Remove-Item -Recurse -Force var\cache -ErrorAction SilentlyContinue
php bin/console cache:clear
```

### 7. Start the app

Recommended with Symfony CLI:

```powershell
symfony server:start
```

Open:

```text
http://localhost:8000/admin
```

If Symfony CLI is not installed, use PHP's built-in server:

```powershell
php -S localhost:8000 -t public
```

Then open:

```text
http://localhost:8000/admin
```

## Demo users

Admin user:

```text
user: admin@example.com
password: admin123
```

Regular user:

```text
user: user@example.com
password: user123
```

The regular user is intentionally not allowed to access the admin area.

## Alternative database setup

Instead of importing the prepared SQL file, the database can be created from migrations and fixtures:

```powershell
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate --no-interaction
php bin/console doctrine:fixtures:load --no-interaction
```

This creates a fresh database with fixture users.

## Test setup

Create `.env.test.local` for the local test database with a BOM-free UTF-8 encoding:

```powershell
$testEnvContent = @'
DATABASE_URL="mysql://root:@127.0.0.1:3306/mini_crm_demo_test?serverVersion=10.4.32-MariaDB&charset=utf8mb4"
'@

[System.IO.File]::WriteAllText(
    "$PWD\.env.test.local",
    $testEnvContent,
    [System.Text.UTF8Encoding]::new($false)
)
```

Prepare the test database:

```powershell
php bin/console doctrine:database:create --env=test
php bin/console doctrine:migrations:migrate --env=test --no-interaction
php bin/console doctrine:fixtures:load --env=test --no-interaction
```

Run tests:

```powershell
php bin/phpunit
```

## Tested workflows

The test suite covers:

* login page access
* anonymous admin redirect
* admin access to protected pages
* non-admin forbidden access
* Client create/edit/delete
* Feedback create/edit/delete
* Client–Feedback relationship

## Clean handoff package

The recommended handoff format excludes generated and local-only files:

* `vendor/`
* `var/`
* `.git/`
* `.phpunit.cache/`
* `.env.local`
* `.env.test.local`

The `assets/vendor/` directory is intentionally included in the repository and in the handoff package. It contains frontend vendor assets required by Symfony AssetMapper / Importmap and makes the demo easier to run on a fresh Windows/XAMPP setup.

Generated and local files are regenerated locally with:

```powershell
composer install
```

Example clean copy command:

```powershell
robocopy C:\Users\<user>\mini-crm-demo E:\symfony-mini-crm-demo-clean /E /XD vendor var .git .phpunit.cache /XF .env.local .env.test.local
```

An offline USB backup may include `vendor/`, but the clean package is the recommended professional handoff format.

## Troubleshooting

### `composer is not recognized`

Composer is not installed or is not available in PATH.

Install Composer for Windows and select:

```text
C:\xampp\php\php.exe
```

Then open a new PowerShell window and check:

```powershell
composer --version
```

### Missing `vendor/autoload_runtime.php`

Dependencies are not installed.

Run:

```powershell
composer install
```

### Missing ZIP extension during `composer install`

Enable the PHP ZIP extension in:

```text
C:\xampp\php\php.ini
```

Change:

```ini
;extension=zip
```

to:

```ini
extension=zip
```

Then open a new terminal and run:

```powershell
composer install
```

### `DATABASE_URL` environment variable not found

The `.env.local` file is missing or not in the project root.

Create it with BOM-free UTF-8 encoding:

```powershell
$envContent = @'
APP_ENV=dev
APP_SECRET=dev-mini-crm-demo-secret
DATABASE_URL="mysql://root:@127.0.0.1:3306/mini_crm_demo?serverVersion=10.4.32-MariaDB&charset=utf8mb4"
'@

[System.IO.File]::WriteAllText(
    "$PWD\.env.local",
    $envContent,
    [System.Text.UTF8Encoding]::new($false)
)
```

Then clear cache:

```powershell
php bin/console cache:clear
```

### `.env.local` byte-order-mark / BOM error

If Symfony shows an error similar to:

```text
Loading files starting with a byte-order-mark (BOM) is not supported.
```

rewrite `.env.local` with BOM-free UTF-8 encoding:

```powershell
$envContent = @'
APP_ENV=dev
APP_SECRET=dev-mini-crm-demo-secret
DATABASE_URL="mysql://root:@127.0.0.1:3306/mini_crm_demo?serverVersion=10.4.32-MariaDB&charset=utf8mb4"
'@

[System.IO.File]::WriteAllText(
    "$PWD\.env.local",
    $envContent,
    [System.Text.UTF8Encoding]::new($false)
)
```

Then clear cache:

```powershell
Remove-Item -Recurse -Force var\cache -ErrorAction SilentlyContinue
php bin/console cache:clear
```

### Missing `@hotwired/stimulus` asset

The `assets/vendor/` directory is expected to be present in this repository.

First check:

```powershell
Test-Path assets\vendor
```

Expected result:

```text
True
```

If the result is `False`, the repository or handoff package is incomplete. Pull the latest version of the repository or copy the project again.

For normal setup, do not use `importmap:install` as a required step. The frontend vendor assets are included to avoid CDN/SSL issues on fresh Windows/XAMPP setups.

### SSL certificate error during `importmap:install`

For normal setup, `importmap:install` is not required.

If you intentionally run `importmap:install` to refresh frontend assets and see an error similar to:

```text
SSL certificate problem: unable to get local issuer certificate
```

then the issue is with the local PHP/XAMPP SSL certificate configuration, not with the Symfony application.

A practical workaround for this demo is to use the already committed `assets/vendor/` directory instead of refreshing frontend assets on that machine.

### SQL import fails with `ASCII '\0' appeared in the statement`

The SQL file was likely exported with Windows PowerShell redirection and saved in the wrong encoding.

Regenerate the SQL dump on the source machine with `--result-file` instead of `>`:

```powershell
C:\xampp\mysql\bin\mysqldump.exe -u root --default-character-set=utf8mb4 --databases mini_crm_demo --result-file=database\mini_crm_demo.sql
```

### PowerShell error: `<` operator is reserved

PowerShell does not support MySQL import with `<` like Command Prompt.

Use:

```powershell
$sql = (Resolve-Path .\database\mini_crm_demo.sql).Path.Replace('\', '/')
& "C:\xampp\mysql\bin\mysql.exe" -u root --default-character-set=utf8mb4 -e "source $sql"
```

## Regenerating the demo SQL export

On the source machine, after preparing the desired demo data, export with:

```powershell
C:\xampp\mysql\bin\mysqldump.exe -u root --default-character-set=utf8mb4 --databases mini_crm_demo --result-file=database\mini_crm_demo.sql
```

Do not use PowerShell `>` redirection for the SQL export.

## Project overview

This project is a compact Symfony admin CRM demo built to demonstrate practical PHP development in a Symfony-based codebase.

It includes authenticated admin access, role-based authorization, Client and Feedback CRUD workflows, Symfony Forms, validation, Doctrine ORM entities and relationships, database migrations, Twig templates, Bootstrap-based UI, CSRF-protected delete actions and PHPUnit functional tests.

The main goal of the project is to show an end-to-end Symfony workflow: from routing and controllers through forms and persistence to UI rendering and automated verification.