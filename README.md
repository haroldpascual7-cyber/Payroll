# Simple Payroll Calculator System

A comprehensive payroll management system built with Laravel, featuring analytics, rule-based AI chatbot, and MySQL migration support.

## Features

### Core Features
- ✅ Daily work hour input per employee
- ✅ Automatic salary computation
- ✅ Built-in deductions (SSS, PhilHealth, Pag-IBIG, Withholding Tax)
- ✅ Auto-generated payroll summary slips (PDF)
- ✅ Employee records management

### Advanced Features
- ✅ Employee self-service portal
- ✅ Leave and absence tracking
- ✅ Overtime and night differential calculator
- ✅ Role-based access control (Admin, HR, Employee)
- ✅ Cloud backup and restore functionality

### Analytics Dashboard
- Total payroll expenses by date range
- Attendance trends
- Overtime statistics
- Deduction distribution reports
- Salary growth summaries
- Exportable PDF and Excel reports

### Rule-Based AI Chatbot
- 20 predefined Q&A covering:
  - Payroll Computation (4 Q&A)
  - Government Deductions (4 Q&A)
  - Attendance & Timekeeping (4 Q&A)
  - System Usage & Help (4 Q&A)
  - Admin & Account Management (4 Q&A)

## Requirements

- PHP 8.2 or higher
- Composer
- Node.js and NPM
- MySQL 5.7+ or MariaDB 10.3+
- Web server (Apache/Nginx) or PHP built-in server

## Installation

### 1. Clone the repository
```bash
git clone <repository-url>
cd payroll
```

### 2. Install PHP dependencies
```bash
composer install
```

### 3. Install Node dependencies
```bash
npm install
```

### 4. Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

### 5. Configure Database

Edit `.env` file and set your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=payroll_system
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 6. Database Migration

**Option A: Using Laravel Migrations (Recommended)**
```bash
php artisan migrate
php artisan db:seed
```

**Option B: Using MySQL SQL Dump**
```bash
# Import the SQL file directly
mysql -u your_username -p payroll_system < database/payroll_system.sql
```

### 7. Build Assets
```bash
npm run build
```

### 8. Start Development Server
```bash
php artisan serve
```

Visit `http://localhost:8000` in your browser.

## Default Login Credentials

**Admin Account:**
- Email: `admin@payroll.com`
- Password: `admin123`

⚠️ **Important:** Change the default password immediately after first login!

## MySQL Migration

The system includes a complete MySQL SQL dump file (`database/payroll_system.sql`) that can be imported directly into MySQL/MariaDB using:

### phpMyAdmin
1. Select your database
2. Go to Import tab
3. Choose `database/payroll_system.sql`
4. Click Go

### Command Line
```bash
mysql -u username -p database_name < database/payroll_system.sql
```

The SQL dump includes:
- Complete database schema with foreign key constraints
- All table structures
- Default admin user
- Compatible with shared hosting and cloud MySQL servers

## System Structure

### User Roles
- **Admin**: Full system access including backups
- **HR**: Employee and payroll management
- **Employee**: Self-service portal for viewing personal information

### Payroll Calculation
- Regular hours: Based on hourly rate
- Overtime: 125% of hourly rate (beyond 8 hours)
- Night Differential: 110% of hourly rate (10 PM - 6 AM)
- Deductions: Automatic calculation of SSS, PhilHealth, Pag-IBIG, and Tax

### Government Deductions
- **SSS**: 3.63% of salary credit (employee share)
- **PhilHealth**: 1.5% of monthly salary (employee share)
- **Pag-IBIG**: PHP 100 (salary > 1500) or PHP 50 (salary ≤ 1500)
- **Withholding Tax**: Based on BIR tax table (progressive rates)

## File Structure

```
payroll/
├── app/
│   ├── Http/Controllers/     # All controllers
│   ├── Models/               # Eloquent models
│   ├── Services/             # PayrollService for calculations
│   └── Exports/               # Excel export classes
├── database/
│   ├── migrations/            # Database migrations
│   ├── seeders/               # Database seeders
│   └── payroll_system.sql     # MySQL dump file
├── resources/
│   ├── views/                 # Blade templates
│   ├── css/                   # Styles
│   └── js/                    # JavaScript
└── routes/
    └── web.php                # Application routes
```

## Usage

### Adding Employees
1. Login as Admin or HR
2. Navigate to Employees → Add Employee
3. Fill in employee details
4. System automatically creates user account

### Processing Payroll
1. Ensure attendance records are logged
2. Go to Payroll → Process Payroll
3. Select employee and date range
4. System automatically calculates all components
5. Generate and download payroll slip (PDF)

### Viewing Analytics
1. Navigate to Analytics
2. Select date range
3. View reports and statistics
4. Export as PDF or Excel

### Using Chatbot
1. Click on Help in navigation
2. Type your question
3. Get instant answers from predefined knowledge base

## Security Features

- ✅ Password hashing (bcrypt)
- ✅ CSRF protection
- ✅ SQL injection protection (Eloquent ORM)
- ✅ Input validation
- ✅ Role-based access control
- ✅ Secure session management

## Troubleshooting

### Database Connection Issues
- Verify database credentials in `.env`
- Ensure MySQL service is running
- Check database exists

### Permission Errors
- Ensure storage and cache directories are writable:
  ```bash
  chmod -R 775 storage bootstrap/cache
  ```

### Asset Build Issues
- Run `npm install` again
- Clear cache: `php artisan cache:clear`

## Support

For issues or questions, please refer to the chatbot help system or contact your system administrator.

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
