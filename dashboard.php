<?php
/**
 * Dashboard - Protected Page
 * Main dashboard for logged-in users with session protection
 */

// Include database connection
require_once 'database.php';

// Start secure session
startSecureSession();

// Require user to be logged in
requireLogin();

// Get current user data
$user = getCurrentUser();
$username = $user['username'];
$user_role = $user['role'];

// Get database connection for additional data
$pdo = getDBConnection();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Expense Tracker</title>
    <link rel="stylesheet" href="css/style.css">
    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="dashboard-body">
    <!-- Navigation Header -->
    <header class="dashboard-header">
        <div class="dashboard-nav">
            <div class="nav-brand">
                <span class="logo-icon">💰</span>
                <span class="logo-text">ExpenseTracker</span>
            </div>
            
            <div class="nav-user">
                <div class="user-info">
                    <div class="user-avatar">
                        <span><?php echo strtoupper(substr($username, 0, 1)); ?></span>
                    </div>
                    <div class="user-details">
                        <div class="user-name"><?php echo htmlspecialchars($username); ?></div>
                        <div class="user-role"><?php echo ucfirst($user_role); ?></div>
                    </div>
                </div>
                
                <div class="nav-actions">
                    <button class="btn btn-outline" onclick="showProfile()">Profile</button>
                    <a href="logout.php" class="btn btn-danger" onclick="confirmLogout()">Logout</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Dashboard Content -->
    <main class="dashboard-main">
        <div class="dashboard-container">
            <!-- Welcome Section -->
            <section class="welcome-section">
                <div class="welcome-content">
                    <h1 class="welcome-title">Welcome back, <?php echo htmlspecialchars($username); ?>!</h1>
                    <p class="welcome-subtitle">Here's an overview of your financial activity</p>
                </div>
                <div class="welcome-actions">
                    <button class="btn btn-primary" onclick="addExpense()">
                        <svg class="btn-icon" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H5a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"></path>
                        </svg>
                        Add Expense
                    </button>
                </div>
            </section>

            <!-- Stats Overview -->
            <section class="stats-section">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                            </svg>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value">$2,450</div>
                            <div class="stat-label">This Month</div>
                            <div class="stat-change positive">+12% from last month</div>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                <circle cx="8.5" cy="7" r="4"></circle>
                                <path d="M20 8v6M23 11l-3-3-3 3"></path>
                            </svg>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value">$1,200</div>
                            <div class="stat-label">Saved</div>
                            <div class="stat-change positive">+8% from last month</div>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M3 3v18h18"></path>
                                <path d="M18.7 8l-5.1 5.2-2.8-2.7L7 14.3"></path>
                            </svg>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value">24</div>
                            <div class="stat-label">Transactions</div>
                            <div class="stat-change negative">-3 from last month</div>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M9 12l2 2 4-4"></path>
                                <circle cx="12" cy="12" r="10"></circle>
                            </svg>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value">85%</div>
                            <div class="stat-label">Budget Used</div>
                            <div class="stat-change neutral">On track</div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Recent Activity -->
            <section class="activity-section">
                <div class="section-header">
                    <h2 class="section-title">Recent Activity</h2>
                    <button class="btn btn-outline btn-sm">View All</button>
                </div>
                
                <div class="activity-list">
                    <div class="activity-item">
                        <div class="activity-icon expense">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                            </svg>
                        </div>
                        <div class="activity-content">
                            <div class="activity-title">Grocery Shopping</div>
                            <div class="activity-description">Supermarket purchase</div>
                            <div class="activity-time">2 hours ago</div>
                        </div>
                        <div class="activity-amount expense">-$45.50</div>
                    </div>
                    
                    <div class="activity-item">
                        <div class="activity-icon income">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                            </svg>
                        </div>
                        <div class="activity-content">
                            <div class="activity-title">Salary</div>
                            <div class="activity-description">Monthly income</div>
                            <div class="activity-time">1 day ago</div>
                        </div>
                        <div class="activity-amount income">+$3,500.00</div>
                    </div>
                    
                    <div class="activity-item">
                        <div class="activity-icon expense">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                            </svg>
                        </div>
                        <div class="activity-content">
                            <div class="activity-title">Gas Station</div>
                            <div class="activity-description">Fuel purchase</div>
                            <div class="activity-time">2 days ago</div>
                        </div>
                        <div class="activity-amount expense">-$32.75</div>
                    </div>
                </div>
            </section>

            <!-- Quick Actions -->
            <section class="actions-section">
                <div class="section-header">
                    <h2 class="section-title">Quick Actions</h2>
                </div>
                
                <div class="actions-grid">
                    <button class="action-card" onclick="addExpense()">
                        <div class="action-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                            </svg>
                        </div>
                        <div class="action-title">Add Expense</div>
                        <div class="action-description">Record a new expense</div>
                    </button>
                    
                    <button class="action-card" onclick="viewReports()">
                        <div class="action-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M3 3v18h18"></path>
                                <path d="M18.7 8l-5.1 5.2-2.8-2.7L7 14.3"></path>
                            </svg>
                        </div>
                        <div class="action-title">View Reports</div>
                        <div class="action-description">Analyze your spending</div>
                    </button>
                    
                    <button class="action-card" onclick="setBudget()">
                        <div class="action-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M9 12l2 2 4-4"></path>
                                <circle cx="12" cy="12" r="10"></circle>
                            </svg>
                        </div>
                        <div class="action-title">Set Budget</div>
                        <div class="action-description">Manage your budget</div>
                    </button>
                    
                    <button class="action-card" onclick="exportData()">
                        <div class="action-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                <polyline points="7,10 12,15 17,10"></polyline>
                                <line x1="12" y1="15" x2="12" y2="3"></line>
                            </svg>
                        </div>
                        <div class="action-title">Export Data</div>
                        <div class="action-description">Download your data</div>
                    </button>
                </div>
            </section>
        </div>
    </main>

    <!-- Footer -->
    <footer class="dashboard-footer">
        <div class="footer-content">
            <p>&copy; 2025 ExpenseTracker. All rights reserved.</p>
            <div class="footer-links">
                <a href="#" onclick="showHelp()">Help</a>
                <a href="#" onclick="showSettings()">Settings</a>
                <a href="logout.php" onclick="confirmLogout()">Logout</a>
            </div>
        </div>
    </footer>

    <script>
    // Dashboard functionality
    function confirmLogout() {
        Swal.fire({
            title: 'Logout',
            text: 'Are you sure you want to logout?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, logout',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'logout.php';
            }
        });
    }
    
    function addExpense() {
        Swal.fire({
            title: 'Add Expense',
            text: 'This feature will be implemented in the next phase.',
            icon: 'info',
            confirmButtonText: 'OK'
        });
    }
    
    function viewReports() {
        Swal.fire({
            title: 'View Reports',
            text: 'This feature will be implemented in the next phase.',
            icon: 'info',
            confirmButtonText: 'OK'
        });
    }
    
    function setBudget() {
        Swal.fire({
            title: 'Set Budget',
            text: 'This feature will be implemented in the next phase.',
            icon: 'info',
            confirmButtonText: 'OK'
        });
    }
    
    function exportData() {
        Swal.fire({
            title: 'Export Data',
            text: 'This feature will be implemented in the next phase.',
            icon: 'info',
            confirmButtonText: 'OK'
        });
    }
    
    function showProfile() {
        Swal.fire({
            title: 'User Profile',
            html: `
                <div style="text-align: left;">
                    <p><strong>Username:</strong> <?php echo htmlspecialchars($username); ?></p>
                    <p><strong>Role:</strong> <?php echo ucfirst($user_role); ?></p>
                    <p><strong>Login Time:</strong> <?php echo date('Y-m-d H:i:s', $_SESSION['login_time'] ?? time()); ?></p>
                </div>
            `,
            icon: 'info',
            confirmButtonText: 'OK'
        });
    }
    
    function showHelp() {
        Swal.fire({
            title: 'Help & Support',
            text: 'For help and support, please contact our support team.',
            icon: 'info',
            confirmButtonText: 'OK'
        });
    }
    
    function showSettings() {
        Swal.fire({
            title: 'Settings',
            text: 'Settings panel will be implemented in the next phase.',
            icon: 'info',
            confirmButtonText: 'OK'
        });
    }
    
    // Check for logout success message
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('logout') === 'success') {
        Swal.fire({
            title: 'Logged Out',
            text: 'You have been successfully logged out.',
            icon: 'success',
            timer: 2000,
            showConfirmButton: false
        });
    }
    </script>
</body>
</html>
