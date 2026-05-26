# Professional Service Showcase | WPoets Full Stack Implementation

A high-performance, professional service showcase application built with a modern PHP/MySQL backend and a responsive, interactive frontend. This project demonstrates clean architecture, type-safe development, and a polished user experience.

## ✨ Key Features

### 🚀 Backend Excellence
- **Architecture:** PSR-4 compatible directory structure with a clear separation of concerns (Models, Config).
- **Security:** Type-hinted methods, return types (PHP 8.5+), and prepared statements for complete SQL injection protection.
- **Robustness:** Singleton-style database connection management with improved error handling and strict mode.
- **API:** REST-like JSON API for dynamic content delivery with proper HTTP status codes.

### 🎨 Frontend Experience
- **Responsive Design:** Fluid 3-column layout that gracefully transitions to a mobile-optimized accordion view.
- **Interactive UI:** High-performance slider synchronization using Slick Slider and jQuery.
- **Modern Aesthetics:** Clean, minimalist design using the Inter font family, refined shadows, and a professional color palette.
- **Dynamic UX:** Smooth AJAX transitions with loading overlays and synchronized image fade effects.

### 🛠️ Admin Dashboard
- **Full CRUD:** Comprehensive management interface for creating, updating, and deleting service items.
- **Enhanced UX:** Real-time feedback with modern alert systems and modal-driven editing.

## 📂 Project Structure

```text
├── public/                 # Web-accessible root
│   ├── api/                # REST-like API endpoints
│   ├── assets/             # Professional CSS, JS, and Images
│   ├── admin.php           # Modern management dashboard
│   └── index.php           # Frontend service showcase
├── src/                    # Core Application Logic
│   ├── Config/             # Database & System Configuration
│   └── Models/             # Data Models (Category, Item)
├── sql/                    # Database Schema & Seed Data
├── autoload.php            # PSR-4 compatible autoloader
└── README.md               # Documentation
```

## ⚙️ Setup Instructions

### 1. Database Configuration
1.  Import the `sql/schema.sql` file into your MySQL server.
2.  Update your credentials in `src/Config/Database.php`:
    ```php
    private string $username = "your_username";
    private string $password = "your_password";
    ```

### 2. Web Server Deployment
**Option A: Apache/Nginx (Recommended)**
Point your VirtualHost document root to the `public/` directory.

**Option B: PHP Built-in Server**
Run the following command from the project root:
```bash
php -S localhost:8080 -t public/
```

### 3. Usage
- **Frontend:** Visit `http://localhost:8080/`
- **Management:** Visit `http://localhost:8080/admin.php`

## 🛠️ Technologies Used
- **Backend:** PHP 8.x, MySQL (PDO)
- **Frontend:** Bootstrap 5, jQuery 3.6, Slick Slider
- **Typography:** Inter (via Google Fonts)
