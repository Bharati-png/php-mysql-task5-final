# Security Measures

## 1. SQL injection: prepared statements
All database queries use PDO prepared statements with bound parameters
(real server-side prepares: PDO::ATTR_EMULATE_PREPARES = false).
User input is never joined into SQL strings. LIMIT/OFFSET values are bound as integers.

## 2. Password storage
Passwords are hashed with password_hash() (bcrypt) and checked with password_verify().
Plain-text passwords are never stored.

## 3. Form validation
Server-side (always enforced, in PHP):
- Username: 3-30 characters, letters/numbers/underscore
- Password: minimum 8 characters with at least one letter and one number
- Post title: 3-255 characters, content: 10-5000 characters
Client-side (Bootstrap validation + HTML5 attributes: required, minlength,
maxlength, pattern, and a password match check) gives instant feedback,
but the server never trusts it.

## 4. User roles and access control (RBAC)
users.role is ENUM('admin','editor'), default 'editor'.
- Visitor: read and search posts
- Editor: create and edit posts
- Admin: everything an editor can do, plus delete posts and manage user roles
Every protected page calls require_role(), which redirects guests to login
and returns HTTP 403 for users without permission. Admins cannot change their own role.

## 5. Session security
- Session ID regenerated on login (prevents session fixation)
- Session cookie is HttpOnly and SameSite=Lax
- Logout destroys the session

## 6. CSRF protection
Every POST form carries a random token (random_bytes), verified with
hash_equals() before any change is made.

## 7. XSS protection
All output is escaped with htmlspecialchars() (helper h()).

## 8. Error handling
Login errors are generic ("Invalid username or password"), so usernames cannot
be guessed. Database errors are not shown to visitors.

## Limitations / future work
HTTPS in production, login rate limiting, a dedicated database user with limited
privileges instead of root, and POST-based logout.