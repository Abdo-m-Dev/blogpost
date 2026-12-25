# Project Community
## Dynamic Website — Grade 3 Programming Project (2026–2027)

Project Community is a PHP/MySQL website for browsing and publishing community posts. Guests can browse public content, registered users can create and manage their own posts, and administrators can manage all posts and categories.

## Objectives
- Build a dynamic website using PHP and MySQL.
- Use PDO to connect PHP to a relational database.
- Implement registration, login, sessions, and role-based authorization.
- Provide public content browsing and authenticated publishing.
- Apply responsive design with Bootstrap.

## Roles and permissions

| Capability | Guest | User | Admin |
|---|---|---|---|
| Browse public posts | Yes | Yes | Yes |
| Create posts | No | Yes | Yes |
| Manage own posts | No | Yes | Yes |
| Manage all posts | No | No | Yes |
| Manage categories | No | No | Yes |
| Open admin dashboard | No | No | Yes |

All protected pages and actions must enforce authorization on the server. Hiding links is not sufficient.

## Main features
- Public homepage and post details.
- Registration, login, and logout.
- Post creation by authenticated users.
- My Posts page.
- Ownership-aware post editing and deletion.
- Administrator dashboard and category management.
- Search, category browsing, and image upload where enabled in the installed build.

## Technology
PHP, MySQL/MariaDB, PDO, HTML5, CSS3, Bootstrap, JavaScript, and XAMPP.

## Database design
**users:** `id`, `name`, `email`, `password` (hash), `role` (`user` or `admin`).

**category:** `id`, `name`, `created_at`, `updated_at`.

**posts:** `id`, `name`, `user_id`, `category_id`, `description`, `image`, `created_at`, `updated_at`.

Relationships: one user can author many posts; one category can contain many posts; each post references one author and one category.

The local database inspection showed 4 users, 3 categories, and 5 posts at the time of checking. Counts may change.

## Main project structure
```text
project/
├── authorization/ (login.php, logout.php, register.php)
├── Inc/
│   ├── Bootstrap/
│   ├── components/
│   │   ├── crud/ (view.php, edit.php, delete.php)
│   │   ├── layout/ (head.php, header.php, footer.php)
│   │   └── pages/ (categories.php, dashboard.php, my-posts.php, posts.php, setting.php)
│   └── config/database.php
├── tools/ (create_admin.php, generate_documents.py)
├── uploads/
├── index.php
├── project.sql
├── database_migration.sql
└── README.md
```

## Security
- Use PDO prepared statements for request data.
- Store password hashes, never plaintext passwords.
- Public registration must assign `user`; never trust a role submitted by the browser.
- Regenerate session IDs after authentication.
- Enforce admin role and post ownership on every protected request.
- Use CSRF tokens for state-changing forms.
- Validate uploaded files.
- Never commit passwords, database credentials, private configuration, or real user data.
- Do not expose administrator-provisioning tools on public hosting.

## Local installation
1. Start Apache and MySQL in XAMPP.
2. Place the folder at `C:\xampp\htdocs\project`.
3. Create a database named `project` in phpMyAdmin.
4. Import `project.sql`.
5. Apply `database_migration.sql` only if needed and after making a backup.
6. Review `Inc/config/database.php` for local connection settings.
7. Open `http://localhost/project/`.

## Administrator demonstration
Local administrator email: **admin@gmail.com**.

The password is intentionally not included in this documentation or source control. Enter it privately during the demonstration. Change any password previously exposed in chat, screenshots, or files. Never commit credentials to GitHub.

## Testing and verification
The developer reported successful local tests for:
- Guest browsing of the homepage and post details.
- User creation and management of own posts.
- Admin dashboard and category management.
- Denial of direct admin-page access to ordinary users.
- Denial of editing/deleting another user's post.

The reported PHP syntax check passed for all 17 checked PHP files. The local database contained the three expected tables. Public hosting still requires its own verification.

## Deployment checklist
- Back up the database before deployment.
- Create a production database and use hosting-provided credentials.
- Keep credentials outside source control.
- Disable/remove setup and administrator-provisioning scripts from public hosting.
- Use HTTPS where available.
- Test all roles and file uploads on the hosted domain.

## GitHub checklist
- Review `.gitignore`.
- Exclude secrets, local configuration, backups, private uploads, and real user data.
- Include only sanitized SQL/sample data if needed.
- Review screenshots before publishing.
- Keep setup instructions current.

## Conclusion
Project Community demonstrates a database-driven PHP website with public browsing, authenticated publishing, ownership-based permissions, and administrator management. Final delivery stages are matching the official school rubric, deployment verification, and safe GitHub publication.
