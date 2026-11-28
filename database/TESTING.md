# Testing Report

## Functional tests
| ID | Test | Expected result | Passed |
|---|---|---|---|
| F1 | Register with valid details | Account created, redirected to login | [x] |
| F2 | Register with an existing username | Error: username already taken | [x] |
| F3 | Login with valid details | Home page opens, name and role shown | [x] |
| F4 | Login with a wrong password | Error: Invalid username or password | [x] |
| F5 | Create a post | Post appears first, message "Post published." | [x] |
| F6 | Edit a post | Changes saved, message "Post updated." | [x] |
| F7 | Delete a post (admin) | Post removed, message "Post deleted." | [x] |
| F8 | Search by title, by content, no result, Clear | Correct results and "No posts found." | [x] |
| F9 | Pagination: page numbers, Next, Previous | Correct posts per page, search term kept | [x] |
| F10 | Logout | Login page shown, protected pages need login | [x] |

## Usability tests
| ID | Test | Expected result | Passed |
|---|---|---|---|
| U1 | Narrow the browser window | Menu collapses into a button | [x] |
| U2 | Submit forms with invalid input | Inline messages appear | [x] |
| U3 | Perform create/edit/delete/logout | Success message shown | [x] |
| U4 | Click Cancel on forms | Returns to home page | [x] |

## Security tests
| ID | Test | Expected result | Passed |
|---|---|---|---|
| S1 | Login with username ' OR '1'='1 | Rejected (prepared statements) | [x] |
| S2 | Post with <script> in the title | Shown as plain text, no pop-up | [x] |
| S3 | Editor tries to delete (button hidden, open delete.php) | 403 Access denied | [x] |
| S4 | Editor opens users.php | 403 Access denied | [x] |
| S5 | Guest opens create.php, edit.php, users.php | Redirected to login | [x] |
| S6 | Check users table in phpMyAdmin | Passwords stored as hashes | [x] |
| S7 | Open delete.php directly in the address bar | Nothing is deleted | [x] |

## Bugs found and fixed
1. A page returned "Not Found" because edit.php was missing from the project folder. Fixed by creating the file.
2. A changed user role only took effect after logging out. Fixed by reading the role from the database on every request.
3. Logout was a plain link, so another site could log a user out. Fixed by making logout a POST request with a CSRF token.