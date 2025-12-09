# Expense Tracker - Login System

A modern, secure login system for the Expense Tracker project built with HTML, CSS, PHP, and MySQL.

## Features

- 🔐 **Secure Authentication**: Password hashing with `password_hash()` and `password_verify()`
- 📊 **Status Tracking**: Users can only be logged in once at a time

## Quick Setup (XAMPP)

### 1. Install XAMPP

- Download and install [XAMPP](https://www.apachefriends.org/)

### 2. Setup Database

1. Open phpMyAdmin (http://localhost/phpmyadmin)

### 3. Deploy Project

1. Copy the project folder to `C:\xampp\htdocs\expense-tracker-html`

### 4. Access the Application

- **Login Page**: `http://localhost/expense-tracker-html/login.php`

## Default Accounts

### Admin Account

### Demo Account

- **Username**: `demo`

## File Structure

````
## Security Features

### Password Security
### SQL Injection Protection

- All database queries use prepared statements
### Session Security

- Secure session configuration
### Access Control

- Protected routes require authentication
## Usage Examples

### Login Flow
### Logout Flow

1. Updates user status to 'offline'
### Registration Flow

1. Validates all input fields
## API Endpoints

### POST /login.php
### POST /signup.php

- **Purpose**: Handle user registration
### GET /logout.php

- **Purpose**: Handle user logout
### GET /dashboard.php

- **Purpose**: Protected dashboard page
## Database Schema

```sql
## Customization

### Styling
### Database Configuration

- Update `database.php` for different database settings
### Security Settings

- Modify session timeout settings
## Troubleshooting

### Common Issues
1. **Database Connection Failed**

   - Ensure XAMPP MySQL is running
2. **Login Not Working**

   - Check if user exists in database
3. **Session Issues**

   - Clear browser cookies and cache
### Debug Mode

- Enable error reporting in PHP
## Production Deployment

### Security Checklist
- [ ] Change default admin password

- [ ] Use HTTPS in production
### Performance Optimization

- Enable PHP OPcache
## Support

For issues and questions:
## License

This project is open source and available under the MIT License.
# Expense Tracker - Login System

A modern, secure login system for the Expense Tracker project built with HTML, CSS, PHP, and MySQL.

## Features

- 🔐 **Secure Authentication**: Password hashing with `password_hash()` and `password_verify()`
- 🛡️ **SQL Injection Protection**: Prepared statements for all database operations
- 👤 **User Management**: Registration, login, logout with session handling
- 🚫 **Admin Protection**: Username "admin" is reserved and protected
- 📱 **Responsive Design**: Modern UI that works on all devices
- 🎨 **SweetAlert2 Integration**: Beautiful popup notifications
- 🔒 **Session Security**: Secure session management with proper cleanup
- 📊 **Status Tracking**: Users can only be logged in once at a time

## Quick Setup (XAMPP)

### 1. Install XAMPP
- Download and install [XAMPP](https://www.apachefriends.org/)
- Start Apache and MySQL services from XAMPP Control Panel

### 2. Setup Database
1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Create a new database named `expense_tracker`
3. Import the SQL schema:
   - Go to the `expense_tracker` database
   - Click "Import" tab
   - Upload `database_schema.sql` file
   - Click "Go" to execute

### 3. Deploy Project
1. Copy the project folder to `C:\xampp\htdocs\expense-tracker-html`
2. Open your browser and go to: `http://localhost/expense-tracker-html/setup.php`
3. Follow the setup instructions

### 4. Access the Application
- **Login Page**: `http://localhost/expense-tracker-html/login.php`
- **Signup Page**: `http://localhost/expense-tracker-html/signup.php`
- **Dashboard**: `http://localhost/expense-tracker-html/dashboard.php`

## Default Accounts

### Admin Account
- **Username**: `admin`
- **Password**: `admin123`
- **Role**: `admin`

### Demo Account
- **Username**: `demo`
- **Password**: `demo123`
- **Role**: `user`

## File Structure

````

expense-tracker-html/
├── database.php # Database connection and utilities
├── login.php # Login form and authentication handler
├── signup.php # User registration handler
├── logout.php # Logout handler
├── dashboard.php # Protected dashboard page
├── setup.php # Database setup script
├── database_schema.sql # Database schema
├── css/
│ └── style.css # Modern responsive styles
└── README.md # This file

````

## Security Features

### Password Security
- Passwords are hashed using `password_hash()` with default algorithm
- Password verification using `password_verify()`
- No plain-text passwords stored in database

### SQL Injection Protection
- All database queries use prepared statements
- Parameter binding prevents SQL injection attacks
- Input validation and sanitization

### Session Security
- Secure session configuration
- Session regeneration for security
- Proper session cleanup on logout
- User status tracking (online/offline)

### Access Control
- Protected routes require authentication
- Admin username protection
- Single login per user enforcement

## Usage Examples

### Login Flow
1. User enters username and password
2. System checks if user exists
3. Verifies user is not already logged in
4. Validates password using `password_verify()`
5. Updates user status to 'online'
6. Creates secure session
7. Redirects to dashboard

### Logout Flow
1. Updates user status to 'offline'
2. Destroys session data
3. Clears session cookies
4. Redirects to login page

### Registration Flow
1. Validates all input fields
2. Checks username availability
3. Prevents 'admin' username registration
4. Hashes password with `password_hash()`
5. Creates new user account
6. Redirects to login page

## API Endpoints

### POST /login.php
- **Purpose**: Handle user login
- **Parameters**: username, password, remember_me (optional)
- **Response**: JSON with success/error status

### POST /signup.php
- **Purpose**: Handle user registration
- **Parameters**: username, email, password, confirm_password, full_name
- **Response**: JSON with success/error status

### GET /logout.php
- **Purpose**: Handle user logout
- **Response**: Redirects to login page

### GET /dashboard.php
- **Purpose**: Protected dashboard page
- **Requirements**: Valid session required

## Database Schema

```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(10) NOT NULL DEFAULT 'user',
    status VARCHAR(10) NOT NULL DEFAULT 'offline',
    email VARCHAR(150),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
````

## Customization

### Styling

- Modify `css/style.css` for custom styling
- CSS variables for easy theme customization
- Responsive design with mobile-first approach

### Database Configuration

- Update `database.php` for different database settings
- Change connection parameters as needed

### Security Settings

- Modify session timeout settings
- Adjust password requirements
- Configure additional security measures

## Troubleshooting

### Common Issues

1. **Database Connection Failed**

   - Ensure XAMPP MySQL is running
   - Check database credentials in `database.php`
   - Verify database exists

2. **Login Not Working**

   - Check if user exists in database
   - Verify password hash is correct
   - Check for JavaScript errors in browser console

3. **Session Issues**
   - Clear browser cookies and cache
   - Check PHP session configuration
   - Verify file permissions

### Debug Mode

- Enable error reporting in PHP
- Check browser developer tools
- Review server error logs

## Production Deployment

### Security Checklist

- [ ] Change default admin password
- [ ] Use HTTPS in production
- [ ] Configure proper file permissions
- [ ] Set up database backups
- [ ] Enable error logging
- [ ] Configure firewall rules

### Performance Optimization

- Enable PHP OPcache
- Use database connection pooling
- Implement caching strategies
- Optimize database queries

## Support

For issues and questions:

1. Check the troubleshooting section
2. Review error logs
3. Verify XAMPP configuration
4. Test with default accounts

## License

This project is open source and available under the MIT License.
