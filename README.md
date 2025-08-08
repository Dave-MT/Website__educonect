# EduConnect Installation Guide

## System Requirements
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Composer (for PHP dependencies)
- Web server (Apache/Nginx)

## Installation Steps

1. Clone the repository:
   ```bash
   git clone https://github.com/your-repo/educonnect.git
   cd educonnect
   ```
   start apache and mysql

2. Install PHP dependencies:
    start apache and mysql
   ```bash
   cd api
   composer install
   ```

3. Database Setup:
   - Import the database schema from `database/educonnect.sql`
   - update db.php for your database credentials database usename and password
   - Update JWT credentials in `api/config.php`

4. Configure Web Server:
   - Set document root to `/var/www/ui/educonnect`
   - Ensure mod_rewrite is enabled (for Apache)
   - Configure Nginx/Apache to allow .htaccess overrides

5. Set File Permissions:
   ```bash
   chmod -R 755 api/uploads
   chmod 644 api/config.php
   ```

6. Run the Application:
   ```bash
   php -S localhost:8000
   ```
   Access the application at: http://localhost:8000

## Troubleshooting
- Check logs in `logs/submit_errors.log` for errors
- Ensure PHP extensions are enabled: pdo_mysql, mbstring, json
- Verify database connection in `api/config.php`
