# Mini CRM Demo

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

## Tech stack

* PHP 8.2
* Symfony
* Doctrine ORM
* MariaDB / MySQL
* Twig
* Bootstrap 5
* PHPUnit

## Main entities

### Client

Represents a CRM client.

Fields:

* name
* email
* company name
* status
* created at
* updated at

A Client can have multiple Feedback records.

### Feedback

Represents a client rating and message.

Fields:

* client
* rating
* message
* created at

Each Feedback belongs to one Client.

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

## Local setup

Install dependencies:

```bash
composer install
```

Create local environment file:

```bash
cp .env .env.local
```

Example database URL:

```env
DATABASE_URL="mysql://root:@127.0.0.1:3306/mini_crm_demo?serverVersion=10.4.32-MariaDB&charset=utf8mb4"
```

Create database:

```bash
php bin/console doctrine:database:create
```

Run migrations:

```bash
php bin/console doctrine:migrations:migrate
```

Load fixtures:

```bash
php bin/console doctrine:fixtures:load
```

Start the local server:

```bash
symfony server:start
```

or:

```bash
php -S localhost:8000 -t public
```

Open:

```text
http://localhost:8000/admin
```

## Test setup

Create the test database:

```bash
php bin/console doctrine:database:create --env=test
```

Run test migrations:

```bash
php bin/console doctrine:migrations:migrate --env=test --no-interaction
```

Load test fixtures:

```bash
php bin/console doctrine:fixtures:load --env=test --no-interaction
```

Run tests:

```bash
php bin/phpunit
```

## Demo users

Admin user:

```text
admin@example.com
```

Regular user:

```text
user@example.com
```

Passwords are defined in the project fixtures.

## Tested workflows

The test suite covers:

* login page access
* anonymous admin redirect
* admin access to protected pages
* non-admin forbidden access
* Client create/edit/delete
* Feedback create/edit/delete
* Client–Feedback relationship

## Interview summary

This project is a compact Symfony CRM demo that demonstrates routing, controllers, Twig templates, Symfony Forms, validation, Doctrine entities and relationships, migrations, role-based security, CSRF protection, Bootstrap UI and functional testing.