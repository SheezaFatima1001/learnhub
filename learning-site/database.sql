CREATE DATABASE IF NOT EXISTS learning_site CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE learning_site;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10,2) NOT NULL DEFAULT 0,
    discount INT NOT NULL DEFAULT 0,
    stock INT NOT NULL DEFAULT 0,
    image VARCHAR(255) DEFAULT NULL,
    syllabus TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject VARCHAR(180) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    status VARCHAR(50) NOT NULL DEFAULT 'pending',
    billing_name VARCHAR(150) DEFAULT NULL,
    billing_email VARCHAR(150) DEFAULT NULL,
    billing_phone VARCHAR(30) DEFAULT NULL,
    billing_address TEXT DEFAULT NULL,
    payment_method VARCHAR(50) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    course_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

INSERT INTO admins (name, email, password) VALUES
('Admin', 'admin@example.com', 'admin123');

INSERT INTO courses (title, description, price, discount, stock, image, syllabus) VALUES
('PHP Web Development', 'Build dynamic websites with PHP, forms, sessions, validation, and reusable project structure.', 4999, 10, 10, 'assets/img/php-course.jpg', 'Module 1: Introduction to PHP and Environment Setup\nModule 2: PHP Basics, Variables, Arrays, and Loops\nModule 3: Form Handling, Validation, and Security\nModule 4: Sessions, Cookies, and User Authentication\nModule 5: Object-Oriented PHP (OOP) Fundamentals\nModule 6: Final Project - Building a CMS'),
('Frontend Masterclass', 'Learn HTML, CSS, responsive layouts, navigation bars, cards, forms, and polished website interfaces.', 3499, 20, 8, 'assets/img/frontend-course.jpg', 'Module 1: HTML5 Semantics and Accessibility\nModule 2: Advanced CSS3, Flexbox, and CSS Grid\nModule 3: Responsive Web Design and Media Queries\nModule 4: Modern UI Patterns (Glassmorphism, Dark Mode)\nModule 5: Web Animations and Transitions\nModule 6: Final Project - Responsive Landing Page'),
('Database Basics', 'Understand MySQL tables, relationships, SQL queries, primary keys, and secure data storage.', 2999, 0, 0, 'assets/img/db-course.jpg', 'Module 1: Introduction to Relational Databases\nModule 2: Designing Tables, Primary and Foreign Keys\nModule 3: Basic SQL (CRUD Operations)\nModule 4: Advanced SQL Queries (Joins, Group By, Having)\nModule 5: Database Normalization and Optimization\nModule 6: Final Project - E-commerce Schema Design'),
('Laravel Starter Course', 'Start modern PHP development with routing, controllers, Blade views, migrations, and MVC concepts.', 5999, 0, 12, 'assets/img/laravel-course.jpg', 'Module 1: Introduction to Laravel and Composer\nModule 2: Routing, Controllers, and Middleware\nModule 3: Blade Templating Engine Basics\nModule 4: Database Migrations and Eloquent ORM\nModule 5: Authentication and Authorization\nModule 6: Final Project - Task Management App'),
('JavaScript Essentials', 'Learn DOM manipulation, events, validation, dynamic interfaces, and practical browser scripting.', 3999, 15, 15, 'assets/img/js-course.jpg', 'Module 1: JavaScript Fundamentals (Variables, Types, Functions)\nModule 2: The Document Object Model (DOM) Manipulation\nModule 3: Event Handling and Form Validation\nModule 4: Asynchronous JS, Promises, and Fetch API\nModule 5: ES6+ Features and Modules\nModule 6: Final Project - Interactive Quiz Application'),
('Full Stack Final Project', 'Build a complete learning website with login, admin panel, courses, cart, checkout, and database records.', 7999, 30, 6, 'assets/img/fullstack-course.jpg', 'Module 1: Project Architecture and Database Setup\nModule 2: Building the Admin Dashboard and Backend APIs\nModule 3: Developing the User Facing Frontend\nModule 4: Implementing the Shopping Cart and Checkout\nModule 5: Order Processing and Invoice Generation\nModule 6: Security Audit and Application Deployment');
