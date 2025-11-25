# Class Management: Edit & Delete Features

## Overview
Production-ready implementation for managing classes with robust Edit and Delete features including validation, confirmation flows, soft deletes with recovery, audit logging, optimistic concurrency control, undo/redo via version history, permissions, accessibility, and performance.

## Features
- Edit with server-side validation and sanitization
- Save confirmation modal (explicit confirmation)
- Optimistic concurrency control (`version` column)
- Undo/Redo by reverting to saved versions (`class_versions`)
- Delete confirmation modal and page
- Soft delete with recovery (Trash)
- Optional cascading soft delete for related students
- Audit logging for create/update/delete/restore/revert
- Permissions: `admin` can delete; `admin`/`editor` can edit
- Mobile responsive and WCAG-friendly forms/tables
- Pagination for large datasets

## Data Model
- `classes`: `id`, `class_name`, `version`, `deleted_at`
- `class_versions`: `id`, `class_id`, `version_number`, `class_name`, `user_id`, timestamps
- `audit_logs`: `id`, `user_id`, `action`, `model`, `model_id`, `payload(json)`, timestamps
- `users`: `role` column (`admin`, `editor`, `viewer`)

## Routes
- `GET /class` → list classes, trash
- `POST /insertclass` → create
- `GET /editclass/{id}` → edit form
- `POST /updateclass/{id}` → update with concurrency check
- `GET /deleteclass/{id}` → delete confirmation page
- `POST /class/{id}/delete` → soft delete (optional cascade)
- `POST /class/{id}/restore` → restore
- `POST /class/{id}/versions/{version}/revert` → undo/redo

## Permissions
- Delete: `user.role === 'admin'`
- Edit/Create/Revert: `user.role in ['admin','editor']`

## Validation & Sanitization
- `class_name`: required, string, max 255; sanitized via `strip_tags`
- Concurrency: hidden `version` must match, else error feedback

## Accessibility
- Labels bound to inputs
- Modals with roles and aria labels
- Table headers with `<th>` and scopes
- Error messages announced via `role="alert"` and `aria-live="polite"`

## Performance
- Eloquent pagination for lists
- Indexed columns on logs and versions

## Audit Logging
- Logs action, model, id, user, payload snapshot

## Testing
- Feature tests: create, update with concurrency, delete+restore, audit entries
- Run: `php artisan migrate` then `php vendor/bin/phpunit`

## Operations
1. Run migrations: `php artisan migrate`
2. Ensure users have appropriate `role`
3. Access `/class` to manage entries

## Notes
- Cascading soft delete for students is optional and based on matching `class_name`.

