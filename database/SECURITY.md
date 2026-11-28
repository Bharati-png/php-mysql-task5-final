
## 9. Final version updates
- Logout is now a POST request protected by a CSRF token
- The user's role is re-read from the database on every request,
  so a role change takes effect immediately