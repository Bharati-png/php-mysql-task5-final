# Blog Project (PHP & MySQL)
A complete blog application built during the ApexPlanet Web Development internship.

## Features
- Create, read, update and delete posts (CRUD)
- User registration and login with hashed passwords and sessions
- Search posts by title or content
- Pagination (5 posts per page)
- Responsive Bootstrap 5 interface with success/error messages
- Roles: admin and editor, with role-based access control
- Server-side and client-side form validation
- Security: prepared statements, CSRF tokens, XSS escaping, secure sessions

## Roles
| Action | Visitor | Editor | Admin |
|---|---|---|---|
| Read and search posts | Yes | Yes | Yes |
| Create and edit posts | No | Yes | Yes |
| Delete posts | No | No | Yes |
| Manage user roles | No | No | Yes |

## Tech stack
PHP 8, MySQL (PDO), Bootstrap 5, XAMPP, Git/GitHub

## Setup
1. Install XAMPP and start Apache and MySQL.
2. Open http://localhost/phpmyadmin, go to the SQL tab and run database/schema.sql.
3. Copy this project to C:\xampp\htdocs\blog.
4. Open http://localhost/blog and register a user.
5. To create the first admin, run in phpMyAdmin:
   UPDATE users SET role = 'admin' WHERE username = 'your_username';

## Documentation
- SECURITY.md: security measures
- TESTING.md: test cases and results
- database/schema.sql: database schema