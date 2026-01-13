# 🎉 EVENTLY - Event Planning Platform

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12.0-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 12">
  <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.2+">
  <img src="https://img.shields.io/badge/Tailwind_CSS-3.0-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white" alt="Tailwind CSS">
  <img src="https://img.shields.io/badge/SQLite-Database-003B57?style=for-the-badge&logo=sqlite&logoColor=white" alt="SQLite">
</p>

## 📋 Table of Contents

- [About](#about)
- [Features](#features)
- [Tech Stack](#tech-stack)
- [Prerequisites](#prerequisites)
- [Installation](#installation)
- [Configuration](#configuration)
- [Database Setup](#database-setup)
- [Running the Application](#running-the-application)
- [User Roles](#user-roles)
- [Key Features by Role](#key-features-by-role)
- [Project Structure](#project-structure)
- [API Endpoints](#api-endpoints)
- [Testing](#testing)
- [Contributing](#contributing)
- [License](#license)

## 📖 About

**EVENTLY** is a comprehensive event planning and management platform built with Laravel 12. It provides a complete solution for organizing events, managing guests, coordinating with vendors, tracking budgets, and much more. The platform supports multiple user roles (Admin, Event Planner, Vendor, Guest) with role-specific dashboards and features.

### Why EVENTLY?

- 🎯 **Multi-Role Support**: Separate dashboards and features for Admins, Planners, Vendors, and Guests
- 💼 **Complete Event Management**: From planning to execution, manage every aspect of your events
- 💰 **Budget Tracking**: Keep track of expenses, budgets, and vendor payments
- 📊 **Analytics Dashboard**: Real-time insights and statistics for better decision-making
- 📱 **Responsive Design**: Works seamlessly on desktop, tablet, and mobile devices
- 🔍 **Smart Search**: Role-based intelligent search across all entities
- 🎨 **Modern UI**: Beautiful dark-themed interface with smooth animations

## ✨ Features

### Core Features

- **Event Management**
  - Create, update, and manage multiple events
  - Set event dates, locations, and descriptions
  - Track event status (draft, active, completed)
  - Event timeline with milestones

- **Guest Management**
  - Invite guests with email notifications
  - RSVP tracking (attending, declined, pending)
  - Dietary preferences and special requirements
  - Table seating arrangements
  - Plus-one support

- **Vendor Management**
  - Vendor directory with ratings and reviews
  - Vendor assignment to events
  - Service category tracking
  - Payment tracking and history
  - Vendor performance analytics

- **Budget Management**
  - Set overall event budgets
  - Track expenses by category
  - Vendor payment management
  - Budget vs actual spending reports
  - Expense approval workflow

- **Communication**
  - In-app messaging system
  - Email notifications
  - Event announcements
  - Vendor communication threads

- **Seating Arrangements**
  - Visual table management
  - Drag-and-drop guest assignment
  - Table capacity management
  - Seating chart exports

- **Timeline & Tasks**
  - Event timeline creation
  - Task assignment and tracking
  - Deadline reminders
  - Progress monitoring

- **Reports & Analytics**
  - Event performance metrics
  - Budget utilization reports
  - Vendor performance analysis
  - Guest attendance statistics
  - Export capabilities

## 🛠️ Tech Stack

### Backend
- **Laravel 12** - PHP framework
- **PHP 8.2+** - Server-side scripting
- **SQLite** - Database
- **Laravel Breeze** - Authentication scaffolding

### Frontend
- **Blade Templates** - Laravel's templating engine
- **Tailwind CSS** - Utility-first CSS framework
- **Alpine.js** - Lightweight JavaScript framework
- **Chart.js** - Data visualization
- **Vite** - Frontend build tool

### Additional Tools
- **Composer** - PHP dependency management
- **NPM** - JavaScript package management
- **Laravel Mix** - Asset compilation

## 📦 Prerequisites

Before you begin, ensure you have the following installed:

- **PHP >= 8.2** with extensions:
  - OpenSSL
  - PDO
  - Mbstring
  - Tokenizer
  - XML
  - Ctype
  - JSON
  - BCMath
  - SQLite3
- **Composer** (latest version)
- **Node.js >= 18.x** and NPM
- **Git**

## 🚀 Installation

### Step 1: Clone the Repository

```bash
git clone https://github.com/yourusername/event-planning-platform.git
cd event-planning-platform/event-planner
```

### Step 2: Install PHP Dependencies

```bash
composer install
```

### Step 3: Install Node Dependencies

```bash
npm install
```

### Step 4: Environment Configuration

```bash
# Copy the example environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### Step 5: Configure Environment Variables

Edit the `.env` file and configure the following:

```env
APP_NAME=EVENTLY
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database Configuration
DB_CONNECTION=sqlite
# DB_DATABASE will use database/database.sqlite by default

# Mail Configuration (for notifications)
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@evently.com
MAIL_FROM_NAME="${APP_NAME}"

# Session Configuration
SESSION_DRIVER=database
SESSION_LIFETIME=10080
SESSION_EXPIRE_ON_CLOSE=false
```

## 💾 Database Setup

### Step 1: Create SQLite Database

```bash
# Windows PowerShell
New-Item -ItemType File -Path database/database.sqlite

# Linux/Mac
touch database/database.sqlite
```

### Step 2: Run Migrations

```bash
php artisan migrate
```

### Step 3: Seed the Database (Optional)

```bash
php artisan db:seed
```

This will create sample data including:
- Admin user (admin@example.com / password)
- Sample events
- Sample guests
- Sample vendors
- Budget entries

## ▶️ Running the Application

### Development Server

```bash
# Start Laravel development server
php artisan serve

# In a separate terminal, start Vite dev server
npm run dev
```

The application will be available at `http://localhost:8000`

### Production Build

```bash
npm run build
```

## 👥 User Roles

### 1. Admin
**Access:** Full system access
- User management
- System configuration
- All event management
- Vendor approval/management
- Analytics and reports
- Settings management

### 2. Event Planner
**Access:** Event-specific access
- Create and manage events
- Guest management (RSVP, seating)
- Vendor coordination
- Budget tracking
- Timeline management
- Communication with guests/vendors

### 3. Vendor
**Access:** Vendor-specific access
- View assigned events
- Update service details
- Manage availability
- View payment history
- Communicate with planners

### 4. Guest
**Access:** Limited guest access
- View event details
- RSVP to events
- View seating arrangements
- Contact event planner
- Update personal preferences

## 🎯 Key Features by Role

### Admin Dashboard
- **User Management**: Create, edit, delete users
- **Event Overview**: Monitor all events across the platform
- **Vendor Management**: Approve/reject vendor registrations
- **Analytics**: System-wide statistics and trends
- **Settings**: Configure system-wide settings
- **Activity Logs**: Track user activities

### Planner Dashboard
- **My Events**: View and manage created events
- **Guest Management**: 
  - Import guests from CSV
  - Send invitations
  - Track RSVPs
  - Manage dietary requirements
- **Vendor Coordination**:
  - Browse vendor directory
  - Assign vendors to events
  - Track vendor payments
  - Rate vendors
- **Budget Management**:
  - Set budgets
  - Track expenses
  - Approve payments
  - Generate reports
- **Seating Arrangements**:
  - Create tables
  - Assign guests
  - Visual seating chart
- **Timeline**: Task management with deadlines
- **Communications**: Message guests and vendors

### Vendor Dashboard
- **My Events**: View assigned events
- **Services**: Manage service offerings
- **Availability Calendar**: Update availability
- **Payments**: Track payment history
- **Ratings & Reviews**: View feedback
- **Messages**: Communicate with planners

### Guest Dashboard
- **My Invitations**: View event invitations
- **RSVP Management**: Accept/decline invitations
- **Event Details**: View event information
- **Seating Info**: View table assignments
- **Messages**: Contact event planner
- **Profile**: Update preferences

## 📁 Project Structure

```
event-planner/
├── app/
│   ├── Console/          # Artisan commands
│   ├── Http/
│   │   ├── Controllers/  # Application controllers
│   │   │   ├── Admin/
│   │   │   ├── Planner/
│   │   │   ├── Vendor/
│   │   │   ├── Guest/
│   │   │   └── SearchController.php
│   │   ├── Middleware/   # HTTP middlewares
│   │   └── Requests/     # Form requests
│   ├── Mail/             # Mail classes
│   ├── Models/           # Eloquent models
│   ├── Notifications/    # Notification classes
│   └── Policies/         # Authorization policies
├── config/               # Configuration files
├── database/
│   ├── factories/        # Model factories
│   ├── migrations/       # Database migrations
│   └── seeders/          # Database seeders
├── public/               # Public assets
├── resources/
│   ├── css/              # CSS files
│   ├── js/               # JavaScript files
│   └── views/            # Blade templates
│       ├── admin/
│       ├── planner/
│       ├── vendor/
│       ├── guest/
│       ├── auth/
│       └── layouts/
├── routes/
│   ├── web.php           # Web routes
│   ├── auth.php          # Authentication routes
│   └── console.php       # Console routes
├── storage/              # Storage files
└── tests/                # Test files
```

## 🔌 API Endpoints

### Authentication
```
POST   /register         - User registration
POST   /login            - User login
POST   /logout           - User logout
GET    /dashboard        - Role-based dashboard redirect
```

### Search
```
GET    /search           - Global role-based search
```

### Admin Routes
```
GET    /admin/dashboard          - Admin dashboard
GET    /admin/users              - User management
GET    /admin/events             - All events
GET    /admin/vendors            - Vendor management
GET    /admin/analytics          - System analytics
GET    /admin/settings           - System settings
```

### Planner Routes
```
GET    /planner/dashboard        - Planner dashboard
GET    /planner/events           - My events
POST   /planner/events           - Create event
GET    /planner/events/{id}      - Event details
PUT    /planner/events/{id}      - Update event
DELETE /planner/events/{id}      - Delete event
GET    /planner/guests           - Guest management
GET    /planner/vendors          - Vendor coordination
GET    /planner/budget           - Budget tracking
GET    /planner/seating          - Seating arrangements
GET    /planner/timeline         - Timeline management
```

### Vendor Routes
```
GET    /vendor/dashboard         - Vendor dashboard
GET    /vendor/events            - Assigned events
GET    /vendor/services          - Manage services
GET    /vendor/payments          - Payment history
```

### Guest Routes
```
GET    /guest/dashboard          - Guest dashboard
GET    /guest/invitations        - My invitations
POST   /guest/rsvp               - Submit RSVP
GET    /guest/events/{id}        - Event details
```

## 🧪 Testing

### Run All Tests
```bash
php artisan test
```

### Run Specific Test Suite
```bash
php artisan test --testsuite=Feature
php artisan test --testsuite=Unit
```

### Run with Coverage
```bash
php artisan test --coverage
```

## 📱 Responsive Design

The application is fully responsive and optimized for:
- **Desktop**: 1280px and above
- **Laptop**: 1024px to 1279px
- **Tablet**: 768px to 1023px
- **Mobile**: 320px to 767px

Breakpoints used:
- `sm:` 640px
- `md:` 768px
- `lg:` 1024px
- `xl:` 1280px
- `2xl:` 1536px

## 🎨 Customization

### Changing Colors

Edit `tailwind.config.js`:

```javascript
theme: {
  extend: {
    colors: {
      primary: '#your-color',
      secondary: '#your-color',
    }
  }
}
```

### Modifying Email Templates

Email templates are located in `resources/views/mail/`.

### Adding New Features

1. Create controller: `php artisan make:controller YourController`
2. Create model: `php artisan make:model YourModel -m`
3. Create views in `resources/views/`
4. Add routes in `routes/web.php`

## 🔒 Security

- CSRF protection enabled on all forms
- Password hashing using bcrypt
- SQL injection protection via Eloquent ORM
- XSS protection via Blade templating
- Rate limiting on authentication routes
- Session security with database driver

## 🐛 Troubleshooting

### Issue: Database file not found
```bash
# Solution: Create the database file
touch database/database.sqlite
php artisan migrate
```

### Issue: Permission denied on storage
```bash
# Solution: Set proper permissions
chmod -R 775 storage bootstrap/cache
```

### Issue: Assets not loading
```bash
# Solution: Rebuild assets
npm run build
php artisan optimize:clear
```

### Issue: Session not persisting
```bash
# Solution: Clear session and cache
php artisan session:clear
php artisan cache:clear
php artisan config:clear
```

## 📈 Future Enhancements

- [ ] Mobile app (React Native)
- [ ] Payment gateway integration
- [ ] Calendar synchronization (Google Calendar, Outlook)
- [ ] SMS notifications
- [ ] QR code check-in system
- [ ] Document management system
- [ ] Vendor booking system with availability
- [ ] Multi-language support
- [ ] Dark/Light theme toggle
- [ ] Export reports to PDF/Excel

## 🤝 Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

### Coding Standards
- Follow PSR-12 coding standards
- Write meaningful commit messages
- Add tests for new features
- Update documentation

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 👨‍💻 Author

**Your Name**
- GitHub: [@yourusername](https://github.com/yourusername)
- Email: your.email@example.com

## 🙏 Acknowledgments

- Laravel Framework Team
- Tailwind CSS Team
- All contributors and supporters

## 📞 Support

For support, email support@evently.com or create an issue in the GitHub repository.

---

<p align="center">Made with ❤️ by EVENTLY Team</p>
