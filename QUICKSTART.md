# Quick Start Guide - Aleksa Software Technologies Website

## 🚀 Get Started in 5 Minutes

### Prerequisites
- PHP 8.1+
- MySQL 5.7+
- Composer installed
- WAMP/LAMP running

### Step 1: Install Dependencies
```bash
cd c:/wamp64/www/aleksa-website
composer install
```

### Step 2: Configure Environment
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` with your database credentials:
```
DB_DATABASE=aleksa_website
DB_USERNAME=root
DB_PASSWORD=
```

### Step 3: Setup Database
```bash
# Create database
mysql -u root -p -e "CREATE DATABASE aleksa_website;"

# Run migrations
php artisan migrate

# Seed database (creates admin user)
php artisan db:seed
```

### Step 4: Start Server
```bash
php artisan serve
```

Visit: **http://localhost:8000**

---

## 👤 Login Credentials

**Admin Account:**
- Email: `admin@aleksa.com`
- Password: `password123`

**Demo User:**
- Email: `user@aleksa.com`
- Password: `password123`

---

## 📍 Key Pages

### Public Pages
- Home: `/`
- About: `/about`
- Services: `/services`
- Blog: `/blogs`
- Events: `/events`
- Contact: `/contact`

### Admin Panel
- Dashboard: `/admin`
- Manage Blogs: `/admin/blogs`
- Manage Events: `/admin/events`

---

## 🎯 Common Tasks

### Create a Blog Post
1. Login to admin panel
2. Go to "Blog Posts" → "Create New Blog"
3. Fill in title, content, category, and image
4. Click "Publish" checkbox to make it live
5. Submit

### Create an Event
1. Go to "Events" → "Create New Event"
2. Enter event details: title, date, location, type (Training/Workshop/Internship)
3. Set capacity (optional)
4. Upload banner image (optional)
5. Submit

### View Event Registrations
1. Go to "Events" → Click event
2. Click "View Registrations" to see all registrations for that event

---

## 📁 Important Directories

```
/app                    - Application logic (models, controllers)
/database              - Migrations and seeders
/resources/views       - Blade templates
/storage/app/public    - Uploaded files (images)
/routes                - Application routes
```

---

## ⚙️ Common Issues & Solutions

### Error: "Class 'App\Providers\AuthServiceProvider' not found"
- Run: `composer dump-autoload`
- Restart: `php artisan serve`

### Permission Denied on Storage
```bash
chmod -R 775 storage/
chmod -R 775 bootstrap/cache/
```

### Can't Upload Images
- Check `storage/app/public/` folder exists
- Run: `php artisan storage:link`
- Ensure folder permissions are 755+

### Database Migration Failed
```bash
php artisan migrate:fresh
php artisan db:seed
```

---

## 🔧 Development Tips

### Clear Cache
```bash
php artisan cache:clear
php artisan config:cache
php artisan view:clear
```

### Database Commands
```bash
php artisan tinker                 # Interactive shell
php artisan db:seed --class=UserSeeder  # Reseed users
php artisan migrate:rollback      # Undo migrations
```

### Create Test Data
```bash
php artisan tinker
>>> User::factory()->create(['is_admin' => false])
>>> exit
```

---

## 📝 Project File Structure

```
aleksa-website/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   ├── Auth/
│   │   │   └── *.php
│   │   └── Middleware/
│   ├── Models/       (Blog, Event, Registration, User)
│   ├── Policies/     (Authorization)
│   └── Providers/    (AuthServiceProvider)
├── database/
│   ├── migrations/   (Table schemas)
│   └── seeders/      (Initial data)
├── resources/
│   └── views/
│       ├── admin/    (Admin panel)
│       ├── auth/     (Login/Register)
│       ├── layouts/  (Base templates)
│       ├── blogs/    (Blog pages)
│       └── events/   (Event pages)
├── routes/
│   ├── web.php       (All routes)
│   └── auth.php      (Auth routes)
├── storage/
│   └── app/public/   (Uploaded files)
└── .env              (Configuration)
```

---

## 🚀 Deployment to Production

### Pre-Deployment Checklist
- [ ] Update `.env` with production values
- [ ] Set `APP_DEBUG=false`
- [ ] Set `APP_ENV=production`
- [ ] Run `composer install --no-dev`
- [ ] Run migrations on production database
- [ ] Change admin default password
- [ ] Update mail configuration
- [ ] Set up SSL/HTTPS
- [ ] Configure domain name
- [ ] Set proper file permissions

### Deployment Steps
```bash
# On production server
git clone <repository>
cd aleksa-website
composer install --no-dev
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan config:cache
php artisan route:cache
```

---

## 📞 Support & Resources

- **Laravel Documentation:** https://laravel.com/docs
- **GitHub Copilot:** Ask for help on code implementation
- **Project Email:** aleksast2523@gmail.com

---

## 📋 Useful Artisan Commands

```bash
php artisan            # Show all available commands
php artisan migrate    # Run database migrations
php artisan serve      # Start development server
php artisan tinker     # Interactive PHP shell
php artisan make:controller NameController  # Create controller
php artisan make:model // -m  # Create model with migration
php artisan cache:clear       # Clear all caches
php artisan storage:link      # Link storage to public
```

---

**Happy coding! 🎉**
