# Employee Management System

A simple Employee Management System built with Laravel.

## Features

- Admin Authentication
- User Registration
- Login & Logout
- Employee CRUD
- Employee Search
- Employee Details
- Employee Factory & Seeder

## Technologies

- Laravel 12
- PHP
- MySQL
- Bootstrap

## Screenshots

### Login

![Login](screenshots/login.png)

### Registration

![Registration](screenshots/registration.png)

### Dashboard

![Dashboard](screenshots/dashboard.png)

### Employee List

![Employee List](screenshots/employee-1.png)

![Employee List](screenshots/employee-2.png)

### Employee Form

![Employee Form](screenshots/add-employee-form.png)


## Installation

```bash
git clone https://github.com/yourusername/employee-management-system.git


cd employee-management-system

## Database Setup

1. Create a MySQL database named `company_management`.
2. Import the `database/company_management.sql` file.
3. Configure your `.env` file.

composer install

cp .env.example .env

php artisan key:generate

php artisan db:seed

php artisan serve
```

## Author

**Sadaqat Ali**