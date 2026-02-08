# Quick Start Guide - Jaiwin Offset Website

## 🚀 Quick Setup (5 Minutes)

### If you're on Windows with XAMPP:

1. **Start XAMPP Services**
   - Open XAMPP Control Panel
   - Click "Start" for Apache
   - Click "Start" for MySQL

2. **Access the Website**
   - Open browser
   - Go to: `http://localhost/printserv/`

3. **That's it!** 🎉
   - Home page: `/`
   - About page: `/about.php`
   - Contact page: `/contact.php`

---

## 📝 Default Configuration

### Database

- **Host**: localhost
- **User**: root
- **Password**: (empty)
- **Database**: jaiwin_printserv (auto-created)

### Admin Contact

- **Email**: jaiwin587@gmail.com
- **Phone**: +91 9843 119 592 | +91 9942 885 730

---

## ✅ Testing the Contact Form

1. Go to: `http://localhost/printserv/contact.php`
2. Fill in the form:
   - Name: Test Name
   - Phone: 9843119592
   - Email: test@example.com
   - Message: This is a test message
3. Click "Send Message"
4. Success! Message saved to database

---

## 🔧 Troubleshooting

### Contact form not working?

- Check MySQL is running (green indicator in XAMPP)
- Check browser console for JavaScript errors (F12)
- Verify database credentials in `config/db.php`

### Pages not loading?

- Ensure Apache is running
- Check URL is correct: `http://localhost/printserv/`
- Clear browser cache (Ctrl+Shift+Delete)

### 404 Errors?

- Make sure files are in: `C:\xampp\htdocs\printserv\`
- Check .htaccess file exists in root directory

---

## 📁 File Structure You Should See

```
printserv/
├── assets/css/style.css          ✓ Main stylesheet
├── assets/js/script.js           ✓ JavaScript
├── config/db.php                 ✓ Database config
├── includes/header.php           ✓ Navigation
├── includes/footer.php           ✓ Footer
├── index.php                     ✓ Home page
├── about.php                     ✓ About page
├── contact.php                   ✓ Contact page
├── process_contact.php           ✓ Form handler
├── install.php                   ✓ Installation helper
├── .htaccess                     ✓ Security
├── robots.txt                    ✓ SEO
├── README.md                     ✓ Documentation
└── DEPLOYMENT.md                 ✓ Deployment guide
```

---

## 🎨 Customization Tips

### Change Company Name

1. Open any `.php` file
2. Replace "Jaiwin Offset" with your company name
3. Update in these files:
   - `includes/header.php`
   - `includes/footer.php`
   - All `.php` page files

### Change Colors

1. Open `assets/css/style.css`
2. Find `:root` variables at the top
3. Edit color values:
   - `--primary-color: #1e3c72` (Main blue)
   - `--secondary-color: #ff1493` (Pink/Magenta)
   - `--accent-color: #ff8c00` (Orange)

### Update Contact Information

1. Find in `includes/footer.php`:
   - Phone numbers
   - Email address
   - Address

2. Find in `contact.php`:
   - Phone, Email, Address details
   - Working hours

---

## 📧 Email Configuration

For email notifications to work:

1. Configure your mail server (SMTP)
2. Update `process_contact.php` function `sendConfirmationEmail()`
3. Update `sendAdminNotification()` function

---

## 🔐 Security Notes

✅ **Already Included:**

- SQL Injection prevention
- XSS protection
- Input validation
- Email validation
- Phone validation
- HTML sanitization

⚠️ **Before Production:**

1. Change database password (not blank)
2. Update `.htaccess` with your domain
3. Enable SSL/HTTPS
4. Keep PHP version updated
5. Regular backups

---

## 📊 Database Info

### Messages Table Structure

```sql
- id (Auto-increment)
- name (100 chars)
- phone (20 chars)
- email (100 chars)
- message (Long text)
- created_at (Timestamp)
- ip_address (44 chars)
```

### View Messages

```sql
-- Access MySQL
mysql -u root

-- Use database
USE jaiwin_printserv;

-- View all messages
SELECT * FROM contact_messages;

-- Count messages
SELECT COUNT(*) FROM contact_messages;

-- Newest messages
SELECT * FROM contact_messages ORDER BY created_at DESC;
```

---

## 🌐 For Production Deployment

See `DEPLOYMENT.md` for complete deployment instructions.

Quick steps:

1. Update `config/db.php` with production credentials
2. Update domain in `.htaccess`
3. Enable SSL certificate
4. Configure email service
5. Set up backups
6. Test everything
7. Monitor logs

---

## 📞 Useful Links

- **Home**: http://localhost/printserv/
- **About**: http://localhost/printserv/about.php
- **Contact**: http://localhost/printserv/contact.php
- **Admin Install Helper**: http://localhost/printserv/install.php

---

## ✨ Features Included

✅ Responsive design (mobile-friendly)
✅ Modern UI with animations
✅ Contact form with validation
✅ Database integration
✅ Security best practices
✅ SEO optimized
✅ Fast loading
✅ Email notifications
✅ Mobile menu
✅ Smooth scrolling
✅ Hover effects
✅ Modal popups

---

## 🎓 Learning Resources

### Frontend

- HTML5: https://developer.mozilla.org/en-US/docs/Web/HTML
- CSS3: https://developer.mozilla.org/en-US/docs/Web/CSS
- JavaScript: https://developer.mozilla.org/en-US/docs/Web/JavaScript

### Backend

- PHP: https://www.php.net/manual/
- MySQL: https://dev.mysql.com/doc/

### Web Development

- Web Security: https://owasp.org/
- Web Performance: https://web.dev/
- Responsive Design: https://developer.mozilla.org/en-US/docs/Learn/CSS/CSS_layout/Responsive_Design

---

## 🆘 Need Help?

1. **Check documentation**
   - README.md (general info)
   - DEPLOYMENT.md (production setup)
   - Code comments in PHP files

2. **Common fixes**
   - Restart Apache & MySQL
   - Clear browser cache
   - Check file permissions
   - Verify database connection

3. **Debug mode**
   - Check browser console (F12)
   - Check PHP error logs
   - Test contact form directly

---

**Last Updated**: February 8, 2026
**Version**: 1.0
**Status**: Production Ready ✅
