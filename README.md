# C-Group Website - Project Part 2

COS10026 Applied Web Project, Swinburne University of Technology (Cần Thơ campus).
Group: CAYNGAYKHONGSOCHETDUNG

This project upgrades the C-Group recruitment website from Project Part 1 (static HTML/CSS)
to a dynamic website using PHP and MySQL.

## Team

| Member | Student ID | Main responsibility |
|---|---|---|
| Trần Hồng Vy Ái | 106391519 | PHP structure (shared includes), About page, HR login and logout |
| Tống Mỹ Thanh Ngân | 106216298 | Database, EOI application form and server-side validation |
| Trần Bảo Ngọc | 106390804 | HR management page |
| Hứa Triều Vĩ | 106393243 | Dynamic Jobs page and search |

## Features

- Home, Jobs, Apply and About pages written in PHP
- Shared header, navigation and footer using PHP includes
- About page reads team contributions from the `about` table
- Jobs page and search read job data from the `jobs` table
- Apply form is validated on the server and saved to the `eoi` table
- HR Manager login with PHP sessions (password stored as a hash)
- HR management page: view, search, sort, update status and delete EOIs

## Requirements

- XAMPP (Apache + MySQL/MariaDB), PHP 
- A web browser

## How to run

1. Copy the `project2` folder into `C:\xampp\htdocs\`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open phpMyAdmin (`http://localhost/phpmyadmin`) and import `database.sql`.
   It creates the database and the tables `eoi`, `jobs`, `users` and `about`.
4. Check the connection details in `settings.php` (host, user, password, database name).
   TODO: write the database name used by the group.
5. Open `http://localhost/project2/index.php`.

## HR login

- Username: `admin`
- Password: `admin`

Passwords are stored with `password_hash()` and checked with `password_verify()`.
The HR login link is in the footer of every page.

## Folder structure

```text
project2/
├── index.php
├── jobs.php
├── apply.php
├── about.php
├── process_eoi.php
├── search.php
├── login.php
├── logout.php
├── manage.php
├── settings.php
├── header.inc
├── nav.inc
├── footer.inc
├── database.sql
├── images/
├── styles/
└── README.md
```

## Links

- GitHub repository: https://github.com/COS10026-CNKSCD/Project-2.git
- Jira board: https://student-team-bgzfvh3f.atlassian.net/jira/software/projects/SCRUM/boards/1/backlog
