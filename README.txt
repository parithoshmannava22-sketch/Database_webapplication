Citizen-Government Communication Platform

Instructions to Run the Project in XAMPP:

1. Download and install XAMPP from https://www.apachefriends.org/
2. Copy the entire 'project' folder to C:/xampp/htdocs/
3. Start Apache and MySQL from the XAMPP Control Panel.
4. Open phpMyAdmin (http://localhost/phpmyadmin)
5. Create a new database named: project_db
6. Import the database_schema.sql file from the project folder into project_db.
7. Make sure the /uploads folder is writable (for complaint images).
8. Access the platform:
   - Citizen Portal: http://localhost/project/index.php
   - Complaint Status: http://localhost/project/complaint_status.php
   - Super Admin Login: http://localhost/project/admin/login.php
   - Employee Login: http://localhost/project/employee/login.php
9. Super Admin credentials:
   Username: superadmin
   Password: 1234
10. To add employees and assign sectors, login as Super Admin and use the dashboard features.
11. For any issues, check config.php and database.php for DB connection settings.

Enjoy your hackathon project!
