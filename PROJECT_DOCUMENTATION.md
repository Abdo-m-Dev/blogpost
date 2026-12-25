# PROJECT COMMUNITY
## Project Documentation

**Prepared by:** Abdulrhman Mohamed Ashraf Shalaby  
**School:** WE El Beheira School for Applied Technology  
**Academic year:** 2026–2027  
**Technologies:** PHP, PDO, MySQL, Bootstrap 5

## 1. Introduction
Project Community is a dynamic community website built to demonstrate server-side web development with PHP and MySQL. It allows visitors to read public content and registered members to contribute posts. An administrator supervises posts and categories.

## 2. Project objectives
- Build a dynamic website using PHP and MySQL.
- Connect to a relational database through PDO.
- Use prepared statements for database operations.
- Implement account registration, login, logout, and session handling.
- Apply role-based authorization and post ownership.
- Organize posts with categories.
- Build a responsive interface with Bootstrap.

## 3. System roles
**Guest:** Can browse the community feed, search, and read post details.  
**User:** Can create posts and manage only posts they own.  
**Admin:** Can access the administration dashboard, manage all posts, and create/review categories.

These permissions are checked by server-side PHP code. Public registration assigns the regular `user` role and does not allow a visitor to choose an administrator role.

## 4. Functional requirements
1. Display posts from the database on the homepage.
2. Search posts by title, description, category, or author.
3. Display an individual post.
4. Register and authenticate users.
5. Allow authenticated users to create posts with optional images.
6. Allow owners to edit and delete their own posts.
7. Allow administrators to manage all posts.
8. Allow administrators to create and list categories.
9. Provide responsive navigation and page layouts.

## 5. Database design
The database contains three main entities:

| Entity | Main fields | Purpose |
|---|---|---|
| users | id, name, email, password, role | Accounts and access roles |
| category | id, name | Post classification |
| posts | id, name, user_id, category_id, description, image | Published content |

One user can create many posts. One category can contain many posts. The `user_id` and `category_id` fields connect posts to their related records.

## 6. Technology stack
- **PHP:** request handling, validation, sessions, and application logic.
- **PDO:** database connection and prepared statements.
- **MySQL:** relational data storage.
- **HTML5/CSS3:** page structure and custom presentation.
- **Bootstrap 5:** responsive layout and UI components.
- **Bootstrap Icons:** interface icons.
- **XAMPP:** local Apache and MySQL environment.
- **Git/GitHub:** source control and code hosting.

## 7. Application structure
The `authorization` directory contains registration, login, and logout. `Inc/config` contains the database connection and shared security helpers. `Inc/components/layout` contains reusable page layout. `Inc/components/pages` contains create-post, My Posts, admin dashboard, category management, and settings pages. `Inc/components/crud` contains post viewing, editing, and deletion. The `uploads` directory stores validated image files.

## 8. Security and validation
Passwords are hashed with PHP's password hashing API. PDO prepared statements are used for user-supplied database values. Output is escaped before being rendered. Session IDs are regenerated after authentication. CSRF tokens protect state-changing forms. Server-side ownership and administrator checks prevent unauthorized post management. Image uploads are checked by size and detected MIME/image content, and randomized filenames are used.

## 9. Installation
1. Install XAMPP and start Apache and MySQL.
2. Place the project in `C:\xampp\htdocs\project`.
3. Create the `project` database and import `project.sql` for a new installation.
4. Check the credentials in `Inc/config/database.php`.
5. If the users table does not contain `role`, back up the database and run `database_migration.sql` once.
6. Open `http://localhost/project/`.
7. Provision an administrator through `php tools/create_admin.php`.

## 10. Testing plan
Test public browsing as a guest, registration, login, and logout. Test post creation and image validation as a user. Confirm that a user cannot manage another user's post or access administrator pages. Test administrator access to the dashboard, all-post management, and category creation. Test invalid CSRF requests and responsive layouts.

## 11. Learning outcomes
This project provides practical experience in PHP application structure, relational database design, PDO, authentication, authorization, sessions, form validation, secure file uploads, reusable components, and responsive web design.

## 12. Conclusion
Project Community combines database-driven content publishing with user ownership and administrator controls. It demonstrates how PHP, PDO, MySQL, and Bootstrap can be used together to create a structured dynamic web application.
