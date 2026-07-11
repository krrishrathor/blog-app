# PHP Blog CRUD Application

## Overview

A secure and responsive **Blog Management System** built using **PHP** and **MySQL**. The application allows users to register, log in, and manage blog posts through a complete CRUD interface while implementing security best practices such as password hashing, prepared statements, server-side validation, and role-based access control.


## 🚀 Features

### 🔐 Authentication
- User Registration
- User Login & Logout
- Password Hashing using `password_hash()`
- Password Verification using `password_verify()`
- Session-based Authentication

### 📝 Blog Management
- Create Posts
- Read/View Posts
- Update Existing Posts
- Delete Posts (Admin Only)

### 🔍 Search & Navigation
- Search posts by title or content
- Pagination for efficient browsing
- Responsive and clean user interface

### 🛡️ Security Enhancements
- MySQLi Prepared Statements (SQL Injection Prevention)
- Server-side Form Validation
- HTML5 Client-side Validation
- XSS Protection using `htmlspecialchars()`
- Role-Based Access Control (Admin & Editor)

### 💻 User Experience
- Responsive design
- Search result counter
- Pagination controls
- Delete confirmation dialog
- Friendly success and error messages

## Technologies Used
* PHP
* MySQL
* XAMPP
* HTML5
* CSS3
* Git
* GitHub

## Database Schema

### Users

| Column   | Type         |
| -------- | ------------ |
| id       | INT          |
| username | VARCHAR(100) |
| password | VARCHAR(255) |
| role     | VARCHAR(20)  |

### Posts

| Column     | Type         |
| ---------- | ------------ |
| id         | INT          |
| title      | VARCHAR(255) |
| content    | TEXT         |
| created_at | TIMESTAMP    |

## Author

Krrish Rathor
