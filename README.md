# SchoolSaaS - Modern School Management System

A comprehensive, multi-tenant SaaS school management system built with Laravel, Vue.js, and Inertia.js. Features beautiful DESI UI theme with purple gradient design and full optimization for performance and scalability.

## 🚀 Features

### Core Modules
- **Student Management** - Complete student lifecycle from admission to alumni
- **QR Code Attendance** - Quick and accurate attendance tracking
- **Exam Management** - Create exams, manage results, generate report cards
- **Fee Management** - Track fees, generate receipts, manage collections
- **Teacher Management** - Staff profiles, subject allocation, role-based access
- **Class Management** - Class and section management with capacity limits
- **Analytics & Reports** - Comprehensive insights and decision-making tools

### SaaS Features
- **Multi-tenancy** - Isolated environments for each school
- **Subscription Management** - Multiple pricing tiers (Basic, Pro, Enterprise)
- **Feature Limits** - Plan-based restrictions on users, storage, API calls
- **Billing Integration** - Stripe payment processing
- **Trial Period** - 14-day free trial for new tenants

### Technical Features
- **Performance Optimized** - Caching, database optimization, lazy loading
- **Security** - Role-based access, tenant isolation, data encryption
- **Responsive Design** - Beautiful DESI UI theme with purple gradients
- **Real-time Updates** - Live notifications and updates
- **API Ready** - RESTful API for integrations

## 🛠️ Technology Stack

- **Backend**: Laravel 12 (PHP 8.2+)
- **Frontend**: Vue.js 3 + Inertia.js
- **Styling**: Tailwind CSS + DaisyUI
- **Database**: MySQL/PostgreSQL (with SQLite for development)
- **Payment**: Stripe integration
- **Multi-tenancy**: Spatie Laravel Multitenancy
- **Authentication**: Laravel Sanctum
- **Caching**: Redis (recommended) / File cache
- **File Storage**: Local/Cloud storage

## 📋 Requirements

- PHP 8.2 or higher
- Composer
- Node.js 18+ and npm
- MySQL 8.0+ or PostgreSQL 13+
- Redis (optional, for caching)

## 🚀 Installation

### 1. Clone the Repository
```bash
git clone <repository-url>
cd school-management-system
```

### 2. Install Dependencies
```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

### 3. Environment Setup
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Configure Environment
Edit `.env` file with your database and other configurations:

```env
APP_NAME="SchoolSaaS"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=schoolsaas
DB_USERNAME=root
DB_PASSWORD=

CACHE_DRIVER=file
SESSION_DRIVER=file
QUEUE_CONNECTION=sync

# For production, use Redis
# CACHE_DRIVER=redis
# SESSION_DRIVER=redis
# QUEUE_CONNECTION=redis

# Stripe Configuration (for payments)
STRIPE_KEY=your_stripe_publishable_key
STRIPE_SECRET=your_stripe_secret_key
STRIPE_WEBHOOK_SECRET=your_stripe_webhook_secret
```

### 5. Database Setup
```bash
# Run migrations
php artisan migrate

# Seed the database with subscription plans
php artisan db:seed --class=SubscriptionPlanSeeder
```

### 6. Build Assets
```bash
# Development
npm run dev

# Production
npm run build
```

### 7. Start Development Server
```bash
php artisan serve
```

Visit `http://localhost:8000` to see your application.

## 🏗️ Project Structure

```
school-management-system/
├── app/
│   ├── Http/Controllers/
│   │   ├── SaaS/           # SaaS-specific controllers
│   │   └── StudentController.php
│   ├── Models/             # Eloquent models
│   ├── Services/           # Business logic services
│   └── Http/Middleware/    # Custom middleware
├── database/
│   ├── migrations/         # Database migrations
│   └── seeders/           # Database seeders
├── resources/
│   └── js/
│       └── Pages/         # Vue.js components
│           ├── SaaS/      # SaaS pages
│           ├── Students/  # Student management pages
│           └── Home.vue   # Landing page
├── routes/
│   └── web.php           # Application routes
└── config/               # Configuration files
```

## 🎨 Design System

### DESI UI Theme
The application uses a custom DESI UI theme with:
- **Purple Gradient Backgrounds** - Beautiful gradient combinations
- **Glass Morphism Effects** - Backdrop blur and transparency
- **Smooth Animations** - Hover effects and transitions
- **Responsive Design** - Mobile-first approach
- **Accessibility** - WCAG compliant components

### Color Palette
- Primary: Purple (#9333ea) to Indigo (#6366f1)
- Secondary: White with transparency
- Accent: Green, Yellow, Red for status indicators
- Background: Dark gradients for depth

## ⚡ Performance Optimizations

### 1. Database Optimization
- **Indexed Queries** - All frequently accessed columns are indexed
- **Eager Loading** - Prevents N+1 query problems
- **Query Caching** - Frequently used queries are cached
- **Connection Pooling** - Persistent database connections

### 2. Caching Strategy
```php
// Cache frequently accessed data
Cache::remember("classes_tenant_{$tenant->id}", 3600, function () {
    return ClassRoom::byTenant($tenant->id)->active()->get();
});

// Clear cache on updates
Cache::forget("students_count_tenant_{$tenant->id}");
```

### 3. Frontend Optimization
- **Lazy Loading** - Components load on demand
- **Image Optimization** - Compressed and responsive images
- **Bundle Splitting** - Code splitting for faster loading
- **Service Workers** - Offline functionality

### 4. API Optimization
- **Rate Limiting** - Prevents abuse
- **Response Caching** - API responses cached
- **Pagination** - Large datasets paginated
- **Compression** - Gzip compression enabled

## 🔧 Configuration

### Multi-tenancy Setup
```php
// Configure tenant identification
'tenant_identification' => [
    'header' => 'X-Tenant',
    'domain' => 'domain',
],

// Configure tenant databases
'tenant_databases' => [
    'central_connection' => 'mysql',
    'tenant_connection' => 'tenant',
],
```

### Caching Configuration
```php
// Redis configuration (recommended for production)
'redis' => [
    'client' => 'phpredis',
    'default' => [
        'host' => env('REDIS_HOST', '127.0.0.1'),
        'port' => env('REDIS_PORT', 6379),
        'database' => env('REDIS_DB', 0),
    ],
    'cache' => [
        'host' => env('REDIS_HOST', '127.0.0.1'),
        'port' => env('REDIS_PORT', 6379),
        'database' => env('REDIS_CACHE_DB', 1),
    ],
],
```

## 🚀 Deployment

### Production Checklist
- [ ] Set `APP_ENV=production`
- [ ] Set `APP_DEBUG=false`
- [ ] Configure production database
- [ ] Set up Redis for caching
- [ ] Configure file storage (S3 recommended)
- [ ] Set up SSL certificate
- [ ] Configure web server (Nginx/Apache)
- [ ] Set up monitoring and logging
- [ ] Configure backup strategy

### Docker Deployment
```bash
# Build and run with Docker
docker-compose up -d

# Run migrations
docker-compose exec app php artisan migrate

# Seed database
docker-compose exec app php artisan db:seed
```

## 📊 Monitoring & Analytics

### Performance Monitoring
- **Laravel Telescope** - Debug and monitor requests
- **Laravel Horizon** - Monitor queue performance
- **Application Logs** - Comprehensive logging
- **Database Monitoring** - Query performance tracking

### Business Analytics
- **Tenant Usage** - Resource consumption tracking
- **Feature Adoption** - Usage analytics
- **Revenue Tracking** - Subscription metrics
- **User Engagement** - Activity monitoring

## 🔒 Security Features

- **Tenant Isolation** - Complete data separation
- **Role-based Access** - Granular permissions
- **API Authentication** - Secure API access
- **Data Encryption** - Sensitive data encrypted
- **CSRF Protection** - Cross-site request forgery protection
- **XSS Prevention** - Input sanitization
- **SQL Injection Prevention** - Parameterized queries

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🆘 Support

For support and questions:
- Create an issue on GitHub
- Email: support@schoolsaas.com
- Documentation: [docs.schoolsaas.com](https://docs.schoolsaas.com)

## 🎯 Roadmap

### Phase 1 (Current)
- ✅ Multi-tenant architecture
- ✅ Student management
- ✅ Basic attendance system
- ✅ Fee management

### Phase 2 (Next)
- 🔄 Advanced analytics dashboard
- 🔄 Mobile app development
- 🔄 API integrations
- 🔄 Advanced reporting

### Phase 3 (Future)
- 📋 AI-powered insights
- 📋 Advanced automation
- 📋 Third-party integrations
- 📋 White-label solutions

---

**Built with ❤️ using Laravel, Vue.js, and DESI UI**
