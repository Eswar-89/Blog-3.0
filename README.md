# Task-4 — Security Enhancements (ApexPlanet Internship)

This project is an enhanced secure blog application with prepared statements (PDO), server and client validation, and role-based access control (Admin/Editor).

## Files included
- config.php (DB + helpers)
- header.php, footer.php, styles.css
- index.php (list/search/pagination)
- register.php, login.php, logout.php
- create_post.php, edit_post.php, delete_post.php
- create_admin.php (run once then delete)
- roles.php (helper functions)
- blog.sql (DB schema)

## Setup
1. Copy files to `C:\xampp\htdocs\blog_task4` (or similar).
2. Start Apache & MySQL in XAMPP.
3. Import `blog.sql` via phpMyAdmin or run the SQL below.
4. Open `http://localhost/blog_task4/`

## Database schema (blog.sql)
-- Run in phpMyAdmin
CREATE DATABASE IF NOT EXISTS blog CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE blog;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role VARCHAR(20) NOT NULL DEFAULT 'editor',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  content TEXT NOT NULL,
  user_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Use create_admin.php to create an admin user (or register and promote via SQL).
