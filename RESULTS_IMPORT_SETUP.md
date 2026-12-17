# Student Results Excel Import

## Excel format

The first row must contain these headings:

- `student_email` (required): email address used by the student's login account.
- `marks` (required): number from 0 to 100.
- `grade` (optional): imported as supplied; if omitted, the system stores `N/A` so it does not impose an institution-specific grading scale.
- `remarks` (optional).

The teacher selects the subject and examination on the import page. The importer finds the matching `users` record with role `student`, creates its linked `students` record when needed, then inserts or updates the result for that student, subject and examination. Re-importing the same combination updates it instead of creating duplicates.

## Important database changes

For a clean installation, the users role enum includes `admin`, `teacher`, and `student`; `students.user_id` links each student profile to `users.id`; and `results.uploaded_by` records the teacher who imported the result.

The user migration also creates branch and education-level IDs before their tables exist, then adds the foreign keys in a later migration so a fresh MySQL install can create tables in the correct order.

## Fresh database setup (DESTRUCTIVE)

1. Back up the database first.
2. Confirm `.env` points to the intended database.
3. Run `php artisan migrate:fresh` to drop all existing tables and recreate them from migrations.
4. Run `php artisan db:seed` only if seed data has been prepared.
5. Run `php artisan optimize:clear`.

Do not run `migrate:fresh` on a production database unless you intentionally want to permanently erase all records.
