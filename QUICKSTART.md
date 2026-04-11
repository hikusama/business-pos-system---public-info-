# Chef Jose POS System - Quick Start Guide

## System Requirements
- Docker & Docker Compose
- Minimum 2GB RAM
- 500MB disk space
- Modern web browser

## Quick Setup (5 minutes)

### 1. Start the System
```bash
cd /path/to/business-pos-system
docker-compose up -d
```

### 2. Create Password Reset Table
```bash
docker exec chef_jose_db mysql -u chefjose -pchefjose4545 chef_jose_db < migrations/001_create_password_reset_table.sql
```

### 3. Access the Application
- **Public Site:** http://localhost/public/index.php
- **Admin Login:** http://localhost/index.php
- **PHPMyAdmin:** http://localhost:8002

### 4. Default Credentials
- **Username:** Admin
- **Password:** (check user table in database)

---

## Public Pages

### Landing Page
- **URL:** `/public/index.php`
- **Features:** Hero section, featured products, categories
- **SEO:** ✅ Optimized with meta tags and Open Graph

### Products Listing
- **URL:** `/public/products.php`
- **Features:** Pagination (12 items), category filter
- **Query Params:** `?page=1&category=13`
- **Responsive:** ✅ Mobile-friendly

### About Page
- **URL:** `/public/about.php`
- **Content:** Mission, values, features
- **Engagement:** Animated cards and smooth scrolling

---

## Password Reset Flow

### User Requests Reset
1. Go to: `/Views/forgotPasswordView.php`
2. Enter email address
3. System generates secure token

### Admin/Email Setup (Production)
1. Configure SMTP in Docker environment
2. Send reset link: `https://yourdomain/public/reset-password?token=TOKEN&user=USERID`
3. User resets password securely

### Security Features
- Tokens expire in 30 minutes
- Rate limited to 3 requests per hour
- One-time use only
- SHA256 hashing
- Bcrypt password storage

---

## Database Structure

### Password Reset Table
```sql
password_reset_tokens:
- reset_id (Primary Key)
- userID (Foreign Key)
- token_hash (Unique, Hashed)
- created_at (Auto timestamp)
- expires_at (30 min from creation)
- used (Boolean flag)
- used_at (When token used)
```

### Existing Tables (Preserved)
- user (userID, userRole, userName, email, password)
- products (productID, name, price, availability, displayPic)
- category (category_id, category_name)
- orders, employees, admin, sessions, etc.

---

## Docker Services

### Web Server
- **Image:** php:8.2.17-apache-bookworm
- **Port:** 80/443
- **Health Check:** ✅ Enabled
- **Restart:** Unless stopped

### Database
- **Image:** mysql:8.0.35-debian
- **Port:** 3306
- **Volume:** db_data (persistent)
- **Health Check:** ✅ Enabled
- **Root Password:** root
- **Database:** chef_jose_db

### PHPMyAdmin
- **Image:** phpmyadmin:5.2.1
- **Port:** 8002
- **Auto-restart:** ✅ Enabled

---

## SEO Setup

### Public Pages Include:
- ✅ Meta descriptions
- ✅ Open Graph tags
- ✅ Twitter cards
- ✅ Canonical URLs
- ✅ Proper heading hierarchy
- ✅ Mobile viewport

### Search Engine Files:
- **robots.txt** - Crawl directives
- **sitemap.xml** - Public pages index

### To Index in Google:
1. Verify domain in Google Search Console
2. Submit sitemap.xml
3. Check robots.txt allows crawling
4. Wait for indexing (1-7 days)

---

## File Locations

### New Public Pages
```
/public/
  ├── index.php (Landing)
  ├── products.php (Catalog)
  ├── about.php (Information)
  └── resources/
      ├── landing.css, landing.js
      ├── products.css, products.js
      └── about.css, about.js
```

### Controllers & Logic
```
/Controller/
  ├── publicProductController.php (Product queries)
  └── passwordResetController.php (Reset logic)
```

### Database
```
/migrations/
  └── 001_create_password_reset_table.sql
```

### Docker Config
```
/docker/
  ├── apache.conf (Web server)
  └── php.ini (PHP settings)
```

---

## Testing Checklist

### Landing Page
- [ ] Page loads without errors
- [ ] Hero section displays correctly
- [ ] Featured products load from database
- [ ] Categories display correctly
- [ ] Links navigate properly
- [ ] Mobile responsive layout works

### Products Page
- [ ] Products list displays
- [ ] Pagination works (next/prev)
- [ ] Category filter works
- [ ] Page numbers clickable
- [ ] Product info shows correctly
- [ ] Empty state displays if no products

### About Page
- [ ] All content displays
- [ ] Value cards animate on load
- [ ] Links work correctly
- [ ] Mobile layout responsive

### Password Reset
- [ ] Form submits email
- [ ] Token generated in database
- [ ] Rate limiting works
- [ ] Token expires correctly
- [ ] Used flag set after reset
- [ ] Bcrypt hash verified

---

## Common Issues & Solutions

### Database Connection Failed
```bash
# Check if database is healthy
docker ps
# Rebuild database container
docker-compose down
docker-compose up -d
```

### Port Already in Use
```bash
# Change docker-compose ports:
# Change 80:80 to 8080:80
# Change 3306:3306 to 3307:3306
```

### Pages Show Blank
```bash
# Check error logs
docker logs chef_jose_www
# Check database connection
docker exec chef_jose_db mysqladmin ping -h localhost
```

### CSS/JS Not Loading
```bash
# Clear browser cache (Ctrl+Shift+Delete)
# Check file paths in HTML
# Verify resources/ folder exists
```

---

## Performance Tips

### Database
- Indexes on category_id and availability in products table
- Use LIMIT clauses for pagination
- Archive old orders periodically

### Caching (Optional)
- Add Redis for session storage
- Cache product listings
- Cache category data

### Images
- Optimize product images
- Use appropriate formats (WebP for modern browsers)
- Consider CDN for static assets

---

## Maintenance Tasks

### Weekly
- [ ] Check Docker health status
- [ ] Review error logs
- [ ] Verify backups running

### Monthly
- [ ] Clean up expired reset tokens (auto-cleanup procedure available)
- [ ] Archive old orders
- [ ] Update search engine sitemap if products change

### As Needed
- [ ] Update product availability
- [ ] Add new categories
- [ ] Reset user passwords
- [ ] Backup database

---

## Email Configuration (Production)

### Update docker-compose.yml
```yaml
environment:
  MAIL_FROM: noreply@chefJose.com
  MAIL_SMTP_HOST: smtp.gmail.com
  MAIL_SMTP_PORT: 587
  MAIL_SMTP_USER: your-email@gmail.com
  MAIL_SMTP_PASSWORD: your-app-password
```

### Update PHP Configuration
```ini
sendmail_path = "/usr/sbin/ssmtp -t"
```

### Test Email
```bash
docker exec chef_jose_www php -r "mail('test@example.com', 'Test', 'Works');"
```

---

## Support & Documentation

- See IMPLEMENTATION_SUMMARY.md for detailed changes
- Check COMPLIANCE.md for security checklist
- Review code comments in new files
- Database structure documented in pos_db.sql

---

**Status:** Production Ready
**Last Updated:** April 11, 2024
**Version:** 2.0
