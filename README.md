# IT Support Ticketing System

<div align="center">
  <img src="Web Screenshot.png" alt="IT Ticketing System Screenshot" width="100%">
</div>

A lightweight, modern IT Helpdesk and Ticketing application built with Laravel 11 and Tailwind CSS. This system features a beautiful diagonal-split guest submission form and a secure, single-page admin dashboard for rapid ticket resolution.

## Features
*   **Stunning Guest Interface**: A modern landing page with animated geometric accents, SVG illustrations, and a responsive Tailwind CSS layout.
*   **Ticket Submission**: Guests can instantly submit IT issues with categories (Hardware, Software, Network, Access).
*   **Admin Dashboard**: Secure Laravel Breeze authentication protects the dashboard.
*   **Instant Updates**: Admins can change ticket statuses (Open, In Progress, Resolved) directly from the dashboard table via an inline AJAX-style dropdown.

## Tech Stack
*   **Backend**: Laravel 11 (PHP 8.2+)
*   **Frontend**: Tailwind CSS, Blade Templates, Alpine.js
*   **Database**: MySQL
*   **Build Tool**: Vite

## Local Setup Instructions

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/ticketing-system.git
   cd ticketing-system
   ```

2. **Install PHP and Node Dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment Setup**
   Copy the example `.env` file and generate an application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database Configuration**
   Open the `.env` file and configure your local MySQL connection:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=ticketing_system
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   *Note: If your database doesn't exist yet, you can create it via your MySQL client.*

5. **Run Migrations**
   ```bash
   php artisan migrate
   ```

6. **Build Frontend Assets & Serve**
   ```bash
   npm run build
   php artisan serve
   ```
   Visit `http://localhost:8000` to see the landing page. Register an account at `http://localhost:8000/register` to access the Admin Dashboard.

## Design Reference
The UI was meticulously crafted to match a premium corporate IT Helpdesk aesthetic, utilizing deep navy backgrounds (`#0A192F`), modern typography (`Inter`), and floating visual flair.

---

