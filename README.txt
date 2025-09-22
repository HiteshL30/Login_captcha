CAPTCHA Login Demo - README

Files included:
- index.php        : Login page (shows CAPTCHA)
- register.php     : Simple registration (creates users)
- authenticate.php : Login processing (checks CAPTCHA + credentials)
- captcha.php      : Dynamically generates CAPTCHA PNG (PHP/GD)
- protected.php    : Example protected page after login
- logout.php       : Logs out the session
- db.php           : Database connection settings (edit to match your DB)
- css/styles.css   : Basic styles
- sql/init.sql     : SQL to create database and `users` table

Requirements (Linux):
- PHP 7.4+ (with GD and mysqli extensions)
- MySQL or MariaDB
- Apache (or you can use PHP's built-in server for testing)
- unzip (optional)

Quick install on Ubuntu/Debian:
1) Install packages:
   sudo apt update
   sudo apt install apache2 php php-mysql php-gd mysql-server unzip -y

2) Secure and configure MariaDB/MySQL (optional but recommended):
   sudo mysql_secure_installation

3) Create database and table from provided SQL:
   sudo mysql -u root -p < sql/init.sql

   (Optional - create a dedicated DB user)
   sudo mysql -u root -p
   CREATE USER 'lcuser'@'localhost' IDENTIFIED BY 'lcpass';
   GRANT ALL PRIVILEGES ON login_captcha.* TO 'lcuser'@'localhost';
   FLUSH PRIVILEGES;
   EXIT;

4) Edit db.php and set $db_user and $db_pass to match your DB user/password.

5) Deploy files:
   sudo unzip /path/to/login_captcha.zip -d /var/www/html/
   sudo chown -R www-data:www-data /var/www/html/login_captcha
   sudo chmod -R 755 /var/www/html/login_captcha

6) Open browser: http://localhost/login_captcha/index.php

Quick test without Apache (built-in PHP server):
   cd login_captcha
   php -S 0.0.0.0:8000
   Then open http://localhost:8000/index.php

Notes and security:
- This is a demo. For production, use HTTPS, stronger rate-limiting, email verification on registration,
  consider using a mature CAPTCHA provider (e.g., reCAPTCHA) and create a dedicated DB user with limited rights.
- Make sure php-gd is installed (captcha generation requires GD).
- Do NOT leave DB root user in db.php in production. Create a minimal-privilege DB user.
