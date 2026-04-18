# E-BigkasMo

**Your Voice. Your City. Your Change.**

E-BigkasMo is a safe and anonymous citizen reporting platform for Iriga City, Camarines Sur. Built with Laravel 12+, Vue.js 3, and Inertia.js.

## Features

### For Citizens
- **Anonymous Reporting** - Submit reports without revealing your identity
- **Tracking System** - Track your report status using a unique tracking code
- **Multiple Categories** - Report corruption, infrastructure issues, garbage problems, disasters, public safety concerns, and more
- **Evidence Upload** - Attach photos, videos, and documents to support your report
- **Real-time Updates** - Get status updates as your report progresses

### For Administrators
- **Dashboard** - View statistics and analytics on all reports
- **Report Management** - Review, approve, reject, and assign reports
- **Department Assignment** - Route reports to appropriate city departments
- **Status Updates** - Keep citizens informed with progress updates
- **Transparency Portal** - Publicly display resolved cases

## Technology Stack

- **Backend**: Laravel 12+ (PHP 8.2+)
- **Frontend**: Vue.js 3, Inertia.js
- **Database**: SQLite (default), MySQL/PostgreSQL supported
- **Styling**: Custom CSS (no Tailwind)
- **Authentication**: Laravel Sanctum
- **Security**: CAPTCHA, Rate Limiting, EXIF metadata stripping

## Installation

### Prerequisites
- PHP 8.2+
- Composer
- Node.js 18+
- npm or yarn

### Setup

1. **Clone the repository:**
```bash
git clone https://github.com/your-org/e-bigkasmo.git
cd e-bigkasmo
```

2. **Install PHP dependencies:**
```bash
composer install
```

3. **Install Node.js dependencies:**
```bash
npm install
```

4. **Create environment file:**
```bash
cp .env.example .env
```

5. **Generate application key:**
```bash
php artisan key:generate
```

6. **Create SQLite database:**
```bash
touch database/database.sqlite
```

7. **Run migrations and seeders:**
```bash
php artisan migrate --seed
```

8. **Create storage link:**
```bash
php artisan storage:link
```

9. **Build frontend assets:**
```bash
npm run build
```

10. **Start the development server:**
```bash
php artisan serve
```

11. **Open your browser and navigate to:**
```
http://localhost:8000
```

### Default Admin Credentials

| Username | Password | Role |
|----------|----------|------|
| admin | admin123 | Administrator |
| captain | captain123 | Police Captain |

> **Note**: Change the default passwords immediately after first login!

## Project Structure

```
e-bigkasmo/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/         # Admin controllers
│   │   │   └── ...
│   │   └── Middleware/
│   ├── Models/                # Eloquent models
│   └── Providers/
├── bootstrap/
├── config/
├── database/
│   ├── migrations/            # Database migrations
│   └── seeders/               # Database seeders
├── public/                    # Public assets
├── resources/
│   ├── css/
│   │   └── app.css           # Custom CSS styles
│   ├── js/
│   │   ├── Pages/            # Vue page components
│   │   ├── Layouts/          # Vue layouts
│   │   └── app.js            # App entry point
│   └── views/
│       └── app.blade.php     # Main layout
├── routes/
│   └── web.php               # Web routes
├── storage/
├── tests/
├── .env.example
├── composer.json
├── package.json
├── vite.config.js
└── README.md
```

## Database Schema

### Tables

- **users** - Admin users
- **categories** - Report categories (6 default)
- **departments** - City departments (5 default)
- **category_department** - Pivot table
- **reports** - Citizen reports
- **report_updates** - Status update history
- **assignments** - Department assignments

## API Endpoints

### Public
- `GET /api/categories` - List categories
- `POST /report` - Submit report
- `GET /api/reports/track/{code}` - Track report

### Admin (Requires Auth)
- `GET /admin/dashboard` - Dashboard
- `GET /admin/reports` - List reports
- `GET /admin/reports/{id}` - Report details
- `PUT /admin/reports/{id}/status` - Update status
- `POST /admin/reports/{id}/assign` - Assign department

## Security Features

1. **Anonymous Reporting** - No personal information stored
2. **CAPTCHA Protection** - Prevents automated spam
3. **Rate Limiting** - Max 3 reports per IP per day
4. **EXIF Metadata Stripping** - Removes GPS data from images
5. **File Validation** - Type and size checks
6. **CSRF Protection** - Laravel's built-in protection

## Report Categories

1. **Corruption** - Report corruption incidents
2. **Infrastructure** - Roads, bridges, buildings, streetlights
3. **Disaster** - Flooding, typhoon damage, emergency response
4. **Garbage** - Waste management, illegal dumping
5. **Public Safety** - Crime, accidents, security concerns
6. **Others** - Other concerns not listed above

## Status Workflow

```
Pending Review → Under Investigation → In Progress → Resolved → Closed
```

## Barangays in Iriga City

All 37 barangays are supported:
- Antonio Pascua, Carmen, Del Rosario (Banao), Francia
- La Anunciacion, La Medalla, La Purisima, La Trinidad
- Niño Jesus, Perpetual Help, Sagrada, Salvacion
- San Agustin, San Andres, San Antonio, San Francisco
- San Isidro, San Jose, San Juan, San Miguel
- San Nicolas, San Pedro, San Rafael, San Ramon
- San Roque, San Vicente Norte, San Vicente Sur
- Santa Cruz Norte, Santa Cruz Sur, Santa Elena
- Santa Isabel, Santa Maria, Santa Teresita
- Santiago, Santo Domingo, Santo Niño, Tinawagan

## License

This project is licensed under the MIT License.

## Contact

For questions or support:
- Email: support@ebigkasmo.iriga.gov.ph
- Address: Iriga City Hall, Camarines Sur, Philippines

---

**E-BigkasMo** - Speak Up. Stay Anonymous. Create Change.

Made with ❤️ for the citizens of Iriga City.
