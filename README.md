# Jaiwin Offset - Digital & Offset Printing Services Website

A professional, modern, and responsive website built for Jaiwin Offset, a premium printing company in Tiruppur, Tamil Nadu.

## 📋 Features

- ✅ **Responsive Design** - Mobile-first approach works on all devices
- ✅ **Modern UI/UX** - Professional design with smooth animations
- ✅ **SEO Optimized** - Clean HTML, semantic markup, meta tags
- ✅ **Contact Form** - Backend form processing with database storage
- ✅ **Security** - SQL injection prevention, input sanitization, XSS protection
- ✅ **Fast Loading** - Optimized CSS, minimal JavaScript, clean code
- ✅ **Easy Maintenance** - Modular, reusable components
- ✅ **Production Ready** - Deployment-ready code

## 🛠️ Tech Stack

- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Backend**: PHP 7.0+
- **Database**: MySQL 5.7+
- **Server**: Apache (XAMPP/Local Development)

## 📁 Project Structure

```
printserv/
├── assets/
│   ├── css/
│   │   └── style.css              # Main stylesheet
│   ├── js/
│   │   └── script.js              # Main JavaScript
│   └── images/                    # Image assets
├── config/
│   └── db.php                     # Database configuration
├── includes/
│   ├── header.php                 # Navigation & HTML structure
│   └── footer.php                 # Footer & HTML closure
├── index.php                      # Home page
├── about.php                      # About Us page
├── contact.php                    # Contact Us page
├── process_contact.php            # Form processing backend
├── .htaccess                      # Apache configuration
├── robots.txt                     # SEO robots configuration
└── README.md                      # This file
```

## ⚡ Installation & Setup

### Prerequisites

- XAMPP or similar local development environment
- PHP 7.0 or higher
- MySQL 5.7 or higher

### Step 1: Extract Files

Extract the project files to your XAMPP htdocs folder:

```
C:\xampp\htdocs\printserv\
```

### Step 2: Start XAMPP Services

- Open XAMPP Control Panel
- Start Apache
- Start MySQL

### Step 3: Create Database

The database is created automatically on first run. The `db.php` file handles:

- Database creation (if not exists)
- Table creation (contact_messages)
- Connection management

### Step 4: Configure Database (Optional)

Edit `config/db.php` if using different credentials:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'jaiwin_printserv');
```

### Step 5: Access the Website

Open your browser and navigate to:

```
http://localhost/printserv/
```

## 📄 Pages Overview

### Home Page (index.php)

- Hero section with call-to-action
- Services showcase (6 service cards)
- Why Choose Us section
- Company highlights
- Footer

### About Us (about.php)

- Company introduction
- Mission & vision
- Expertise & technology
- Experience statistics
- Trust and quality statements
- Client testimonials

### Contact Us (contact.php)

- Contact form with validation
- Contact information (phone, email, address)
- Working hours
- Map placeholder
- FAQ section
- Testimonials

## 💻 Contact Form Processing

### Features

- Real-time client-side validation
- Server-side validation & sanitization
- SQL injection prevention (prepared statements)
- XSS protection (HTML sanitization)
- Email notifications (setup required)
- JSON response for AJAX handling
- Error handling with user-friendly messages

### Database Table Structure

```sql
CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ip_address VARCHAR(45),
    INDEX idx_email (email),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

## 🎨 Design System

### Color Palette

- **Primary**: Deep Royal Blue (#1e3c72)
- **Secondary**: Bright Magenta (#ff1493)
- **Accent**: Orange (#ff8c00)
- **Background**: Light Grey (#f8f9fa)

### Typography

- **Font Family**: Inter, Poppins
- **Headings**: Poppins, Bold (600-800)
- **Body**: Inter, Regular (300-500)

### Components

- Responsive navigation bar (sticky)
- Gradient buttons with hover effects
- Glass-morphism cards
- Service showcase cards
- Why-choose-us cards
- Modern footer
- Modals for success/error messages

## 🔐 Security Features

- ✅ SQL Injection Prevention (Prepared Statements)
- ✅ XSS Protection (HTML Entity Encoding)
- ✅ CSRF Protection (Form Validation)
- ✅ Input Sanitization & Validation
- ✅ Email Validation
- ✅ Phone Validation
- ✅ Message Length Validation
- ✅ IP Tracking
- ✅ Safe Error Messages

## 📱 Responsive Breakpoints

```css
Mobile: < 481px
Tablet: 481px - 768px
Desktop: > 768px
```

## ✨ Key JavaScript Features

- Hamburger menu toggle
- Smooth scroll behavior
- Intersection Observer for scroll animations
- Form validation & submission
- Modal management
- Parallax scrolling effects
- Number animation
- Active navigation highlighting
- Keyboard navigation (Escape key)

## 🚀 Deployment

### For Production

1. Update `db.php` with production database credentials
2. Update email settings in `process_contact.php`
3. Enable HTTPS
4. Set proper file permissions:
   ```bash
   chmod 755 /var/www/html/printserv
   chmod 644 /var/www/html/printserv/*.php
   ```
5. Keep config/ and includes/ outside webroot if possible
6. Set up proper error logging
7. Test all forms and validations

### Environment Configuration

- Set `display_errors = 0` in production
- Use error logging instead
- Enable security headers
- Set up SSL certificate
- Configure proper CORS if needed

## 📧 Email Configuration

For email notifications to work:

1. Configure your mail server settings in `process_contact.php`
2. Update the `sendConfirmationEmail()` function
3. Update the `sendAdminNotification()` function
4. Test email delivery

## 🔍 SEO Optimization

- Semantic HTML5 markup
- Meta descriptions & keywords
- Open Graph tags
- Mobile-friendly design
- Fast page load times
- Clean URL structure
- robots.txt included
- Proper heading hierarchy

## 📊 Performance

- Optimized CSS (single file, minified recommended)
- Minimal JavaScript dependencies
- Lazy loading ready
- Smooth animations using CSS transforms
- Fast initial load time
- Mobile-first responsive design

## 🛡️ Future Enhancements

- [ ] Admin panel for message management
- [ ] Online quote calculator
- [ ] Product gallery
- [ ] Order tracking system
- [ ] Payment integration
- [ ] Customer testimonials management
- [ ] Blog section
- [ ] Social media integration
- [ ] WhatsApp integration
- [ ] Dark mode theme

## 📧 Contact Information

**Jaiwin Offset**

- Address: R M Velu Nilayam, Puchakkadu, Second Street, Mangalam Road, Tiruppur, Tamil Nadu
- Phone: +91 9843 119 592 | +91 9942 885 730
- Email: jaiwin587@gmail.com

## 📝 License

This project is custom-built for Jaiwin Offset. All rights reserved.

## 🤝 Support

For technical issues or customizations, please contact the development team.

---

**Version**: 1.0
**Last Updated**: February 8, 2026
**Status**: Production Ready ✅
