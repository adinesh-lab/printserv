# Database Setup Guide - Jaiwin Offset

Complete SQL file for setting up the Jaiwin Offset database with all tables, views, and stored procedures.

## 📁 File Location

**File**: `database.sql`

This file contains complete SQL commands to initialize the database.

---

## 🚀 Quick Setup Methods

### Method 1: Automatic Import (XAMPP via phpMyAdmin)

**Easiest method for beginners:**

1. Start XAMPP (Apache & MySQL)
2. Open: `http://localhost/phpmyadmin`
3. Click "Import" tab
4. Click "Choose File"
5. Select: `database.sql`
6. Click "Go"
7. ✅ Done!

---

### Method 2: MySQL Command Line (Windows)

**Command line method:**

```bash
# Open Command Prompt (cmd.exe)
# Navigate to XAMPP MySQL bin directory
cd "C:\xampp\mysql\bin"

# Import the SQL file
mysql -u root < "C:\xampp\htdocs\printserv\database.sql"

# Verify installation
mysql -u root
USE jaiwin_printserv;
SHOW TABLES;
```

---

### Method 3: Manual Copy-Paste in phpMyAdmin

**If import doesn't work:**

1. Open: `http://localhost/phpmyadmin`
2. Click "SQL" tab
3. Copy entire contents of `database.sql`
4. Paste in the text area
5. Click "Go"
6. ✅ Done!

---

## 📊 What Gets Created

### Primary Table: `contact_messages`

Stores all contact form submissions:

- `id` - Auto-increment ID
- `name` - Sender name
- `phone` - Phone number
- `email` - Email address
- `message` - Message content
- `created_at` - Submission timestamp
- `ip_address` - Sender IP
- `status` - Message status (new, read, replied, archived)

### Optional Tables (for Future Features)

- `service_inquiries` - Specific service requests
- `admin_users` - Admin login credentials
- `quotes` - Customer quotes
- `orders` - Customer orders
- `website_settings` - Configuration settings

### Views

- `v_recent_messages` - Last 50 messages
- `v_contact_stats` - Message statistics by date

### Stored Procedures

- `sp_get_messages_by_status()` - Get messages by status
- `sp_mark_message_read()` - Mark message as read
- `sp_archive_old_messages()` - Archive old messages

---

## ✅ Verification

### Check if Database Created Successfully

```sql
-- View all databases
SHOW DATABASES;

-- Select the database
USE jaiwin_printserv;

-- View all tables
SHOW TABLES;

-- Check table structure
DESCRIBE contact_messages;

-- View sample data
SELECT * FROM contact_messages;

-- Check database size
SELECT
    TABLE_NAME,
    ROUND((DATA_LENGTH + INDEX_LENGTH) / 1024 / 1024, 2) as Size_MB
FROM INFORMATION_SCHEMA.TABLES
WHERE TABLE_SCHEMA = 'jaiwin_printserv';
```

---

## 🔧 Manual Database Creation (Alternative)

If you prefer to create manually without the SQL file:

```sql
-- Create Database
CREATE DATABASE jaiwin_printserv
DEFAULT CHARACTER SET utf8mb4
DEFAULT COLLATE utf8mb4_unicode_ci;

-- Select Database
USE jaiwin_printserv;

-- Create Contact Messages Table
CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message LONGTEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ip_address VARCHAR(45),
    status ENUM('new', 'read', 'replied', 'archived') DEFAULT 'new',
    INDEX idx_email (email),
    INDEX idx_created_at (created_at),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

---

## 📋 Database Details

| Property      | Value                |
| ------------- | -------------------- |
| Database Name | `jaiwin_printserv`   |
| Character Set | `utf8mb4`            |
| Collation     | `utf8mb4_unicode_ci` |
| Engine        | InnoDB               |
| Primary Table | `contact_messages`   |

---

## 🔑 Database Credentials

From `config/db.php`:

```php
Host:     localhost
User:     root
Password: (empty)
Port:     3306
Database: jaiwin_printserv
```

---

## 🗄️ Sample Data Included

The SQL file includes 3 sample contact messages for testing:

| Name        | Email             | Message               | Status |
| ----------- | ----------------- | --------------------- | ------ |
| Test User 1 | test1@example.com | Bill books inquiry    | new    |
| Test User 2 | test2@example.com | Visiting cards needed | new    |
| Test User 3 | test3@example.com | Invoice books quote   | read   |

**Delete sample data when going live:**

```sql
DELETE FROM contact_messages WHERE email LIKE 'test%@example.com';
```

---

## 📈 Managing Data

### View All Messages

```sql
SELECT * FROM contact_messages ORDER BY created_at DESC;
```

### View New Messages

```sql
SELECT * FROM contact_messages WHERE status = 'new';
```

### Mark as Read

```sql
UPDATE contact_messages SET status = 'read' WHERE id = 1;
```

### Archive Old Messages (90+ days)

```sql
UPDATE contact_messages
SET status = 'archived'
WHERE status != 'archived'
AND created_at < DATE_SUB(NOW(), INTERVAL 90 DAY);
```

### Delete Message

```sql
DELETE FROM contact_messages WHERE id = 1;
```

### Export Messages to CSV (phpMyAdmin)

1. Open phpMyAdmin
2. Go to `contact_messages` table
3. Click "Export"
4. Choose CSV format
5. Download

---

## 🔐 Security Notes

**Automatic Security Features:**

- ✅ UTF8MB4 encoding (handles special characters safely)
- ✅ Prepared statements in PHP code (SQL injection prevention)
- ✅ Input validation on server side
- ✅ IP logging for tracking

**Additional Security (Setup)**

- Store backups securely
- Regular automated backups recommended
- Monitor access logs
- Keep MySQL updated

---

## 🚨 Troubleshooting

### Error: "Database already exists"

- Database already created
- Solution: Drop existing first

```sql
DROP DATABASE jaiwin_printserv;
-- Then import again
```

### Error: "Access denied for user 'root'"

- Check XAMPP MySQL is running
- Verify credentials in config/db.php
- Try with phpmyadmin instead of command line

### Error: "Table already exists"

- Table is already created
- Safe to ignore or create with `IF NOT EXISTS`

### Database Not Showing in phpMyAdmin

- Refresh page (F5)
- Restart XAMPP MySQL
- Check browser console for errors

---

## 📅 Backup & Restore

### Backup Database

```bash
mysqldump -u root jaiwin_printserv > backup.sql
```

### Restore from Backup

```bash
mysql -u root jaiwin_printserv < backup.sql
```

### Backup via phpMyAdmin

1. Open phpMyAdmin
2. Select `jaiwin_printserv`
3. Click "Export"
4. Choose SQL format
5. Click "Go"

---

## 🔄 Maintenance

### Check Database Health

```sql
-- Check table integrity
CHECK TABLE contact_messages;

-- Optimize table
OPTIMIZE TABLE contact_messages;

-- Analyze table
ANALYZE TABLE contact_messages;

-- Repair if needed
REPAIR TABLE contact_messages;
```

### View Database Statistics

```sql
SELECT
    TABLE_NAME as `Table`,
    TABLE_ROWS as `Rows`,
    AVG_ROW_LENGTH as `Avg_Row_Size`,
    ROUND((DATA_LENGTH) / 1024 / 1024, 2) as `Data_Size_MB`,
    ROUND((INDEX_LENGTH) / 1024 / 1024, 2) as `Index_Size_MB`
FROM INFORMATION_SCHEMA.TABLES
WHERE TABLE_SCHEMA = 'jaiwin_printserv';
```

---

## 🎯 Next Steps

1. ✅ Import `database.sql` file
2. ✅ Verify tables created
3. ✅ Start Apache & MySQL
4. ✅ Access website: `http://localhost/printserv/`
5. ✅ Test contact form
6. ✅ Check messages in database
7. ✅ Remove sample data before production

---

## 📚 Additional Resources

- [MySQL Documentation](https://dev.mysql.com/doc/)
- [phpMyAdmin Guide](https://www.phpmyadmin.net/)
- [SQL Tutorial](https://www.w3schools.com/sql/)
- [Database Best Practices](https://dev.mysql.com/doc/refman/8.0/en/optimization.html)

---

## 📞 Support

If you encounter any issues:

1. Check the error message carefully
2. Review this guide's troubleshooting section
3. Check error logs in XAMPP
4. Verify database credentials
5. Try importing with phpMyAdmin instead

---

**Version**: 1.0  
**Last Updated**: February 8, 2026  
**Status**: Production Ready ✅
