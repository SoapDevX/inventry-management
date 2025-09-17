# 🏪 Laravel Inventory Management System

A comprehensive, modern inventory management system built with Laravel featuring a beautiful admin panel interface, complete CRUD operations, and advanced invoice management with automatic inventory tracking.

![Laravel](https://img.shields.io/badge/Laravel-12.x-red?style=flat-square&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.1+-blue?style=flat-square&logo=php)
![MySQL](https://img.shields.io/badge/MySQL-8.0+-orange?style=flat-square&logo=mysql)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)

## ✨ Features

### 🔐 Authentication System
- Secure login with password hashing (bcrypt)
- Session management and CSRF protection
- Role-based access control (Admin, Manager, User)
- No registration required (admin-controlled user creation)

### 👥 User Management
- Complete CRUD operations for system users
- Role assignment and management
- User profile management
- All created users can login to the system

### 🏢 Customer Management
- Full customer database with contact details
- Customer profile with invoice history
- Search and filter capabilities
- Address and contact information management

### 📦 Product Management
- Comprehensive product catalog
- Fields: Name, Code, Cost, Price, Quantity, Description
- Stock level monitoring with visual indicators
- Low stock alerts and inventory tracking
- Profit margin calculations

### 🧾 Invoice Management
- Create invoices by selecting customers and products
- Real-time quantity and pricing calculations
- Automatic inventory reduction upon finalization
- Invoice status tracking (Draft, Finalized, Paid)
- Professional printable invoice format
- Tax calculations (10% configurable)

### 📊 Dashboard & Analytics
- Real-time statistics overview
- Recent activity tracking
- Low stock alerts
- Revenue and inventory summaries

### 🎨 Modern UI/UX
- Professional admin panel design
- Responsive layout (mobile-friendly)
- Beautiful gradient backgrounds and animations
- Intuitive navigation with dropdown menus
- Toast notifications for user feedback
- Modern CSS with glassmorphism effects

## 🛠️ Technology Stack

- **Backend Framework:** Laravel 12.x
- **Database:** MySQL 8.0+
- **Frontend:** Blade Templates, CSS3, Vanilla JavaScript
- **Authentication:** Laravel's built-in Auth system
- **Styling:** Custom CSS with modern design patterns
- **Icons:** Unicode emojis and custom styling

## 📋 System Requirements

- **PHP:** 8.1 or higher
- **Composer:** Latest version
- **MySQL:** 8.0 or higher
- **Node.js:** 16.x or higher
- **NPM:** Latest version
- **Web Server:** Apache/Nginx

## 🚀 Installation Guide

### 1. Clone the Repository
```bash
git clone https://github.com/SoapDevX/inventory-management-system.git
cd inventory-management-system
```

### 2. Install Dependencies
```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

### 3. Environment Configuration
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Database Setup
Edit your `.env` file with your database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventory_management
DB_USERNAME=your_database_username
DB_PASSWORD=your_database_password
```

### 5. Database Migration
```bash
# Run database migrations
php artisan migrate

# (Optional) Seed sample data
php artisan db:seed
```

### 6. Create Admin User
```bash
php artisan tinker
```
Then run:
```php
User::create([
    'name' => 'Admin User',
    'email' => 'admin@example.com',
    'password' => Hash::make('password'),
    'role' => 'admin'
]);
exit
```

### 7. Start the Application
```bash
# Start Laravel development server
php artisan serve

# Application will be available at:
# http://localhost:8000
```

## 🔑 Default Login Credentials

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@example.com | password |

**⚠️ Important:** Change these credentials immediately after first login in a production environment.


## 🗂️ Project Structure

```
inventory-management-system/
├── app/
│   ├── Http/Controllers/          # Application controllers
│   │   ├── AuthController.php     # Authentication logic
│   │   ├── DashboardController.php # Dashboard statistics
│   │   ├── UserController.php     # User CRUD operations
│   │   ├── CustomerController.php # Customer management
│   │   ├── ProductController.php  # Product inventory
│   │   └── InvoiceController.php  # Invoice system
│   └── Models/                    # Eloquent models
│       ├── User.php              # User model
│       ├── Customer.php          # Customer model
│       ├── Product.php           # Product model
│       ├── Invoice.php           # Invoice model
│       └── InvoiceItem.php       # Invoice line items
├── database/
│   ├── migrations/               # Database schema
│   └── seeders/                  # Sample data
├── resources/
│   └── views/                    # Blade templates
│       ├── layouts/app.blade.php # Main layout
│       ├── auth/login.blade.php  # Login page
│       ├── dashboard.blade.php   # Dashboard
│       ├── users/               # User management views
│       ├── customers/           # Customer management views
│       ├── products/            # Product management views
│       └── invoices/            # Invoice management views
├── routes/
│   └── web.php                  # Application routes
└── public/                      # Public assets
```

## 🔧 Key Features Implementation

### Database Relationships
- **Users**: One-to-many with created records
- **Customers**: One-to-many with invoices
- **Products**: Many-to-many with invoices (through invoice_items)
- **Invoices**: Belongs to customer, has many invoice items
- **Invoice Items**: Belongs to invoice and product

### Security Features
- Password hashing with bcrypt
- CSRF protection on all forms
- Input validation and sanitization
- SQL injection prevention with Eloquent ORM
- XSS protection with Blade templating

### Business Logic
- **Inventory Management**: Automatic stock reduction on invoice finalization
- **Financial Calculations**: Real-time subtotal, tax, and total calculations
- **Stock Monitoring**: Low stock alerts and visual indicators
- **Audit Trail**: Timestamps on all records for tracking

### Advanced Features
- **Database Transactions**: Ensuring data integrity in complex operations
- **Pagination**: Efficient data loading for large datasets
- **Form Validation**: Both client-side and server-side validation
- **Flash Messages**: User feedback for all operations
- **Responsive Design**: Mobile-first approach with CSS Grid and Flexbox

## 🔄 Usage Workflow

### Daily Operations
1. **Login** to the system
2. **Check Dashboard** for overview and alerts
3. **Manage Inventory**: Add/update products as needed
4. **Process Orders**: Create invoices for customers
5. **Monitor Stock**: Review low stock alerts
6. **Generate Reports**: View invoice history and analytics

### Invoice Process
1. Select customer from dropdown
2. Choose products and quantities
3. Review real-time calculations
4. Save as draft for review
5. Finalize to reduce inventory
6. Print professional invoice

### User Management
1. Create new users with appropriate roles
2. Assign permissions based on job function
3. Monitor user activity and access

## 🚀 Deployment

### Production Deployment Checklist

### Recommended Hosting

## 🧪 Testing

```bash
# Run feature tests
php artisan test

# Run specific test suite
php artisan test --testsuite=Feature

# Generate test coverage report
php artisan test --coverage
```

## 🤝 Contributing

### Development Guidelines


## 📝 API Documentation

### Available Endpoints
```
GET    /                          # Dashboard
GET    /login                     # Login form
POST   /login                     # Authenticate user
POST   /logout                    # Logout user

GET    /users                     # List users
POST   /users                     # Create user
GET    /users/{user}/edit         # Edit user form
PUT    /users/{user}              # Update user
DELETE /users/{user}              # Delete user

GET    /customers                 # List customers
POST   /customers                 # Create customer
GET    /customers/{customer}      # Show customer
PUT    /customers/{customer}      # Update customer
DELETE /customers/{customer}      # Delete customer

GET    /products                  # List products
POST   /products                  # Create product
GET    /products/{product}        # Show product
PUT    /products/{product}        # Update product
DELETE /products/{product}        # Delete product

GET    /invoices                  # List invoices
POST   /invoices                  # Create invoice
GET    /invoices/{invoice}        # Show invoice
POST   /invoices/{invoice}/finalize # Finalize invoice
GET    /invoices/{invoice}/print   # Print invoice
```

## 📊 Database Schema

### Users Table
```sql
- id (Primary Key)
- name (VARCHAR)
- email (VARCHAR, Unique)
- password (VARCHAR, Hashed)
- role (ENUM: admin, manager, user)
- created_at, updated_at (Timestamps)
```

### Products Table
```sql
- id (Primary Key)
- code (VARCHAR, Unique)
- name (VARCHAR)
- cost (DECIMAL)
- price (DECIMAL)
- quantity (INTEGER)
- description (TEXT)
- created_at, updated_at (Timestamps)
```

### Invoices Table
```sql
- id (Primary Key)
- customer_id (Foreign Key)
- invoice_number (VARCHAR, Unique)
- invoice_date (DATE)
- subtotal (DECIMAL)
- tax_amount (DECIMAL)
- total_amount (DECIMAL)
- status (ENUM: draft, finalized, paid, cancelled)
- created_at, updated_at (Timestamps)
```

## 🐛 Known Issues & Solutions

### Common Issues
1. **Permission denied errors**: Ensure storage and cache directories are writable
2. **Database connection fails**: Verify database credentials and server status
3. **Composer install fails**: Check PHP version and memory limits
4. **Assets not loading**: Run `npm install && npm run dev`

### Performance Optimization


## 🔮 Future Enhancements

### Planned Features


### Community Requests


## 📞 Support & Contact

### Getting Help
- **Documentation**: Check this README first
- **Issues**: Open a GitHub issue for bugs
- **Discussions**: Use GitHub Discussions for questions

### Community

## 📄 License

## 🙏 Acknowledgments

- **Laravel Framework** - The robust PHP framework that powers this application
- **Bootstrap Community** - For design inspiration and best practices
- **Open Source Community** - For continuous inspiration and support
- **Contributors** - Everyone who has contributed to making this project better

## 👨‍💻 Author

ISURU COORAY

- 💼 LinkedIn: [Isuru Cooray](www.linkedin.com/in/isuru-cooray-579b35253)
- 📧 Email: isurucoorayofficial@gmail.com
- 🔗 GitHub: [SoapDevX](https://github.com/SoapDevX)

---

