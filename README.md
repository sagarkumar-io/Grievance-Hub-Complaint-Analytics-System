# Grievance Hub – Complaint Analytics System

A role-based web application designed to digitize and centralize the complaint submission and resolution process within an educational institution. The system enhances transparency, accountability, and administrative efficiency through real-time tracking and analytics.

---

## 📌 Project Overview

Traditional complaint handling in institutions often relies on manual processes such as written applications or verbal communication. This leads to:

- Delays in resolution
- Lack of tracking and transparency
- Mismanagement across departments
- No centralized analytics

**Grievance Hub** addresses these issues by providing a structured, web-based platform where students can submit complaints and administrators can manage and analyze them efficiently.

---

## 🎯 Problem Statement

- Manual complaint handling causes slow resolution.
- Students cannot track complaint progress.
- Administrators lack insights into recurring issues.
- No centralized dashboard for monitoring.

---

## 🚀 Key Features

### 👨‍🎓 Student Module
- Secure login authentication
- Submit complaints by category
- View complaint history
- Track status (Pending, In Progress, Resolved)

### 👨‍💼 Admin Module
- Role-based login
- View all complaints
- Filter by department and status
- Update complaint status
- Automatic `resolved_at` timestamp update

### 📊 Analytics Dashboard
- Complaint distribution by status
- Category-based analysis
- Visual charts using Chart.js
- Real-time auto-refresh updates

---

## 🛠 Tech Stack

**Frontend**
- HTML5
- CSS3
- Bootstrap
- JavaScript
- AJAX (Fetch API)

**Backend**
- PHP (Procedural, Modular structure)

**Database**
- MySQL (Relational schema design)

**Server Environment**
- XAMPP (Apache + PHP + MySQL)

---

## 🏗 System Architecture

Client (HTML/CSS/JS)  
⬇  
AJAX Requests  
⬇  
PHP Backend Logic  
⬇  
MySQL Database  
⬇  
Dynamic Response Rendering  

---

## 🔐 Security Practices

- Password hashing using `password_hash()`
- Secure login validation with `password_verify()`
- Session management with `session_regenerate_id()`
- Prepared statements to prevent SQL injection
- Server-side form validation

---

## 📊 Database Schema (High-Level)

- `students(id, name, email, password, created_at)`
- `admins(id, name, email, password, created_at)`
- `complaints(id, student_id, category, title, description, status, created_at, resolved_at, department)`

Indexed fields:
- `status`
- `category`
- `student_id`

---

## 🖥 Installation Guide

### 1️⃣ Clone Repository
```bash
git clone https://github.com/sagarkumar-io/Grievance-Hub-Complaint-Analytics-System.git