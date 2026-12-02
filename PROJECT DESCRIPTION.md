# Spendly — Project Context & Technical Documentation

> This document provides technical context for AI coding assistants and developers working on the Spendly codebase. Use it as the primary project reference when analyzing the application, modifying existing functionality, implementing new features, or refactoring code.
>
> **Repository:** [https://github.com/MorpheusZI/spendly](https://github.com/MorpheusZI/spendly)\
> **Project:** Spendly\
> **Type:** Personal Financial Management Web Application\
> **Framework:** Laravel 13\
> **Backend:** PHP\
> **Frontend:** Blade, JavaScript, Bootstrap, Tailwind CSS\
> **Database:** SQLite / MySQL\
> **Default Currency:** IDR (Indonesian Rupiah)

---

# 1. Project Overview

Spendly is a web-based personal financial management application built with Laravel 13.

Its primary purpose is to help users manage their personal finances by recording income and expenses, organizing transactions into categories, monitoring financial activity through a dashboard, maintaining financial journal entries, and generating financial reports.

The application also provides Excel import/export functionality and currency exchange rate information.

Spendly is designed around individual user accounts. Each user manages their own financial data, including transactions, personal categories, journal entries, and profile information.

## Core Objectives

- Provide centralized personal income and expense tracking.
- Organize financial transactions using categories.
- Display financial summaries and statistics.
- Provide historical financial records.
- Maintain financial journal entries.
- Generate downloadable financial reports.
- Support bulk transaction import and export through Excel.
- Provide currency exchange rate information.
- Maintain user-specific data isolation.

# 2. Technology Stack

## Backend

| Technology     | Version / Package | Purpose                      |
| -------------- | ----------------- | ---------------------------- |
| PHP            | `^8.3`            | Backend programming language |
| Laravel        | `^13.17`          | Application framework        |
| Laravel Tinker | `^3.0`            | Interactive Laravel shell    |
| PhpSpreadsheet | `^5.12`           | Excel import/export          |
| FPDF           | `^1.9`            | PDF generation               |
| PHPUnit        | `^12.5.12`        | Automated testing            |
| HTML Purifier  | Dependency        | HTML content sanitization    |

**Compatibility note:** The README specifies PHP 8.4.1 or later, while `composer.json` declares `^8.3`. Check actual dependency compatibility before changing PHP versions.

## Frontend

| Technology      | Version / Package | Purpose                   |
| --------------- | ----------------- | ------------------------- |
| Vite            | `^8.0.0`          | Asset bundling            |
| Tailwind CSS    | `^4.0.0`          | Utility-first CSS         |
| Bootstrap       | `^5.3.9`          | UI components and styling |
| Bootstrap Icons | `^1.13.2`         | Icons                     |
| Chart.js        | `^4.6.1`          | Dashboard charts          |
| DataTables      | `^3.1.5`          | Interactive tables        |
| jQuery          | `^4.1.0`          | DOM manipulation          |
| TinyMCE         | `^8.10.2`         | Rich text editing         |
| Popper.js       | `^2.11.8`         | UI positioning            |

## Infrastructure and Storage

- Database: SQLite or MySQL.
- File storage: Laravel Filesystem.
- Session management: Laravel session.
- Cache: Laravel Cache.
- Frontend build: Vite.
- External currency API: Frankfurter API.

Dependency versions above represent declared package constraints, not independently verified runtime versions.

# 3. Application Architecture

Spendly follows Laravel's Model-View-Controller (MVC) architecture, with a service layer for specialized business logic.

## Architecture Overview

```
Browser / User Interface
        |
        v
Blade Views / JavaScript / CSS
        |
        v
Laravel Routing
        |
        v
Middleware
(Authentication / Authorization / Throttling)
        |
        v
Controllers
        |
        +----------------------+
        |                      |
        v                      v
    Services                 Models
        |                      |
        |                      v
        |                   Eloquent ORM
        |                      |
        +----------------------+
                   |
                   v
                Database
                   |
                   v
       SQLite / MySQL / File Storage

External Services:
- Frankfurter Currency API
- Excel processing
- PDF generation
```

## Architectural Responsibilities

### Models

Models represent database entities and define relationships, casting, and mass-assignment behavior.

### Controllers

Controllers handle HTTP requests, validate incoming data, invoke application logic, interact with models or services, and return responses.

### Services

Services encapsulate specialized business logic that should not be duplicated across controllers.

### Views

Blade templates render the user interface and display data passed by controllers.

### Routes

`routes/web.php` defines application endpoints and their middleware requirements.

## Service Layer

The application includes the following services:

| Service           | Responsibility                                         |
| ----------------- | ------------------------------------------------------ |
| `CurrencyService` | Retrieve and cache currency exchange rates             |
| `ExcelService`    | Read, validate, import, and export Excel files         |
| `ReportService`   | Calculate financial summaries and generate PDF reports |

Keep specialized business logic inside the appropriate service rather than unnecessarily expanding controller responsibilities.

# 4. Project Structure

```
spendly/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │
│   ├── Models/
│   │
│   └── Services/
│
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
│
├── public/
│
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│
├── routes/
│   └── web.php
│
├── storage/
│
├── tests/
│   ├── Feature/
│   └── Unit/
│
├── .env.example
├── AGENTS.md
├── CLAUDE.md
├── TASKS.md
├── artisan
├── composer.json
├── composer.lock
├── package.json
├── package-lock.json
├── phpunit.xml
└── vite.config.js
```

The structure above summarizes the main repository directories. Inspect actual files before assuming that a particular class, component, or view exists.

# 5. Core Application Modules

## 5.1 Authentication and User Management

Relevant components:

- `AuthController`
- `ProfileController`
- `User` model

### Registration

Users can register with:

- Name
- Email
- Password
- Password confirmation

Validation includes:

- Name is required and limited to 255 characters.
- Email must be valid and unique.
- Password must contain at least eight characters.
- Password confirmation must match.

Passwords are hashed using Laravel's hashing functionality.

After successful registration, the application automatically authenticates the user and regenerates the session.

### Login

Authentication uses Laravel's `Auth::attempt()` mechanism.

Successful authentication regenerates the session and redirects the user to the dashboard or intended destination.

Login and registration routes use throttling configured as `throttle:5,1`.

### Logout

Logout performs:

- `Auth::logout()`
- Session invalidation.
- CSRF token regeneration.
- Redirect to the login page.

### Profile Management

Users can update:

- Name
- Email
- Profile photo

Supported profile image formats:

- JPG
- JPEG
- PNG
- WEBP

Maximum profile image size: 2 MB.

Profile images are stored using Laravel's `public` storage disk.

When replacing a profile image, the previous image is deleted after the replacement is processed.

---

## 5.2 Dashboard

Relevant component:

- `DashboardController`

The dashboard displays a financial overview based on the authenticated user's transactions.

### Dashboard Metrics

| Metric                  | Description                                    |
| ----------------------- | ---------------------------------------------- |
| Total Income            | Sum of income transactions                     |
| Total Expenses          | Sum of expense transactions                    |
| Balance                 | Income minus expenses                          |
| Transaction Count       | Number of transactions in the selected month   |
| Recent Transactions     | Latest five transactions                       |
| Income vs Expense Chart | Comparison of income and expenses              |
| Expense by Category     | Expense aggregation by category                |
| Currency Rates          | Exchange rate information from CurrencyService |

### Financial Calculation

```
$balance = $totalIncome - $totalExpenses;
```

The dashboard accepts a month parameter in `YYYY-MM` format.

If no month is specified, the current month is used.

Income and expense calculations are scoped to the authenticated user.

Category expense aggregation uses grouping and summation.

The latest five transactions are retrieved across all periods rather than being restricted to the selected month.

---

## 5.3 Transaction Management

Relevant components:

- `TransactionController`
- `Transaction` model

Transactions are the primary financial records in Spendly.

### Transaction Types

The application supports two transaction types:

| Type    | Internal Value |
| ------- | -------------- |
| Income  | `income`       |
| Expense | `expense`      |

### Transaction Fields

The transaction model uses the following attributes:

| Field                | Description               |
| -------------------- | ------------------------- |
| `id`                 | Transaction identifier    |
| `user_id`            | Transaction owner         |
| `category_id`        | Associated category       |
| `type`               | `income` or `expense`     |
| `amount`             | Transaction amount        |
| `date`               | Transaction date          |
| `description`        | Transaction description   |
| `receipt_image_path` | Stored receipt image path |

### CRUD Operations

Supported operations:

- Create transactions.
- View transaction lists.
- View individual transactions.
- Update transactions.
- Delete transactions.

### Filtering

Transaction listings support filtering by:

- Transaction type.
- Category.
- Start date.
- End date.

Transactions are ordered by transaction date and creation time.

### Validation

Transaction validation includes:

- Valid transaction type.
- Valid category.
- Category ownership.
- Category type compatibility.
- Positive numeric amount.
- Maximum two decimal places.
- Valid transaction date.
- Description validation.
- Receipt image validation.

### Receipt Upload

Receipt images support:

- JPG
- JPEG
- PNG
- WEBP

Maximum file size: 5 MB.

Receipt files are stored privately using Laravel's `local` disk.

Storage structure:

```
storage/app/private/receipts/{user_id}/
```

The database stores the relative file path in `receipt_image_path`.

When replacing a receipt, the previous file is deleted.

When deleting a transaction, its associated receipt is also deleted.

Receipt access is handled through an authenticated endpoint that checks transaction ownership before returning the file.

---

## 5.4 Category Management

Relevant components:

- `CategoryController`
- `Category` model

Categories organize financial transactions.

### Category Types

Categories are associated with transaction types:

- `income`
- `expense`

### Category Ownership

Spendly supports two category ownership types:

**Global categories**

```
user_id = NULL
```

Global categories can be shared across users.

**Personal categories**

```
user_id = authenticated_user_id
```

Personal categories belong to individual users.

### Supported Operations

- List categories.
- Create categories.
- Update personal categories.
- Delete personal categories.

Global categories cannot be modified or deleted through ownership-restricted operations.

Categories that are currently used by transactions cannot be deleted.

Transaction category validation must ensure that the category belongs either to the authenticated user or is global, and that its type matches the transaction type.

---

## 5.5 Journal Management

Relevant components:

- `JournalController`
- `JournalEntry` model

The journal module allows users to create and maintain financial notes.

Unlike transactions, journal entries focus on textual documentation rather than structured monetary records.

### Supported Operations

- Create journal entries.
- List journal entries.
- View journal details.
- Update journal entries.
- Delete journal entries.
- Paginate journal listings.

Pagination size: 10 entries per page.

### Journal Fields

| Field        | Description        |
| ------------ | ------------------ |
| `id`         | Journal identifier |
| `user_id`    | Journal owner      |
| `title`      | Journal title      |
| `content`    | Journal content    |
| `created_at` | Creation timestamp |
| `updated_at` | Update timestamp   |

### Content Sanitization

Journal content is sanitized using HTML Purifier before storage.

Example:

```
$cleanContent = Purifier::clean($validated['content']);
```

The application also checks whether sanitized content contains meaningful text.

All journal operations are scoped to the authenticated user.

---

## 5.6 Financial Reports

Relevant components:

- `ReportController`
- `ReportService`

Spendly generates downloadable PDF financial reports.

### Report Generation Workflow

1. User opens the report page.
2. User specifies a start date.
3. User specifies an end date.
4. Controller validates the date range.
5. Controller calls `ReportService`.
6. Service retrieves the authenticated user's transactions.
7. Service calculates financial summaries.
8. Service generates a PDF document.
9. PDF is streamed as a download.

### PDF Contents

Reports include:

- Spendly application heading.
- Report title.
- Reporting period.
- Generation date.
- User name.
- User email.
- Total income.
- Total expenses.
- Net balance.
- Detailed transaction table.
- Receipt availability information.

### PDF Implementation

- Library: FPDF.
- Page format: A4.
- Orientation: Landscape.
- Currency formatting: IDR.
- Multiple-page support with repeated table headers.

All report calculations must remain scoped to the authenticated user.

---

## 5.7 Excel Import and Export

Relevant components:

- Excel-related controller functionality
- `ExcelService`
- PhpSpreadsheet

Spendly supports spreadsheet-based transaction management.

### Export

Transactions can be exported to `.xlsx`.

Export columns:

| Column | Data        |
| ------ | ----------- |
| A      | Date        |
| B      | Type        |
| C      | Category    |
| D      | Amount      |
| E      | Description |

Exported data is restricted to the authenticated user.

### Template

The application provides an Excel template containing the expected transaction columns and example formatting.

### Import

Import workflow:

1. Validate uploaded file.
2. Accept `.xlsx` format.
3. Enforce a maximum file size of 10 MB.
4. Read the active worksheet.
5. Process rows individually.
6. Skip completely empty rows.
7. Normalize transaction types.
8. Validate dates.
9. Validate transaction amounts.
10. Validate category availability and compatibility.
11. Validate descriptions.
12. Save valid transactions.

### Transaction Type Normalization

Indonesian values are supported:

```
pemasukan  -> income
pengeluaran -> expense
```

Excel serial dates are also supported.

### Import Error Handling

Invalid rows are reported using their spreadsheet row numbers.

The import process supports partial success:

- Valid rows are saved.
- Invalid rows are returned as validation errors.
- If all rows are invalid, no transactions are imported.

Database insertion uses `DB::transaction()` to maintain database consistency.

When extending the import process, preserve its existing validation and partial-success behavior unless a deliberate design change is required.

---

## 5.8 Currency Service

Relevant component:

- `CurrencyService`

Spendly retrieves currency exchange rates through the Frankfurter API.

API endpoint:

```
https://api.frankfurter.dev/v2/rates
```

Base currency:

```
IDR
```

Configured target currencies:

| Code | Currency         |
| ---- | ---------------- |
| USD  | US Dollar        |
| EUR  | Euro             |
| JPY  | Japanese Yen     |
| SGD  | Singapore Dollar |
| GBP  | British Pound    |

### Service Workflow

1. Check cached exchange rate data.
2. Return cached data if available.
3. Send HTTP request if cache is missing.
4. Validate HTTP response.
5. Extract exchange rates.
6. Cache successful results for one hour.

### HTTP Configuration

- Connection timeout: 3 seconds.
- Total timeout: 5 seconds.
- Cache duration: 3600 seconds.

### Fallback

When the external API fails or returns invalid data:

```
[
    'success' => false,
    'date' => null,
    'rates' => [],
]
```

The dashboard consumes the currency service data.

**Important limitation:** The existence of currency exchange rate information does not mean transaction amounts are automatically converted between currencies. The inspected transaction and report implementation uses IDR.

---

# 6. Database Design

The primary application models are:

- `User`
- `Category`
- `Transaction`
- `JournalEntry`

## 6.1 User

Model:

```
app/Models/User.php
```

Relevant attributes:

```
[
    'name',
    'email',
    'password',
    'profile_photo_path',
]
```

Relationships:

```
User
 ├── hasMany(Category)
 ├── hasMany(Transaction)
 └── hasMany(JournalEntry)
```

Passwords use Laravel's hashed casting.

Sensitive attributes such as passwords and remember tokens are hidden from model serialization.

## 6.2 Category

Model:

```
app/Models/Category.php
```

Relevant attributes:

```
[
    'user_id',
    'name',
    'type',
]
```

Relationships:

```
Category
 ├── belongsTo(User)
 └── hasMany(Transaction)
```

A NULL `user_id` represents a global category.

## 6.3 Transaction

Model:

```
app/Models/Transaction.php
```

Relevant attributes:

```
[
    'user_id',
    'category_id',
    'type',
    'amount',
    'date',
    'description',
    'receipt_image_path',
]
```

Relationships:

```
Transaction
 ├── belongsTo(User)
 └── belongsTo(Category)
```

Casting:

```
'amount' => 'decimal:2',
'date' => 'date',
```

## 6.4 JournalEntry

Model:

```
app/Models/JournalEntry.php
```

Relevant attributes:

```
[
    'title',
    'content',
]
```

Relationship:

```
JournalEntry
 └── belongsTo(User)
```

## 6.5 Conceptual ERD

```
erDiagram
    USERS ||--o{ CATEGORIES : owns
    USERS ||--o{ TRANSACTIONS : records
    USERS ||--o{ JOURNAL_ENTRIES : writes
    CATEGORIES ||--o{ TRANSACTIONS : classifies

    USERS {
        bigint id PK
        string name
        string email
        string password
        string profile_photo_path
    }

    CATEGORIES {
        bigint id PK
        bigint user_id FK
        string name
        string type
    }

    TRANSACTIONS {
        bigint id PK
        bigint user_id FK
        bigint category_id FK
        string type
        decimal amount
        date date
        string description
        string receipt_image_path
    }

    JOURNAL_ENTRIES {
        bigint id PK
        bigint user_id FK
        string title
        text content
    }
```

**Important:** This ERD represents the conceptual model based on inspected Eloquent relationships. Verify actual migrations before modifying database constraints, nullable fields, indexes, or column definitions.

---

# 7. Routing and Endpoints

Primary routing file:

```
routes/web.php
```

Routes are grouped according to authentication requirements.

## Guest Routes

| Method | Endpoint    | Purpose              |
| ------ | ----------- | -------------------- |
| GET    | `/login`    | Login page           |
| POST   | `/login`    | Process login        |
| GET    | `/register` | Registration page    |
| POST   | `/register` | Process registration |

Authentication routes use throttling.

## Authenticated Routes

| Method   | Endpoint                              | Purpose              |
| -------- | ------------------------------------- | -------------------- |
| POST     | `/logout`                             | Logout               |
| GET      | `/dashboard`                          | Dashboard            |
| Resource | `/categories`                         | Category CRUD        |
| Resource | `/transactions`                       | Transaction CRUD     |
| GET      | `/transactions/{transaction}/receipt` | Access receipt       |
| GET      | `/profile`                            | Profile page         |
| PUT      | `/profile`                            | Update profile       |
| DELETE   | `/profile/photo`                      | Delete profile photo |
| GET      | `/reports`                            | Report page          |
| GET      | `/reports/download`                   | Download PDF         |
| GET      | `/transactions/export-excel`          | Export Excel         |
| GET      | `/transactions/excel-template`        | Download template    |
| POST     | `/transactions/import-excel`          | Import Excel         |
| Resource | `/journal`                            | Journal CRUD         |

Resource routes follow Laravel RESTful conventions.

Always inspect `routes/web.php` before introducing new endpoints. Reuse existing route naming and middleware conventions.

---

# 8. File Storage

Spendly uses Laravel Filesystem for file management.

| File Type           | Storage Disk    | Purpose                    |
| ------------------- | --------------- | -------------------------- |
| Profile photo       | `public`        | User profile image         |
| Transaction receipt | `local`         | Private financial receipt  |
| Application logs    | Laravel default | Error and application logs |

Receipt storage:

```
storage/app/private/receipts/{user_id}/
```

Profile image storage uses the public disk.

When adding new upload functionality:

- Validate MIME type and file size.
- Avoid exposing private files through public URLs.
- Use Laravel Storage APIs.
- Validate file ownership before serving private content.
- Remove orphaned files when records are deleted.
- Avoid trusting client-provided filenames or file paths.

---

# 9. Security and Data Isolation

Security is particularly important because Spendly manages personal financial information.

## Existing Security Mechanisms

### Authentication

- Laravel authentication.
- Hashed passwords.
- Session regeneration after authentication.
- Session invalidation after logout.
- Login and registration throttling.

### User Data Isolation

Transaction queries use the authenticated user's relationship:

```
auth()->user()->transactions()->findOrFail($id);
```

Journal queries follow the same user-scoped pattern.

Category operations distinguish between global categories and user-owned categories.

### Input Validation

Input validation is applied to:

- Transactions.
- Categories.
- Profile updates.
- Image uploads.
- Excel imports.
- Journal content.
- Report date ranges.

### HTML Sanitization

Journal HTML is sanitized through HTML Purifier.

### Private File Access

Receipt files are stored privately and served through an ownership-checked endpoint.

## Security Requirements for Future Development

Every new feature must preserve the following principles:

1. Never expose one user's private financial data to another user.
2. Scope all user-owned database queries to the authenticated user.
3. Validate ownership when receiving resource IDs.
4. Do not rely exclusively on frontend validation.
5. Validate all incoming files server-side.
6. Never expose private receipt storage paths.
7. Use Laravel authorization mechanisms where appropriate.
8. Avoid mass assignment vulnerabilities.
9. Protect state-changing operations with appropriate middleware.
10. Do not expose sensitive information in logs or error messages.

These are implementation requirements for future work, not a claim that every security control has undergone a complete audit.

---

# 10. Business Logic and Financial Rules

The following rules should remain consistent across the application.

## Transaction Types

```
income
expense
```

## Balance Calculation

```
Balance = Total Income - Total Expenses
```

## Transaction Ownership

Every transaction belongs to one user.

A transaction must never be accessible through another user's account.

## Category Ownership

A transaction category must be either:

- A global category (`user_id = NULL`).
- A personal category owned by the authenticated user.

The category type must match the transaction type.

## Currency

Default transaction currency:

```
IDR
```

Amounts are represented using decimal precision with two decimal places.

## Financial Reporting

All transaction calculations and reports must respect:

- User ownership.
- Reporting period.
- Transaction type.
- Transaction date.

## Excel Import

Excel import must preserve:

- Row validation.
- Category validation.
- User ownership.
- Transaction type normalization.
- Partial success behavior.
- Error reporting by spreadsheet row.

---

# 11. Testing

Testing framework:

```
PHPUnit ^12.5.12
```

Test directories:

```
tests/
├── Feature/
└── Unit/
```

Testing environment is configured to use isolated services, including SQLite in-memory, array cache, array session, and synchronous queues.

Run tests using:

```
php artisan test
```

Or:

```
composer test
```

## Recommended Testing Areas for New Features

### Authentication and Authorization

- Guest cannot access authenticated routes.
- Authenticated users can access permitted routes.
- Users cannot access other users' resources.
- Unauthorized resource IDs return appropriate errors.

### Transactions

- Income creation.
- Expense creation.
- Amount validation.
- Category ownership.
- Category type validation.
- Receipt upload.
- Receipt replacement.
- Receipt deletion.
- Transaction filtering.

### Categories

- Global category visibility.
- Personal category ownership.
- Category type compatibility.
- Prevent deletion of categories used by transactions.

### Journals

- Journal CRUD.
- User ownership.
- HTML sanitization.
- Empty content validation.

### Reports

- Correct income totals.
- Correct expense totals.
- Correct balance.
- Date range filtering.
- User-specific report data.

### Excel

- Valid spreadsheet import.
- Invalid row handling.
- Partial success.
- Duplicate data behavior.
- Category validation.
- Export correctness.

### Currency

- Successful API response.
- Cache behavior.
- API timeout.
- Invalid API response.
- Fallback behavior.

---

# 12. Development and Installation

## Requirements

- PHP compatible with the Composer dependencies.
- Composer.
- Node.js.
- NPM.
- SQLite or MySQL.

## Clone Repository

```
git clone https://github.com/MorpheusZI/spendly.git

cd spendly
```

## Install Dependencies

```
composer install

npm install
```

## Environment Setup

```
cp .env.example .env

php artisan key:generate
```

Configure database credentials in `.env`.

SQLite:

```
DB_CONNECTION=sqlite
```

MySQL:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=spendly
DB_USERNAME=root
DB_PASSWORD=
```

## Database Migration

```
php artisan migrate
```

## Frontend Development

```
npm run dev
```

Production build:

```
npm run build
```

## Run Application

```
php artisan serve
```

Default local URL:

```
http://127.0.0.1:8000
```

These commands follow the Laravel project conventions and repository configuration. Verify actual environment requirements before deployment.

---

# 13. Known Technical Considerations

The following points should be considered when maintaining or extending Spendly.

## PHP Version Inconsistency

The README specifies PHP 8.4.1 or later, while `composer.json` declares `^8.3`.

Verify dependency compatibility before changing runtime configuration.

## Multiple Frontend Frameworks

The project uses both Bootstrap and Tailwind CSS.

Before creating new UI components:

- Inspect existing Blade layouts.
- Identify which framework the target page uses.
- Reuse existing components and styling patterns.
- Avoid introducing duplicate CSS systems.
- Maintain consistent responsive behavior.

## Financial Precision

Use decimal database types for monetary amounts.

Avoid introducing floating-point calculations for financial values without a deliberate precision strategy.

## User Data Isolation

All new financial records must be scoped to the authenticated user unless explicitly designed as shared/global resources.

## Import Behavior

Preserve existing partial-success behavior when extending Excel import functionality unless requirements explicitly change it.

## External API Reliability

Currency functionality depends on an external service.

New features should not make the entire dashboard fail when the currency API is unavailable.

## File Management

Respect the distinction between public profile images and private transaction receipts.

## Database Changes

Do not assume the conceptual ERD is an exact representation of every migration. Inspect existing migrations before changing schema definitions.

---

# 14. Guidelines for AI Coding Assistants

This section defines how an AI assistant should work when modifying Spendly.

## 14.1 Understand Before Modifying

Before implementing any feature:

1. Inspect the repository structure.
2. Read the relevant controller.
3. Read the relevant model.
4. Inspect related services.
5. Inspect relevant migrations.
6. Inspect routes.
7. Inspect Blade views and frontend assets.
8. Inspect existing tests.
9. Identify existing conventions and dependencies.
10. Understand how the requested feature interacts with existing functionality.

Do not assume that this document describes every implementation detail.

The actual source code takes precedence over this documentation.

## 14.2 Preserve Existing Architecture

Follow the existing Laravel MVC structure.

- Controllers should handle HTTP requests.
- Models should represent database entities and relationships.
- Services should handle reusable or specialized business logic.
- Blade should handle server-rendered presentation.
- Routes should follow existing naming and middleware conventions.

Do not introduce unnecessary architectural complexity.

Do not introduce new frameworks or dependencies unless there is a clear technical justification.

## 14.3 Preserve Existing Functionality

When adding a feature:

- Avoid breaking existing routes.
- Avoid changing existing database behavior unnecessarily.
- Preserve current validation rules.
- Preserve user data isolation.
- Preserve existing UI conventions.
- Preserve existing service responsibilities.
- Maintain backward compatibility where practical.

Do not rewrite existing modules when a targeted extension is sufficient.

## 14.4 Database Modification Rules

When database changes are required:

1. Create a new migration.
2. Never modify an already deployed migration merely to change existing production schema.
3. Add appropriate foreign keys.
4. Add indexes where justified.
5. Consider nullable values and default values carefully.
6. Consider existing records.
7. Define rollback behavior.
8. Update model relationships when needed.

For destructive changes, explain migration risks and data-loss implications.

## 14.5 Security Rules

Every feature must:

- Enforce authentication where required.
- Enforce authorization.
- Validate user ownership.
- Validate request data.
- Protect sensitive data.
- Handle private files safely.
- Prevent unauthorized access to resources.

Never assume that hiding a button in the frontend is sufficient authorization.

## 14.6 Frontend Rules

Before modifying UI:

- Inspect existing Blade templates.
- Reuse existing layout structures.
- Follow current Bootstrap/Tailwind usage.
- Reuse existing JavaScript patterns.
- Preserve responsive design.
- Preserve accessibility.
- Avoid duplicating existing components.

## 14.7 Testing Rules

Every new feature should include relevant tests.

At minimum, test:

- Expected successful behavior.
- Invalid input.
- Unauthorized access.
- User data isolation.
- Important edge cases.
- Regression of affected existing functionality.

Run relevant tests after implementation.

Do not claim tests passed unless they were actually executed successfully.

## 14.8 Implementation Workflow

Use the following workflow for feature requests:

```
1. Understand the requested feature
           |
           v
2. Inspect relevant existing code
           |
           v
3. Identify affected components
           |
           v
4. Propose implementation approach
           |
           v
5. Identify database changes
           |
           v
6. Implement backend logic
           |
           v
7. Implement frontend changes
           |
           v
8. Add or update tests
           |
           v
9. Run tests and validation
           |
           v
10. Review regressions and security
           |
           v
11. Summarize implementation
```

For large changes, identify assumptions and request clarification when requirements are ambiguous.

## 14.9 Expected Response for Feature Implementation

When completing a feature, report:

1. Feature summary.
2. Files created.
3. Files modified.
4. Database migrations.
5. Routes and endpoints added or changed.
6. Backend implementation details.
7. Frontend implementation details.
8. Security considerations.
9. Tests added.
10. Test execution results.
11. Configuration or deployment requirements.
12. Known limitations.

Do not invent implementation details or claim successful execution of commands that were not actually run.

---

# 15. Source of Truth and Documentation Limitations

This document is a working technical context based on the repository inspection performed when it was prepared.

Some implementation details, especially the full database schema, every Blade view, all migration constraints, deployment configuration, and actual test results, have not been exhaustively verified.

When information conflicts:

1. Actual source code takes precedence.
2. Database migrations take precedence over inferred database structures.
3. Automated tests provide evidence of expected behavior.
4. Repository configuration takes precedence over assumptions.
5. This document provides context, not permission to ignore existing implementation.

Always inspect the current repository before modifying code.

---

# 16. AI Feature Development Prompt

Use the following instructions when asking an AI coding assistant to implement new functionality in Spendly:

> You are working on Spendly, an existing Laravel 13 personal financial management application.
>
> Read and understand the project context before making changes.
>
> Treat the existing source code as the source of truth. Do not assume that this documentation contains every implementation detail.
>
> Before implementing the requested feature, inspect the relevant models, controllers, services, routes, migrations, Blade views, JavaScript, and tests.
>
> Follow the existing MVC architecture and service-layer conventions. Reuse existing dependencies and components whenever possible.
>
> Preserve existing application behavior, user data isolation, financial calculation accuracy, validation rules, and security requirements.
>
> Every user-owned resource must be properly scoped to the authenticated user. Never allow one user to access or modify another user's private financial records.
>
> If database modifications are required, create appropriate new migrations and consider existing data and rollback behavior.
>
> Implement both backend and frontend functionality where necessary. Include appropriate validation, error handling, authorization, and automated tests.
>
> Avoid unnecessary refactoring, unnecessary dependencies, duplicated business logic, and breaking changes.
>
> Do not invent files, classes, methods, database fields, routes, or existing functionality. Verify their existence before using them.
>
> If requirements are ambiguous or an architectural decision could significantly affect existing functionality, explain the issue and ask for clarification before proceeding.
>
> After implementation, run the relevant tests and report actual results.
>
> Provide a clear summary of all created and modified files, database changes, implementation details, security considerations, test results, and remaining limitations.
>
> **Primary objective:** Implement the requested feature in a way that integrates naturally with Spendly's existing architecture without breaking existing functionality.

---

**End of Project Context — Spendly**

Remove redundant repeated guidanceAdd an explicit working-context section
