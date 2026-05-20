# SPMS — Student Permissions Management System

Laravel MVC application for recording students, staff members, and permissions digitally, with approval tracking and reports.

## Database design (SPMS)

| Table | Primary Key | Description |
|-------|-------------|-------------|
| `students` | `student_id` | Student records |
| `staff_members` | `staff_member_id` | Staff who approve permissions |
| `permissions` | `permission_id` | Permission requests |

**Relationships**

- Each **permission** → **student** who requested it (`permissions.student_id` → `students.student_id`)
- Each **permission** → **staff_member** who approved it (`permissions.staff_member_id` → `staff_members.staff_member_id`)

## Requirements

- PHP 8.2+
- Composer
- MySQL (XAMPP) with database **SPMS**

## Setup

1. Create database (if not already created):

```sql
CREATE DATABASE SPMS CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Or run `database/SPMS_setup.sql` in phpMyAdmin.

2. Configure `.env` (default for XAMPP):

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=SPMS
DB_USERNAME=root
DB_PASSWORD=
```

3. Install and migrate:

```bash
cd spms
composer install
php artisan migrate
```

4. Start the server:

```bash
php artisan serve
```

Open http://127.0.0.1:8000

## Login & Register

- **Login:** `/login`
- **Register:** `/register` — create a new staff account
- All SPMS pages require login

**Default admin account** (after `php artisan db:seed`):

| Email | Password |
|-------|----------|
| admin@spms.local | password |

## Navigation (4 links only)

| Link | URL | Purpose |
|------|-----|---------|
| Student | `/student` | Insert student + view list |
| Staff Member | `/staff_member` | Insert staff + view list |
| Permission | `/permission` | Insert permission + view list |
| Report | `/report` | All reports (students, staff, permissions, student information) |

## Features

- **Insert forms:** Student, Staff Member, Permission (with FK dropdowns)
- **Report page:** Combined students, staff, permissions, and student information reports

## MVC structure

- **Models:** `Student`, `StaffMember`, `Permission`
- **Controllers:** `StudentController`, `StaffMemberController`, `PermissionController`, `ReportController`
- **Views:** `resources/views/` (forms + reports)
