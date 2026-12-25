# PROJECT COMMUNITY
## Project Documentation

**Prepared by:** Abdulrhman Mohamed Ashraf Shalaby
**School:** WE El Beheira School for Applied Technology
**Academic year:** 2026–2027
**Technologies:** PHP, PDO, MySQL/MariaDB, Bootstrap 5

## 1. Introduction
Project Community is a dynamic community website built with PHP and MySQL. Visitors can read published content, registered members can contribute posts, and administrators supervise posts and categories.

## 2. Objectives
- Build a dynamic website using PHP and MySQL.
- Connect to a relational database through PDO and prepared statements.
- Implement registration, login, logout, and session handling.
- Apply role-based authorization and post ownership.
- Organize posts with categories and support optional image uploads.
- Build a responsive interface with Bootstrap.

## 3. System roles
**Guest:** Browse published posts and search public content. Draft URLs are not accessible to guests.
**User:** Create posts, choose Draft or Published, and manage only their own posts.
**Admin:** Access the dashboard and manage all posts, including drafts, and categories.

Permissions are checked by server-side PHP code. Public registration assigns the regular `user` role and does not allow visitors to choose an administrator role.

## 4. Functional requirements
1. Display only published posts on the public homepage.
2. Search published posts by title, description, category, or author.
3. Display an individual published post.
4. Allow authenticated users to create posts with optional images.
5. Allow the author to save a post as Draft or Published.
6. Allow owners to edit/delete their own posts and change status.
7. Allow administrators to manage all posts and review their statuses.
8. Provide category management and responsive layouts.

## 5. Database design
| Entity | Main fields | Purpose |
|---|---|---|
| users | id, name, email, password, role | Accounts and access roles |
| category | id, name | Post classification |
| posts | id, name, user_id, category_id, description, image, status, timestamps | Community posts and visibility |

`posts.status` is an ENUM with `draft` and `published`; its default is `published`. Existing records are preserved and receive the default published status when the migration is applied.

## 6. Technology stack
PHP handles requests, validation, sessions, and application logic. PDO provides prepared database operations. MySQL/MariaDB stores relational data. HTML5/CSS3 and Bootstrap 5 provide the interface. XAMPP provides the local Apache and database environment. Git/GitHub provide source control.

## 7. Application structure
`authorization` contains registration, login, and logout. `Inc/config` contains the local database connection and shared security helpers. `Inc/components/layout` contains reusable layout files. `Inc/components/pages` contains create-post, My Posts, dashboard, categories, and settings pages. `Inc/components/crud` contains post viewing, editing, and deletion. `uploads` stores validated image files.

## 8. Draft and Published workflow
A user selects a status when creating or editing a post. Published posts appear on the public feed. Draft posts are hidden from guests and other users, including when a draft URL is requested directly. The author and administrator can view and manage drafts. The server validates the submitted status against the two allowed values.

## 9. Security and validation
Passwords are hashed. PDO prepared statements are used for user-supplied database values. Output is escaped. Session IDs are regenerated after authentication. CSRF tokens protect state-changing forms. Server-side ownership and administrator checks prevent unauthorized post management. Uploads are checked by size, MIME type, and image content, and randomized filenames are used.

## 10. Installation and migration
1. Install XAMPP and start Apache and MySQL.
2. Place the project in `C:\xampp\htdocs\project`.
3. Create/import a trusted database for a fresh local installation.
4. Configure local credentials in `Inc/config/database.php`; do not publish this file.
5. Back up an existing database before running a needed migration. Run `database_status_migration.sql` only if `posts.status` is absent. Run `database_migration.sql` only if `users.role` is absent.
6. Open `http://localhost/project/`.

## 11. Testing plan
Test guest access to published posts and denial of draft URLs. Test user creation, status changes, and ownership restrictions. Test administrator access to all posts and categories. Test invalid status values, invalid CSRF requests, image validation, and responsive layouts.

## 12. Conclusion
Project Community demonstrates a database-driven PHP website with authenticated publishing, draft/published visibility, ownership-based permissions, and administrator controls.
