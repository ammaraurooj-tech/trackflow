<?php
/**
 * Setup Script for Expense Tracker
 * This script helps initialize the database and create the required tables
 */

// Include database connection
require_once 'database.php';

// Check if database connection works
if (!testDBConnection()) {
    echo "<h2>Database Setup</h2>";
    echo "<p style='color: red;'>❌ Database connection failed. Please check your XAMPP settings:</p>";
    echo "<ul>";
    echo "<li>Make sure XAMPP is running (Apache and MySQL)</li>";
    echo "<li>Check that MySQL is accessible on localhost</li>";
    echo "<li>Verify database credentials in database.php</li>";
    echo "</ul>";
    exit();
}

// Try to initialize database
if (initializeDatabase()) {
    echo "<h2>✅ Database Setup Complete!</h2>";
    echo "<p>Your Expense Tracker database has been successfully initialized.</p>";
    echo "<h3>Next Steps:</h3>";
    echo "<ol>";
    echo "<li>Visit <a href='login.php'>login.php</a> to access the login page</li>";
    echo "<li>Use the default admin account:</li>";
    echo "<ul>";
    echo "<li><strong>Username:</strong> admin</li>";
    echo "<li><strong>Password:</strong> admin123</li>";
    echo "</ul>";
    echo "<li>Or create a new account using <a href='signup.php'>signup.php</a></li>";
    echo "</ol>";
    echo "<h3>Features Available:</h3>";
    echo "<ul>";
    echo "<li>✅ Secure login/logout system</li>";
    echo "<li>✅ Password hashing with PHP password_hash()</li>";
    echo "<li>✅ Session management</li>";
    echo "<li>✅ User status tracking (online/offline)</li>";
    echo "<li>✅ Admin username protection</li>";
    echo "<li>✅ SweetAlert2 notifications</li>";
    echo "<li>✅ Responsive design</li>";
    echo "<li>✅ SQL injection protection with prepared statements</li>";
    echo "</ul>";
} else {
    echo "<h2>❌ Database Setup Failed</h2>";
    echo "<p>There was an error initializing the database. Please check the error logs.</p>";
}
?>

