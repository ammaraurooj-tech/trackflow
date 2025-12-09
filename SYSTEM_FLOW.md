# ExpenseTracker - System Flow & Architecture

## 🏗️ System Architecture Overview

```
┌─────────────────────────────────────────────────────────────┐
│                    USER INTERFACE (Frontend)                 │
│  HTML5 | CSS3 | JavaScript | Chart.js | Google Fonts       │
├─────────────────────────────────────────────────────────────┤
│                                                               │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐      │
│  │    Home      │  │   Auth       │  │  Dashboard   │      │
│  │  Landing     │  │   Pages      │  │  Dashboard   │      │
│  └──────────────┘  └──────────────┘  └──────────────┘      │
│                                                               │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐      │
│  │Add Expense   │  │   Budget     │  │   Reports    │      │
│  │   Form       │  │  Management  │  │  Analytics   │      │
│  └──────────────┘  └──────────────┘  └──────────────┘      │
│                                                               │
├─────────────────────────────────────────────────────────────┤
│                    BUSINESS LOGIC (JavaScript)               │
│  Validation | Form Handling | Chart Rendering | Dark Mode   │
├─────────────────────────────────────────────────────────────┤
│                    API REQUESTS (HTTP)                       │
│         JSON | POST/GET | AJAX | FormData                   │
├─────────────────────────────────────────────────────────────┤
│                   BACKEND (PHP 7.4+)                         │
│  Session | Auth | Validation | Business Logic               │
├─────────────────────────────────────────────────────────────┤
│                  DATABASE (MySQL 5.7+)                       │
│  Users | Expenses | Budgets | Transactions                   │
└─────────────────────────────────────────────────────────────┘
```

---

## 🔄 User Journey Flow

### 1. **New User Registration Flow**

```
Entry Point: index.html
    ↓
User clicks "Sign Up" button
    ↓
Form: signup.html
    ├─ Fields: fullname, username, email, password, confirm, phone
    ├─ Validation: Real-time client-side
    ├─ Security: CAPTCHA, Terms checkbox
    ├─ Check: Username "admin" blocked
    └─ Password: Strength meter shows level
    ↓
User clicks "Create Account"
    ↓
JavaScript: auth.js
    ├─ validateFullName()
    ├─ validateUsername() → blocks "admin"
    ├─ validateEmail()
    ├─ validatePassword()
    ├─ validatePasswordMatch()
    ├─ validatePhone()
    └─ POST to php/signup.php
    ↓
PHP Backend: signup.php
    ├─ Receive FormData
    ├─ Re-validate all inputs (server-side)
    ├─ Check unique: username, email
    ├─ Hash password: password_hash()
    ├─ INSERT INTO users table
    ├─ Set session: $_SESSION['user_id']
    └─ Return JSON response
    ↓
JavaScript: Receive response
    ├─ Success → Show toast notification
    ├─ Error → Display error messages
    └─ Auto-redirect: window.location.href = 'dashboard.html'
    ↓
Landing: dashboard.html
    ├─ Check session (PHP check)
    ├─ Load user data: get_user_data.php
    ├─ Display summary cards
    ├─ Render Chart.js charts
    └─ Show recent transactions
```

### 2. **Returning User Login Flow**

```
Entry Point: index.html
    ↓
User clicks "Login"
    ↓
Form: login.html
    ├─ Field 1: Username or Email
    ├─ Field 2: Password with toggle
    ├─ Option: Remember me checkbox
    └─ Link: Forgot password
    ↓
User submits form
    ↓
JavaScript: auth.js
    ├─ Validate username (not empty)
    ├─ Validate password (not empty)
    └─ POST to php/login.php
    ↓
PHP Backend: login.php
    ├─ Receive: username/email, password
    ├─ Query: SELECT FROM users
    ├─ Filter: is_admin = FALSE
    ├─ Verify: password_verify(input, stored)
    ├─ Success → Set session
    ├─ Error → Return error message
    └─ Return JSON response
    ↓
JavaScript: Handle response
    ├─ Success → Show toast notification
    ├─ Redirect → dashboard.html
    ├─ Remember me → Save to localStorage
    └─ Error → Show error message
    ↓
Dashboard: User logged in
```

### 3. **Admin Authentication Flow**

```
Entry Point: admin-login.html
    ↓
Admin enters:
    ├─ Username (only)
    └─ Password
    ↓
JavaScript: auth.js
    ├─ Validate username
    ├─ Validate password
    └─ POST to php/admin_login.php
    ↓
PHP Backend: admin_login.php
    ├─ Check: is_admin = TRUE
    ├─ Verify password
    ├─ Set session flag
    └─ Return response
    ↓
Redirect: admin_dashboard.html
    ├─ Admin-only controls
    ├─ User management
    ├─ System analytics
    └─ Settings
```

### 4. **Add Expense Flow**

```
Entry Point: add-expense.html
    ↓
User fills form:
    ├─ Amount (decimal)
    ├─ Category (text)
    ├─ Date (date picker)
    └─ Notes (optional)
    ↓
Validate: JavaScript (validation.js)
    ├─ Amount > 0
    ├─ Category not empty
    ├─ Date valid
    └─ Show errors if any
    ↓
User clicks "Save Expense"
    ↓
POST: php/add_expense.php
    ├─ Receive: amount, category, date, notes
    ├─ Check session: $_SESSION['user_id']
    ├─ Validate server-side
    ├─ INSERT INTO expenses:
    │   ├─ user_id (from session)
    │   ├─ amount
    │   ├─ category
    │   ├─ date
    │   └─ notes
    └─ Return JSON: success, expense_id
    ↓
JavaScript: Success response
    ├─ Show toast: "Expense added"
    ├─ Clear form
    ├─ Refresh expense list
    └─ Update charts
    ↓
Display: Recent transactions updated
```

### 5. **Budget Management Flow**

```
Entry Point: budget.html
    ↓
GET: php/set_budget.php?month_year=2025-01
    ├─ Fetch current budget
    ├─ Calculate monthly spent
    ├─ Calculate remaining
    └─ Return JSON data
    ↓
JavaScript: Display budget page
    ├─ Show: Monthly budget amount
    ├─ Show: Spent amount
    ├─ Show: Progress bar (% spent)
    ├─ Check: If spent > budget
    └─ Alert: Red warning if over budget
    ↓
User enters new budget
    ↓
POST: php/set_budget.php
    ├─ user_id from session
    ├─ monthly_budget value
    ├─ month_year (YYYY-MM)
    ├─ Check if exists (UPDATE or INSERT)
    └─ Return JSON response
    ↓
Update: Display refreshed budget info
```

### 6. **Dashboard Analytics Flow**

```
Entry Point: dashboard.html
    ↓
GET: php/get_user_data.php
    ├─ user_id from session
    ├─ Query users table → Get fullname
    ├─ Query expenses table → Calculate totals
    ├─ Query budgets table → Get budget
    ├─ Group by category → Category breakdown
    ├─ Sort by date → Recent transactions
    └─ Return JSON: All dashboard data
    ↓
JavaScript: dashboard.js
    ├─ Populate summary cards:
    │   ├─ Total Income
    │   ├─ Total Expenses
    │   ├─ Balance (Income - Expenses)
    │   └─ Monthly Budget
    │
    ├─ Initialize Chart.js:
    │   ├─ Pie Chart (category breakdown)
    │   │   └─ Labels: categories, Data: amounts
    │   │
    │   ├─ Bar Chart (monthly totals)
    │   │   └─ X: months, Y: amounts
    │   │
    │   └─ Line Chart (spending trends)
    │       └─ X: dates, Y: cumulative
    │
    └─ Populate transactions table:
        ├─ Sort: By date DESC
        ├─ Columns: Date, Category, Amount
        └─ Format: Currency, Date format
    ↓
Charts render with animations
```

### 7. **Reports & Filtering Flow**

```
Entry Point: reports.html
    ↓
User selects filter:
    ├─ Date range (from/to)
    ├─ Category
    └─ Type (income/expense)
    ↓
JavaScript: Filter data
    ├─ GET: php/add_expense.php?filter=...
    └─ POST: Apply filters to existing data
    ↓
PHP Backend:
    ├─ Query with WHERE conditions
    ├─ GROUP BY category if needed
    ├─ ORDER BY date
    └─ Return filtered JSON
    ↓
JavaScript:
    ├─ Re-render charts
    ├─ Update table
    ├─ Recalculate totals
    └─ Show summary statistics
    ↓
User can export data
    ├─ Format: CSV/PDF/JSON
    └─ Download file
```

---

## 📊 Data Flow Diagram

```
┌─────────────────────────────────────────────────────────┐
│                 USER INTERACTION                        │
│              (Browser / Frontend)                       │
└──────────────────────┬──────────────────────────────────┘
                       │
                       ↓
        ┌──────────────────────────────┐
        │   JavaScript Validation      │
        │  ├─ Real-time validation     │
        │  ├─ Error messages           │
        │  └─ Format checking          │
        └──────────────┬───────────────┘
                       │
                       ↓
        ┌──────────────────────────────┐
        │   Form Data Serialization    │
        │  ├─ FormData() object        │
        │  ├─ JSON stringification     │
        │  └─ Query parameters         │
        └──────────────┬───────────────┘
                       │
                       ↓ AJAX Request
        ┌──────────────────────────────┐
        │   HTTP Request (POST/GET)    │
        │  ├─ URL: php/endpoint.php    │
        │  ├─ Headers: Content-Type    │
        │  └─ Body: Form data          │
        └──────────────┬───────────────┘
                       │
        ┌──────────────┴───────────────┐
        │    PHP BACKEND              │
        │   (Server-side Logic)        │
        ├──────────────────────────────┤
        │ php/signup.php               │
        │ php/login.php                │
        │ php/add_expense.php          │
        │ php/set_budget.php           │
        │ php/get_user_data.php        │
        └──────────────┬───────────────┘
                       │
        ┌──────────────┴───────────────┐
        │   SERVER-SIDE PROCESSING    │
        │ ├─ Validation (server)       │
        │ ├─ Password hashing          │
        │ ├─ Business logic            │
        │ └─ Authorization checks      │
        └──────────────┬───────────────┘
                       │
        ┌──────────────┴───────────────┐
        │   MYSQL OPERATIONS           │
        │ ├─ Prepared statements       │
        │ ├─ Parameter binding         │
        │ ├─ Query execution           │
        │ └─ Result processing         │
        └──────────────┬───────────────┘
                       │
        ┌──────────────┴───────────────┐
        │   DATABASE (MySQL)           │
        │ ├─ users table               │
        │ ├─ expenses table            │
        │ └─ budgets table             │
        └──────────────┬───────────────┘
                       │
        ┌──────────────┴───────────────┐
        │   RESPONSE GENERATION        │
        │ ├─ JSON encoding             │
        │ ├─ HTTP status codes         │
        │ └─ Error messages            │
        └──────────────┬───────────────┘
                       │
                       ↓ AJAX Response
        ┌──────────────────────────────┐
        │   JavaScript Response Handler│
        │ ├─ Parse JSON                │
        │ ├─ Check success flag        │
        │ ├─ Handle errors             │
        │ └─ Update DOM                │
        └──────────────┬───────────────┘
                       │
        ┌──────────────┴───────────────┐
        │   UI Update                  │
        │ ├─ Display notifications     │
        │ ├─ Refresh tables            │
        │ ├─ Redraw charts             │
        │ └─ Show/hide elements        │
        └──────────────┬───────────────┘
                       │
                       ↓
        ┌──────────────────────────────┐
        │   USER SEES RESULTS          │
        │  (Fully rendered page)       │
        └──────────────────────────────┘
```

---

## 🗄️ Database Schema Relationships

```
┌──────────────────────┐
│   USERS TABLE        │
├──────────────────────┤
│ id (PK)              │
│ fullname             │
│ username (UNIQUE)    │
│ email (UNIQUE)       │
│ password             │
│ phone                │
│ is_admin             │
│ created_at           │
│ updated_at           │
└──────┬───────────────┘
       │ 1:Many
       │
       ├─────────────────────────┐
       │                         │
       ↓                         ↓
┌──────────────────────┐  ┌──────────────────────┐
│ EXPENSES TABLE       │  │ BUDGETS TABLE        │
├──────────────────────┤  ├──────────────────────┤
│ id (PK)              │  │ id (PK)              │
│ user_id (FK)         │  │ user_id (FK, UNIQUE) │
│ amount               │  │ monthly_budget       │
│ category             │  │ month_year           │
│ date                 │  │ created_at           │
│ notes                │  │ updated_at           │
│ created_at           │  └──────────────────────┘
└──────────────────────┘

Relations:
- users.id ← expenses.user_id (1:Many)
- users.id ← budgets.user_id (1:1)

Cascading:
- ON DELETE CASCADE: When user deleted, all expenses/budgets deleted
```

---

## 🔐 Security Flow

```
┌─────────────────────────────────────────┐
│         USER INPUT (Frontend)           │
└──────────────────┬──────────────────────┘
                   │
                   ↓
        ┌──────────────────────┐
        │ Client-side Validation│
        │ ├─ Length checks     │
        │ ├─ Format checks     │
        │ ├─ Email format      │
        │ └─ Real-time feedback│
        └──────────────┬───────┘
                       │
        ┌──────────────┴──────────────┐
        │ HTTPS/TLS Encryption        │
        │ (Data in transit secured)   │
        └──────────────┬──────────────┘
                       │
                       ↓
        ┌──────────────────────────────┐
        │ PHP Input Sanitization       │
        │ ├─ trim() whitespace         │
        │ ├─ stripslashes()            │
        │ └─ Type casting              │
        └──────────────┬───────────────┘
                       │
                       ↓
        ┌──────────────────────────────┐
        │ Server-side Validation       │
        │ ├─ Required fields           │
        │ ├─ Format validation         │
        │ ├─ Length validation         │
        │ └─ Business logic checks     │
        └──────────────┬───────────────┘
                       │
                       ↓
        ┌──────────────────────────────┐
        │ Prepared Statements          │
        │ ├─ Parameterized queries     │
        │ ├─ Parameter binding         │
        │ ├─ No string concatenation   │
        │ └─ SQL injection prevented   │
        └──────────────┬───────────────┘
                       │
                       ↓
        ┌──────────────────────────────┐
        │ Password Hashing             │
        │ ├─ password_hash()           │
        │ ├─ PASSWORD_DEFAULT algo     │
        │ ├─ Auto salting              │
        │ └─ password_verify() on login│
        └──────────────┬───────────────┘
                       │
                       ↓
        ┌──────────────────────────────┐
        │ Session Management           │
        │ ├─ Session creation          │
        │ ├─ User ID in session        │
        │ ├─ Admin flag in session     │
        │ └─ Secure logout             │
        └──────────────┬───────────────┘
                       │
                       ↓
        ┌──────────────────────────────┐
        │ Data at Rest Security        │
        │ ├─ Hashed passwords in DB    │
        │ ├─ User isolation            │
        │ ├─ No sensitive data exposed │
        │ └─ Encryption-ready          │
        └──────────────────────────────┘
```

---

## 🌐 API Endpoints Summary

| Method | Endpoint                 | Purpose        | Auth | Response       |
| ------ | ------------------------ | -------------- | ---- | -------------- |
| POST   | `/php/signup.php`        | Register user  | No   | JSON           |
| POST   | `/php/login.php`         | User login     | No   | JSON + Session |
| POST   | `/php/admin_login.php`   | Admin login    | No   | JSON + Session |
| GET    | `/php/logout.php`        | Session logout | Yes  | Redirect       |
| POST   | `/php/add_expense.php`   | Add expense    | Yes  | JSON           |
| GET    | `/php/add_expense.php`   | Get expenses   | Yes  | JSON           |
| POST   | `/php/set_budget.php`    | Set budget     | Yes  | JSON           |
| GET    | `/php/set_budget.php`    | Get budget     | Yes  | JSON           |
| GET    | `/php/get_user_data.php` | Dashboard data | Yes  | JSON           |

---

## 🎨 UI Component Structure

```
Layout:
├─ Header
│  ├─ Navigation menu
│  ├─ User dropdown
│  └─ Dark mode toggle
│
├─ Main Content
│  ├─ Sidebar (Desktop)
│  ├─ Page Content
│  └─ Floating buttons
│
├─ Forms
│  ├─ Input fields
│  ├─ Error messages
│  ├─ Success messages
│  └─ Loading spinners
│
├─ Cards
│  ├─ Summary cards
│  ├─ Transaction cards
│  └─ Feature cards
│
├─ Charts
│  ├─ Pie chart
│  ├─ Bar chart
│  ├─ Line chart
│  └─ Legend
│
└─ Footer
   ├─ Links
   └─ Social media
```

---

## 📱 Responsive Breakpoints

```
Mobile (0-480px):
├─ Full-width layout
├─ Single column
├─ Burger menu
└─ Touch-optimized buttons

Tablet (481-768px):
├─ 2-column grid
├─ Side navigation
├─ Medium cards
└─ Optimized spacing

Desktop (769-1024px):
├─ 3-column layout
├─ Sidebar navigation
├─ Full-size cards
└─ Desktop optimized

Large (1025px+):
├─ Multi-column grid
├─ Full features
├─ Large charts
└─ Optimized for wide screens
```

---

**System Design**: Modular, Scalable, Secure
**Frontend Framework**: Vanilla JS + HTML5 + CSS3
**Backend Framework**: PHP 7.4+
**Database**: MySQL 5.7+
**Charts**: Chart.js 3.9.1
**Typography**: Poppins (Google Fonts)
**Icons**: Font Awesome 6.0.0
