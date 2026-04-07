# Aleksa Software Technologies - Dynamic Website

A complete Laravel + Livewire website for Aleksa Software Technologies featuring blogs, event management, and registration system.

## Features

✅ **Company Website**
- Home page with company introduction
- Services showcase
- About page with company details
- Contact page with form

✅ **Blog Management**
- Create, edit, delete blog posts
- Blog categories and search
- Featured blog display
- Blog view tracking

✅ **Event Management**
- Create and manage events (Training, Workshop, Internship)
- Event registration system
- Registration tracking and viewing
- Event capacity management

✅ **Admin Panel**
- Dashboard with statistics
- Content management interface
- Responsive design
- Role-based access control

## Technology Stack

- **Backend:** Laravel 11
- **Frontend:** Blade + Tailwind CSS
- **Database:** MySQL
- **Authentication:** Laravel Auth

## Requirements

- PHP 8.1+
- MySQL 5.7+
- Composer
- Node.js (optional for asset compilation)

## Installation & Setup

### 1. Clone the Repository
```bash
cd c:/wamp64/www/aleksa-website
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Database Configuration
Update your `.env` file with database credentials:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=aleksa_website
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Create Database
```bash
mysql -u root -p -e "CREATE DATABASE aleksa_website;"
```

### 6. Run Migrations
```bash
php artisan migrate
```

### 7. Seed Database (Create Admin User)
```bash
php artisan db:seed
```

This creates:
- **Admin User:** admin@aleksa.com / password123
- **Demo User:** user@aleksa.com / password123

### 8. Run Development Server
```bash
php artisan serve
```

Visit: http://localhost:8000

## Project Structure

```
/app
  /Http
    /Controllers
      - BlogController.php
      - EventController.php
      - HomeController.php
      - RegistrationController.php
      /Admin
        - AdminBlogController.php
        - AdminEventController.php
        - AdminDashboardController.php
      /Auth
        - AuthenticatedSessionController.php
        - RegisteredUserController.php
    /Middleware
      - AdminMiddleware.php
  /Models
    - Blog.php
    - Event.php
    - Registration.php
    - User.php
  /Policies
    - UserPolicy.php
  /Providers
    - AuthServiceProvider.php

/database
  /migrations
    - Blog migrations
    - Event migrations
    - Registration migrations
  /seeders
    - UserSeeder.php

/resources/views
  /layouts
    - app.blade.php (public layout)
    - admin.blade.php (admin layout)
  /admin
    /blogs
      - index.blade.php
      - create.blade.php
      - edit.blade.php
    /events
      - index.blade.php
      - create.blade.php
      - edit.blade.php
      - registrations.blade.php
  /blogs
    - index.blade.php
    - show.blade.php
  /events
    - index.blade.php
    - show.blade.php
  /auth
    - login.blade.php
    - register.blade.php
  - index.blade.php (home)
  - about.blade.php
  - services.blade.php
  - contact.blade.php

/routes
  - web.php
  - auth.php
```

## Usage

### For Public Users

1. **Visit Website:** http://localhost:8000
2. **View Blogs:** Browse published blog posts
3. **View Events:** Check upcoming events
4. **Register for Events:** Fill registration form with name, email, phone
5. **Login/Register:** Create account for future reference

### For Admin Users

1. **Login:** http://localhost:8000/login with admin@aleksa.com / password123
2. **Dashboard:** View statistics and quick actions
3. **Manage Blogs:**
   - Create new blog posts
   - Upload featured images
   - Set categories
   - Publish/unpublish posts
   - Edit and delete posts
4. **Manage Events:**
   - Create training, workshop, internship events
   - Set event capacity
   - View all registrations per event
   - Edit and delete events
5. **View Registrations:** Track all event registrations

## Database Tables

### `users`
- id, name, email, password, is_admin, timestamps

### `blogs`
- id, title, slug, content, image, category, user_id (foreign), views, published, timestamps

### `events`
- id, title, slug, description, event_date, location, type, banner_image, capacity, user_id (foreign), published, timestamps

### `registrations`
- id, name, email, phone, event_id (foreign), unique constraint on (email, event_id), timestamps

## Routes

### Public Routes
- `GET /` - Home
- `GET /about` - About
- `GET /services` - Services
- `GET /contact` - Contact
- `GET /blogs` - Blog list
- `GET /blogs/{slug}` - Blog detail
- `GET /events` - Event list
- `GET /events/{slug}` - Event detail
- `POST /events/{slug}/register` - Register for event
- `GET /login` - Login
- `GET /register` - Register
- `POST /logout` - Logout

### Admin Routes (Protected by auth middleware + authorization)
- `GET /admin` - Dashboard
- `GET /admin/blogs` - Blogs list
- `GET /admin/blogs/create` - Create blog form
- `POST /admin/blogs` - Store blog
- `GET /admin/blogs/{id}/edit` - Edit blog form
- `PUT /admin/blogs/{id}` - Update blog
- `DELETE /admin/blogs/{id}` - Delete blog
- `GET /admin/events` - Events list
- `GET /admin/events/create` - Create event form
- `POST /admin/events` - Store event
- `GET /admin/events/{id}/edit` - Edit event form
- `PUT /admin/events/{id}` - Update event
- `DELETE /admin/events/{id}` - Delete event
- `GET /admin/events/{id}/registrations` - View event registrations

## Configuration

### File Uploads
- Blog images stored in: `storage/app/public/blogs/`
- Event banners stored in: `storage/app/public/events/`

Configure in `.env`:
```
FILESYSTEM_DISK=public
```

### Session
- Session timeout: 120 minutes (configurable in `config/session.php`)

### Mail (Optional)
Configure in `.env` for email notifications:
```
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=465
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@aleksa.com
```

## Future Enhancements

- [ ] Payment integration (for paid events)
- [ ] Email notifications on registration
- [ ] WhatsApp alerts
- [ ] Blog comments system
- [ ] Internship application system
- [ ] Admin analytics dashboard
- [ ] Email marketing integration
- [ ] API endpoints
- [ ] Mobile app

## Security Considerations

1. **Admin Protection:** Only users with `is_admin=true` can access admin panel
2. **CSRF Protection:** All forms include CSRF tokens
3. **Input Validation:** All inputs are validated on server-side
4. **Duplicate Registration Prevention:** Prevents same email registering twice for same event
5. **Authorization:** Used Laravel's authorization system

## Troubleshooting

### Database Connection Error
- Check MySQL service is running
- Verify database credentials in `.env`
- Run `php artisan migrate` again

### Missing Views
- Clear cache: `php artisan cache:clear`
- Clear views: `php artisan view:clear`

### Storage Permission Issues
```bash
chmod -R 775 storage/
chmod -R 775 bootstrap/cache/
```

### Admin Can't Access Panel
- Verify user's `is_admin` field is set to `true` in database
- Clear session: `php artisan cache:clear`

## Support

For issues or questions, contact: aleksast2523@gmail.com

## License

This project is licensed under the MIT License - see the LICENSE file for details.

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
