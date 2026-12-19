# Library Book Borrowing Log

## Project Description

The **Library Book Borrowing Log** is a web-based application developed using Laravel and PostgreSQL. It helps manage library books, monitor available copies, record borrowing transactions, and track returned and overdue books.

## Group Members

- Pauline Alvez
- Faye Stephanie Bihag
- Mary Jane Quisto

## Features

- Add, view, edit, and delete books.
- Search and manage book records.
- Validate unique ISBN numbers.
- Record book borrowing transactions.
- Automatically update available book copies.
- Record book returns.
- Prevent borrowing when no copies are available.
- Track Borrowed, Returned, and Overdue statuses.
- View individual book details and borrowing history.
- Display borrowing statistics.

## Technologies Used

- Laravel
- PHP
- PostgreSQL
- Bootstrap 5
- HTML and CSS
- JavaScript

## Prerequisites

Before installing the project, make sure you have:

- PHP
- Composer
- PostgreSQL
- Node.js and npm
- Git

## Installation Guide

### 1. Clone the Repository

```bash
git clone https://github.com/paulinesarion-cyber/library-book-borrowing-log.git
```

### 2. Enter the Project Directory

```bash
cd library-book-borrowing-log
```

### 3. Install PHP Dependencies

```bash
composer install
```

### 4. Install JavaScript Dependencies

```bash
npm install
```

### 5. Configure the Environment

Copy the example environment file:

```bash
copy .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### 6. Configure the Database

Create a PostgreSQL database named:

`library_log`

Update the following settings in your `.env` file:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=library_log
DB_USERNAME=postgres
DB_PASSWORD=your_postgresql_password
```

Replace the password with your own PostgreSQL password.

### 7. Run Database Migrations

```bash
php artisan migrate
```

### 8. Start the Application

Open a terminal and run:

```bash
php artisan serve
```

In another terminal, run:

```bash
npm run dev
```

Open the application in your browser:

http://127.0.0.1:8000

## Database Structure

### Books Table

Stores book information, including:

- Title
- Author
- ISBN
- Category
- Available Copies

### Borrowings Table

Stores borrowing transaction details, including:

- Book ID
- Borrower Name
- Borrower ID Number
- Borrowed Date
- Due Date
- Returned Date

## Project Repository

[GitHub Repository](https://github.com/paulinesarion-cyber/library-book-borrowing-log)

## Screenshots
screenshot folder

**Developed as a Laravel Mini Project.**