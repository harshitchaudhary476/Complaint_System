# Complaint Management System (Minimal)

## Quick setup (XAMPP / WAMP / LAMP)

1. Extract the `full_complaint_system` folder into your web server's document root:
   - Windows (XAMPP): `C:\xampp\htdocs\full_complaint_system`
   - Linux: `/var/www/html/full_complaint_system`
2. Start Apache and MySQL (or MariaDB).
3. Open your browser and run the installer:
   `http://localhost/full_complaint_system/install.php`
   This will create the database `complaint_system` and necessary tables, and create a default admin:
     - username: `admin`
     - password: `admin123`
4. After installation, delete `install.php` for security.
5. Login pages:
   - Admin: `http://localhost/full_complaint_system/admin/login.php`
   - Police: `http://localhost/full_complaint_system/police/login.php`
   - User:  `http://localhost/full_complaint_system/user/login.php`

## Notes
- Edit `includes/db.php` if your DB credentials are different (default: root / no password).
- This is a minimal demo. For production, add HTTPS, stronger session handling, input validation, CSRF protection.
