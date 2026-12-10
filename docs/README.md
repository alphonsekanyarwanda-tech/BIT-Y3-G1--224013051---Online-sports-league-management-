# Online Sports League Management System

## Requirements
- XAMPP with PHP 8.1+ and MySQL/MariaDB
- Apache and MySQL running

## Installation
1. Extract `online-sports-league` into `C:\xampp\htdocs\`.
2. Open phpMyAdmin at `http://localhost/phpmyadmin`.
3. Import `database/schema.sql`, then `database/seed.sql`.
4. Check `app/config/database.php` (default XAMPP user `root`, blank password).
5. Open `http://localhost/online-sports-league/public/`.
6. Register an account. To grant admin access, run this SQL in phpMyAdmin, replacing the email:
   `UPDATE users SET role='admin' WHERE email='your-email@example.com';`
7. Log out and log in again.

## Features
- Registration, login, logout and role-based access
- Teams, leagues and matches CRUD for administrators
- Dashboard counts and sample records
- JSON endpoint `public/api/matches.php` loaded with Fetch API
- PDO prepared statements, password hashing, CSRF tokens and escaped output

## Routes
`?route=home`, `register`, `login`, `dashboard`, `teams`, `team_create`, `team_edit&id=1`, `team_delete`, `leagues`, `league_create`, `league_edit&id=1`, `league_delete`, `matches`, `match_create`, `match_edit&id=1`, `match_delete`.

## Test checklist
1. Home page opens.
2. Register a new user.
3. Duplicate email is rejected.
4. Login with correct credentials.
5. Wrong password is rejected.
6. Dashboard displays counts.
7. Non-admin cannot create a team.
8. Admin can create a team.
9. Admin can edit a team.
10. Admin can delete an unused team.
11. Admin can create and edit a league.
12. Admin can schedule a match and enter scores.
13. Same team cannot be selected as both opponents.
14. Matches page loads JSON using Fetch.
15. Logged-out API request returns HTTP 401.
