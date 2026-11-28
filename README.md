# Courseflow course management system

A PHP and MySQL course planner for XAMPP. Students compare courses, teachers, days, and times, then enroll in a section. Teachers publish class times. Administrators manage accounts, courses, sections, and enrollments.

## Features

- Student and teacher registration and sign-in
- Shared course catalog with starter courses
- Teacher-created sections with meeting days, time, room, and seat limit
- Enrollment with seat checks, duplicate-course checks, and timetable conflict prevention
- Separate admin console for accounts, courses, sections, and enrollments
- Admin edits check schedule conflicts and protect the last administrator account
- Student overview and weekly schedule, with drop class option
- Responsive layout for desktop and mobile

## Run with XAMPP

1. Start Apache and MySQL in the XAMPP Control Panel.
2. Open http://localhost/phpmyadmin, choose Import, and import database.sql. It creates the course_management database and starter courses.
3. If MySQL uses different settings, update config.php or set COURSE_DB_HOST, COURSE_DB_NAME, COURSE_DB_USER, and COURSE_DB_PASS.
4. Create the first admin account from a command prompt in this project folder:
   C:\xampp\php\php.exe create_admin.php
   Enter the admin name, email, and password when prompted. The password is visible while typing. This script only runs in PHP CLI.
5. Visit http://localhost/coursemanagementsystem/ and sign in with the admin account. Admin accounts go to the admin console automatically.
6. In the admin console, create teacher and student accounts, add courses, publish class sections, and manage enrollment. Teachers and students can also create accounts from the public sign-in page.

For an existing database, import database.sql again to add the admin role. Course seed rows use INSERT IGNORE, so re-importing will not duplicate them.

The default config expects MySQL at 127.0.0.1, database course_management, user root, and an empty password. PHP needs PDO MySQL and mbstring enabled.

## Files

- index.php: student and teacher interface
- admin.php: administrator console
- api.php: session authentication and application endpoints
- create_admin.php: CLI-only initial admin account setup
- config.php: local MySQL connection settings
- database.sql: schema, role migration, and starter courses

For production, use HTTPS, a dedicated database account, hidden CLI password input, and a reviewed account provisioning process.