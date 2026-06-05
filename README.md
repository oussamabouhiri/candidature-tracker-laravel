<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.3-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.3">
  <img src="https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 13">
  <img src="https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white" alt="Tailwind CSS">
  <img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
</p>

<h1 align="center">CandidatureTracker</h1>

<p align="center">
  A personal job application tracking platform to organize and manage your entire job search in one place.
</p>

---

## Table of Contents

- [Description](#description)
- [Features](#features)
- [Technologies Used](#technologies-used)
- [Project Architecture](#project-architecture)
- [Database Structure](#database-structure)
- [Installation Guide](#installation-guide)
- [Configuration Guide](#configuration-guide)
- [Running the Application](#running-the-application)
- [Screenshots](#screenshots)
- [Conceptual & Logical Data Models (MCD / MLD)](#conceptual--logical-data-models-mcd--mld)
- [Security & Authorization](#security--authorization)
- [Future Improvements](#future-improvements)
- [Author](#author)

---

## Description

**CandidatureTracker** is a web application designed to help job seekers organize and streamline their job search process. Searching for a job often means juggling dozens of applications across different companies, each at a different stage, with interviews to prepare for and outcomes to remember.

CandidatureTracker centralizes this entire workflow into a single, clean dashboard. Users can record every job application, track its current status and priority, attach notes and offer links, and schedule and document the interviews associated with each application. Applications that are no longer active can be archived (soft-deleted) and restored later, ensuring no data is ever permanently lost.

The application is built with a modern Laravel stack, follows established security and architectural best practices, and provides a responsive, professional user interface powered by Tailwind CSS.

---

## Features

### Authentication

- User registration
- User login
- User logout
- Password reset flow (Laravel Breeze)

### Applications Management

- List all personal job applications
- Create a new application
- View detailed information about an application
- Edit an existing application
- Archive an application using **Soft Deletes**
- Restore a previously archived application
- Filter applications by **status**
- Filter applications by **priority**

### Interview Management

- Create an interview linked to an application
- Edit an interview
- Delete an interview
- View all interviews associated with an application

### User Experience

- Responsive dashboard with statistics cards
- Consistent design system with reusable Blade components
- Color-coded status, priority, and result badges
- Accessible color contrast and hover/transition states
- Clean empty states and form validation feedback

---

## Technologies Used

| Layer          | Technology      |
| -------------- | --------------- |
| Language       | PHP 8.3         |
| Framework      | Laravel 13      |
| Authentication | Laravel Breeze  |
| Database       | MySQL           |
| ORM            | Eloquent ORM    |
| Templating     | Blade Templates |
| Styling        | Tailwind CSS    |
| Asset Bundling | Vite            |
| Testing        | Pest / PHPUnit  |

---

## Project Architecture

CandidatureTracker follows the conventional **MVC (Model–View–Controller)** architecture provided by Laravel, enhanced with Form Requests and Policies for a clean separation of concerns.

```
candidature-tracker/
├── app/
│   ├── Http/
│   │   ├── Controllers/      # Application & Interview controllers
│   │   └── Requests/         # Form Request validation classes
│   ├── Models/
│   │   ├── User.php          # User model (hasMany Applications)
│   │   ├── Application.php    # Application model (belongsTo User, hasMany Interviews)
│   │   └── Interview.php      # Interview model (belongsTo Application)
│   ├── Policies/
│   │   ├── ApplicationPolicy.php
│   │   └── InterviewPolicy.php
│   └── Providers/
├── database/
│   ├── factories/            # Model factories
│   ├── migrations/           # Schema migrations
│   └── seeders/              # Database seeders
├── resources/
│   ├── css/                  # Tailwind entry point
│   ├── js/                   # Frontend scripts
│   └── views/
│       ├── applications/     # Application CRUD views
│       ├── interviews/       # Interview CRUD views
│       ├── auth/             # Breeze authentication views
│       ├── components/       # Reusable Blade UI components
│       ├── layouts/          # App & guest layouts
│       └── profile/          # User profile views
├── routes/
│   ├── web.php               # Application routes
│   └── auth.php              # Breeze authentication routes
└── tests/                    # Feature & unit tests
```

### Architectural Highlights

- **Controllers** orchestrate the request/response lifecycle and remain thin.
- **Form Requests** encapsulate validation rules and authorization for incoming data.
- **Policies** centralize authorization logic, ensuring users can only access their own records.
- **Eloquent Relationships** model the domain associations between users, applications, and interviews.
- **Named Routes** keep URL generation maintainable and decoupled from URI structures.
- **Blade Components** provide a reusable, consistent design system across all views.

---

## Database Structure

### `users`

| Column     | Type            | Description          |
| ---------- | --------------- | -------------------- |
| `id`       | bigint (PK)     | Unique identifier    |
| `name`     | string          | User's full name     |
| `email`    | string (unique) | User's email address |
| `password` | string (hashed) | Encrypted password   |

### `applications`

| Column         | Type                 | Description                                                        |
| -------------- | -------------------- | ------------------------------------------------------------------ |
| `id`           | bigint (PK)          | Unique identifier                                                  |
| `user_id`      | bigint (FK)          | Owner of the application                                           |
| `company_name` | string               | Name of the company                                                |
| `job_title`    | string               | Title of the position                                              |
| `offer_url`    | string (nullable)    | Link to the job offer                                              |
| `status`       | string               | Application status (e.g. en attente, entretien, acceptée, refusée) |
| `priority`     | string               | Priority level (e.g. basse, moyenne, haute)                        |
| `notes`        | text (nullable)      | Free-form notes                                                    |
| `applied_at`   | date (nullable)      | Date the application was submitted                                 |
| `deleted_at`   | timestamp (nullable) | Soft-delete timestamp                                              |

### `interviews`

| Column              | Type              | Description                                              |
| ------------------- | ----------------- | -------------------------------------------------------- |
| `id`                | bigint (PK)       | Unique identifier                                        |
| `application_id`    | bigint (FK)       | Related application                                      |
| `type`              | string            | Interview type (e.g. téléphone, technique, RH, sur site) |
| `scheduled_at`      | datetime          | Date and time of the interview                           |
| `preparation_notes` | text (nullable)   | Notes to prepare for the interview                       |
| `result`            | string (nullable) | Outcome (e.g. en attente, réussi, échoué)                |

### Relationships

| Relationship                            | Description                                 |
| --------------------------------------- | ------------------------------------------- |
| `User` **hasMany** `Application`        | A user owns multiple applications           |
| `Application` **belongsTo** `User`      | Each application belongs to one user        |
| `Application` **hasMany** `Interview`   | An application can have multiple interviews |
| `Interview` **belongsTo** `Application` | Each interview belongs to one application   |

---

## Installation Guide

### Prerequisites

Make sure the following tools are installed on your machine:

- PHP **8.3** or higher
- Composer
- Node.js & npm
- MySQL

### Steps

1. **Clone the repository**

    ```bash
    git clone https://github.com/your-username/candidature-tracker.git
    cd candidature-tracker
    ```

2. **Install PHP dependencies**

    ```bash
    composer install
    ```

3. **Install JavaScript dependencies**

    ```bash
    npm install
    ```

4. **Create the environment file**

    ```bash
    cp .env.example .env
    ```

5. **Generate the application key**

    ```bash
    php artisan key:generate
    ```

---

## Configuration Guide

1. **Configure the database** in your `.env` file:

    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=candidature_tracker
    DB_USERNAME=root
    DB_PASSWORD=
    ```

2. **Create the database** in MySQL:

    ```sql
    CREATE DATABASE candidature_tracker;
    ```

3. **Run the migrations** (and optional seeders):

    ```bash
    php artisan migrate
    # Optionally seed sample data
    php artisan migrate --seed
    ```

4. **Set the application name** (optional) in `.env`:

    ```env
    APP_NAME="CandidatureTracker"
    ```

---

## Running the Application

1. **Build the frontend assets**
    - For development with hot-reload:

        ```bash
        npm run dev
        ```

    - For a production build:

        ```bash
        npm run build
        ```

2. **Start the Laravel development server**

    ```bash
    php artisan serve
    ```

3. **Open the application** in your browser:

    ```
    http://localhost:8000
    ```

---

## Screenshots

> _Add your application screenshots below. Replace the placeholders with actual images._

### Authentication

<!-- ![Login Page](docs/screenshots/login.png) -->

_Login / Register screen placeholder_

### Dashboard

<!-- ![Dashboard](docs/screenshots/dashboard.png) -->

_Dashboard with statistics cards placeholder_

### Applications List

<!-- ![Applications](docs/screenshots/applications.png) -->

_Applications table with filters placeholder_

### Application Details

<!-- ![Application Details](docs/screenshots/application-show.png) -->

_Application details with interviews placeholder_

### Interview Management

<!-- ![Interview Form](docs/screenshots/interview.png) -->

_Interview create / edit form placeholder_

### Archived Applications

<!-- ![Archive](docs/screenshots/archived.png) -->

_Archived applications placeholder_

---

## Conceptual & Logical Data Models (MCD / MLD)

> _Add your data model diagrams below. Replace the placeholders with actual images or descriptions._

### MCD (Modèle Conceptuel de Données)

<!-- ![MCD](docs/diagrams/mcd.png) -->

_Conceptual Data Model placeholder_

### MLD (Modèle Logique de Données)

<!-- ![MLD](docs/diagrams/mld.png) -->

_Logical Data Model placeholder_

**Logical representation:**

```
USER (id, name, email, password)

APPLICATION (id, #user_id, company_name, job_title, offer_url,
             status, priority, notes, applied_at, deleted_at)

INTERVIEW (id, #application_id, type, scheduled_at,
           preparation_notes, result)
```

_Legend: `#` denotes a foreign key._

---

## Security & Authorization

CandidatureTracker implements multiple layers of security and follows Laravel best practices:

- **Authentication Middleware** — All application and interview routes are protected by the `auth` middleware, ensuring only authenticated users can access them.
- **Policies** — `ApplicationPolicy` and `InterviewPolicy` enforce ownership-based authorization, guaranteeing that users can only view, edit, or delete their own records.
- **Form Request Validation** — Incoming data is validated through dedicated Form Request classes, keeping controllers clean and inputs trustworthy.
- **CSRF Protection** — All forms are protected with the `@csrf` directive to prevent cross-site request forgery attacks.
- **Password Hashing** — User passwords are securely hashed using Laravel's bcrypt-based hashing.
- **Soft Deletes** — Archived applications are soft-deleted, allowing recovery and preventing accidental data loss.
- **Eager Loading** — Relationships are eager-loaded to prevent N+1 query problems and improve performance.
- **Mass Assignment Protection** — Eloquent models define `$fillable` attributes to guard against mass assignment vulnerabilities.

---

## Future Improvements

The following enhancements are planned or recommended for future iterations:

- **Advanced analytics** — Charts and statistics on application success rates over time.
- **Interview reminders** — Email or in-app notifications for upcoming interviews.
- **File attachments** — Upload résumés and cover letters per application.
- **Full-text search** — Search across companies, job titles, and notes.
- **Custom tags / labels** — Allow users to categorize applications freely.
- **Calendar view** — Visualize scheduled interviews on a calendar.
- **Multi-language support** — Internationalization (i18n) for a wider audience.
- **Dark mode** — A fully themed dark interface.
- **Data export** — Export applications and interviews to CSV or PDF.
- **Progressive Web App (PWA)** — Installable, offline-capable experience.

---

## Author

**CandidatureTracker** was developed as a school project.

|             |                           |
| ----------- | ------------------------- |
| **Author**  | _Your Name_               |
| **Project** | CandidatureTracker        |
| **Context** | School / Academic Project |
| **Year**    | 2026                      |

> _Replace the placeholder above with your name and contact information._

---

<p align="center">
  Built with Laravel & Tailwind CSS.
</p>
