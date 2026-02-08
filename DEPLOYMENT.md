# Deployment Guide - Jaiwin Offset

Complete guide for deploying the Jaiwin Offset website to production.

## 📋 Pre-Deployment Checklist

### Security

- [ ] Update database credentials in `config/db.php`
- [ ] Change all dummy passwords and API keys
- [ ] Review and update `.htaccess` file
- [ ] Disable error display in production
- [ ] Enable SSL/HTTPS certificate
- [ ] Set proper file permissions (755 for dirs, 644 for files)
- [ ] Move sensitive files outside web root if possible
- [ ] Set up firewall rules
- [ ] Enable security headers

### Performance

- [ ] Minify CSS and JavaScript
- [ ] Optimize images for web
- [ ] Set up caching headers
- [ ] Enable Gzip compression
- [ ] Test page load times
- [ ] Set up CDN if needed

### Functionality

- [ ] Test all forms and validations
- [ ] Test email notifications
- [ ] Verify database connections
- [ ] Test on different browsers
- [ ] Test on mobile devices
- [ ] Verify all links work
- [ ] Test contact form submissions

### SEO

- [ ] Update sitemap.xml
- [ ] Verify robots.txt
- [ ] Add meta tags
- [ ] Submit to Google Search Console
- [ ] Submit to Bing Webmaster Tools
- [ ] Create Google My Business listing

## 🚀 Deployment Steps

### Step 1: Prepare Server Environment

**Linux/Ubuntu Server:**

```bash
# Update system
sudo apt-get update && sudo apt-get upgrade -y

# Install LAMP stack (Linux, Apache, MySQL, PHP)
sudo apt-get install apache2 apache2-utils -y
sudo apt-get install mysql-server mysql-client -y
sudo apt-get install php php-mysql php-gd php-curl php-json -y

# Enable Apache modules
sudo a2enmod rewrite
sudo a2enmod deflate
sudo a2enmod expires
sudo a2enmod headers

# Restart Apache
sudo systemctl restart apache2
```

### Step 2: Upload Files

**Using FTP/SFTP:**

```bash
# Connect to server
sftp user@yourserver.com

# Navigate to web directory
cd /var/www/html/

# Upload files
put -r printserv/
```

**Using Git (if available):**

```bash
cd /var/www/html/
git clone https://github.com/yourusername/printserv.git
cd printserv
```

### Step 3: Configure Directory Permissions

```bash
# Navigate to project
cd /var/www/html/printserv

# Set directory permissions
find . -type d -exec chmod 755 {} \;

# Set file permissions
find . -type f -exec chmod 644 {} \;

# Make PHP executable
chmod 755 *.php
chmod 755 config/*.php
chmod 755 includes/*.php

# Make web server owner (for Ubuntu/Apache)
sudo chown -R www-data:www-data /var/www/html/printserv
```

### Step 4: Configure MySQL Database

**Create database and user:**

```sql
-- Connect to MySQL
mysql -u root -p

-- Create database
CREATE DATABASE jaiwin_printserv CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Create user
CREATE USER 'printserv_user'@'localhost' IDENTIFIED BY 'strong_password_here';

-- Grant privileges
GRANT ALL PRIVILEGES ON jaiwin_printserv.* TO 'printserv_user'@'localhost';

-- Flush privileges
FLUSH PRIVILEGES;

-- Exit MySQL
EXIT;
```

**Update config/db.php:**

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'printserv_user');
define('DB_PASS', 'strong_password_here');
define('DB_NAME', 'jaiwin_printserv');
```

### Step 5: Configure Web Server

**Create Apache Virtual Host:**

```bash
# Create vhost configuration
sudo nano /etc/apache2/sites-available/printserv.conf
```

**Add this content:**

```apache
<VirtualHost *:80>
    ServerName yourdomain.com
    ServerAlias www.yourdomain.com
    ServerAdmin admin@yourdomain.com

    DocumentRoot /var/www/html/printserv

    <Directory /var/www/html/printserv>
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    # Redirect HTTP to HTTPS
    RewriteEngine On
    RewriteCond %{HTTPS} off
    RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

    ErrorLog ${APACHE_LOG_DIR}/printserv-error.log
    CustomLog ${APACHE_LOG_DIR}/printserv-access.log combined
</VirtualHost>
```

**Enable the vhost:**

```bash
sudo a2ensite printserv.conf
sudo a2dissite 000-default.conf
sudo apache2ctl configtest
sudo systemctl restart apache2
```

### Step 6: Setup SSL Certificate

**Using Let's Encrypt (Free):**

```bash
# Install Certbot
sudo apt-get install certbot python3-certbot-apache -y

# Generate certificate
sudo certbot --apache -d yourdomain.com -d www.yourdomain.com

# Auto-renewal
sudo systemctl enable certbot.timer
sudo systemctl start certbot.timer
```

### Step 7: Update PHP Configuration

**Edit php.ini:**

```bash
sudo nano /etc/php/7.4/apache2/php.ini
```

**Recommended settings:**

```ini
; Disable error display
display_errors = Off
log_errors = On

; Set error log
error_log = /var/www/html/printserv/logs/error.log

; Increase upload limits
upload_max_filesize = 10M
post_max_size = 10M

; Session settings
session.secure = On
session.httponly = On
session.samesite = Lax

; Disable dangerous functions
disable_functions = exec,passthru,shell_exec,system,proc_open,popen,curl_exec,curl_multi_exec,parse_ini_file,show_source

; Timezone
date.timezone = "Asia/Kolkata"
```

**Restart Apache:**

```bash
sudo systemctl restart apache2
```

### Step 8: Setup Email Configuration

**Update process_contact.php:**

```php
// Configure mail server
$mail_from = "noreply@yourdomain.com";
$admin_email = "admin@yourdomain.com";

// For SMTP (if using)
// Update mail() function with appropriate settings
```

**For production email (optional - configure SendGrid, Mailgun, etc.):**

```php
// Example with Mailgun
require 'vendor/autoload.php';
use Mailgun\Mailgun;

$mg = Mailgun::create('your-api-key');
$mg->messages()->send('yourdomain.com', $messageParams);
```

### Step 9: Setup Logging & Monitoring

```bash
# Create logs directory
mkdir -p /var/www/html/printserv/logs
chmod 755 /var/www/html/printserv/logs

# Create log files
touch /var/www/html/printserv/logs/error.log
touch /var/www/html/printserv/logs/access.log
chmod 644 /var/www/html/printserv/logs/*.log

# Setup log rotation
sudo nano /etc/logrotate.d/printserv
```

**Add content:**

```
/var/www/html/printserv/logs/*.log {
    daily
    missingok
    rotate 14
    compress
    delaycompress
    notifempty
    create 640 www-data www-data
    sharedscripts
    postrotate
        systemctl reload apache2 > /dev/null 2>&1 || true
    endscript
}
```

### Step 10: Verify Installation

1. **Check database tables:**

```bash
mysql -u printserv_user -p -D jaiwin_printserv -e "SHOW TABLES;"
```

2. **Visit website:**

- Homepage: https://yourdomain.com
- About: https://yourdomain.com/about.php
- Contact: https://yourdomain.com/contact.php

3. **Test contact form:**

- Submit a test message
- Verify database entry
- Check email notification

4. **Test security headers:**

```bash
curl -I https://yourdomain.com
```

5. **Run security scan:**

- SSL Labs: https://www.ssllabs.com/ssltest/
- Security Headers: https://securityheaders.com/

## 📊 Post-Deployment

### Monitoring

- Set up uptime monitoring (Uptime Robot, etc.)
- Monitor error logs regularly
- Check database backup status
- Monitor server resources (CPU, RAM, Disk)

### Maintenance

- **Weekly**: Check error logs, verify forms work
- **Monthly**: Update security patches, backup database
- **Quarterly**: Review analytics, optimize performance

### Backups

```bash
# Daily database backup
0 2 * * * mysqldump -u printserv_user -p'password' jaiwin_printserv > /backups/printserv_$(date +\%Y\%m\%d).sql

# Weekly full backup
0 3 * * 0 tar -czf /backups/printserv_full_$(date +\%Y\%m\%d).tar.gz /var/www/html/printserv/
```

## 🔍 Testing Checklist

- [ ] All pages load without errors
- [ ] Navigation works across all pages
- [ ] Responsive design on mobile
- [ ] Contact form submits successfully
- [ ] Emails are received correctly
- [ ] Database entries are saved
- [ ] Security headers are present
- [ ] SSL certificate is valid
- [ ] Images load correctly
- [ ] CSS and JavaScript are loaded
- [ ] No console errors
- [ ] Page speed is acceptable
- [ ] SEO meta tags are present
- [ ] Sitemap is accessible

## 🆘 Troubleshooting

### 404 Errors

```bash
# Verify .htaccess is present and enabled
# Check Apache rewrite module is enabled
sudo a2enmod rewrite
sudo systemctl restart apache2
```

### Database Connection Errors

```bash
# Verify MySQL is running
sudo systemctl status mysql

# Check credentials in config/db.php
# Test connection:
mysql -u printserv_user -p -h localhost
```

### Email not sending

```bash
# Check mail function is enabled in php.ini
# Configure Postfix: sudo dpkg-reconfigure postfix
# Test mail: php -r "mail('test@example.com', 'Test', 'Test message');"
```

### Permission Denied

```bash
# Reset permissions
chmod -R 755 /var/www/html/printserv/
chmod -R 644 /var/www/html/printserv/*.php
chown -R www-data:www-data /var/www/html/printserv/
```

## 📞 Support

For issues or questions, contact:

- Email: development@yourdomain.com
- Phone: +91 xxxx xxxx xx

---

**Last Updated**: February 8, 2026
**Deployment Version**: 1.0
