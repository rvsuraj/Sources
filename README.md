# Intranet CMS Platform

A modern PHP and MySQL-based Content Management System for intranet websites.

## 🎯 Features

- **User Authentication & Authorization** - Role-based access control (Admin, Editor, Viewer)
- **Content Management** - Create, edit, publish, and manage pages
- **Document Management** - Upload and organize internal documents
- **Audit Trail** - Track all user actions for compliance
- **Secure Architecture** - PDO database abstraction, prepared statements
- **Responsive Design** - Mobile-friendly interface

## 📋 Requirements

- PHP 7.4+
- MySQL 5.7+ or MariaDB 10.2+
- Composer (for dependency management)
- Web server (Apache, Nginx, etc.)

## 🚀 Installation

### 1. Clone the Repository
```bash
git clone https://github.com/rvsuraj/Sources.git
cd Sources
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Configure Database

Create a `.env` file in the project root:
```
DB_HOST=localhost
DB_USER=root
DB_PASSWORD=your_password
DB_NAME=intranet_cms
DB_PORT=3306
APP_ENV=development
```

### 4. Initialize Database

```bash
mysql -u root -p < database/schema.sql
```

### 5. Create Admin User

Run the following SQL or use the admin panel:
```sql
INSERT INTO users (username, email, password_hash, full_name, role, is_active)
VALUES ('admin', 'admin@company.com', '$2y$10$...', 'Administrator', 'admin', TRUE);
```

### 6. Start Development Server

```bash
php -S localhost:8000 -t public/
```

Access the application at `http://localhost:8000`

## 📁 Project Structure

```
Sources/
├── config/              # Configuration files
│   └── database.php     # Database connection
├── src/                 # Source code
│   ├── Database.php     # Database wrapper
│   ├── Auth.php         # Authentication handler
│   └── Logger.php       # Audit logging
├── database/            # Database files
│   └── schema.sql       # Database schema
├── public/              # Web root
│   ├── index.php        # Entry point
│   ├── css/             # Stylesheets
│   ├── js/              # JavaScript files
│   └── uploads/         # User uploads
├── views/               # Template files
├── controllers/         # Business logic
├── composer.json        # PHP dependencies
└── README.md           # This file
```

## 🔐 Security Features

- **Password Hashing** - bcrypt for secure password storage
- **Prepared Statements** - Protection against SQL injection
- **Session Management** - Secure session handling
- **CSRF Protection** - Token-based request verification
- **Input Validation** - Server-side validation for all inputs
- **Audit Logging** - Complete action tracking

## 👥 User Roles

- **Admin** - Full system access, user management, settings
- **Editor** - Create and edit content, manage documents
- **Viewer** - Read-only access to published content

## 📖 API Endpoints

- `GET /` - Home page
- `GET /pages` - List all pages
- `GET /pages/{id}` - View single page
- `POST /pages` - Create new page (Admin/Editor)
- `PUT /pages/{id}` - Update page (Admin/Editor)
- `DELETE /pages/{id}` - Delete page (Admin)
- `POST /documents/upload` - Upload document
- `GET /documents` - List documents

## 🛠️ Development

### Running Tests
```bash
php vendor/bin/phpunit tests/
```

### Code Standards
```bash
php vendor/bin/phpcs src/
```

## 📝 License

MIT License - see LICENSE file for details

## 🤝 Contributing

1. Create a feature branch
2. Make your changes
3. Submit a pull request

## 📞 Support

For issues and questions, please use the GitHub Issues page.
