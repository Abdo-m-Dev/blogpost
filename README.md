# Project Community
## Dynamic Website — Grade 3 Programming Project (2026–2027)

Project Community is a PHP/MySQL website for browsing and publishing community posts. Guests can browse published content, registered users can create and manage their own posts, and administrators can manage all posts and categories.

## Main features
- Public homepage displays **published** posts only.
- Authenticated users can create posts as `draft` or `published`.
- Authors can view and manage their own drafts; administrators can manage all posts.
- Guests and other users cannot open draft posts by direct URL.
- Search, categories, optional image upload, registration, login, and logout.
- Admin dashboard displays all posts and their statuses.

## Roles and permissions
| Capability | Guest | User | Admin |
|---|---|---|---|
| Browse published posts | Yes | Yes | Yes |
| Create posts | No | Yes | Yes |
| Manage own posts | No | Yes | Yes |
| Open own drafts | No | Yes | Yes |
| Manage all posts | No | No | Yes |
| Manage categories / dashboard | No | No | Yes |

All protected actions enforce authorization on the server. Hiding links is not sufficient.

## Technology
PHP 8.2, MySQL/MariaDB, PDO, HTML5, CSS3, Bootstrap, JavaScript, and XAMPP.

## Database design
- `users`: accounts, password hashes, and role (`user` or `admin`).
- `category`: post categories.
- `posts`: post content, author, category, image, timestamps, and `status` (`draft` or `published`).

The `posts.status` column is `ENUM('draft','published') NOT NULL DEFAULT 'published'`. Existing posts are published by default when the migration is applied.

## Local installation
1. Start Apache and MySQL in XAMPP.
2. Place the folder at `C:\xampp\htdocs\project`.
3. Create the `project` database and import a **trusted local database backup** only for a fresh installation.
4. Review local connection settings in `Inc/config/database.php` (this file is local and must not be committed).
5. For an existing database without `posts.status`, back it up and run `database_status_migration.sql` once. Do not run it again if the column exists.
6. If `users.role` is missing, review and run `database_migration.sql` once after backup.
7. Open `http://localhost/project/`.

## Security
- PDO prepared statements for request data; escaped output.
- Password hashes, session regeneration, and server-side role checks.
- CSRF tokens for state-changing forms.
- Server-side validation of status values; only `draft` and `published` are accepted.
- Ownership checks for editing and deleting posts.
- Validated image MIME/content and randomized upload filenames.
- Never commit database credentials, `project.sql`, real user data, or private uploads.
- Do not expose administrator-provisioning tools on public hosting.

## Testing checklist
- Guest sees published posts but not drafts, including direct draft URLs.
- User can create a draft and a published post.
- User can view/edit/delete own drafts and published posts.
- User cannot view or manage another user's draft.
- Admin can view/manage all posts and see statuses in the dashboard.
- Invalid status values and invalid CSRF requests are rejected.
- Existing five posts remain published after migration.

## GitHub safety
Keep `project.sql`, local `database.php`, credentials, private uploads, and backups out of source control. Commit only sanitized source and migration files.
