# SPMS Database Schema — Keys & Relationships

## Entity-Relationship Summary

```
students (1) ──────< permissions >────── (1) staff_members
     student_id              staff_member_id
```

## Tables

### students
| Column | Type | Key |
|--------|------|-----|
| student_id | BIGINT UNSIGNED | **PRIMARY KEY** (auto-increment) |
| stu_firstName | VARCHAR | |
| stu_lastName | VARCHAR | |
| trade | VARCHAR | |
| class_name | VARCHAR | |
| level | VARCHAR | |

### staff_members
| Column | Type | Key |
|--------|------|-----|
| staff_member_id | BIGINT UNSIGNED | **PRIMARY KEY** (auto-increment) |
| staff_names | VARCHAR | |
| position | VARCHAR | |
| telephone | VARCHAR | |

### permissions
| Column | Type | Key |
|--------|------|-----|
| permission_id | BIGINT UNSIGNED | **PRIMARY KEY** (auto-increment) |
| permission_name | VARCHAR | |
| description | TEXT | |
| time | TIME | |
| permission_date | DATE | *(maps to "date" in requirements)* |
| student_id | BIGINT UNSIGNED | **FOREIGN KEY** → students.student_id |
| staff_member_id | BIGINT UNSIGNED | **FOREIGN KEY** → staff_members.staff_member_id |

## Why these keys?

- **Surrogate primary keys** (`student_id`, `staff_member_id`, `permission_id`) uniquely identify each row and keep foreign keys stable even if names change.
- **Foreign keys** on `permissions` enforce that every permission is tied to exactly one requesting student and one approving staff member.
- **ON DELETE CASCADE** removes permissions if a linked student or staff record is deleted (keeps referential integrity).
