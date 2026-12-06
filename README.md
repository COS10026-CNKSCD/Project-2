# G03 Clean Energy

## 1. Project Overview

This website was developed as part of COS10026 – Applied Web Project
(Project Part 2) at Swinburne University of Technology.

It upgrades the C-Group clean energy recruitment website from Project Part 1
(static HTML and CSS) into a dynamic website using PHP and MySQL. Visitors can
browse job openings and apply online, and HR managers can log in to review and
manage applications.

## 2. Key Features

### Home Page

The home page introduces C-Group and its clean energy mission. It includes a
hero banner with a call-to-action button to the job listings, company
statistics, feature cards, featured energy projects, a solutions table and a
latest news section.

The header, navigation bar and footer are shared across all pages through PHP
includes (`header.inc`, `nav.inc`, `footer.inc`). The navigation bar highlights
the current page automatically.

### Job Listings and Search

The Jobs page dynamically displays available job positions using PHP
and MySQL. Job information is stored in two related database tables:
`jobs` and `job_items`.

- Dynamic display of job titles, reference numbers, employment types,
  descriptions, locations, salaries and reporting information.
- Responsibilities, essential requirements and preferable requirements
  organised by job reference and item type.
- Keyword search across job titles, reference numbers, descriptions,
  responsibilities and requirements.
- Partial keyword matching using SQL `LIKE` and `EXISTS`.
- Prepared statements to prevent SQL injection in search queries.
- SQL wildcard escaping to treat user-entered `%` and `_` characters
  as normal text.
- Search result counts and user-friendly no-results messages.
- View All Jobs functionality to reset the search.
- Responsive job cards for different screen sizes.
- Apply Now links to the online EOI application form.
  
### Job Application System (EOI)

The website provides an online Expression of Interest (EOI)
application system that allows applicants to apply for available
job positions.

- Online submission of personal information, contact details,
  and technical skills.
- Server-side validation with clear error messages.
- Verification of job reference numbers against available positions.
- Automatic retention of form data when validation fails,
  allowing applicants to correct errors without re-entering
  their information.
- Reset functionality to clear the application form.
- Automatic generation of a unique EOI number upon
  successful submission.
- Application confirmation with a default status of "New".
- Privacy notice for educational and testing purposes.

### About Us

The About Us page introduces the team, the group story and a fun facts table.
Each member's student ID, role, Project Part 1 and Project Part 2
contributions, and favourite quote are loaded from the `about` table in the
database. The page also includes an Acknowledgement of Country.

### HR Authentication

HR managers sign in through the HR Login link in the footer.

- Login form with username and password.
- Passwords are stored as hashes and checked with `password_verify()`.
- A PHP session records the logged-in HR user.
- The footer shows the Manage and Logout links only after login.
- Logout clears the session and returns to the login page.
- Access control: the HR management page redirects visitors who are not
  logged in back to the login page.

### HR Management System

The HR management page lets authenticated HR managers review application
records (EOIs), including applicant details and skills.

- Search by job reference, first name, and/or last name; active filters are
  applied together. Reset returns to the full list.
- Sort results by an available application field in ascending or descending
  order.
- Change an application's status to "New", "Current", or "Final".
- Permanently delete all applications for a job reference after confirming
  the action.
- Success and error messages report the outcome of status updates and
  deletions.

## 3. Database

The website uses a normalised MySQL relational database to manage
job listings, job applications, team information, and HR accounts.

The database is designed to reduce data redundancy,
maintain data integrity, and support efficient data management.

| Table | Purpose |
|---|---|
| `jobs` | Stores general job information |
| `job_items` | Stores job responsibilities and requirements |
| `eoi` | Stores job applications |
| `eoi_skills` | Stores applicants' selected technical skills |
| `about` | Stores team member information |
| `users` | Stores HR user accounts |

The database uses primary keys and foreign keys to maintain data
integrity.

Key one-to-many relationships:

- `jobs` → `job_items`
- `eoi` → `eoi_skills`

All database-driven pages use a shared database connection through
`settings.php`.

## 4. Security and Data Validation

The website implements several security mechanisms to improve
data reliability and reduce common web application vulnerabilities.

- Server-side input validation and sanitisation.
- CSRF protection uses a session-bound `csrf_token` for state-changing POST requests.
- Submitted CSRF tokens are validated using timing-safe `hash_equals()` comparison.
- Prepared statements to mitigate SQL injection.
- HTML output escaping to mitigate cross-site scripting (XSS).
- Session-based temporary storage of application form data.
- Database transactions to maintain application data integrity.
- Passwords stored as hashes (`password_hash()`), never as plain text.
- Session ID regenerated after a successful login.
- The login form shows the same error message for a wrong username or
  password, so it does not reveal which one is incorrect.
- SQL wildcard escaping to prevent unintended wildcard matching in job searches.
- Database exception handling with server-side error logging and user-friendly error messages.


<!-- TODO: Add other implemented security features related
to HR management. -->

## 5. Technologies Used

| Technology | Purpose |
|---|---|
| HTML5 | Website structure and content |
| CSS3 | Website styling and layout |
| PHP | Server-side processing and dynamic content |
| MySQL / MariaDB | Database management |
| MySQLi | Database connectivity |
| XAMPP | Local development and testing |
| Git and GitHub | Version control and collaboration |

## 6. Installation and Setup

### Prerequisites

- XAMPP or an equivalent local server environment.
- PHP and MySQL/MariaDB.
- A web browser.

### Setup Instructions

1. Clone or download the GitHub repository.
2. Place the project folder inside the XAMPP `htdocs` directory.
3. Start Apache and MySQL.
4. Open phpMyAdmin.
5. Create a database named `cgroup_project2`.
6. Import the `cgroup_project2.sql` file.
7. Check the database connection settings in `settings.php`.
8. Open the website in your browser:

   ```
   http://localhost/project2/
   ```

   Adjust the URL according to your project folder name.

### HR Access

Use the demonstration account to open the HR system:

- Username: `admin`
- Password: `admin`

Click **HR Login** in the footer of any page.

## 7. Website Screenshots

### Home Page

The Home page introduces C-Group with a hero banner, company statistics,
featured projects, a solutions table and the latest news. The shared header,
navigation and footer are loaded through PHP includes.
<img width="934" height="496" alt="image" src="https://github.com/user-attachments/assets/4b9b0131-16cd-4a17-a3dc-5232bcad522c" />

### Job Listings

The Jobs page displays available job positions dynamically
using PHP and MySQL.
<img width="2048" height="1178" alt="image" src="https://github.com/user-attachments/assets/181bd7c1-8296-4634-83e9-3055d1dea10a" />

### Job Search

Users can search for available jobs by entering keywords.
The example below shows one matching result for SOL01.
<img width="2048" height="1173" alt="image" src="https://github.com/user-attachments/assets/7531075c-4116-4629-8985-d39f990812a9" />


### Job Application Form

The Job Application form lets applicants submit an Expression of Interest (EOI)
for an available position. The data is validated on the server and saved to the
MySQL `eoi` table.
<img width="899" height="473" alt="image" src="https://github.com/user-attachments/assets/b0ea5518-26d6-4fa0-ac93-0ba685a6940a" />

### About Us

The About Us page introduces the team and loads each member's role,
contributions and quote dynamically from the MySQL `about` table.
<img width="938" height="498" alt="image" src="https://github.com/user-attachments/assets/e0879dde-365b-418b-890a-c9a376a683ae" />


### HR Management

The HR Login page lets HR managers sign in with a username and password.
Passwords are verified against hashed values stored in the `users` table.
<img width="903" height="387" alt="image" src="https://github.com/user-attachments/assets/a1d03ba9-4118-4c78-9824-1cbfba0a82ec" />


## 8. Team Members

**Group:** CAYNGAYKHONGSOCHETDUNG (G03)

- Trần Hồng Vy Ái
- Tống Mỹ Thanh Ngân
- Trần Bảo Ngọc
- Hứa Triều Vĩ

## 9. Disclaimer

This project was developed for educational and demonstration purposes only. The website is not intended for real recruitment,
and users should not submit real or sensitive personal information.

## 10. Links

- GitHub repository: https://github.com/COS10026-CNKSCD/Project-2.git
- Jira board: https://student-team-bgzfvh3f.atlassian.net/jira/software/projects/SCRUM/boards/1/backlog
